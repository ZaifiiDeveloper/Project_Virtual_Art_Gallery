<!DOCTYPE html>
<html lang="en">
<head>
    <title>Waiting for Approval</title>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="{{ asset('template/css/bootstrap.min.css') }}">
    <style>
        body {
            height: 100vh;
            margin: 0;
            background: linear-gradient(135deg, #e0e7ff, #f3f4f6);
            display: flex;
            justify-content: center;
            align-items: center;
            font-family: 'Segoe UI', sans-serif;
        }

        .glass-card {
            width: 100%;
            max-width: 500px;
            padding: 40px 30px;
            background: rgba(255, 255, 255, 0.2);
            border: 1px solid rgba(255, 255, 255, 0.25);
            border-radius: 20px;
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.15);
            backdrop-filter: blur(15px);
            -webkit-backdrop-filter: blur(15px);
            text-align: center;
            color: #1f2937;
        }

        .glass-card h3 {
            font-weight: 700;
            font-size: 1.8rem;
            margin-bottom: 15px;
        }

        .glass-card p {
            font-size: 1rem;
            color: #374151;
        }

        .icon {
            font-size: 3.5rem;
            color: #6366f1;
            margin-bottom: 15px;
        }

        .btn-glass {
            margin-top: 25px;
            padding: 10px 28px;
            font-weight: 500;
            border-radius: 30px;
            background-color: #6366f1;
            border: none;
            color: white;
            transition: all 0.3s ease;
        }

        .btn-glass:hover {
            background-color: #4f46e5;
        }
    </style>
</head>
<body>
    <div class="glass-card">
        <div class="icon">⏳</div>
        <h3>Your Account is Under Review</h3>
        <p>Thanks for joining us! Your artist profile is being reviewed.<br>We'll notify you as soon as it's approved.</p>
        <a href="{{ route('login') }}" class="btn btn-glass">Back to Login</a>
    </div>
</body>
</html>
