<!DOCTYPE html>
<html>
<head>
    <title>Reset Password</title>
</head>
<body style="font-family: Arial, sans-serif; padding: 20px;">

    <h2>Password Reset Request</h2>
    <p>You requested to reset your password. Click the button below:</p>

    <a href="{{ $resetLink }}"
       style="background:#4F46E5; color:white; padding:12px 24px;
              text-decoration:none; border-radius:6px; display:inline-block;">
        Reset Password
    </a>

    <p style="margin-top:20px; color:#666;">
        This link expires in <strong>60 minutes</strong>.<br>
        If you didn't request this, ignore this email.
    </p>

</body>
</html>