<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Your OTP Code</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            text-align: left;
            padding: 20px;
        }
        .container {
            /* max-width: 400px; */
            background: #fff;
            padding: 20px;
            margin: auto;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
        }
        .otp {
            font-size: 24px;
            font-weight: bold;
            color: #007bff;
            background: #eaf4ff;
            padding: 10px;
            display: inline-block;
            border-radius: 5px;
            letter-spacing: 3px;
        }
        .footer {
            margin-top: 20px;
            font-size: 12px;
            color: #555;
        }
    </style>
</head>
<body>

    <div class="container">
        <h2>Hello!</h2>
        <p>Your One-Time Password (OTP) is:</p>
        <div class="otp">{{$otp}}</div>
        <p>Please use this OTP within the next 5 minutes.</p>
        <p class="footer">If you didn’t request this OTP, please ignore this email.</p>
    </div>

</body>
</html>
