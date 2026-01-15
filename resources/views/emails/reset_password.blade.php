<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <title>Reset your password</title>
</head>
<body>
    <p>Hello,</p>
    <p>You requested a password reset. Click the link below to set a new password:</p>

    <p>
        <a href="{{ route('password.reset', $token) }}?email={{ urlencode($email) }}">
            Reset your password
        </a>
    </p>

    <p>If you didn't request this, you can ignore this email.</p>
</body>
</html>
