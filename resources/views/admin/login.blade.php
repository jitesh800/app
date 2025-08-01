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

            .logInPage {

                /* .logInRight {
                    padding: 25px;
                    background-color: rgba(255, 255, 255, 0.368);
                    border-radius: 25px;
                    background: rgba(255, 255, 255, 0.08);
                    box-shadow: 0 4px 30px rgba(0, 0, 0, 0.1);
                    backdrop-filter: blur(2.7px);
                    -webkit-backdrop-filter: blur(2.7px);
                    border: 1px solid rgba(255, 255, 255, 0.35); */


                    .rightTop {
                        text-align: center;
                        margin-bottom: 20px;

                        img {
                            width: 120px;
                        }

                        .logo {
                            width: 100px;
                            margin-bottom: 10px;
                            display: block;
                        }

                        h4 {
                            font-size: 20px;
                            margin: 10px 0;
                            color: white;
                        }

                        p {
                            color: white;
                            margin: 0;
                        }
                    }

                    .input-contain {
                        position: relative;

                        input {
                            line-height: 40px;
                            width: 100%;
                            border: 1px solid rgb(220, 220, 220);
                            padding: 0 16px;
                            background: transparent;
                            color: white;
                            outline: none;

                            &::placeholder {
                                color: white;
                                opacity: 0.9;
                            }
                        }
                    }

                    #password {
                        position: relative;
                    }

                    #togglePassword {
                        position: absolute;
                        color: white;
                        right: 10px;
                        line-height: 40px;
                    }

                    button {
                        background-color: #2457AA;
                        color: white;
                        padding: 8px 15px;
                        border: none;
                        width: 100%;
                        outline: none;
                        font-weight: 600;
                        transition: all 0.3s linear;
                        -webkit-transition: all 0.3s linear;
                        -moz-transition: all 0.3s linear;
                        -ms-transition: all 0.3s linear;
                        -o-transition: all 0.3s linear;

                        &:hover {
                            scale: .9;
                        }
                    }
                /* } */
                .fa-eye{
                    cursor: pointer;
                }
            }
        }
    </style>
</head>

<body>
    <section class="logInSection">
        <div class="container logInPage">
            <div class="row g-lg-5">
                <div class="col-lg-8"></div>
                <div class="col-lg-4 mx-auto">
                    <div class="">
                        <div class="rightTop">
                            {{-- <a href="https://bweld.in/" target="_blank">
                                <img src="{{asset('crm/assets/img/login/networsyslogo.png')}}" class="logo">
                            </a> --}}
                            <img src="{{asset('crm/assets/img/login/verification.webp')}}" alt="">
                            <h4>Admin Login</h4>
                            <p>Access to your dashboard</p>
                        </div>
                        <form  action="{{route('auth')}}" method="post">
                            @csrf
                            <div class="row g-lg-4 g-md-4 gy-3">
                                {{-- <div class="col-lg-12">    
                                    <div class="input-contain">
                                        <input type="email" name="email" placeholder="Your Email" required autocomplete="off"  value="{{old('email')}}">
                                    </div>
                                </div> --}}
                                
                                <div class="">
                                    <div class="input-group">
                                        <span class="input-group-text"><i class="fas fa-envelope"></i></span>
                                        <input type="email" class="form-control" placeholder="Enter your email" required name="email" >
                                    </div>
                                </div>
                                <div class="">
                                    <div class="input-group">
                                        <span class="input-group-text"><i class="fas fa-lock"></i></span>
                                        <input type="password" class="form-control" id="password" placeholder="Enter password" required name="password">
                                        <span class="input-group-text" onclick="togglePassword('password')"><i class="fas fa-eye" ></i></span>
                                    </div> 

                                    @include('admin.layout.message')
                                </div>

                                {{-- <div class="col-lg-12">
                                    <div class="input-contain">
                                        <input type="password" id="password" name="password" placeholder="Password" required
                                            autocomplete="off">
                                        <span id="togglePassword"><i class="fas fa-eye"></i></span>
                                    </div>
                                </div> --}}
                               
                                
                               
                                <div class="col-lg-12">
                                    <button type="submit" class="bg-danger">Save and Continue</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>
</body>

<script>
    function togglePassword(id) {
        const input = document.getElementById(id);
        input.type = input.type === "password" ? "text" : "password";
    }

</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</html>