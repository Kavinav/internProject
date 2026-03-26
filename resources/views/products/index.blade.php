<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Excel Uploads</title>

    <style>
        :root{
            --bg1:#7F7FD5;
            --bg2:#86A8E7;
            --bg3:#91EAE4;
            --card:#ffffff;
            --text:#1f2937;
            --muted:#6b7280;
            --primary:#5b7cfa;
            --primary-2:#4f46e5;
            --success:#22c55e;
            --success-2:#16a34a;
            --danger:#ef4444;
            --danger-2:#dc2626;
            --warning:#f59e0b;
            --info:#06b6d4;
            --download:#8b5cf6;
            --download-2:#7c3aed;
            --row:#f8fafc;
            --ring: rgba(79,70,229,.35);
        }

        body {
            font-family: system-ui, -apple-system, Segoe UI, Roboto, Arial, sans-serif;
            margin: 0;
            padding: 24px 12px;
            min-height: 100vh;

            background-image: url('/images/excel.jpg');
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            background-attachment: fixed;

            display: flex;
            justify-content: center;
            align-items: flex-start;
            color: var(--text);
        }

        .container {
            width: 100%;
            max-width: 1100px;
            background: linear-gradient(180deg, rgba(255,255,255,0.9), rgba(255,255,255,0.95));
            backdrop-filter: blur(6px);
            border-radius: 16px;
            padding: 28px;
            box-shadow: 0 12px 40px rgba(0,0,0,0.18);
            animation: pop .5s ease-out;
        }

        @keyframes pop {
            from { transform: translateY(10px); opacity: 0; }
            to   { transform: translateY(0);    opacity: 1; }
        }

        h1 {
            margin: 0 0 18px 0;
            text-align: center;
            font-weight: 800;
            font-size: clamp(26px, 3vw, 34px);
            letter-spacing: .3px;
            background: linear-gradient(90deg, #111827, #1f2937, #4f46e5);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
        }

        .subtitle {
            text-align: center;
            margin: -6px 0 18px 0;
            color: var(--muted);
            font-size: 14px;
        }

        .upload-btn,
        .edit-btn,
        .delete-btn,
        .download-btn {
            display: inline-block;
            padding: 10px 14px;
            border-radius: 999px;
            text-decoration: none;
            font-weight: 600;
            border: none;
            transition: transform .15s ease, box-shadow .15s ease, background .2s ease, opacity .2s ease;
            cursor: pointer;
            outline: none;
        }

        .upload-btn {
            background: linear-gradient(135deg, var(--primary), var(--primary-2));
            color: #fff;
            box-shadow: 0 6px 14px rgba(79,70,229,.25);
        }
        .upload-btn:hover { transform: translateY(-1px); }
        .upload-btn:focus-visible { box-shadow: 0 0 0 4px var(--ring); }

        .edit-btn {
            background: linear-gradient(135deg, var(--success), var(--success-2));
            color: #fff;
            box-shadow: 0 6px 14px rgba(34,197,94,.25);
        }
        .edit-btn:hover { transform: translateY(-1px); }

        .delete-btn {
            background: linear-gradient(135deg, var(--danger), var(--danger-2));
            color: #fff;
            box-shadow: 0 6px 14px rgba(239,68,68,.25);
        }
        .delete-btn:hover { transform: translateY(-1px); }

        .download-btn {
            background: linear-gradient(135deg, var(--download), var(--download-2));
            color: #fff;
            box-shadow: 0 6px 14px rgba(139,92,246,.25);
            font-size: 12px;
            padding: 8px 12px;
        }
        .download-btn:hover { 
            transform: translateY(-1px) scale(1.05);
            box-shadow: 0 8px 20px rgba(139,92,246,.35);
        }

        .toolbar {
            display: flex;
            justify-content: center;
            margin: 12px 0 22px;
        }

        .table-wrap {
            overflow-x: auto;
            border-radius: 12px;
            box-shadow: 0 1px 0 rgba(0,0,0,0.04) inset;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            border-radius: 12px;
            overflow: hidden;
            background: #fff;
        }

        thead th {
            background: linear-gradient(90deg, #6366f1, #22c1c3);
            color: #fff;
            padding: 14px 16px;
            text-align: center;
            font-weight: 700;
            letter-spacing: .2px;
            border: none;
            position: sticky;
            top: 0;
            z-index: 1;
        }

        tbody td {
            padding: 14px 16px;
            border-bottom: 1px solid #eef2f7;
            text-align: center;
            color: #111827;
        }

        tbody tr:nth-child(even) { background: #fafcff; }
        tbody tr:nth-child(odd)  { background: #ffffff; }
        tbody tr:hover { background: #f0f7ff; }

        .badge {
            display: inline-block;
            padding: 6px 10px;
            font-size: 12px;
            font-weight: 700;
            border-radius: 999px;
            color: #0b2740;
            background: linear-gradient(90deg, #d9f99d, #a7f3d0);
            box-shadow: 0 1px 0 rgba(0,0,0,0.06) inset;
        }

        .empty {
            color: var(--muted);
            font-style: italic;
            padding: 24px 16px !important;
            background: linear-gradient(90deg, #fff, #fbfbff);
        }

        @media (max-width: 760px) {
            .container { padding: 18px; }
            thead th { font-size: 13px; padding: 12px; }
            tbody td { font-size: 13px; padding: 10px; }
            .upload-btn { width: 100%; text-align: center; }
            .download-btn { padding: 6px 10px; font-size: 11px; }
        }
    </style>
</head>
<body>

<div class="container">
    <h1>📁 Uploaded Excel Files</h1>
    <div class="subtitle">Manage your projects, counts and files at a glance</div>

    @if(session()->has('success'))
        <div class="alert-success" style="
            background: linear-gradient(90deg, #bbf7d0, #86efac);
            color:#065f46; padding:12px 16px; border-radius:12px;
            margin: 14px 0 20px; text-align:center; font-weight:700;">
            {{ session('success') }}
        </div>
    @endif

    <div class="toolbar">
        <a href="{{ route('product.create') }}" class="upload-btn">➕ Upload New Excel</a>
    </div>

    <div class="table-wrap">
        <table>
            <thead>
            <tr>
                <th>ID</th>
                <th>Project Name</th>
                <th>No. of rows</th>
                <th>Created Time</th>
                <th>Edit</th>
                <th>Delete</th>
                <th>Download</th>
            </tr>
            </thead>

            <tbody>
            @forelse($products as $product)
                <tr>
                    <td>{{ $product->id }}</td>

                    <td style="font-weight:700; color:#0f172a;">
                        {{ $product->project->name ?? $product->csv_name }}
                    </td>

                    <td>
                        <span class="badge" title="Row count in the uploaded Excel file">
                            {{ $product->row_count }}
                        </span>
                    </td>

                    <td style="color:#374151;">
                        {{ optional($product->created_at)->format('Y-m-d H:i') }}
                    </td>

                    <td>
                        <a href="{{ route('product.edit', ['product' => $product->id]) }}" class="edit-btn">Edit</a>
                    </td>

                    <td>
                        <form method="post" action="{{ route('product.destroy', ['product' => $product->id]) }}" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="delete-btn"
                                    onclick="return confirm('Are you sure you want to delete this record?')">
                                Delete
                            </button>
                        </form>
                    </td>

                    <td>
                        <a href="{{ route('product.download', ['product' => $product->id]) }}" 
                           class="download-btn" 
                           title="Download Excel file">
                            Download
                        </a>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="empty">No details found</td>
                </tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>

</body>
</html>