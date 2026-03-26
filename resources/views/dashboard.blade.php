<x-app-layout>
    <x-slot name="header">
        <h2 class="fw-semibold fs-4 text-center">
            🌈 {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        /* ✅ Force background on whole page + override Jetstream/Breeze wrapper */
        html, body {
            height: 100%;
        }

        body {
            font-family: 'Poppins', sans-serif !important;
            background: url("{{ asset('images/dash.jpg') }}") no-repeat center center fixed !important;
            background-size: cover !important;
        }

        /* ✅ This is the main wrapper in Jetstream/Breeze: it usually has bg-gray-100 */
        .min-h-screen {
            background: transparent !important;  /* remove gray */
        }

        /* Optional: if still gray, this also helps */
        main {
            background: transparent !important;
        }

        .dashboard-card {
            background: rgba(255, 255, 255, 0.95);
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.3);
            padding: 45px;
            width: 540px;
            text-align: center;
            animation: fadeIn 1s ease-out;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .dashboard-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 14px 40px rgba(0,0,0,0.4);
        }

        .dashboard-title {
            color: #2d3436;
            font-size: 30px;
            font-weight: 700;
            margin-bottom: 15px;
        }

        .dashboard-message {
            color: #0984e3;
            font-size: 18px;
            font-weight: 500;
            margin-bottom: 30px;
        }

        .dashboard-btn {
            display: inline-block;
            background: linear-gradient(45deg, #00b894, #55efc4);
            color: white;
            font-weight: 600;
            text-decoration: none;
            padding: 14px 30px;
            border-radius: 30px;
            transition: 0.3s ease-in-out;
            margin-bottom: 15px;
        }

        .dashboard-btn:hover {
            background: linear-gradient(45deg, #55efc4, #00cec9);
            transform: scale(1.05);
            color: white;
        }

        .projectName-btn {
            display: inline-block;
            background: linear-gradient(45deg, #6c5ce7, #a29bfe);
            color: white;
            font-weight: 600;
            text-decoration: none;
            padding: 14px 30px;
            border-radius: 30px;
            transition: 0.3s ease-in-out;
        }

        .projectName-btn:hover {
            background: linear-gradient(45deg, #a29bfe, #6c5ce7);
            transform: scale(1.05);
            color: white;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(30px); }
            to { opacity: 1; transform: translateY(0); }
        }
    </style>

    <div class="container d-flex justify-content-center align-items-center" style="min-height: 70vh;">
        <div class="dashboard-card">
            <h1 class="dashboard-title">🎉 Welcome to Your Dashboard!</h1>
            <p class="dashboard-message">{{ __("You're logged in!") }}</p>

            <a href="{{ route('product.index') }}" class="dashboard-btn">
                🚀 Go to Project Page
            </a>

            <br>

            <a href="{{ route('projects.index') }}" class="projectName-btn">
                📝 Project Register
            </a>
        </div>
    </div>
</x-app-layout>
