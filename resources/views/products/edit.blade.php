<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Excel</title>
    <style>
        :root {
            --primary1: #00b09b;
            --primary2: #96c93d;
            --accent: #ff8c00;
            --error-bg: #ffe5e5;
            --error-text: #a10000;
            --success1: #28a745;
            --success2: #00c851;
        }

        body {
            font-family: 'Poppins', Arial, sans-serif;

            /* ✅ BACKGROUND IMAGE */
            background-image: url('/images/excel.jpg');
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            background-attachment: fixed;

            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            margin: 0;
            padding: 20px;
        }

        .container {
            background-color: rgba(255,255,255,0.95);
            padding: 40px 30px;
            width: 400px;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
            animation: fadeIn 0.8s ease;
        }

        h1 {
            text-align: center;
            margin-bottom: 25px;
            font-weight: 700;
            background: linear-gradient(90deg, var(--primary1), var(--primary2));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .alert-error {
            background: var(--error-bg);
            color: var(--error-text);
            padding: 12px 15px;
            border-radius: 8px;
            margin-bottom: 20px;
            font-size: 14px;
            border-left: 4px solid var(--error-text);
        }

        form div {
            margin-bottom: 18px;
        }

        label {
            display: block;
            font-weight: 600;
            color: #333;
            margin-bottom: 6px;
        }

        select, input[type="file"] {
            width: 100%;
            padding: 12px;
            border: 2px solid #e0e0e0;
            border-radius: 8px;
            box-sizing: border-box;
            transition: border-color 0.3s, box-shadow 0.3s;
            outline: none;
            font-size: 15px;
            background: #fff;
        }

        select:focus, input[type="file"]:focus {
            border-color: var(--primary2);
            box-shadow: 0 0 8px rgba(0,176,155,0.3);
        }

        button[type="submit"] {
            width: 100%;
            padding: 12px;
            background: linear-gradient(90deg, var(--success1), var(--success2));
            border: none;
            color: white;
            border-radius: 8px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: background 0.4s, transform 0.2s, box-shadow 0.3s;
        }

        button[type="submit"]:hover {
            background: linear-gradient(90deg, var(--primary2), var(--accent));
            transform: translateY(-2px);
            box-shadow: 0 6px 15px rgba(0,0,0,0.15);
        }

        a.back-btn {
            display: block;
            text-align: center;
            margin-top: 18px;
            text-decoration: none;
            font-weight: 600;
            color: var(--primary2);
            transition: color 0.3s;
        }

        a.back-btn:hover {
            color: var(--accent);
        }
    </style>
</head>
<body>
<div class="container">
    <h1>📝 Edit Excel</h1>

    @if ($errors->any())
        <div class="alert-error">
            <ul style="margin:0; padding-left: 20px;">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="post" action="{{ route('product.update', ['product' => $product->id]) }}" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div>
            <label>Project Name</label>

            <!-- ✅ PROJECT DROPDOWN -->
            <select name="project_id" required>
                <option value="">-- Select Project Name --</option>
                @foreach($projects as $p)
                    <option value="{{ $p->id }}" {{ old('project_id', $product->project_id) == $p->id ? 'selected' : '' }}>
                        {{ $p->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div>
            <label>Replace Excel File (optional)</label>
            <input type="file" name="xlsx_file" accept=".xlsx,.xls">
        </div>

        <div>
            <button type="submit">Update Excel</button>
        </div>
    </form>

    <a href="{{ route('product.index') }}" class="back-btn">← Back to list</a>
</div>
</body>
</html>
