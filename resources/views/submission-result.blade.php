<!doctype html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <title>Onboarding ontvangen</title>
    <style>
        * {
            box-sizing: border-box;
        }
        body {
            font-family: "Segoe UI", Tahoma, sans-serif;
            background: #f5f7fb;
            color: #1d2433;
            margin: 0;
            padding: 24px;
        }
        .container {
            max-width: 900px;
            margin: 0 auto;
            background: #fff;
            border-radius: 12px;
            padding: 24px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
        }
        h1 {
            margin-top: 0;
            margin-bottom: 8px;
            font-size: 26px;
        }
        .lead {
            margin-top: 0;
            margin-bottom: 20px;
            color: #4a5568;
        }
        .grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
            gap: 12px;
        }
        .card {
            border: 1px solid #e2e8f0;
            border-radius: 10px;
            padding: 14px;
            background: linear-gradient(180deg, #ffffff 0%, #fafbff 100%);
        }
        .card.success {
            border-color: #c6f6d5;
            background: linear-gradient(180deg, #f6fffa 0%, #ffffff 100%);
        }
        .card.error {
            border-color: #fed7d7;
            background: linear-gradient(180deg, #fff7f7 0%, #ffffff 100%);
        }
        .card.skipped {
            border-color: #e2e8f0;
            background: linear-gradient(180deg, #f8fafc 0%, #ffffff 100%);
        }
        .card-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
            margin-bottom: 6px;
        }
        .label {
            font-weight: 600;
            color: #1a202c;
        }
        .status {
            padding: 4px 10px;
            border-radius: 999px;
            font-size: 12px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.4px;
        }
        .status.ok {
            background: #c6f6d5;
            color: #22543d;
        }
        .status.fail {
            background: #fed7d7;
            color: #822727;
        }
        .status.skip {
            background: #e2e8f0;
            color: #4a5568;
        }
        .meta {
            font-size: 13px;
            color: #4a5568;
            display: flex;
            flex-direction: column;
            gap: 2px;
        }
        .error-text {
            color: #c53030;
            word-break: break-word;
        }
        .note {
            color: #4a5568;
            word-break: break-word;
        }
        .actions {
            margin-top: 18px;
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            align-items: center;
        }
        .btn {
            background: #2563eb;
            color: #fff;
            padding: 10px 14px;
            border-radius: 8px;
            text-decoration: none;
            font-weight: 600;
        }
        .btn.secondary {
            background: #e2e8f0;
            color: #1a202c;
        }
        .hint, .timing {
            color: #4a5568;
            font-size: 13px;
            margin: 6px 0 0;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Onboarding ontvangen</h1>
        <p class="lead">Bedankt voor je inzending. Hieronder zie je de status per onderdeel.</p>

        <div class="grid">
            @foreach($summary as $key => $item)
            @php
                $label = $labels[$key] ?? ucfirst(str_replace('_', ' ', $key));
                $isSkipped = $item['skipped'] ?? false;
                $statusLabel = $isSkipped ? 'Overgeslagen' : ($item['success'] ? 'Geslaagd' : 'Mislukt');
                $statusClass = $isSkipped ? 'skip' : ($item['success'] ? 'ok' : 'fail');
                $cardClass = $isSkipped ? 'skipped' : ($item['success'] ? 'success' : 'error');
            @endphp
            <div class="card {{ $cardClass }}">
                <div class="card-header">
                    <span class="label">{{ $label }}</span>
                    <span class="status {{ $statusClass }}">
                        {{ $statusLabel }}
                    </span>
                </div>
                <div class="meta">
                    <span>Code: {{ $item['code'] ?: 'n.v.t.' }}</span>
                    @if(!empty($item['note']))
                        <span class="note">{{ $item['note'] }}</span>
                    @elseif(!empty($item['error']))
                        <span class="error-text">{{ $item['error'] }}</span>
                    @endif
                </div>
            </div>
            @endforeach
        </div>

        <div class="actions">
            <a class="btn" href="{{ $formPath }}">Terug naar formulier</a>
            <a class="btn secondary" href="https://100.124.122.5/home.html">Naar overzicht</a>
        </div>

        <p class="hint">Technische details nodig? Verstuur dezelfde request met header Accept: application/json of voeg ?debug=1 toe om JSON terug te krijgen.</p>
        @if(!empty($timing['totalSeconds']))
            <p class="timing">Totaaltijd: {{ $timing['totalSeconds'] }} s ({{ $timing['totalMilliseconds'] ?? 0 }} ms)</p>
        @endif
    </div>
</body>
</html>
