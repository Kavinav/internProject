<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Duplicates for NIC {{ $clickedNic }}</title>
    <style>
        body {
            font-family: system-ui, -apple-system, Segoe UI, Roboto, Arial, sans-serif;
            margin: 0;
            padding: 20px;
            background: #f3f4f6;
        }
        .container {
            max-width: 1400px;
            margin: 0 auto;
            background: white;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.1);
        }
        h2 { margin: 0 0 10px; color:#111827; }
        p { font-size: 14px; color:#4b5563; }
        table { border-collapse: collapse; width: 100%; margin-top: 20px; }
        th, td { border:1px solid #e5e7eb; padding:8px 10px; font-size:13px; text-align:left; }
        thead th { background:#111827; color:#f9fafb; font-weight:600; }
        tbody tr:nth-child(even) { background:#f9fafb; }
        tbody tr:hover { background:#e5e7eb; }
        .badge-project {
            display:inline-block;
            padding:4px 8px;
            background:#e0f2fe;
            color:#0369a1;
            border-radius:999px;
            font-size:11px;
            font-weight:600;
        }
        .back-btn {
            display:inline-block;
            background:#3b82f6;
            color:white;
            padding:10px 20px;
            border-radius:8px;
            text-decoration:none;
            margin-top:30px;
            font-weight:600;
        }
        .back-btn:hover { background:#2563eb; }
        .alert {
            padding:10px 14px;
            border-radius:8px;
            margin-top:15px;
            background:#fef3c7;
            color:#92400e;
            border-left:4px solid #f59e0b;
            font-size:13px;
        }
    </style>
</head>
<body>
<div class="container">
    <h2>NIC Duplicates for: {{ $clickedNic }}</h2>
    <p>Canonical NIC: <strong>{{ $canonicalNic }}</strong></p>

    @if($rows->isEmpty())
        <div class="alert">
            No other records found with a matching NIC (old/new format) for this value.
        </div>
    @else
        <p>Found <strong>{{ $rows->count() }}</strong> record(s) across all uploaded files.</p>

        <table>
            <thead>
            <tr>
                <th>Upload ID</th>
                <th>Project</th>
                <th>Ser. No</th>
                <th>ID Number (NIC)</th>
                <th>Name</th>
                <th>Address</th>
                <th>District</th>
                <th>DND</th>
                <th>GND</th>
                <th>Uploaded At</th>
            </tr>
            </thead>
            <tbody>
            @foreach($rows as $row)
                <tr>
                    <td>{{ $row->csv_upload_id }}</td>
                    <td>
                        <span class="badge-project">
                            {{ optional($row->upload->project)->name ?? $row->upload->csv_name ?? 'N/A' }}
                        </span>
                    </td>
                    <td>{{ $row->ser_no ?? '-' }}</td>
                    <td>{{ $row->id_number ?? '-' }}</td>
                    <td>{{ $row->name ?? '-' }}</td>
                    <td>{{ $row->address ?? '-' }}</td>
                    <td>{{ $row->district ?? '-' }}</td>
                    <td>{{ $row->dnd ?? '-' }}</td>
                    <td>{{ $row->gnd ?? '-' }}</td>
                    <td>{{ optional($row->upload->created_at)->format('Y-m-d H:i') }}</td>
                </tr>
            @endforeach
            </tbody>
        </table>
    @endif

    <a href="{{ route('product.show', ['product' => $rows->first()->csv_upload_id ?? $product->id ?? 0]) }}"
       class="back-btn">
        ← Back to Excel View
    </a>
</div>
</body>
</html>
