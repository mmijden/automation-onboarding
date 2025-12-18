<?php

use App\Http\Controllers\OnboardingController;
use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken as VerifyCsrfTokenMiddleware;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect('/html/home.html', 303);
});

Route::get('/html/bulk.html', fn () => response()->file(base_path('html/bulk.html'), [
    'Content-Type' => 'text/html; charset=UTF-8',
    'Cache-Control' => 'no-store, no-cache, must-revalidate',
]));

Route::get('/csv/{filename}', function (string $filename) {
    $allowed = [
        'nietmanaged.csv',
        'managed.csv',
        'secureconnected.csv',
    ];

    if (! in_array($filename, $allowed, true)) {
        abort(404);
    }

    // CSV-bestanden staan in de html/csv map.
    $path = base_path('html/csv/' . $filename);

    if (! file_exists($path)) {
        abort(404);
    }

    return response()->file($path, [
        'Content-Type' => 'text/csv; charset=UTF-8',
        'Cache-Control' => 'no-store, no-cache, must-revalidate',
    ]);
});

Route::post('/bulk', function (Request $request) {
    if (! $request->hasFile('bulk_klant')) {
        return response('Geen bestand ontvangen.', 400);
    }

    $file = $request->file('bulk_klant');

    if (! $file->isValid()) {
        return response('Upload is mislukt.', 400);
    }

    $csvRowNumber = 0;

    $fileObject = $file->openFile('r');
    if (! $fileObject) {
        return response('Bestand kon niet worden geopend.', 500);
    }

    $delimiter = ',';
    $header = null;
    $results = [];

    $firstLine = $fileObject->fgets();
    if ($firstLine === false) {
        return response()->json(['error' => 'Leeg bestand.'], 400);
    }

    if (str_contains($firstLine, ';') && ! str_contains($firstLine, ',')) {
        $delimiter = ';';
    }

    if ($delimiter === ',' && str_contains($firstLine, "\t") && ! str_contains($firstLine, ';')) {
        $delimiter = "\t";
    }

    // Strip eventuele BOM en trim.
    $firstLine = ltrim($firstLine, "\xEF\xBB\xBF");
    $header = array_map(
        static fn ($v) => ltrim(trim($v), "\xEF\xBB\xBF"),
        str_getcsv(rtrim($firstLine, "\r\n"), $delimiter)
    );
    $dataStartRow = 4; // eerste rij met echte data (inclusief Excel-nummering)
    $rowsToSkipBeforeData = max(0, $dataStartRow - 2); // header staat op rij 1, dus sla rij 2 en 3 over

    $normalize = static function (string $value): string {
        $value = strtolower(trim($value));
        $value = str_replace([' ', '-'], '_', $value);
        return $value;
    };

    $normalizedHeader = array_map($normalize, $header);

    $canonicalHeaders = [
        'nietmanaged' => [
            'Bedrijfsnaam', 'Land', 'Straat_huisnummer', 'Plaatsnaam', 'Provincie', 'Postcode', 'licentiecode', 'Greenlake_gebruiker', 'ArubaCentral',
        ],
        'managed' => [
            'Bedrijfsnaam', 'Land', 'Straat_huisnummer', 'Plaatsnaam', 'Provincie', 'Postcode',
            'Greenlake', 'FortiManager', 'licentie', 'domein_ticketsysteem',
            'contractvernieuwingsdatum', 'naam_contactpersoon', 'email_contactpersoon',
            'Greenlake_gebruiker', 'telefoon_contactpersoon', 'SLA', 'Managed_SLA_Vorm',
        ],
        'secure' => [
            'Bedrijfsnaam', 'Land', 'Straat_huisnummer', 'Plaatsnaam', 'Provincie', 'Postcode', 'domein_ticketsysteem',
            'contractvernieuwingsdatum', 'naam_contactpersoon', 'email_contactpersoon', 'telefoon_contactpersoon', 'SLA', 'Secure_SLA_Vorm',
        ],
    ];

    $expectedHeaders = [];
    foreach ($canonicalHeaders as $key => $headers) {
        $expectedHeaders[$key] = array_map($normalize, $headers);
    }

    $templateType = null;
    $legacyMissingCentral = false;
    $hasArubaCentral = in_array('arubacentral', $normalizedHeader, true);
    if (in_array('managed_sla_vorm', $normalizedHeader, true)) {
        $templateType = 'managed';
    } elseif (in_array('secure_sla_vorm', $normalizedHeader, true)) {
        $templateType = 'secure';
    } elseif (in_array('licentiecode', $normalizedHeader, true) && ! in_array('managed_sla_vorm', $normalizedHeader, true)) {
        $templateType = 'nietmanaged';
    } else {
        $colCount = count($normalizedHeader);
        foreach ($expectedHeaders as $type => $cols) {
            if ($colCount === count($cols)) {
                $templateType = $type;
                break;
            }
            if ($colCount === count($cols) - 1 && ! in_array('arubacentral', $normalizedHeader, true)) {
                $templateType = $type;
                $legacyMissingCentral = true;
                break;
            }
        }
    }

    $isGenericHeader = count(array_filter($normalizedHeader, static function ($col) {
        return (bool) preg_match('/^column\\d+$/', $col);
    })) === count($normalizedHeader);

    while (($data = $fileObject->fgetcsv($delimiter)) !== false) {
        if ($rowsToSkipBeforeData > 0) {
            $rowsToSkipBeforeData--;
            continue;
        }

        $csvRowNumber++;

        if ($templateType === null) {
            $results[] = [
                'row' => $csvRowNumber,
                'status' => 'overslagen',
                'error' => 'Onbekend template: headers niet herkend.',
                'rowData' => $data,
            ];
            continue;
        }

        $data = array_map(
            static fn ($v) => ltrim(trim($v), "\xEF\xBB\xBF"),
            $data
        );

        if (count(array_filter($data, fn ($v) => $v !== '')) === 0) {
            $results[] = [
                'row' => $csvRowNumber,
                'status' => 'overslagen',
                'error' => 'Lege rij.',
                'rowData' => $data,
            ];
            continue;
        }

        $currentHeader = $header;
        $currentNormalizedHeader = $normalizedHeader;

        if ($legacyMissingCentral && count($data) === count($header)) {
            // Voeg ontbrekende ArubaCentral kolom toe met default ja, zonder de originele header te muteren.
            $currentHeader[] = 'ArubaCentral';
            $currentNormalizedHeader[] = 'arubacentral';
            $data[] = 'ja';
        }

        if (count($data) !== count($currentHeader)) {
            $results[] = [
                'row' => $csvRowNumber,
                'status' => 'overslagen',
                'error' => 'Kolomtelling mismatch met header.',
                'rowData' => $data,
            ];
            continue;
        }

        $type = $templateType;
        $canonical = $canonicalHeaders[$type] ?? [];
        $expectedNormalized = $expectedHeaders[$type] ?? [];
        $normalizedToCanonical = $expectedNormalized && $canonical
            ? array_combine($expectedNormalized, $canonical)
            : [];

        if ($isGenericHeader && count($canonical) === count($data)) {
            $payload = array_combine($canonical, $data);
        } else {
            $mappedHeader = [];
            foreach ($currentHeader as $col) {
                $norm = $normalize($col);
                $mappedHeader[] = $normalizedToCanonical[$norm] ?? $col;
            }
            $payload = array_combine($mappedHeader, $data);
        }

        // Zet centrale/default flags.
        $isTruthy = function ($value): bool {
            $yes = ['1', 'true', 'yes', 'ja', 'waar', 'y'];
            return in_array(strtolower((string) $value), $yes, true);
        };

        if ($type === 'managed') {
            // Managed: altijd Zabbix. Greenlake/ArubaCentral optioneel via kolom, FortiManager optioneel.
            $fortiYes = isset($payload['FortiManager']) ? $isTruthy($payload['FortiManager']) : false;
            $greenlakeYes = isset($payload['Greenlake']) ? $isTruthy($payload['Greenlake']) : false;

            $extras = ['Zabbix'];
            if ($greenlakeYes) {
                // Beide aliassen meegeven voor provisioning.
                $extras[] = 'ArubaCentral';
                $extras[] = 'Greenlake';
            }
            if ($fortiYes) {
                $extras[] = 'FortiManager';
            }
            $payload['onboarden_extra'] = $extras;
        } elseif ($type === 'secure') {
            // Secure connected: geen GreenLake/ArubaCentral provisioning via bulk.
            $payload['onboarden_extra'] = [];
        } elseif ($type === 'nietmanaged') {
            $centralYes = isset($payload['ArubaCentral']) ? $isTruthy($payload['ArubaCentral']) : false; // optioneel ja/nee
            $extras = ['Zabbix'];
            if ($centralYes) {
                $extras[] = 'ArubaCentral';
            }
            $payload['onboarden_extra'] = $extras;
        }

        // Maak een interne request zodat de controller JSON teruggeeft.
        // Per rij cache legen zodat workspace tokens/metadata niet tussen tenants gedeeld worden.
        Cache::forget('greenlake_workspace_access_token');
        Cache::forget('greenlake_workspace_token_meta');

        /** @var OnboardingController $controller */
        $controller = app(OnboardingController::class);

        $internalRequest = Request::create(
            '/bulk/internal',
            'POST',
            $payload + ['debug' => 1],
            [], // cookies
            [], // files
            ['HTTP_ACCEPT' => 'application/json']
        );

        try {
            if ($type === 'managed') {
                $response = $controller->submitManaged($internalRequest);
            } elseif ($type === 'secure') {
                $response = $controller->submitSecureConnected($internalRequest);
            } else {
                $response = $controller->submitNietManaged($internalRequest);
            }

            $json = $response->getData(true);

            $summary = $json['summary'] ?? [];
            $allOk = true;
            foreach ($summary as $entry) {
                if (! ($entry['success'] ?? false)) {
                    $allOk = false;
                    break;
                }
            }
            $rowStatus = $allOk ? $response->getStatusCode() : 206; // 206 = partial/warning

            $results[] = [
                'row' => $csvRowNumber,
                'status' => $rowStatus,
                'type' => $type,
                'submittedData' => $payload,
                'result' => $summary ?: $json,
            ];
        } catch (Throwable $exception) {
            $results[] = [
                'row' => $csvRowNumber,
                'status' => 'error',
                'error' => $exception->getMessage(),
                'type' => $type,
                'submittedData' => $payload ?? $data,
            ];
        }
    }

    return response()->view('bulk-result', [
        'processed' => count($results),
        'results' => $results,
    ]);
})->withoutMiddleware([VerifyCsrfTokenMiddleware::class]);

Route::post('/monitorzabbix', function (Request $request) {
    Log::channel('monitoring-zabbix')->info('Uptime Kuma Webhook Received:', $request->all());

    return response()->json(['status' => 'success']);
})->withoutMiddleware([VerifyCsrfTokenMiddleware::class]);

Route::controller(OnboardingController::class)->group(function () {
    Route::get('/html/nietmanaged.html', 'showNietManaged');
    Route::get('/html/managed.html', 'showManaged');
    Route::get('/html/secureconnected.html', 'showSecureConnected');
    Route::get('/html/home.html', fn () => response()->file(base_path('html/home.html'), [
        'Content-Type' => 'text/html; charset=UTF-8',
        'Cache-Control' => 'no-store, no-cache, must-revalidate',
    ]));

    Route::post('/submit_niet_managed', 'submitNietManaged')->withoutMiddleware([VerifyCsrfTokenMiddleware::class]);
    Route::get('/submit_niet_managed', 'listSubmissions');
    Route::post('/submit_managed', 'submitManaged')->withoutMiddleware([VerifyCsrfTokenMiddleware::class]);
    Route::post('/submit_secure_connected', 'submitSecureConnected')->withoutMiddleware([VerifyCsrfTokenMiddleware::class]);
    Route::post('/sla-updaten', 'SLAupdaten')->withoutMiddleware([VerifyCsrfTokenMiddleware::class]);

    Route::post('/tenant-api-client-create', 'tenantApiClientCreate')->withoutMiddleware([VerifyCsrfTokenMiddleware::class]);

    Route::get('/greenlake_workspaces', 'listGreenlakeWorkspaces');
    Route::get('/latest_workspace_match', 'latestWorkspaceMatch');
});
