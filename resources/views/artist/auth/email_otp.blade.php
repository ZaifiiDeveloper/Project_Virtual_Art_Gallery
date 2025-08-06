<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Your OTP Code</title>
</head>
<body>
    <p>Hi {{ $artist->name }},</p>
    <p>Your OTP code is:</p>
    <h2>{{ $otp }}</h2>
    <p>This code will expire in 5 minutes.</p>
</body>
</html>
