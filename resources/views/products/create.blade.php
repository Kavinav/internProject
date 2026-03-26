<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Upload Excel + List</title>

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
            position: relative; 
        }

        .back-btn {
            position: absolute;
            top: 20px;
            left: 20px;
            background: linear-gradient(135deg, #6b7280, #9ca3af);
            color: white;
            padding: 10px 16px;
            border-radius: 12px;
            text-decoration: none;
            font-weight: 600;
            font-size: 14px;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            box-shadow: 0 4px 12px rgba(107,114,128,0.3);
            transition: all 0.2s ease;
        }

        .back-btn:hover {
            background: linear-gradient(135deg, #4b5563, #6b7280);
            transform: translateY(-1px);
            box-shadow: 0 6px 16px rgba(107,114,128,0.4);
            color: white;
        }

        h1 {
            margin: 0 0 8px 0;
            text-align: center;
            font-weight: 800;
            font-size: 30px;
            background: linear-gradient(90deg, #111827, #1f2937, #4f46e5);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
            padding-left: 80px;
        }

        .subtitle {
            text-align: center;
            margin: 0 0 18px 0;
            color: var(--muted);
            font-size: 14px;
            padding-left: 20px;
        }

        .alert-success{
            background: linear-gradient(90deg, #bbf7d0, #86efac);
            color:#065f46;
            padding:12px 16px;
            border-radius:12px;
            margin: 14px 0 20px;
            text-align:center;
            font-weight:700;
        }

        .alert-error{
            background:#ffe5e5;
            color:#a10000;
            padding:12px 16px;
            border-radius:12px;
            margin: 14px 0 20px;
            font-weight:700;
        }

        .upload-card{
            background: #fff;
            border-radius: 14px;
            padding: 18px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.08);
            margin-bottom: 18px;
        }

        .form-row{
            display:flex;
            gap: 12px;
            flex-wrap: wrap;
            align-items: center;
        }

        select, input[type="file"]{
            flex: 1;
            min-width: 220px;
            padding: 12px;
            border: 2px solid #e0e0e0;
            border-radius: 10px;
            outline: none;
            font-size: 14px;
            background: #fff;
        }

        .upload-btn{
            padding: 12px 16px;
            border-radius: 999px;
            border: none;
            cursor: pointer;
            font-weight: 700;
            color:#fff;
            background: linear-gradient(135deg, var(--primary), var(--primary-2));
            box-shadow: 0 6px 14px rgba(79,70,229,.25);
        }

        .table-wrap {
            overflow-x: auto;
            border-radius: 12px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background: #fff;
            border-radius: 12px;
            overflow: hidden;
        }

        thead th {
            background: linear-gradient(90deg, #6366f1, #22c1c3);
            color: #fff;
            padding: 14px 16px;
            text-align: center;
            font-weight: 700;
            border: none;
        }

        tbody td {
            padding: 14px 16px;
            border-bottom: 1px solid #eef2f7;
            text-align: center;
            color: #111827;
        }

        tbody tr:nth-child(even) { background: #fafcff; }
        tbody tr:hover { background: #f0f7ff; }

        .badge {
            display: inline-block;
            padding: 6px 10px;
            font-size: 12px;
            font-weight: 700;
            border-radius: 999px;
            color: #0b2740;
            background: linear-gradient(90deg, #d9f99d, #a7f3d0);
        }

        .edit-btn, .delete-btn{
            display:inline-block;
            padding: 10px 14px;
            border-radius: 999px;
            text-decoration: none;
            font-weight: 700;
            border: none;
            cursor:pointer;
            color:#fff;
        }

        .edit-btn{
            background: linear-gradient(135deg, var(--success), var(--success-2));
        }
        .delete-btn{
            background: linear-gradient(135deg, var(--danger), var(--danger-2));
        }

        .empty {
            color: var(--muted);
            font-style: italic;
            padding: 24px 16px !important;
        }

        @media (max-width: 768px) {
            .back-btn {
                position: static;
                margin-bottom: 16px;
                display: inline-block;
            }
            h1, .subtitle {
                padding-left: 0;
            }
        }
    </style>
</head>
<body>

<div class="container">
    <a href="{{ route('product.index') }}" class="back-btn" title="Back to Products">
        ← Back to Products
    </a>

    <h1>📁 Upload Excel + Manage List</h1>
    <div class="subtitle">Upload a new Excel file and see all uploads below</div>

    @if(session()->has('success'))
        <div class="alert-success">{{ session('success') }}</div>
    @endif

    @if ($errors->any())
        <div class="alert-error">
            <ul style="margin:0; padding-left: 20px;">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="upload-card">
        <form method="post" action="{{ route('product.store') }}" enctype="multipart/form-data">
            @csrf

            <div class="form-row">
                <select name="project_id" required>
                    <option value="">-- Select Project Name --</option>
                    @foreach($projects as $p)
                        <option value="{{ $p->id }}" {{ old('project_id') == $p->id ? 'selected' : '' }}>
                            {{ $p->name }}
                        </option>
                    @endforeach
                </select>

                <input type="file" name="xlsx_file" accept=".xlsx,.xls" required>
                <button type="submit" class="upload-btn">➕ Upload Excel</button>
            </div>
        </form>
    </div>

    <div class="table-wrap">
        <table>
            <thead>
            <tr>
                <th>ID</th>
                <th>Project Name</th>
                <th>No. of rows</th>
                <th>Created Time</th>
                <th>Show</th>
                <th>Edit</th>
                <th>Delete</th>
            </tr>
            </thead>

            <tbody>
            @forelse($products as $product)
                <tr>
                    <td>{{ $product->id }}</td>
                    <td style="font-weight:700; color:#0f172a;">
                        {{ $product->project->name ?? $product->csv_name }}
                    </td>
                    <td><span class="badge">{{ $product->row_count }}</span></td>
                    <td style="color:#374151;">{{ optional($product->created_at)->format('Y-m-d H:i') }}</td>
                    <td>
                        <a href="{{ route('product.show', ['product' => $product->id]) }}" class="edit-btn" style="background: linear-gradient(135deg,#06b6d4,#0ea5e9);">
                            Show
                        </a>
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