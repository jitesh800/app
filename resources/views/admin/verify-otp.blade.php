<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Log In Page</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">

    <style>
        * {
            margin: 0px;
            padding: 0px;
            box-sizing: border-box;
        }
        

        .logInSection {
            width: 100%;
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            background-image: url("{{asset('crm/assets/img/login/background-7.png')}}");
            width: 100%;
            height: 100vh;
            background-repeat: no-repeat;
            background-size: cover;
            position: relative;
            z-index: 1;

            &::before {
                position: absolute;
                content: "";
                width: 100%;
                height: 100%;
                top: 0;
                left: 0;
                background-color: rgba(0, 0, 0, 0.5);
                z-index: -1;
            }

            
        }
  
        .otp-input {
            text-align: center;
            font-size: 20px;
            height: 50px;
            /* width: 70%; */
            margin: 5px;
            border-radius: 5px;
            border: 1px solid #999898;
        }
    </style>
</head>

<body>
    <section class="logInSection">
        <div class="col-lg-7"></div>
        <div class="col-lg-3 mx-auto">
            <div class="otp-container text-center ">
                <h4 class="text-white">Enter OTP</h4>
                <p class="text-white">We have sent a 4-digit OTP to your Registerd Mail</p>
                <p id="countdown" class="text-white mt-2 fw-bold"></p>
                <form action="{{route('otpMatch')}}" method="POST">
                    @csrf
                    <div class="d-flex justify-content-center">
                        <input type="text" class="otp-input form-control" maxlength="1" name="otp[]" oninput="moveToNext(this, 0)">
                        <input type="text" class="otp-input form-control" maxlength="1" name="otp[]" oninput="moveToNext(this, 1)">
                        <input type="text" class="otp-input form-control" maxlength="1" name="otp[]" oninput="moveToNext(this, 2)">
                        <input type="text" class="otp-input form-control" maxlength="1" name="otp[]" oninput="moveToNext(this, 3)">
    
                    </div>
                    <button type="submit" class="btn btn-danger mt-3 w-100">Submit OTP</button>
                </form>
                @include('admin.layout.message')
            </div>
        </div>

    </section>
    
</body>

<script>
        function moveToNext(input, index) {
            let nextInput = document.getElementsByName("otp[]")[index + 1];
            if (input.value.length === 1 && nextInput) {
                nextInput.focus();
            }
        }
    </script>



{{-- <script>
function startCountdown() {
    let countdownElement = document.getElementById("countdown");
    let storedTime = localStorage.getItem("otpExpireTime");

    // If no stored time, set a new expiration time (30 seconds from now)
    if (!storedTime) {
        let expireTime = new Date().getTime() + 5 * 60 * 1000; // 30 seconds
        localStorage.setItem("otpExpireTime", expireTime);
        storedTime = expireTime;
    }

    let timer = setInterval(() => {
        let currentTime = new Date().getTime();
        let timeLeft = Math.floor((storedTime - currentTime) / 1000);

        if (timeLeft <= 0) {
            clearInterval(timer);
            countdownElement.textContent = "OTP Expired";
            localStorage.removeItem("otpExpireTime"); // Remove expired OTP time
        } else {
            let minutes = Math.floor(timeLeft / 60);
            let seconds = timeLeft % 60;

            countdownElement.textContent = 
                `OTP expires in ${minutes}:${seconds}`;
        }
    }, 1000);
}

startCountdown();

</script> --}}
  


</html>