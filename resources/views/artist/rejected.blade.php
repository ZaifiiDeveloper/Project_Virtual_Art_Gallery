<!DOCTYPE html>
<html lang="en">
<head>
    <title>Account Rejected</title>
    <link rel="stylesheet" href="{{ asset('template/css/bootstrap.min.css') }}">
    <style>
        body {
            height: 100vh;
            background: #fef2f2;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .card {
            padding: 40px;
            border-radius: 16px;
            background: white;
            box-shadow: 0 0 20px rgba(0,0,0,0.1);
            text-align: center;
        }

        .card h3 {
            color: #b91c1c;
            font-weight: bold;
        }

        .btn-back {
            background-color: #b91c1c;
            color: white;
            border: none;
            padding: 10px 25px;
            border-radius: 25px;
            margin-top: 20px;
        }

        .btn-back:hover {
            background-color: #991b1b;
        }
    </style>
</head>
<body>
    <div class="card">
        <h3>❌ Account Rejected</h3>
        <p>We're sorry. Your artist registration was not approved by the admin.</p>
        <p>Please contact support if you believe this is a mistake.</p>
        <a href="{{ route('login') }}" class="btn btn-back">Back to Login</a>
    </div>
</body>
</html>
