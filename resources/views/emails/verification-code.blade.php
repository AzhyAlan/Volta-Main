<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <style>
        body {
            font-family: Arial, sans-serif;
            line-height: 1.6;
            color: #333;
            max-width: 600px;
            margin: 0 auto;
            padding: 20px;
            background-color: #f4f4f4;
        }
        .container {
            background-color: #ffffff;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        .header {
            text-align: center;
            margin-bottom: 30px;
        }
        .header h1 {
            color: #00c3de;
            margin: 0;
        }
        .code-box {
            background: linear-gradient(135deg, #000510 0%, #001123 40%, #001a33 100%);
            color: #00c3de;
            padding: 20px;
            text-align: center;
            border-radius: 8px;
            margin: 30px 0;
            font-size: 32px;
            font-weight: bold;
            letter-spacing: 5px;
        }
        .footer {
            margin-top: 30px;
            padding-top: 20px;
            border-top: 1px solid #eee;
            text-align: center;
            color: #666;
            font-size: 12px;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>Volta Game Center</h1>
        </div>
        
        <p>Hello {{ $name }},</p>
        
        <p>Thank you for signing up! Please use the following verification code to complete your registration:</p>
        
        <div class="code-box">
            {{ $code }}
        </div>
        
        <p>This code will expire in 10 minutes. If you didn't request this code, please ignore this email.</p>
        
        <p>Best regards,<br>The Volta Game Center Team</p>
        
        <div class="footer">
            <p>This is an automated message. Please do not reply to this email.</p>
        </div>
    </div>
</body>
</html>



