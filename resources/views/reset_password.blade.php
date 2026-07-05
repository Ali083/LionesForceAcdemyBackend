<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>OTP for Your Account</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            margin: 0;
            padding: 0;
        }
        .container {
            background-color: white;
            max-width: 600px;
            margin: 50px auto;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }
        .header {
            text-align: center;
            font-size: 24px;
            color: #333;
        }
        .otp {
            text-align: center;
            font-size: 32px;
            color: #ff5722;
            margin: 20px 0;
        }
        .message {
            font-size: 16px;
            color: #555;
            line-height: 1.5;
        }
        .footer {
            text-align: center;
            font-size: 12px;
            color: #888;
            margin-top: 20px;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            OTP for Your Account
        </div>
        <div class="message">
           
            <p>We received a request to send you an OTP for verifying your account. Use the following OTP to proceed:</p>
            <div class="otp">
                {{ $mailData }}
            </div>
            <p>If you did not request this OTP, please ignore this email.</p>
        </div>
        <div class="footer">
            &copy; Your Company Name. All rights reserved.
        </div>
    </div>
</body>
</html>
