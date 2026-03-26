<!doctype html>
<html>
<head>
    <title>Project CRUD</title>

    <style>
        body {
            font-family: 'Poppins', Arial, sans-serif;
            padding: 30px;
            font-size: 18px;

            background: url('/images/bg.jpg');
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            background-attachment: fixed;
        }

        /* 🔹 Top navigation */
        .nav-bar {
            max-width: 900px;
            margin: 0 auto 20px;
            display: flex;
            justify-content: flex-start;
        }

        .nav-link {
            padding: 10px 18px;
            background: #0d6efd;
            color: white;
            border-radius: 10px;
            text-decoration: none;
            font-size: 16px;
            font-weight: 600;
        }

        .box {
            background: rgba(255, 255, 255, 0.95);
            padding: 35px;
            border-radius: 18px;
            max-width: 900px;
            margin: auto;
            box-shadow: 0 12px 30px rgba(0,0,0,0.2);
            animation: fadeIn 0.8s ease;
        }

        h2 {
            text-align: center;
            font-size: 32px;
            margin-bottom: 20px;
            color: #2d3436;
        }

        h3 {
            text-align: center;
            font-size: 26px;
            margin-top: 35px;
            color: #2d3436;
        }

        input {
            padding: 14px;
            width: 70%;
            border-radius: 10px;
            border: 1px solid #ccc;
            font-size: 18px;
        }

        button {
            padding: 14px 22px;
            border-radius: 10px;
            border: none;
            background: #6c5ce7;
            color: white;
            font-size: 18px;
            cursor: pointer;
            font-weight: 600;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 30px;
        }

        th {
            background: #6c5ce7;
            color: white;
            padding: 14px;
        }

        td {
            padding: 14px;
            border: 1px solid #ddd;
            background: rgba(255,255,255,0.9);
        }

        .actions {
            display: flex;
            gap: 12px;
            align-items: center;
        }

        a.action-btn {
            padding: 10px 18px;
            background: #2563eb;
            color: white;
            border-radius: 10px;
            text-decoration: none;
            font-size: 16px;
            font-weight: 600;
        }

        .delete-btn {
            background: #dc2626;
            padding: 10px 18px;
            color: white;
            border-radius: 10px;
            border: none;
            font-size: 16px;
            cursor: pointer;
            font-weight: 600;
        }

        .success {
            color: #16a34a;
            text-align: center;
            font-weight: 600;
            margin-bottom: 18px;
        }

        .error {
            color: #dc2626;
            margin-bottom: 12px;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
    </style>
</head>

<body>

<!-- 🔹 Dashboard Navigation -->
<div class="nav-bar">
    <a href="{{ route('dashboard') }}" class="nav-link">← Dashboard</a>
</div>

<div class="box">
    <h2>Add Project</h2>

    @if(session('success'))
        <p class="success">{{ session('success') }}</p>
    @endif

    @if($errors->any())
        <div class="error">
            @foreach($errors->all() as $e)
                <div>{{ $e }}</div>
            @endforeach
        </div>
    @endif

    <form method="POST" action="{{ route('projects.store') }}">
        @csrf
        <input type="text" name="name" placeholder="Enter Project Name" value="{{ old('name') }}">
        <button type="submit">Add</button>
    </form>

    <h3>Project List</h3>

    <table>
        <tr>
            <th>#</th>
            <th>Project Name</th>
            <th>Actions</th>
        </tr>

        @forelse($projects as $index => $p)
        <tr>
            <td>{{ $index + 1 }}</td>
            <td>{{ $p->name }}</td>
            <td>
                <div class="actions">
                    <a href="{{ route('projects.edit', $p->id) }}" class="action-btn">Edit</a>

                    <form method="POST" action="{{ route('projects.destroy', $p->id) }}">
                        @csrf
                        @method('DELETE')
                        <button class="delete-btn"
                                onclick="return confirm('Delete this project?')"
                                type="submit">
                            Delete
                        </button>
                    </form>
                </div>
            </td>
        </tr>
        @empty
        <tr>
            <td colspan="3" style="text-align:center;">No projects found.</td>
        </tr>
        @endforelse
    </table>
</div>

</body>
</html>
