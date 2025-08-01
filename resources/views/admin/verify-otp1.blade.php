<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>OTP Verification</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .otp-container {
            max-width: 400px;
            margin: 50px auto;
            padding: 20px;
            border: 1px solid #ddd;
            border-radius: 10px;
            background-color: #f8f9fa;
        }
        .otp-input {
            text-align: center;
            font-size: 20px;
            height: 50px;
            width: 50px;
            margin: 5px;
            border-radius: 5px;
            border: 1px solid #ced4da;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="otp-container text-center">
            <h4>Enter OTP</h4>
            <p>We have sent a 6-digit OTP to your mobile number</p>
            <form action="{{route('otpMatch')}}" method="POST">
                @csrf
                <div class="d-flex justify-content-center">
                    <input type="text" class="otp-input form-control" maxlength="1" name="otp[]" oninput="moveToNext(this, 0)">
                    <input type="text" class="otp-input form-control" maxlength="1" name="otp[]" oninput="moveToNext(this, 1)">
                    <input type="text" class="otp-input form-control" maxlength="1" name="otp[]" oninput="moveToNext(this, 2)">
                    <input type="text" class="otp-input form-control" maxlength="1" name="otp[]" oninput="moveToNext(this, 3)">

                </div>
                <button type="submit" class="btn btn-primary mt-3 w-100">Submit OTP</button>
            </form>
            @include('admin.layout.message')
        </div>
    </div>
    <script>
        function moveToNext(input, index) {
            let nextInput = document.getElementsByName("otp[]")[index + 1];
            if (input.value.length === 1 && nextInput) {
                nextInput.focus();
            }
        }
    </script>
</body>
</html>
