<!doctype html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <title>Bulk resultaat</title>
    <style>
        * { box-sizing: border-box; }
        body {
            font-family: "Segoe UI", Tahoma, sans-serif;
            background: #f6f7fb;
            color: #1f2937;
            margin: 0;
            padding: 24px;
        }
        .container {
            max-width: 1100px;
            margin: 0 auto;
        }
        h1 { margin: 0 0 8px; font-size: 26px; }
        p.lead { margin: 0 0 20px; color: #4b5563; }
        .summary {
            background: #fff;
            border: 1px solid #e5e7eb;
            border-radius: 12px;
            padding: 16px;
            margin-bottom: 16px;
            box-shadow: 0 6px 18px rgba(0,0,0,0.05);
        }
        .grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
            gap: 12px;
        }
        .card {
            background: #fff;
            border: 1px solid #e5e7eb;
            border-radius: 10px;
            padding: 12px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.04);
        }
        .card-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 8px;
            margin-bottom: 6px;
        }
        .badge {
            padding: 4px 10px;
            border-radius: 999px;
            font-size: 12px;
            font-weight: 600;
        }
        .badge.ok { background: #d1fae5; color: #065f46; }
        .badge.fail { background: #fee2e2; color: #991b1b; }
        .badge.skip { background: #e5e7eb; color: #374151; }
        .badge.warn { background: #fef3c7; color: #92400e; }
        .meta { font-size: 13px; color: #4b5563; margin: 2px 0; }
        .error { color: #b91c1c; font-size: 13px; word-break: break-word; }
        details { margin-top: 6px; }
        summary { cursor: pointer; font-weight: 600; }
        pre {
            background: #f3f4f6;
            border-radius: 8px;
            padding: 10px;
            font-size: 13px;
            overflow: auto;
        }
        .actions {
            margin: 20px 0;
            display: flex;
            gap: 10px;
        }
        .btn {
            background: #2563eb;
            color: #fff;
            padding: 10px 14px;
            border-radius: 8px;
            text-decoration: none;
            font-weight: 600;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Bulk resultaat</h1>
        <p class="lead">Verwerkte rijen: {{ $processed }}.</p>
        <div class="actions">
            <a class="btn" href="https://100.124.122.5/home.html">Naar overzicht</a>
        </div>

        <div class="grid">
            @foreach($results as $row)
                @php
                    $result = $row['result'] ?? [];
                    $statusVal = $row['status'] ?? 0;
                    $isError = ($statusVal >= 300) || ($statusVal === 'error');
                    $isWarning = ! $isError && ($statusVal === 206 || $statusVal === 'warning');
                    $badgeClass = $row['status'] === 'overslagen'
                        ? 'skip'
                        : ($isError ? 'fail' : ($isWarning ? 'warn' : 'ok'));
                    $badgeText = $row['status'] === 'overslagen'
                        ? 'Overgeslagen'
                        : ($isError ? 'Mislukt' : ($isWarning ? 'Waarschuwing' : 'OK'));
                @endphp
                <div class="card">
                    <div class="card-header">
                        <div>
                            <div class="meta">Rij {{ $row['row'] ?? '?' }} @if(!empty($row['type'])) ({{ $row['type'] }}) @endif</div>
                            <div class="meta">Status: {{ $row['status'] ?? 'n.v.t.' }}</div>
                        </div>
                        <span class="badge {{ $badgeClass }}">{{ $badgeText }}</span>
                    </div>

                    @if(!empty($row['error']))
                        <div class="error">{{ $row['error'] }}</div>
                    @endif

                    @if(is_array($result) && !isset($result['status']) && !empty($result))
                        <details>
                            <summary>Resultaten per onderdeel</summary>
                            @foreach($result as $key => $value)
                                <div class="meta">
                                    <strong>{{ ucfirst($key) }}:</strong>
                                    @php
                                        $isArray = is_array($value);
                                        $isSkipped = $isArray ? ($value['skipped'] ?? false) : false;
                                        $ok = $isSkipped || ($isArray ? ($value['success'] ?? false) : false);
                                        $code = $isArray ? ($value['code'] ?? null) : null;
                                        $note = $isArray ? ($value['note'] ?? null) : null;
                                        $err = $isArray ? ($value['error'] ?? null) : null;
                                        $label = $isSkipped ? 'Overgeslagen' : ($ok ? 'OK' : 'Mislukt');
                                    @endphp
                                    <span class="{{ $ok ? '' : 'error' }}">
                                        {{ $label }} @if($code) ({{ $code }}) @endif
                                        @if($note) - {{ $note }} @elseif($err) - {{ $err }} @endif
                                    </span>
                                </div>
                            @endforeach
                        </details>
                    @endif

                  
                </div>
            @endforeach
        </div>
    </div>
</body>
</html>
