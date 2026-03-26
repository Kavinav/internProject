<!doctype html>
<html>
<head>
    <title>Edit Project</title>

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

        .nav-bar {
            max-width: 650px;
            margin: 0 auto 20px;
            display: flex;
            justify-content: space-between;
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
            max-width: 650px;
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

        label {
            font-size: 18px;
            font-weight: 600;
            display: block;
            margin-top: 12px;
        }

        input {
            padding: 14px;
            width: 100%;
            border-radius: 10px;
            border: 1px solid #ccc;
            font-size: 18px;
        }

        button {
            padding: 14px 24px;
            border-radius: 10px;
            border: none;
            font-size: 18px;
            font-weight: 600;
            cursor: pointer;
        }

        .update-btn {
            background: #6c5ce7;
            color: white;
            margin-top: 18px;
        }

        .delete-btn {
            background: #dc2626;
            color: white;
        }

        .btn-group {
            display: flex;
            gap: 15px;
            margin-top: 25px;
            justify-content: center;
        }

        a.back-link {
            display: inline-block;
            margin-top: 25px;
            color: #2563eb;
            font-size: 17px;
            text-decoration: none;
            text-align: center;
            width: 100%;
        }

        .error {
            color: #dc2626;
            margin-bottom: 12px;
            font-size: 17px;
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
    <a href="{{ route('projects.index') }}" class="nav-link">Project List</a>
</div>

<div class="box">
    <h2>Edit Project</h2>

    @if($errors->any())
        <div class="error">
            @foreach($errors->all() as $e)
                <div>{{ $e }}</div>
            @endforeach
        </div>
    @endif

    <!-- UPDATE -->
    <form method="POST" action="{{ route('projects.update', $project->id) }}">
        @csrf
        @method('PUT')

        <label>Project Name</label>
        <input type="text" name="name" value="{{ old('name', $project->name) }}">

        <div class="btn-group">
            <button type="submit" class="update-btn">Update</button>
        </div>
    </form>

    <!-- DELETE -->
    <form method="POST"
          action="{{ route('projects.destroy', $project->id) }}"
          onsubmit="return confirm('Are you sure you want to delete this project?')"
          style="margin-top:15px; text-align:center;">
        @csrf
        @method('DELETE')

        <button type="submit" class="delete-btn">
            Delete Project
        </button>
    </form>

    <a href="{{ route('projects.index') }}" class="back-link">← Back to Project List</a>
</div>

</body>
</html>
