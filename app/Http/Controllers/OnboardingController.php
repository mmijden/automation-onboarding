<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Throwable;
use Symfony\Component\HttpFoundation\Response as HttpResponse;

class OnboardingController extends Controller
{
    private const SUBMISSIONS_CACHE_KEY = 'niet_managed_submissions';
    private const MANAGED_SUBMISSIONS_CACHE_KEY = 'managed_submissions';
    private const SECURE_SUBMISSIONS_CACHE_KEY = 'secure_connected_submissions';
    private const LAST_WORKSPACE_MATCH_KEY = 'last_workspace_match';
    private const LAST_WORKSPACE_CREDENTIALS_KEY = 'last_workspace_credentials';
    private const LAST_WORKSPACE_CREDENTIALS_BY_NAME_KEY = 'last_workspace_credentials_by_name';
    private const MANAGER_ACCESS_TOKEN_CACHE_KEY = 'greenlake_manager_access_token';
    private const WORKSPACE_ACCESS_TOKEN_CACHE_KEY = 'greenlake_workspace_access_token';
    private const WORKSPACE_TOKEN_META_CACHE_KEY = 'greenlake_workspace_token_meta';
    private const LAST_CREATED_WORKSPACE_ID_KEY = 'last_created_workspace_id';
    private const LAST_FRESHDESK_COMPANY_ID_KEY = 'last_freshdesk_company_id';
    private const SUMMARY_LABELS = [
        'greenlake' => 'GreenLake Workspace',
        'workspaceCredentials' => 'Workspace credentials',
        'workspaceToken' => 'Workspace token',
        'workspaceUser' => 'Workspace gebruiker',
        'subscription' => 'GreenLake subscription',
        'centralProvision' => 'Aruba Central uitrol',
        'freshdesk' => 'Freshdesk klant',
        'freshdeskContact' => 'Freshdesk contact',
        'zabbix' => 'Zabbix',
        'fortiManager' => 'FortiManager',
    ];
    private string $submissionCacheKey = self::SUBMISSIONS_CACHE_KEY;
    private array $timings = [];
    private ?float $requestStart = null;
    private bool $freshdeskForSubmission = false;

    public function showNietManaged(Request $request): JsonResponse|HttpResponse
    {
        return _protected_html_response('nietmanaged.html', $request);
    }

    public function showManaged(Request $request): JsonResponse|HttpResponse
    {
        return _protected_html_response('managed.html', $request);
    }

    public function showSecureConnected(Request $request): JsonResponse|HttpResponse
    {
        return _protected_html_response('secureconnected.html', $request);
    }

    private function startTimingContext(): void
    {
        $this->requestStart = microtime(true);
        $this->timings = [];
    }

    private function timingSummary(): array
    {
        $callsSeconds = [];
        $callsMilliseconds = [];
        foreach ($this->timings as $label => $seconds) {
            $callsSeconds[$label] = round($seconds, 3);
            $callsMilliseconds[$label] = (int) round($seconds * 1000);
        }

        $totalSeconds = $this->requestStart ? round(microtime(true) - $this->requestStart, 3) : null;
        $totalMilliseconds = $totalSeconds !== null ? (int) round($totalSeconds * 1000) : null;

        return [
            'totalSeconds' => $totalSeconds,
            'totalMilliseconds' => $totalMilliseconds,
            'callsSeconds' => $callsSeconds,
            'callsMilliseconds' => $callsMilliseconds,
            'text' => $this->formatTimingText($totalSeconds, $totalMilliseconds, $callsSeconds, $callsMilliseconds),
        ];
    }

    private function formatTimingText(?float $totalSeconds, ?int $totalMilliseconds, array $callsSeconds, array $callsMilliseconds): array
    {
        $lines = [];

        if ($totalSeconds !== null) {
            $lines[] = sprintf(
                'Totaal: %.3f s (%d ms)',
                $totalSeconds,
                $totalMilliseconds
            );
        }

        foreach ($callsSeconds as $label => $seconds) {
            $lines[] = sprintf(
                '%s: %.3f s (%d ms)',
                $label,
                $seconds,
                $callsMilliseconds[$label] ?? (int) round($seconds * 1000)
            );
        }

        return $lines;
    }

    private function measure(string $label, callable $callback)
    {
        $start = microtime(true);
        try {
            return $callback();
        } finally {
            $duration = microtime(true) - $start;
            $this->timings[$label] = ($this->timings[$label] ?? 0) + $duration;
        }
    }

    public function submitNietManaged(Request $request): JsonResponse|HttpResponse
    {
        $this->submissionCacheKey = self::SUBMISSIONS_CACHE_KEY;
        $this->freshdeskForSubmission = false;
        return $this->processSubmission($request, '/html/nietmanaged.html');
    }

    public function submitManaged(Request $request): JsonResponse|HttpResponse
    {
        $this->submissionCacheKey = self::MANAGED_SUBMISSIONS_CACHE_KEY;
        $this->freshdeskForSubmission = true;
        return $this->processSubmission($request, '/html/managed.html');
    }

    public function submitSecureConnected(Request $request): JsonResponse|HttpResponse
    {
        $this->submissionCacheKey = self::SECURE_SUBMISSIONS_CACHE_KEY;
        $this->freshdeskForSubmission = true;
        return $this->processSubmission($request, '/html/secureconnected.html');
    }

    public function SLAupdaten(Request $request): JsonResponse
    {
        // Deze endpoint is bedoeld voor managed klanten.
        $this->submissionCacheKey = self::MANAGED_SUBMISSIONS_CACHE_KEY;

        $targetSla = $request->input('SLA');
        if (! $targetSla) {
            return response()->json([
                'status' => 'error',
                'error' => 'SLA veld ontbreekt in het verzoek.',
            ], 422);
        }

        $freshdeskSlaPolicies = $this->fetchFreshdeskSlaPolicies();
        $freshdeskSlaMatch = $this->matchFreshdeskSla(
            $freshdeskSlaPolicies['response'] ?? [],
            $targetSla
        );
        $freshdeskSlaPolicy = null;
        if (($freshdeskSlaMatch['matched'] ?? false) && isset($freshdeskSlaMatch['policy']['id'])) {
            $freshdeskSlaPolicy = $this->fetchFreshdeskSlaPolicy($freshdeskSlaMatch['policy']['id']);
        }

        return response()->json([
            'status' => 'ok',
            'requestedSla' => $targetSla,
            'freshdeskSlaPolicies' => $freshdeskSlaPolicies,
            'freshdeskSlaMatch' => $freshdeskSlaMatch,
            'freshdeskSlaPolicy' => $freshdeskSlaPolicy,
        ]);
    }

    public function tenantApiClientCreate(Request $request): JsonResponse
    {
        $this->startTimingContext();
        $workspaceId = $request->input('workspaceId');
        $workspaceName = $request->input('workspaceName');

        if (! $workspaceId || ! $workspaceName) {
            $lastMatch = Cache::get(self::LAST_WORKSPACE_MATCH_KEY);
            if (($lastMatch['matchFound'] ?? false)) {
                $workspaceId = $workspaceId ?: ($lastMatch['workspace']['workspaceId'] ?? null);
                $workspaceName = $workspaceName ?: ($lastMatch['workspace']['workspaceName'] ?? null);
            }
        }

        if (! $workspaceId || ! $workspaceName) {
            return response()->json([
                'error' => 'workspaceId en workspaceName zijn verplicht.',
            ], 422);
        }

        $results = $this->tenantApiClientFlow($request, [
            'workspaceId' => $workspaceId,
            'workspaceName' => $workspaceName,
        ], $request->all());

        return response()->json([
            'workspace' => [
                'workspaceId' => $workspaceId,
                'workspaceName' => $workspaceName,
            ],
            'credentialResult' => $results['credentialResult'],
            'workspaceTokenResult' => $results['workspaceTokenResult'],
            'workspaceUserResult' => $results['workspaceUserResult'],
            'centralProvisionResult' => $results['centralProvisionResult'],
            'subscriptionResult' => $results['subscriptionResult'],
            'freshdeskResult' => $results['freshdeskResult'],
            'timing' => $this->timingSummary(),
        ], 201);
    }

    public function listSubmissions(): JsonResponse
    {
        return response()->json(Cache::get($this->submissionCacheKey, []));
    }

    private function processSubmission(Request $request, string $formPath = '/'): JsonResponse|HttpResponse
    {
        $this->startTimingContext();
        $formData = $request->all();

        $centralRequested = $this->shouldProvisionCentral($formData);
        $greenlakeEnabled = $this->greenlakeEnabled($request);
        $skipReason = null;

        // Bij managed klanten alleen GreenLake/Central uitvoeren als Aruba Central is aangevinkt.
        if ($this->isManagedSubmission() && ! $centralRequested) {
            $greenlakeEnabled = false;
            $skipReason = 'GreenLake/Aruba Central overgeslagen: checkbox Aruba Central niet aangevinkt.';
        }
        $submissions = Cache::get($this->submissionCacheKey, []);
        $submissions[] = $formData;
        Cache::forever($this->submissionCacheKey, $submissions);

        $payload = null;
        $greenlakeResult = null;
        $createdWorkspaceId = null;
        $workspaceMatch = [
            'matchFound' => false,
            'reason' => 'GreenLake onboarding nog niet uitgevoerd.',
        ];

        $credentialResult = null;
        $workspaceTokenResult = null;
        $workspaceUserResult = null;
        $centralProvisionResult = null;
        $subscriptionResult = null;
        $freshdeskResult = null;
        $freshdeskCompanies = null;
        $freshdeskCompanyMatch = null;
        $freshdeskCompanyId = null;
        $freshdeskSlaPolicies = null;
        $freshdeskSlaMatch = null;
        $freshdeskSlaPolicy = null;
        $freshdeskSlaUpdateResult = null;
        $freshdeskContactResult = null;
        $zabbixResult = null;
        $fortiResult = null;

        if ($greenlakeEnabled) {
            $payload = $this->buildGreenlakePayload($formData);
            $greenlakeResult = $this->createMspTenant($payload);
            $createdWorkspaceId = $this->extractWorkspaceIdFromCreate($greenlakeResult);
            if ($createdWorkspaceId) {
                Cache::forever(self::LAST_CREATED_WORKSPACE_ID_KEY, $createdWorkspaceId);
            }

            // Probeer eerst de API-lijst opnieuw op te halen.
            $workspaceMatch = $this->matchLatestSubmissionWithWorkspace(true);

            // Als er geen match is maar de create-call een id teruggaf, forceer een match voor verdere stappen.
            if (! ($workspaceMatch['matchFound'] ?? false) && $createdWorkspaceId) {
                $workspaceMatch = [
                    'matchFound' => true,
                    'submittedName' => $payload['workspaceName'] ?? $this->latestCompanyName(),
                    'workspace' => [
                        'workspaceName' => $payload['workspaceName'] ?? $this->latestCompanyName(),
                        'workspaceId' => $createdWorkspaceId,
                    ],
                    'source' => 'create_response',
                ];
                Cache::forever(self::LAST_WORKSPACE_MATCH_KEY, $workspaceMatch);
            }

            if ($workspaceMatch['matchFound'] ?? false) {
                $apiClientResults = $this->tenantApiClientFlow($request, $workspaceMatch['workspace'], $formData);
                $credentialResult = $apiClientResults['credentialResult'];
                $workspaceTokenResult = $apiClientResults['workspaceTokenResult'];
                $workspaceUserResult = $apiClientResults['workspaceUserResult'];
                $centralProvisionResult = $apiClientResults['centralProvisionResult'];
                $subscriptionResult = $apiClientResults['subscriptionResult'];
                $freshdeskResult = $apiClientResults['freshdeskResult'];
                $freshdeskCompanies = $apiClientResults['freshdeskCompanies'];
                $freshdeskSlaPolicies = $apiClientResults['freshdeskSlaPolicies'];
                $fortiResult = $apiClientResults['fortiResult'];
                $freshdeskCompanyMatch = $this->matchFreshdeskCompany(
                    $freshdeskCompanies['response'] ?? [],
                    $formData['Bedrijfsnaam'] ?? null
                );
                $freshdeskSlaMatch = $this->matchFreshdeskSla(
                    $freshdeskSlaPolicies['response'] ?? [],
                    $formData['SLA'] ?? null
                );
                if (($freshdeskSlaMatch['matched'] ?? false) && isset($freshdeskSlaMatch['policy']['id'])) {
                    $freshdeskSlaPolicy = $this->fetchFreshdeskSlaPolicy($freshdeskSlaMatch['policy']['id']);
                }
                if (($freshdeskCompanyMatch['matched'] ?? false) && isset($freshdeskCompanyMatch['company']['id'])) {
                    $freshdeskCompanyId = $freshdeskCompanyMatch['company']['id'];
                    Cache::forever(self::LAST_FRESHDESK_COMPANY_ID_KEY, $freshdeskCompanyId);
                    $freshdeskCompanyMatch['storedCompanyId'] = $freshdeskCompanyId;
                }
                if ($freshdeskCompanyId && ($freshdeskSlaMatch['matched'] ?? false) && isset($freshdeskSlaMatch['policy']['id'])) {
                    $freshdeskSlaUpdateResult = $this->updateFreshdeskSlaPolicyCompanies(
                        $freshdeskSlaMatch['policy']['id'],
                        [$freshdeskCompanyId]
                    );
                }
                if ($freshdeskCompanyId) {
                    $freshdeskContactResult = $this->createFreshdeskContact($formData, $freshdeskCompanyId);
                } else {
                    $freshdeskContactResult = [
                        'status_code' => 0,
                        'error' => 'Geen Freshdesk company_id gevonden, contact niet aangemaakt.',
                    ];
                }
                if ($this->shouldCreateZabbix($formData)) {
                    $zabbixResult = $apiClientResults['zabbixResult'];
                } else {
                    $zabbixResult = [
                        'status_code' => 0,
                        'message' => 'Zabbix niet gekozen in formulier (onboarden_extra).',
                    ];
                }
            } else {
                $workspaceTokenResult = [
                    'status_code' => 0,
                    'error' => 'Geen workspace match, token niet aangevraagd.',
                ];
                $workspaceUserResult = [
                    'status_code' => 0,
                    'error' => 'Geen workspace match, gebruiker niet aangemaakt.',
                ];
                $centralProvisionResult = [
                    'status_code' => 0,
                    'error' => 'Geen workspace match, Aruba Central niet uitgerold.',
                ];
                $subscriptionResult = [
                    'status_code' => 0,
                    'error' => 'Geen workspace match, subscription niet aangemaakt.',
                ];
                $freshdeskResult = [
                    'status_code' => 0,
                    'error' => 'Geen workspace match, Freshdesk klant niet aangemaakt.',
                ];
                $zabbixResult = [
                    'status_code' => 0,
                    'error' => 'Geen workspace match, Zabbix hostgroup niet aangemaakt.',
                ];
                $fortiResult = [
                    'status_code' => 0,
                    'error' => 'Geen workspace match, FortiManager ADOM niet aangemaakt.',
                ];
            }
        } else {
            $payload = [
                'skipped' => true,
                'reason' => $skipReason ?? 'GreenLake onboarding uitgeschakeld voor testen.',
            ];
            $greenlakeResult = [
                'status_code' => 204,
                'message' => $skipReason
                    ?? 'GreenLake onboarding overgeslagen (ENABLE_GREENLAKE=false of greenlake_enabled=0).',
            ];
            $workspaceMatch = [
                'matchFound' => false,
                'reason' => $skipReason ?? 'GreenLake onboarding uitgeschakeld.',
            ];
            $credentialResult = [
                'status_code' => 204,
                'message' => $skipReason ?? 'Overgeslagen omdat GreenLake onboarding uit staat.',
            ];
            $workspaceTokenResult = $credentialResult;
            $workspaceUserResult = $credentialResult;
            $centralProvisionResult = $credentialResult;
            $subscriptionResult = $credentialResult;

            if ($this->shouldCreateFreshdesk()) {
                $freshdeskResult = $this->createFreshdeskCustomer($formData);
                $freshdeskCompanies = $this->fetchFreshdeskCompanies();
                $freshdeskSlaPolicies = $this->fetchFreshdeskSlaPolicies();
                $freshdeskCompanyMatch = $this->matchFreshdeskCompany(
                    $freshdeskCompanies['response'] ?? [],
                    $formData['Bedrijfsnaam'] ?? null
                );
                $freshdeskSlaMatch = $this->matchFreshdeskSla(
                    $freshdeskSlaPolicies['response'] ?? [],
                    $formData['SLA'] ?? null
                );
                if (($freshdeskSlaMatch['matched'] ?? false) && isset($freshdeskSlaMatch['policy']['id'])) {
                    $freshdeskSlaPolicy = $this->fetchFreshdeskSlaPolicy($freshdeskSlaMatch['policy']['id']);
                }
                if (($freshdeskCompanyMatch['matched'] ?? false) && isset($freshdeskCompanyMatch['company']['id'])) {
                    $freshdeskCompanyId = $freshdeskCompanyMatch['company']['id'];
                    Cache::forever(self::LAST_FRESHDESK_COMPANY_ID_KEY, $freshdeskCompanyId);
                    $freshdeskCompanyMatch['storedCompanyId'] = $freshdeskCompanyId;
                }
                if ($freshdeskCompanyId && ($freshdeskSlaMatch['matched'] ?? false) && isset($freshdeskSlaMatch['policy']['id'])) {
                    $freshdeskSlaUpdateResult = $this->updateFreshdeskSlaPolicyCompanies(
                        $freshdeskSlaMatch['policy']['id'],
                        [$freshdeskCompanyId]
                    );
                }
                if ($freshdeskCompanyId) {
                    $freshdeskContactResult = $this->createFreshdeskContact($formData, $freshdeskCompanyId);
                } else {
                    $freshdeskContactResult = [
                        'status_code' => 0,
                        'error' => 'Geen Freshdesk company_id gevonden, contact niet aangemaakt.',
                    ];
                }
                if ($this->shouldCreateZabbix($formData)) {
                    $zabbixResult = $this->createZabbixHostgroup($formData);
                } else {
                    $zabbixResult = [
                        'status_code' => 0,
                        'message' => 'Zabbix niet gekozen in formulier (onboarden_extra).',
                    ];
                }
                if ($this->shouldProvisionForti($formData)) {
                    $fortiResult = $this->createFortiAdom($formData);
                } else {
                    $fortiResult = [
                        'status_code' => 0,
                        'message' => 'FortiManager overgeslagen (niet gekozen in formulier).',
                    ];
                }
            } else {
                $freshdeskResult = [
                    'status_code' => 0,
                    'message' => 'Freshdesk alleen voor managed/secure submissions.',
                ];
                $zabbixResult = [
                    'status_code' => 0,
                    'message' => 'Zabbix hostgroup alleen voor managed submissions.',
                ];
                $fortiResult = [
                    'status_code' => 0,
                    'message' => 'FortiManager alleen voor managed submissions.',
                ];
            }
        }

        $summary = $this->summarizeApplications([
            'greenlake' => $greenlakeResult,
            'workspaceCredentials' => $credentialResult ?? [
                'status_code' => 0,
                'error' => 'Geen workspace match, credentials niet aangemaakt.',
            ],
            'workspaceToken' => $workspaceTokenResult,
            'workspaceUser' => $workspaceUserResult ?? [
                'status_code' => 0,
                'error' => 'Gebruiker niet aangemaakt.',
            ],
            'subscription' => $subscriptionResult,
            'centralProvision' => $centralProvisionResult ?? [
                'status_code' => 0,
                'error' => 'Aruba Central niet uitgerold.',
            ],
            'freshdesk' => $freshdeskResult ?? [
                'status_code' => 0,
                'error' => 'Freshdesk klant niet aangemaakt.',
            ],
            'freshdeskContact' => $freshdeskContactResult,
            'zabbix' => $zabbixResult ?? [
                'status_code' => 0,
                'error' => 'Zabbix hostgroup niet aangemaakt.',
            ],
            'fortiManager' => $fortiResult ?? [
                'status_code' => 0,
                'error' => 'FortiManager ADOM niet aangemaakt.',
            ],
        ]);

        $summary = $this->filterSummaryForSubmission($summary);

        $timing = $this->timingSummary();
        $payloadForJson = [
            'status' => 'stored',
            'summary' => $summary,
        ];

        $debugPayload = $request->boolean('debug') ? [
            'debug' => [
                'submittedData' => $formData,
                'greenlakeEnabled' => $greenlakeEnabled,
                'greenlakeRequest' => $payload,
                'greenlakeResult' => $greenlakeResult,
                'createdWorkspaceId' => $createdWorkspaceId,
                'subscriptionResult' => $subscriptionResult,
                'workspaceMatch' => $workspaceMatch,
                'credentialResult' => $credentialResult ?? [
                    'status_code' => 0,
                    'error' => 'Geen workspace match, credentials niet aangemaakt.',
                ],
                'workspaceTokenResult' => $workspaceTokenResult,
                'workspaceUserResult' => $workspaceUserResult ?? [
                    'status_code' => 0,
                    'error' => 'Gebruiker niet aangemaakt.',
                ],
                'centralProvisionResult' => $centralProvisionResult ?? [
                    'status_code' => 0,
                    'error' => 'Aruba Central niet uitgerold.',
                ],
                'freshdeskResult' => $freshdeskResult ?? [
                    'status_code' => 0,
                    'error' => 'Freshdesk klant niet aangemaakt.',
                ],
                'freshdeskCompanies' => $freshdeskCompanies,
                'freshdeskCompanyMatch' => $freshdeskCompanyMatch,
                'freshdeskCompanyId' => $freshdeskCompanyId ?? Cache::get(self::LAST_FRESHDESK_COMPANY_ID_KEY),
                'freshdeskSlaPolicies' => $freshdeskSlaPolicies,
                'freshdeskSlaMatch' => $freshdeskSlaMatch,
                'freshdeskSlaPolicy' => $freshdeskSlaPolicy,
                'freshdeskSlaUpdateResult' => $freshdeskSlaUpdateResult,
                'freshdeskContactResult' => $freshdeskContactResult,
                'zabbixResult' => $zabbixResult ?? [
                    'status_code' => 0,
                    'error' => 'Zabbix hostgroup niet aangemaakt.',
                ],
                'fortiResult' => $fortiResult ?? [
                    'status_code' => 0,
                    'error' => 'FortiManager ADOM niet aangemaakt.',
                ],
                'timing' => $timing,
            ],
        ] : [];

        $wantsJson = $request->wantsJson() || $request->boolean('debug');

        if ($wantsJson) {
            return response()->json($payloadForJson + $debugPayload, 201);
        }

        return response()->view('submission-result', [
            'status' => $payloadForJson['status'],
            'summary' => $summary,
            'timing' => $timing,
            'labels' => self::SUMMARY_LABELS,
            'formPath' => $formPath,
        ]);
    }
    public function listGreenlakeWorkspaces(Request $request): JsonResponse
    {
        $query = array_filter([
            'filter' => $request->query('filter'),
            'offset' => $request->query('offset'),
            'limit' => $request->query('limit'),
        ], static fn ($value) => $value !== null && $value !== '');

        $result = $this->getMspTenants($query);
        $status = $result['status_code'] ?? 500;

        return response()->json($result, $status);
    }

    public function latestWorkspaceMatch(): JsonResponse
    {
        $result = $this->matchLatestSubmissionWithWorkspace();
        $status = ($result['matchFound'] ?? false) ? 200 : 404;

        return response()->json($result, $status);
    }

    private function buildGreenlakePayload(array $formData): array
    {
        if ($this->isManagedSubmission()) {
            $description = 'Managed by QMonkeys';
        } else {
            $companyName = $formData['Bedrijfsnaam'] ?? env('WORKSPACE_NAME', 'test-mike');
            $description = sprintf('Managed by %s', $companyName);
        }

        return [
            'inventoryOwnership' => env('INVENTORY_OWNERSHIP', 'CUSTOMER_OWNED_INVENTORY'),
            'workspaceName' => $formData['Bedrijfsnaam'] ?? env('WORKSPACE_NAME', 'test-mike'),
            'description' => $description,
            'address' => [
                'countryCode' => $formData['Land'] ?? env('WORKSPACE_COUNTRY', 'NL'),
                'streetAddress' => $formData['Straat_huisnummer'] ?? env('WORKSPACE_STREET', 'ieieeis 20'),
                'city' => $formData['Plaatsnaam'] ?? null,
                'stateOrRegion' => $formData['Provincie'] ?? null,
                'zip' => $formData['Postcode'] ?? null,
            ],
        ];
    }

    private function resolveWorkspaceUserEmail(Request $request): ?string
    {
        $candidates = [
            'Greenlake_gebruiker',
            'email',
            'Email',
            'userEmail',
            'emailadres',
        ];

        foreach ($candidates as $field) {
            $value = $request->input($field);
            if (! empty($value)) {
                return $value;
            }
        }

        $submissions = Cache::get($this->submissionCacheKey, []);
        if (! empty($submissions)) {
            $latest = $submissions[array_key_last($submissions)];
            foreach ($candidates as $field) {
                if (! empty($latest[$field] ?? null)) {
                    return $latest[$field];
                }
            }
        }

        return null;
    }

    private function tenantApiClientFlow(Request $request, array $workspace, array $formData = []): array
    {
        $credentialResult = $this->createWorkspaceCredentials($workspace['workspaceId'], $workspace['workspaceName']);
        $workspaceTokenResult = [
            'status_code' => 0,
            'error' => 'Credential aanmaken mislukt, geen token aangevraagd.',
            'credentialResult' => $credentialResult,
        ];
        $workspaceUserResult = [
            'status_code' => 0,
            'error' => 'Gebruiker niet aangemaakt.',
        ];
        $centralProvisionResult = [
            'status_code' => 0,
            'error' => 'Aruba Central niet uitgerold.',
        ];
        $subscriptionResult = [
            'status_code' => 0,
            'error' => 'Subscription niet aangemaakt.',
        ];
        $freshdeskResult = [
            'status_code' => 0,
            'error' => 'Freshdesk klant niet aangemaakt.',
        ];
        $zabbixResult = [
            'status_code' => 0,
            'error' => 'Zabbix hostgroup niet aangemaakt.',
        ];
        $fortiResult = [
            'status_code' => 0,
            'error' => 'FortiManager ADOM niet aangemaakt.',
        ];
        $freshdeskCompanies = null;
        $freshdeskSlaPolicies = null;
        $centralRequested = $this->shouldProvisionCentral($formData);
        $fortiRequested = $this->shouldProvisionForti($formData);

        $statusCode = $credentialResult['status_code'] ?? 0;

        // Ook doorlopen bij hergebruik (200/204/409/412) zodat we cached credentials/token kunnen gebruiken.
        if (in_array($statusCode, [200, 201, 204, 409, 412], true)) {
            $credentialsPayload = $credentialResult['response'] ?? [];
            $clientId = $credentialsPayload['clientId'] ?? $credentialsPayload['client_id'] ?? null;
            $clientSecret = $credentialsPayload['clientSecret'] ?? $credentialsPayload['client_secret'] ?? null;
            $companyName = $formData['Bedrijfsnaam'] ?? null;
            $nameKey = $companyName ? mb_strtolower(trim($companyName)) : null;

            // Bij ontbrekende clientId/secret: probeer cached credentials voor dezelfde workspace te hergebruiken.
            if (! $clientId || ! $clientSecret) {
                $cachedCreds = Cache::get(self::LAST_WORKSPACE_CREDENTIALS_KEY);
                if (($cachedCreds['workspaceId'] ?? null) === $workspace['workspaceId']) {
                    $clientId = $clientId ?: ($cachedCreds['clientId'] ?? null);
                    $clientSecret = $clientSecret ?: ($cachedCreds['clientSecret'] ?? null);
                    $credentialResult['status_code'] = 200;
                    $credentialResult['message'] = $credentialResult['message']
                        ?? 'Credentials bestonden al, cache hergebruikt.';
                    $credentialResult['response'] = array_merge($credentialsPayload, [
                        'clientId' => $clientId,
                        'clientSecret' => $clientSecret,
                    ]);
                }
                // Fallback op bedrijfsnaam-cache.
                if ((! $clientId || ! $clientSecret) && $nameKey) {
                    $byName = Cache::get(self::LAST_WORKSPACE_CREDENTIALS_BY_NAME_KEY, []);
                    $cachedByName = $byName[$nameKey] ?? null;
                    if ($cachedByName) {
                        $clientId = $clientId ?: ($cachedByName['clientId'] ?? null);
                        $clientSecret = $clientSecret ?: ($cachedByName['clientSecret'] ?? null);
                        $credentialResult['status_code'] = 200;
                        $credentialResult['message'] = $credentialResult['message']
                            ?? 'Credentials bestonden al, cache (naam) hergebruikt.';
                        $credentialResult['response'] = array_merge($credentialsPayload, [
                            'clientId' => $clientId,
                            'clientSecret' => $clientSecret,
                        ]);
                    }
                }
            }

            if ($clientId && $clientSecret) {
                Cache::forever(self::LAST_WORKSPACE_CREDENTIALS_KEY, [
                    'clientId' => $clientId,
                    'clientSecret' => $clientSecret,
                    'workspaceId' => $workspace['workspaceId'],
                ]);
                if ($nameKey) {
                    $byName = Cache::get(self::LAST_WORKSPACE_CREDENTIALS_BY_NAME_KEY, []);
                    $byName[$nameKey] = [
                        'clientId' => $clientId,
                        'clientSecret' => $clientSecret,
                        'workspaceId' => $workspace['workspaceId'],
                    ];
                    Cache::forever(self::LAST_WORKSPACE_CREDENTIALS_BY_NAME_KEY, $byName);
                }

                $workspaceTokenResult = $this->exchangeClientCredentialsForToken($clientId, $clientSecret);
                if (($workspaceTokenResult['status_code'] ?? 0) === 200) {
                    $tokenBody = $workspaceTokenResult['response'] ?? [];
                    $accessToken = $tokenBody['access_token'] ?? null;
                    $userEmail = $this->resolveWorkspaceUserEmail($request);

                    if ($accessToken && $userEmail) {
                        $workspaceUserResult = $this->createWorkspaceUser($accessToken, $userEmail);
                    } else {
                        $workspaceUserResult = [
                            'status_code' => 0,
                            'error' => 'Ontbrekende access_token of e-mailadres voor het aanmaken van een gebruiker.',
                        ];
                    }

                    if ($accessToken) {
                        if ($centralRequested) {
                            $subscriptionResult = $this->createGreenlakeSubscription($formData, $accessToken);
                            $centralProvisionResult = $this->provisionGreenlakeCentral($accessToken);
                        } else {
                            $subscriptionResult = [
                                'status_code' => 0,
                                'message' => 'Aruba Central overgeslagen (niet gekozen in formulier).',
                            ];
                            $centralProvisionResult = [
                                'status_code' => 0,
                                'message' => 'Aruba Central overgeslagen (niet gekozen in formulier).',
                            ];
                        }

                        // FortiManager ADOM aanmaken (optioneel per formulier).
                        if ($fortiRequested) {
                            $fortiResult = $this->createFortiAdom($formData);
                        } else {
                            $fortiResult = [
                                'status_code' => 0,
                                'message' => 'FortiManager overgeslagen (niet gekozen in formulier).',
                            ];
                        }

                        // Freshdesk klant aanmaken (alleen voor managed submissions).
                        if ($this->shouldCreateFreshdesk()) {
                            $freshdeskResult = $this->createFreshdeskCustomer($formData);
                            $freshdeskCompanyId = $freshdeskResult['response']['id'] ?? null;

                            $freshdeskCompanies = $this->fetchFreshdeskCompanies();
                            $freshdeskSlaPolicies = $this->fetchFreshdeskSlaPolicies();
                            $freshdeskCompanyMatch = $this->matchFreshdeskCompany(
                                $freshdeskCompanies['response'] ?? [],
                                $formData['Bedrijfsnaam'] ?? null
                            );
                            if (! $freshdeskCompanyId && ($freshdeskCompanyMatch['matched'] ?? false)) {
                                $freshdeskCompanyId = $freshdeskCompanyMatch['company']['id'] ?? null;
                            }
                            if ($freshdeskCompanyId) {
                                Cache::forever(self::LAST_FRESHDESK_COMPANY_ID_KEY, $freshdeskCompanyId);
                                $freshdeskCompanyMatch['storedCompanyId'] = $freshdeskCompanyId;
                            }
                            $freshdeskSlaMatch = $this->matchFreshdeskSla(
                                $freshdeskSlaPolicies['response'] ?? [],
                                $formData['SLA'] ?? null
                            );
                            if ($freshdeskCompanyId && ($freshdeskSlaMatch['matched'] ?? false) && isset($freshdeskSlaMatch['policy']['id'])) {
                                $freshdeskSlaUpdateResult = $this->updateFreshdeskSlaPolicyCompanies(
                                    $freshdeskSlaMatch['policy']['id'],
                                    [$freshdeskCompanyId]
                                );
                            }
                            if ($freshdeskCompanyId) {
                                $freshdeskContactResult = $this->createFreshdeskContact($formData, $freshdeskCompanyId);
                            } else {
                                $freshdeskContactResult = [
                                    'status_code' => 0,
                                    'error' => 'Geen Freshdesk company_id gevonden, contact niet aangemaakt.',
                                ];
                            }
                        }

                        // Zabbix hostgroup aanmaken wanneer aangevraagd.
                        if ($this->shouldProvisionZabbix($formData)) {
                            $zabbixResult = $this->createZabbixHostgroup($formData);
                        } else {
                            $zabbixResult = [
                                'status_code' => 0,
                                'message' => 'Zabbix overgeslagen (niet gekozen in formulier).',
                            ];
                        }
                    }
                } else {
                    $workspaceUserResult = [
                        'status_code' => 0,
                        'error' => 'Token ophalen mislukt, gebruiker niet aangemaakt.',
                        'tokenResult' => $workspaceTokenResult,
                    ];
                }
            } else {
                $workspaceTokenResult = [
                    'status_code' => 0,
                    'error' => 'Credentials response miste clientId/clientSecret.',
                ];
            }
        }

        return [
            'credentialResult' => $credentialResult,
            'workspaceTokenResult' => $workspaceTokenResult,
            'workspaceUserResult' => $workspaceUserResult,
            'centralProvisionResult' => $centralProvisionResult,
            'subscriptionResult' => $subscriptionResult,
            'freshdeskResult' => $freshdeskResult,
            'freshdeskCompanies' => $freshdeskCompanies,
            'freshdeskSlaPolicies' => $freshdeskSlaPolicies,
            'zabbixResult' => $zabbixResult,
            'fortiResult' => $fortiResult,
        ];
    }

    private function latestCompanyName(): ?string
    {
        $submissions = Cache::get($this->submissionCacheKey, []);
        if (empty($submissions)) {
            return null;
        }

        return $submissions[array_key_last($submissions)]['Bedrijfsnaam'] ?? null;
    }

    private function matchLatestSubmissionWithWorkspace(bool $forceRefresh = false): array
    {
        $latestName = $this->latestCompanyName();
        if (! $latestName) {
            $result = [
                'matchFound' => false,
                'reason' => 'Geen eerdere inzending gevonden.',
            ];
            Cache::forever(self::LAST_WORKSPACE_MATCH_KEY, $result);
            return $result;
        }

        $attempt = function () use ($latestName) {
            $workspacesResult = $this->getMspTenants();
            if (($workspacesResult['status_code'] ?? 500) !== 200) {
                return [
                    'matchFound' => false,
                    'submittedName' => $latestName,
                    'reason' => 'Kon workspaces niet ophalen.',
                    'greenlakeResult' => $workspacesResult,
                ];
            }

            $workspaces = $this->extractWorkspaceItems($workspacesResult['response'] ?? []);
            foreach ($workspaces as $workspace) {
                $workspaceName = $workspace['workspaceName'] ?? $workspace['name'] ?? null;
                if ($workspaceName && strcasecmp($workspaceName, $latestName) === 0) {
                    return [
                        'matchFound' => true,
                        'submittedName' => $latestName,
                        'workspace' => [
                            'workspaceName' => $workspaceName,
                            'workspaceId' => $workspace['workspaceId'] ?? $workspace['id'] ?? null,
                        ],
                    ];
                }
            }

            return [
                'matchFound' => false,
                'submittedName' => $latestName,
                'reason' => 'Geen workspace gevonden met deze naam.',
            ];
        };

        $result = $attempt();

        // Na het aanmaken kan de nieuwe workspace mogelijk pas zichtbaar zijn; probeer één keer extra.
        if (! ($result['matchFound'] ?? false) && $forceRefresh) {
            $result = $attempt();
        }

        Cache::forever(self::LAST_WORKSPACE_MATCH_KEY, $result);

        return $result;
    }

    private function getMspTenants(array $query = []): array
    {
        $token = $this->getManagerApiToken();
        $baseUrl = rtrim(env('GREENLAKE_API_BASE_URL', 'https://global.api.greenlake.hpe.com'), '/');
        $endpoint = $baseUrl . '/workspaces/v1/msp-tenants';

        if (! $token) {
            return [
                'status_code' => 0,
                'error' => 'GREENLAKE_API_TOKEN ontbreekt in de environment.',
            ];
        }

        // Sanitize query parameters according to API constraints.
        if (isset($query['offset']) && (! is_numeric($query['offset']) || (int) $query['offset'] < 0)) {
            $query['offset'] = 0;
        }

        if (isset($query['limit'])) {
            $limit = (int) $query['limit'];
            $query['limit'] = max(1, min(300, $limit));
        }

        $performCall = function (string $bearer) use ($endpoint, $query) {
            return Http::timeout(30)
                ->withToken($bearer)
                ->acceptJson()
                ->get($endpoint, $query);
        };

        try {
            $response = $performCall($token);
        } catch (Throwable $exception) {
            return [
                'status_code' => 0,
                'error' => 'GreenLake API-aanroep voor lijst met workspaces faalde.',
                'exception' => $exception->getMessage(),
                'query' => $query,
            ];
        }

        if ($response->status() === 401 && $this->refreshManagerTokenFromEnv()) {
            $retryToken = $this->getManagerApiToken();
            if ($retryToken) {
                try {
                    $response = $performCall($retryToken);
                } catch (Throwable $exception) {
                    return [
                        'status_code' => 0,
                        'error' => 'GreenLake lijst-call faalde na token refresh.',
                        'exception' => $exception->getMessage(),
                        'query' => $query,
                    ];
                }
            }
        }

        $json = null;
        try {
            $json = $response->json();
        } catch (Throwable) {
            $json = null;
        }

        return [
            'status_code' => $response->status(),
            'response' => $json,
            'body' => $json ? null : $response->body(),
        ];
    }

    private function extractWorkspaceItems(array $response): array
    {
        if (isset($response['items']) && is_array($response['items'])) {
            return $response['items'];
        }

        return $response;
    }

    private function createMspTenant(array $payload): array
    {
        $token = $this->getManagerApiToken();
        $baseUrl = rtrim(env('GREENLAKE_API_BASE_URL', 'https://global.api.greenlake.hpe.com'), '/');
        $endpoint = $baseUrl . '/workspaces/v1/msp-tenants';

        if (! $token) {
            return [
                'status_code' => 0,
                'error' => 'GREENLAKE_API_TOKEN ontbreekt in de environment.',
                'request' => $payload,
            ];
        }

        $performCall = function (string $bearer) use ($endpoint, $payload) {
            return Http::timeout(30)
                ->withToken($bearer)
                ->acceptJson()
                ->post($endpoint, $payload);
        };

        try {
            $response = $performCall($token);
        } catch (Throwable $exception) {
            return [
                'status_code' => 0,
                'error' => 'GreenLake API-aanroep voor workspace creatie faalde.',
                'exception' => $exception->getMessage(),
                'request' => $payload,
            ];
        }

        if ($response->status() === 401 && $this->refreshManagerTokenFromEnv()) {
            $retryToken = $this->getManagerApiToken();
            if ($retryToken) {
                try {
                    $response = $performCall($retryToken);
                } catch (Throwable $exception) {
                    return [
                        'status_code' => 0,
                        'error' => 'GreenLake workspace creatie faalde na token refresh.',
                        'exception' => $exception->getMessage(),
                        'request' => $payload,
                    ];
                }
            }
        }

        $json = null;
        try {
            $json = $response->json();
        } catch (Throwable $exception) {
            $json = null;
        }

        return [
            'status_code' => $response->status(),
            'response' => $json,
            'body' => $json ? null : $response->body(),
        ];
    }

    private function createWorkspaceCredentials(string $workspaceId, string $workspaceName): array
    {
        $token = $this->getManagerApiToken();
        $baseUrl = rtrim(env('GREENLAKE_API_BASE_URL', 'https://global.api.greenlake.hpe.com'), '/');
        $endpoint = $baseUrl . '/workspaces/v1/credentials';

        $payload = [
            'credentialName' => 'api-' . $workspaceName,
            'associatedTenant' => [
                'resourceUri' => "/workspaces/v1/workspaces/{$workspaceId}",
            ],
        ];

        if (! $token) {
            return [
                'status_code' => 0,
                'error' => 'GREENLAKE_API_TOKEN ontbreekt in de environment.',
                'request' => $payload,
            ];
        }

        $performCall = function (string $bearer) use ($endpoint, $payload) {
            return Http::timeout(30)
                ->withToken($bearer)
                ->acceptJson()
                ->post($endpoint, $payload);
        };

        try {
            $response = $performCall($token);
        } catch (Throwable $exception) {
            return [
                'status_code' => 0,
                'error' => 'GreenLake API-aanroep voor credential creatie faalde.',
                'exception' => $exception->getMessage(),
                'request' => $payload,
            ];
        }

        if ($response->status() === 401 && $this->refreshManagerTokenFromEnv()) {
            $retryToken = $this->getManagerApiToken();
            if ($retryToken) {
                try {
                    $response = $performCall($retryToken);
                } catch (Throwable $exception) {
                    return [
                        'status_code' => 0,
                        'error' => 'Credential creatie faalde na token refresh.',
                        'exception' => $exception->getMessage(),
                        'request' => $payload,
                    ];
                }
            }
        }

        $json = null;
        try {
            $json = $response->json();
        } catch (Throwable) {
            $json = null;
        }

        // 409: credentials bestaan al. Probeer cached credentials voor deze workspace te hergebruiken.
        if ($response->status() === 409) {
            $cached = Cache::get(self::LAST_WORKSPACE_CREDENTIALS_KEY, []);
            $cachedWorkspaceId = $cached['workspaceId'] ?? null;
            if ($cachedWorkspaceId && $cachedWorkspaceId === $workspaceId) {
                return [
                    'status_code' => 200,
                    'response' => $json ?: $cached,
                    'message' => 'Credentials bestonden al, bestaande credentials hergebruikt.',
                    'request' => $payload,
                ];
            }

            return [
                'status_code' => 409,
                'error' => 'Credentials bestaan al, maar geen matching workspaceId in cache. Gebruik dezelfde bedrijfsnaam/workspace of maak credentials handmatig aan.',
                'body' => $json ? json_encode($json) : $response->body(),
                'request' => $payload,
            ];
        }

        return [
            'status_code' => $response->status(),
            'response' => $json,
            'body' => $json ? null : $response->body(),
            'request' => $payload,
        ];
    }

    private function exchangeClientCredentialsForToken(string $clientId, string $clientSecret): array
    {
        $tokenUrl = env('GREENLAKE_TOKEN_URL', 'https://sso.common.cloud.hpe.com/as/token.oauth2');

        try {
            $response = Http::timeout(30)
                ->asForm()
                ->post($tokenUrl, [
                    'grant_type' => 'client_credentials',
                    'client_id' => $clientId,
                    'client_secret' => $clientSecret,
                ]);
        } catch (Throwable $exception) {
            return [
                'status_code' => 0,
                'error' => 'Workspace token ophalen faalde.',
                'exception' => $exception->getMessage(),
            ];
        }

        $json = null;
        try {
            $json = $response->json();
        } catch (Throwable) {
            $json = null;
        }

        $result = [
            'status_code' => $response->status(),
            'response' => $json,
            'body' => $json ? null : $response->body(),
        ];

        if ($response->status() === 200 && $json) {
            $this->cacheWorkspaceToken($json, $clientId);
        }

        return $result;
    }

    private function createWorkspaceUser(string $accessToken, string $userEmail, bool $sendWelcomeEmail = true): array
    {
        $baseUrl = rtrim(env('GREENLAKE_API_BASE_URL', 'https://global.api.greenlake.hpe.com'), '/');
        $endpoint = $baseUrl . '/identity/v1/users';

        if (! $accessToken) {
            return [
                'status_code' => 0,
                'error' => 'Access token ontbreekt voor workspace gebruiker.',
                'request' => [
                    'email' => $userEmail,
                    'sendWelcomeEmail' => $sendWelcomeEmail,
                ],
            ];
        }

        $payload = [
            'email' => $userEmail,
            'sendWelcomeEmail' => $sendWelcomeEmail,
        ];

        try {
            $response = Http::timeout(30)
                ->withToken($accessToken)
                ->acceptJson()
                ->post($endpoint, $payload);
        } catch (Throwable $exception) {
            return [
                'status_code' => 0,
                'error' => 'GreenLake gebruiker aanmaken faalde.',
                'exception' => $exception->getMessage(),
                'request' => $payload,
            ];
        }

        $json = null;
        try {
            $json = $response->json();
        } catch (Throwable) {
            $json = null;
        }

        return [
            'status_code' => $response->status(),
            'response' => $json,
            'body' => $json ? null : $response->body(),
            'request' => $payload,
        ];
    }

    private function resolveTenantId(Request $request): ?string
    {
        $candidate = $request->header('TenantID')
            ?? $request->input('tenantId')
            ?? ($this->lastMatchedWorkspace()['workspaceId'] ?? null)
            ?? env('GREENLAKE_CENTRAL_TENANT_ID');

        return $candidate ?: null;
    }

    private function getManagerApiToken(): ?string
    {
        $cached = Cache::get(self::MANAGER_ACCESS_TOKEN_CACHE_KEY);
        if ($cached) {
            return $cached;
        }

        $envManagerToken = env('GREENLAKE_MANAGER_ACCESS_TOKEN');
        if ($envManagerToken) {
            return $envManagerToken;
        }

        // Als er expliciet een statische token in .env staat, gebruik die direct (handmatig vervangen werkt meteen).
        $envToken = env('GREENLAKE_API_TOKEN');
        if ($envToken) {
            return $envToken;
        }

        if ($this->refreshManagerTokenFromEnv()) {
            return Cache::get(self::MANAGER_ACCESS_TOKEN_CACHE_KEY);
        }

        return env('GREENLAKE_REFRESH_TOKEN'); // noodgreep als refresh/access flow ontbreekt
    }

    private function cacheWorkspaceToken(array $tokenResponse, ?string $clientId = null): void
    {
        $accessToken = $tokenResponse['access_token'] ?? null;
        $expiresIn = (int) ($tokenResponse['expires_in'] ?? 3600);

        if (! $accessToken) {
            return;
        }

        $ttl = $expiresIn > 120 ? $expiresIn - 60 : $expiresIn;

        Cache::put(self::WORKSPACE_ACCESS_TOKEN_CACHE_KEY, $accessToken, $ttl);
        $meta = [
            'cached_at' => now()->toISOString(),
            'expires_in' => $expiresIn,
            'client_id' => $clientId,
        ];
        Cache::put(self::WORKSPACE_TOKEN_META_CACHE_KEY, $meta, $ttl);
    }

    private function getCachedWorkspaceToken(): ?string
    {
        return Cache::get(self::WORKSPACE_ACCESS_TOKEN_CACHE_KEY);
    }

    private function getLastCreatedWorkspaceId(): ?string
    {
        return Cache::get(self::LAST_CREATED_WORKSPACE_ID_KEY);
    }

    private function shouldCreateFreshdesk(): bool
    {
        return $this->freshdeskForSubmission;
    }

    private function greenlakeEnabled(Request $request): bool
    {
        $default = filter_var(env('ENABLE_GREENLAKE', true), FILTER_VALIDATE_BOOLEAN, FILTER_NULL_ON_FAILURE);
        $default = $default === null ? true : $default;

        return $request->boolean('greenlake_enabled', $default);
    }

    private function createFreshdeskCustomer(array $formData): array
    {
        $apiToken = env('FRESHDESK_API_TOKEN');
        $baseUrl = rtrim(env('FRESHDESK_BASE_URL', 'https://qmonkeys.freshdesk.com'), '/');
        $endpoint = $baseUrl . '/api/v2/companies';

        if (! $apiToken) {
            return [
                'status_code' => 0,
                'error' => 'FRESHDESK_API_TOKEN ontbreekt.',
            ];
        }

        $company = $formData['Bedrijfsnaam'] ?? null;
        if (! $company) {
            return [
                'status_code' => 0,
                'error' => 'Bedrijfsnaam ontbreekt, Freshdesk name/domains niet gezet.',
            ];
        }

        $renewalRaw = $formData['contractvernieuwingsdatum'] ?? ($formData['Contractvernieuwingsdatum'] ?? null);
        $renewalDate = $this->formatDateToYmd($renewalRaw);

        $domains = $this->extractDomains(
            $formData['domein_ticketsysteem']
                ?? $formData['Domein_ticketsysteem']
                ?? $formData['Domein ticketsysteem']
                ?? $formData['domein ticketsysteem']
                ?? null
        );

        // Freshdesk verwacht doorgaans minstens één domein; val terug op bedrijfsnaam.
        if (empty($domains) && $company) {
            $domains = [$company];
        }

        $customFields = [];
        // Managed SLA uit formulier altijd meenemen; standaard sleutel zoals in Postman-voorbeeld.
        $managedSlaMappings = [
            $formData['Managed_SLA_Vorm'] ?? null,
            $formData['Managed_SLA_VORM'] ?? null,
            $formData['M_SLA_VORM'] ?? null,
            $formData['M_SLA_vorm'] ?? null,
            $formData['m_sla_vorm'] ?? null,
            $formData['managed_sla_vorm'] ?? null,
            $formData['SCM_SLA_VORM'] ?? null, // fallback op oude naam
            $formData['SCM SLA VORM'] ?? null,
            $formData['Secure_SLA_Vorm'] ?? null,
            $formData['Secure_SLA_VORM'] ?? null,
            $formData['secure_sla_vorm'] ?? null,
        ];
        $managedSla = collect($managedSlaMappings)->first(fn($v) => $v !== null && $v !== '');
        if ($managedSla !== null && $managedSla !== '') {
            // Normaliseer 8_5 -> 8*5 voor Freshdesk.
            $managedSla = str_replace('_', '*', $managedSla);
        }
        // Stuur als Freshdesk-key default 'managed_sla_vorm' (zoals Postman-voorbeeld).
        $managedSlaKey = env('FRESHDESK_FIELD_MANAGED_SLA_VORM') ?: 'managed_sla_vorm';
        if ($managedSla !== null && $managedSla !== '') {
            $customFields[$managedSlaKey] = $managedSla;
        }

        // Overige custom fields alleen meesturen indien env-keys zijn gezet (om invalid_field te voorkomen).
        $optionalCustomFieldMap = [
            'SLA' => env('FRESHDESK_FIELD_SLA'),
        ];

        foreach ($optionalCustomFieldMap as $formKey => $freshdeskKey) {
            if (! $freshdeskKey) {
                continue; // veld niet geconfigureerd, niet meesturen om invalid_field te voorkomen
            }
            $value = $formData[$formKey] ?? null;
            if ($value !== null && $value !== '') {
                $customFields[$freshdeskKey] = $value;
            }
        }

        // Managed klanten moeten altijd "Managed by QMonkeys" tonen, ook bij bulk uploads.
        if ($this->isManagedSubmission()) {
            $descriptionCompany = 'Managed by QMonkeys';
        } else {
            $descriptionCompany = $company ? sprintf('Managed by %s', $company) : 'Managed by QMonkeys';
        }

        $payload = [
            'name' => $company,
            'description' => $descriptionCompany,
        ];

        if (! empty($domains)) {
            $payload['domains'] = $domains;
        }

        if ($renewalDate) {
            $payload['renewal_date'] = $renewalDate;
        }

        if (! empty($customFields)) {
            $payload['custom_fields'] = $customFields;
        }

        // lookup_parameter optioneel uit voorbeeld; we zetten hem indien gewenst.
        $payload['lookup_parameter'] = 'primary_field_value';

        try {
            $response = Http::timeout(30)
                ->withBasicAuth($apiToken, 'X')
                ->acceptJson()
                ->asJson()
                ->post($endpoint, $payload);
        } catch (Throwable $exception) {
            return [
                'status_code' => 0,
                'error' => 'Freshdesk klant aanmaken faalde.',
                'exception' => $exception->getMessage(),
                'request' => $payload,
            ];
        }

        $json = null;
        try {
            $json = $response->json();
        } catch (Throwable) {
            $json = null;
        }

        // Bij 409: bedrijf bestaat al. Probeer id op te halen via autocomplete; lukt dat niet, meld als bestaand maar beschouw als success.
        if ($response->status() === 409 && $company) {
            $searchEndpoint = $baseUrl . '/api/v2/companies/autocomplete';
            try {
                $searchResponse = Http::timeout(15)
                    ->withBasicAuth($apiToken, 'X')
                    ->acceptJson()
                    ->get($searchEndpoint, ['name' => $company]);

                $searchJson = $searchResponse->json();
                if ($searchResponse->ok() && is_array($searchJson)) {
                    foreach ($searchJson as $item) {
                        if (($item['name'] ?? null) === $company && ! empty($item['id'])) {
                            return [
                                'status_code' => 200,
                                'response' => $item,
                                'message' => 'Freshdesk company bestond al, bestaande ID hergebruikt.',
                                'request' => $payload,
                            ];
                        }
                    }
                    if (! empty($searchJson[0]['id'])) {
                        return [
                            'status_code' => 200,
                            'response' => $searchJson[0],
                            'message' => 'Freshdesk company gevonden via autocomplete, bestaande ID hergebruikt.',
                            'request' => $payload,
                        ];
                    }
                }
            } catch (Throwable) {
                // negeer, val terug op generieke melding hieronder
            }

            return [
                'status_code' => 200,
                'response' => $json ?: ['name' => $company],
                'message' => 'Freshdesk bedrijf bestond al (409), doorgaan met bestaande company.',
                'request' => $payload,
            ];
        }

        return [
            'status_code' => $response->status(),
            'response' => $json,
            'body' => $json ? null : $response->body(),
            'request' => $payload,
        ];
    }

    private function fetchFreshdeskCompanies(): array
    {
        $apiToken = env('FRESHDESK_API_TOKEN');
        $baseUrl = rtrim(env('FRESHDESK_BASE_URL', 'https://qmonkeys.freshdesk.com'), '/');
        $endpoint = $baseUrl . '/api/v2/companies';

        if (! $apiToken) {
            return [
                'status_code' => 0,
                'error' => 'FRESHDESK_API_TOKEN ontbreekt.',
            ];
        }

        try {
            $response = Http::timeout(30)
                ->withBasicAuth($apiToken, 'X')
                ->acceptJson()
                ->get($endpoint);
        } catch (Throwable $exception) {
            return [
                'status_code' => 0,
                'error' => 'Bedrijven ophalen faalde.',
                'exception' => $exception->getMessage(),
            ];
        }

        $json = null;
        try {
            $json = $response->json();
        } catch (Throwable) {
            $json = null;
        }

        return [
            'status_code' => $response->status(),
            'response' => $json,
            'body' => $json ? null : $response->body(),
        ];
    }

    private function fetchFreshdeskSlaPolicies(): array
    {
        $apiToken = env('FRESHDESK_API_TOKEN');
        $baseUrl = rtrim(env('FRESHDESK_BASE_URL', 'https://qmonkeys.freshdesk.com'), '/');
        $endpoint = $baseUrl . '/api/v2/sla_policies';

        if (! $apiToken) {
            return [
                'status_code' => 0,
                'error' => 'FRESHDESK_API_TOKEN ontbreekt.',
            ];
        }

        try {
            $response = Http::timeout(30)
                ->withBasicAuth($apiToken, 'X')
                ->acceptJson()
                ->get($endpoint);
        } catch (Throwable $exception) {
            return [
                'status_code' => 0,
                'error' => 'SLA policies ophalen faalde.',
                'exception' => $exception->getMessage(),
            ];
        }

        $json = null;
        try {
            $json = $response->json();
        } catch (Throwable) {
            $json = null;
        }

        return [
            'status_code' => $response->status(),
            'response' => $json,
            'body' => $json ? null : $response->body(),
        ];
    }

    private function matchFreshdeskCompany(array $companies, ?string $targetName): ?array
    {
        if (! $targetName || empty($companies)) {
            return null;
        }

        $targetNormalized = mb_strtolower(trim($targetName));

        foreach ($companies as $company) {
            $name = $company['name'] ?? '';
            if ($name !== '' && mb_strtolower(trim($name)) === $targetNormalized) {
                return [
                    'matched' => true,
                    'target' => $targetName,
                    'company' => $company,
                ];
            }
        }

        return [
            'matched' => false,
            'target' => $targetName,
        ];
    }

    private function matchFreshdeskSla(array $policies, ?string $targetSla): ?array
    {
        if (! $targetSla || empty($policies)) {
            return null;
        }

        $normalize = function (string $value): string {
            $value = str_replace('_', ' ', $value);
            // Converteer varianten zoals 8/5, 8-5, 8x5, 8 5 -> 8*5
            $value = preg_replace('/(\d+)\s*[*xX\/\\-]\s*(\d+)/', '$1*$2', $value ?? '') ?? $value;
            $value = preg_replace('/(\d+)\s+(\d+)/', '$1*$2', $value ?? '') ?? $value;
            // Specifieke normalisaties
            $value = str_replace(['24 7', '24_7', '24x7', '24×7'], '24*7', $value);
            $value = str_replace(['8 5', '8_5', '8x5', '8×5'], '8*5', $value);
            // Verwijder optioneel het woord "sla" zodat "Incidenten 24*7" matcht met "Incidenten SLA 24*7"
            $value = preg_replace('/\bsla\b/i', '', $value ?? '') ?? $value;
            $value = preg_replace('/\s+/', ' ', $value ?? '') ?? '';
            return mb_strtolower(trim($value));
        };

        $targetNormalized = $normalize($targetSla);

        foreach ($policies as $policy) {
            $name = $policy['name'] ?? '';
            if ($name !== '' && $normalize($name) === $targetNormalized) {
                return [
                    'matched' => true,
                    'target' => $targetSla,
                    'policy' => $policy,
                ];
            }
        }

        return [
            'matched' => false,
            'target' => $targetSla,
        ];
    }

    private function fetchFreshdeskSlaPolicy(string|int $policyId): array
    {
        $apiToken = env('FRESHDESK_API_TOKEN');
        $baseUrl = rtrim(env('FRESHDESK_BASE_URL', 'https://qmonkeys.freshdesk.com'), '/');
        $endpoint = $baseUrl . '/api/v2/sla_policies/' . urlencode((string) $policyId);

        if (! $apiToken) {
            return [
                'status_code' => 0,
                'error' => 'FRESHDESK_API_TOKEN ontbreekt.',
            ];
        }

        try {
            $response = Http::timeout(30)
                ->withBasicAuth($apiToken, 'X')
                ->acceptJson()
                ->get($endpoint);
        } catch (Throwable $exception) {
            return [
                'status_code' => 0,
                'error' => 'SLA policy detail ophalen faalde.',
                'exception' => $exception->getMessage(),
            ];
        }

        $json = null;
        try {
            $json = $response->json();
        } catch (Throwable) {
            $json = null;
        }

        return [
            'status_code' => $response->status(),
            'response' => $json,
            'body' => $json ? null : $response->body(),
        ];
    }

    private function updateFreshdeskSlaPolicyCompanies(string|int $policyId, array $companyIds): array
    {
        $apiToken = env('FRESHDESK_API_TOKEN');
        $baseUrl = rtrim(env('FRESHDESK_BASE_URL', 'https://qmonkeys.freshdesk.com'), '/');
        $endpoint = $baseUrl . '/api/v2/sla_policies/' . urlencode((string) $policyId);

        if (! $apiToken) {
            return [
                'status_code' => 0,
                'error' => 'FRESHDESK_API_TOKEN ontbreekt.',
            ];
        }

        $payload = [
            'applicable_to' => [
                'company_ids' => array_values($companyIds),
            ],
        ];

        try {
            $response = Http::timeout(30)
                ->withBasicAuth($apiToken, 'X')
                ->acceptJson()
                ->asJson()
                ->put($endpoint, $payload);
        } catch (Throwable $exception) {
            return [
                'status_code' => 0,
                'error' => 'SLA policy updaten faalde.',
                'exception' => $exception->getMessage(),
                'request' => $payload,
            ];
        }

        $json = null;
        try {
            $json = $response->json();
        } catch (Throwable) {
            $json = null;
        }

        return [
            'status_code' => $response->status(),
            'response' => $json,
            'body' => $json ? null : $response->body(),
            'request' => $payload,
        ];
    }

    private function createFreshdeskContact(array $formData, int $companyId): array
    {
        $apiToken = env('FRESHDESK_API_TOKEN');
        $baseUrl = rtrim(env('FRESHDESK_BASE_URL', 'https://qmonkeys.freshdesk.com'), '/');
        $endpoint = $baseUrl . '/api/v2/contacts';

        if (! $apiToken) {
            return [
                'status_code' => 0,
                'error' => 'FRESHDESK_API_TOKEN ontbreekt.',
            ];
        }

        $name = $formData['naam_contactpersoon'] ?? null;
        $email = $formData['email_contactpersoon'] ?? null;
        $phone = $formData['telefoon_contactpersoon'] ?? null;
        if (! $name) {
            $name = $formData['Bedrijfsnaam'] ?? ($email ? preg_replace('/@.*/', '', $email) : null);
        }

        if (! $name || ! $email) {
            return [
                'status_code' => 0,
                'error' => 'Naam of e-mail contactpersoon ontbreekt.',
            ];
        }

        $payload = [
            'name' => $name,
            'email' => $email,
            'phone' => $phone,
            'company_id' => $companyId,
            'view_all_tickets' => true,
        ];

        try {
            $response = Http::timeout(30)
                ->withBasicAuth($apiToken, 'X')
                ->acceptJson()
                ->asJson()
                ->post($endpoint, $payload);
        } catch (Throwable $exception) {
            return [
                'status_code' => 0,
                'error' => 'Freshdesk contactpersoon aanmaken faalde.',
                'exception' => $exception->getMessage(),
                'request' => $payload,
            ];
        }

        $json = null;
        try {
            $json = $response->json();
        } catch (Throwable) {
            $json = null;
        }

        // 409: contact bestaat al (zelfde e-mail). Markeer als succes met note.
        if ($response->status() === 409) {
            return [
                'status_code' => 200,
                'response' => $json,
                'message' => 'Freshdesk contact bestond al (e-mail in gebruik), bestaande contact behouden.',
                'request' => $payload,
            ];
        }

        return [
            'status_code' => $response->status(),
            'response' => $json,
            'body' => $json ? null : $response->body(),
            'request' => $payload,
        ];
    }

    private function shouldCreateZabbix(array $formData): bool
    {
        // Voor managed altijd Zabbix aanmaken.
        if ($this->isManagedSubmission()) {
            return true;
        }

        $selected = $formData['onboarden_extra'] ?? [];
        if (is_string($selected)) {
            $selected = [$selected];
        }

        return in_array('Zabbix', $selected, true);
    }

    private function shouldProvisionCentral(array $formData): bool
    {
        // Niet-managed klanten: altijd Aruba Central uitrollen.
        if (! $this->isManagedSubmission() && ! $this->isSecureSubmission()) {
            return true;
        }

        $selected = $formData['onboarden_extra'] ?? [];
        if (is_string($selected)) {
            $selected = [$selected];
        }

        return in_array('ArubaCentral', $selected, true)
            || in_array('Central', $selected, true)
            || in_array('Greenlake', $selected, true);
    }

    private function shouldProvisionZabbix(array $formData): bool
    {
        // Managed klanten moeten altijd een Zabbix hostgroup krijgen.
        if ($this->isManagedSubmission()) {
            return true;
        }

        $selected = $formData['onboarden_extra'] ?? [];
        if (is_string($selected)) {
            $selected = [$selected];
        }

        return in_array('Zabbix', $selected, true);
    }

    private function shouldProvisionForti(array $formData): bool
    {
        if (! $this->isManagedSubmission()) {
            return false;
        }

        $selected = $formData['onboarden_extra'] ?? [];
        if (is_string($selected)) {
            $selected = [$selected];
        }

        return in_array('FortiManager', $selected, true) || empty($selected);
    }

    private function isManagedSubmission(): bool
    {
        return $this->submissionCacheKey === self::MANAGED_SUBMISSIONS_CACHE_KEY;
    }

    private function isSecureSubmission(): bool
    {
        return $this->submissionCacheKey === self::SECURE_SUBMISSIONS_CACHE_KEY;
    }

    private function createFortiAdom(array $formData): array
    {
        $endpoint = rtrim(env('FORTI_BASE_URL', 'https://172.31.99.15/jsonrpc'), '/');
        $sessionToken = env('FORTI_SESSION_TOKEN', '1234567891011121314151617');

        if (! $sessionToken) {
            return [
                'status_code' => 0,
                'error' => 'FORTI_SESSION_TOKEN ontbreekt.',
            ];
        }

        $adomName = $formData['Bedrijfsnaam'] ?? 'managed-adom';
        $adomName = preg_replace('/[^A-Za-z0-9_-]/', '_', $adomName);
        if ($adomName === '') {
            $adomName = 'managed-adom';
        }

        $payload = [
            'id' => 1,
            'method' => 'add',
            'params' => [
                [
                    'url' => '/dvmdb/adom',
                    'data' => [
                        'name' => $adomName,
                        'mr' => 2,
                        'os_ver' => '7.2',
                        'type' => 'normal',
                    ],
                ],
            ],
            'session' => $sessionToken,
        ];

        try {
            $response = Http::timeout(20)
                ->withoutVerifying()
                ->acceptJson()
                ->asJson()
                ->post($endpoint, $payload);
        } catch (Throwable $exception) {
            return [
                'status_code' => 0,
                'error' => 'FortiManager ADOM aanmaken faalde.',
                'exception' => $exception->getMessage(),
                'request' => $payload,
            ];
        }

        $json = null;
        try {
            $json = $response->json();
        } catch (Throwable) {
            $json = null;
        }

        return [
            'status_code' => $response->status(),
            'response' => $json,
            'body' => $json ? null : $response->body(),
            'request' => $payload,
        ];
    }

    private function summarizeApplications(array $entries): array
    {
        $summary = [];

        foreach ($entries as $name => $result) {
            $summary[$name] = $this->summarizeResult($result);
        }

        return $summary;
    }

    private function summarizeResult(?array $result): array
    {
        $code = (int) ($result['status_code'] ?? 0);
        $message = $result['message'] ?? null;
        $error = $result['error'] ?? $message ?? ($result['body'] ?? null);

        // Beschouw "overgeslagen" als neutraal i.p.v. fout, ook als status_code 0 is.
        $isSkipped = false;
        if ($code === 0 && $message && str_contains(strtolower($message), 'overgeslagen')) {
            $isSkipped = true;
        }

        // 412 behandelen we als "precondition ok". 409 blijft fout (unieke naam vereist).
        $conflictOk = in_array($code, [412], true);

        $success = $isSkipped || $conflictOk || ($code >= 200 && $code < 300);

        $note = null;
        if ($isSkipped) {
            $note = $message;
        } elseif ($success) {
            $note = $message ?: ($conflictOk ? 'Bestaat al, hergebruikt.' : null);
        }
        // Maak foutmeldingen concreter in de note als er geen success is.
        if (! $success && ! $isSkipped && $note === null && $error !== null) {
            // Toon de error als note zodat de UI iets concreets laat zien.
            $note = is_string($error) ? $error : json_encode($error);
        }
        if (! $success && ! $isSkipped && $note === null) {
            // Fallback note op basis van statuscode voor extra duidelijkheid.
            $note = match ($code) {
                409 => '409 Conflict: resource bestaat al of naam/licentie in gebruik.',
                400 => '400 Bad request: controleer verplichte velden/licentie/domein.',
                0   => 'Geen response ontvangen van de service.',
                default => 'Status ' . $code . ': zie response/logs voor details.',
            };
        }

        return [
            'success' => $success,
            'code' => $code,
            'error' => ($isSkipped || $success) ? null : $error,
            'skipped' => $isSkipped,
            'note' => $note,
        ];

    }

    private function filterSummaryForSubmission(array $summary): array
    {
        if ($this->isManagedSubmission()) {
            return $summary;
        }

        if ($this->isSecureSubmission()) {
            $allowed = ['freshdesk', 'freshdeskContact'];
            return array_intersect_key($summary, array_flip($allowed));
        }

        unset(
            $summary['freshdesk'],
            $summary['freshdeskContact'],
            $summary['zabbix'],
            $summary['fortiManager']
        );

        return $summary;
    }

    private function formatDateToYmd(?string $value): ?string
    {
        if (! $value) {
            return null;
        }

        $value = trim($value);
        // Verwachte input: dd-mm-yyyy of dd/mm/yyyy.
        $value = str_replace('/', '-', $value);
        $parts = explode('-', $value);
        if (count($parts) === 3) {
            [$d, $m, $y] = $parts;
            if (strlen($y) === 2) {
                $y = '20' . $y;
            }
            if (checkdate((int) $m, (int) $d, (int) $y)) {
                return sprintf('%04d-%02d-%02d', (int) $y, (int) $m, (int) $d);
            }
        }

        return null;
    }

    private function extractDomains(?string $value): array
    {
        if (! $value) {
            return [];
        }

        $parts = preg_split('/[\\s,]+/', $value, -1, PREG_SPLIT_NO_EMPTY);
        $domains = [];

        foreach ($parts as $part) {
            $part = strtolower(trim($part));
            $part = preg_replace('#^https?://#', '', $part);
            $part = rtrim($part, '/');

            if ($part !== '') {
                $domains[] = $part;
            }
        }

        return array_values(array_unique($domains));
    }

    private function refreshManagerTokenFromEnv(): bool
    {
        $clientId = env('GREENLAKE_CLIENT_ID');
        $clientSecret = env('GREENLAKE_CLIENT_SECRET');
        $refreshToken = Cache::get('greenlake_manager_refresh_token', env('GREENLAKE_REFRESH_TOKEN'));
        $preferredGrant = env('GREENLAKE_TOKEN_GRANT_TYPE');

        if (! $clientId || ! $clientSecret) {
            return false;
        }

        $response = null;

        if ($preferredGrant === 'refresh_token' || ($refreshToken && $preferredGrant !== 'client_credentials')) {
            $tokenUrl = env('GREENLAKE_TOKEN_URL', 'https://sso.common.cloud.hpe.com/as/token.oauth2');

            try {
                $response = Http::timeout(30)
                    ->asForm()
                    ->post($tokenUrl, [
                        'grant_type' => 'refresh_token',
                        'client_id' => $clientId,
                        'client_secret' => $clientSecret,
                        'refresh_token' => $refreshToken,
                    ]);
            } catch (Throwable) {
                $response = null;
            }
        }

        if (! $response) {
            $tokenUrl = env('GREENLAKE_CLIENT_CREDENTIALS_URL')
                ?: env('GREENLAKE_TOKEN_URL', 'https://sso.common.cloud.hpe.com/as/token.oauth2');

            try {
                $response = Http::timeout(30)
                    ->asForm()
                    ->post($tokenUrl, [
                        'grant_type' => 'client_credentials',
                        'client_id' => $clientId,
                        'client_secret' => $clientSecret,
                    ]);
            } catch (Throwable) {
                return false;
            }
        }

        $json = null;
        try {
            $json = $response->json();
        } catch (Throwable) {
            $json = null;
        }

        if ($response->status() !== 200 || ! ($json['access_token'] ?? null)) {
            return false;
        }

        $accessToken = $json['access_token'];
        $expiresIn = (int) ($json['expires_in'] ?? 3600);
        $ttl = $expiresIn > 120 ? $expiresIn - 60 : $expiresIn;

        Cache::put(self::MANAGER_ACCESS_TOKEN_CACHE_KEY, $accessToken, $ttl);
        if (! empty($json['refresh_token'])) {
            Cache::put('greenlake_manager_refresh_token', $json['refresh_token'], $ttl);
        }

        return true;
    }

    private function lastMatchedWorkspace(): array
    {
        $lastMatch = Cache::get(self::LAST_WORKSPACE_MATCH_KEY, []);
        return ($lastMatch['matchFound'] ?? false) ? ($lastMatch['workspace'] ?? []) : [];
    }

    private function extractWorkspaceIdFromCreate(array $createResult): ?string
    {
        $response = $createResult['response'] ?? [];
        return $response['workspaceId'] ?? $response['id'] ?? null;
    }

    private function createZabbixHostgroup(array $formData): array
    {
        $apiUrl = env('ZABBIX_API_URL', 'http://zabbix/zabbix/api_jsonrpc.php');
        $authToken = env('ZABBIX_API_TOKEN');
        $company = $formData['Bedrijfsnaam'] ?? null;

        if (! $authToken) {
            return [
                'status_code' => 0,
                'error' => 'ZABBIX_API_TOKEN ontbreekt.',
            ];
        }

        if (! $company) {
            return [
                'status_code' => 0,
                'error' => 'Bedrijfsnaam ontbreekt, hostgroup naam niet gezet.',
            ];
        }

        $payload = [
            'jsonrpc' => '2.0',
            'method' => 'hostgroup.create',
            'params' => [
                'name' => $company,
            ],
            'auth' => $authToken,
            'id' => 2,
        ];

        try {
            $response = Http::timeout(30)
                ->withHeaders(['Content-Type' => 'application/json'])
                ->post($apiUrl, $payload);
        } catch (Throwable $exception) {
            return [
                'status_code' => 0,
                'error' => sprintf('Zabbix endpoint niet bereikbaar (%s): %s', $apiUrl, $exception->getMessage()),
                'exception' => $exception->getMessage(),
                'request' => $payload,
            ];
        }

        $json = null;
        try {
            $json = $response->json();
        } catch (Throwable) {
            $json = null;
        }

        if ($response->status() !== 200) {
            return [
                'status_code' => $response->status(),
                'error' => sprintf('Zabbix API gaf status %d voor %s', $response->status(), $apiUrl),
                'body' => $json ? json_encode($json) : $response->body(),
                'request' => $payload,
            ];
        }

        return [
            'status_code' => $response->status(),
            'response' => $json,
            'body' => $json ? null : $response->body(),
            'request' => $payload,
        ];
    }

    private function collectLicenseKeys(array $formData): array
    {
        $keys = [];

        foreach ($formData as $field => $value) {
            if (! is_string($field)) {
                continue;
            }

            $normalized = strtolower(str_replace([' ', '_'], '', $field));
            if (! str_starts_with($normalized, 'licentie')) {
                continue;
            }

            if (is_scalar($value)) {
                $stringValue = trim((string) $value);
            } else {
                continue;
            }

            if ($stringValue === '') {
                continue;
            }

            $keys[] = $stringValue;
        }

        $unique = [];
        foreach ($keys as $key) {
            if (! in_array($key, $unique, true)) {
                $unique[] = $key;
            }
        }

        return $unique;
    }

    private function createGreenlakeSubscription(array $formData, string $accessToken): array
    {
        $baseUrl = rtrim(env('GREENLAKE_API_BASE_URL', 'https://global.api.greenlake.hpe.com'), '/');
        $endpoint = $baseUrl . '/subscriptions/v1/subscriptions';

        $licenseKeys = $this->collectLicenseKeys($formData);
        $company = $formData['Bedrijfsnaam'] ?? null;

        if (empty($licenseKeys) && ! $company) {
            return [
                'status_code' => 0,
                'error' => 'licentie/Bedrijfsnaam ontbreekt, subscription key niet gezet.',
            ];
        }

        if (empty($licenseKeys) && $company) {
            $licenseKeys[] = $company;
        }

        $payload = [
            'subscriptions' => array_map(static function (string $key) {
                return [
                    'key' => $key,
                    'tags' => [
                        'customer' => new \stdClass(),
                    ],
                ];
            }, $licenseKeys),
        ];

        try {
            $response = Http::timeout(30)
                ->withToken($accessToken)
                ->acceptJson()
                ->post($endpoint, $payload);
        } catch (Throwable $exception) {
            return [
                'status_code' => 0,
                'error' => 'GreenLake subscription aanmaken faalde.',
                'exception' => $exception->getMessage(),
                'request' => $payload,
            ];
        }

        $json = null;
        try {
            $json = $response->json();
        } catch (Throwable) {
            $json = null;
        }

        return [
            'status_code' => $response->status(),
            'response' => $json,
            'body' => $json ? null : $response->body(),
            'request' => $payload,
        ];
    }

    private function provisionGreenlakeCentral(string $accessToken): array
    {
        $baseUrl = rtrim(env('GREENLAKE_API_BASE_URL', 'https://global.api.greenlake.hpe.com'), '/');
        $endpoint = $baseUrl . '/service-catalog/v1/service-manager-provisions';

        $serviceManagerId = env('GREENLAKE_CENTRAL_SERVICE_MANAGER_ID', '683da368-66cb-4ee7-90a9-ec1964768092');
        $region = env('GREENLAKE_CENTRAL_REGION', 'eu-central');

        if (! $accessToken) {
            return [
                'status_code' => 0,
                'error' => 'Access token ontbreekt voor het uitrollen van Aruba Central.',
                'request' => [
                    'serviceManagerId' => $serviceManagerId,
                    'region' => $region,
                ],
            ];
        }

        if (! $serviceManagerId) {
            return [
                'status_code' => 0,
                'error' => 'GREENLAKE_CENTRAL_SERVICE_MANAGER_ID ontbreekt in de environment.',
                'request' => [
                    'region' => $region,
                ],
            ];
        }

        $payload = [
            'serviceManagerId' => $serviceManagerId,
            'region' => $region,
        ];

        try {
            $response = Http::timeout(60)
                ->withToken($accessToken)
                ->acceptJson()
                ->post($endpoint, $payload);
        } catch (Throwable $exception) {
            return [
                'status_code' => 0,
                'error' => 'GreenLake API-aanroep voor Aruba Central uitrol faalde.',
                'exception' => $exception->getMessage(),
                'request' => $payload,
            ];
        }

        $json = null;
        try {
            $json = $response->json();
        } catch (Throwable) {
            $json = null;
        }

        return [
            'status_code' => $response->status(),
            'response' => $json,
            'body' => $json ? null : $response->body(),
            'request' => $payload,
        ];
    }
}
