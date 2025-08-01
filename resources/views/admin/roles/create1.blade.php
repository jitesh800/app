<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="">
    <meta name="keywords" content="">
    <meta name="author" content="">
    <meta name="robots" content="index, follow">

    <title>Networsys Crm</title>
    
    <link rel="apple-touch-icon" sizes="180x180" href="{{asset('crm/assets/img/apple-touch-icon.png')}}">

    <link rel="icon" href="{{asset('crm/assets/img/logo/networsys-logo.png')}}" type="image/x-icon">
    <link rel="shortcut icon" type="image/x-icon" href="{{asset('crm/assets/img/logo/networsys-logo.png')}}">

    <link rel="stylesheet" href="{{asset('crm/assets/css/bootstrap.min.css')}}">

    <link rel="stylesheet" href="{{asset('crm/assets/plugins/tabler-icons/tabler-icons.css')}}">

    <link rel="stylesheet" href="{{asset('crm/assets/plugins/fontawesome/css/fontawesome.min.css')}}">
    <link rel="stylesheet" href="{{asset('crm/assets/plugins/fontawesome/css/all.min.css')}}">

    <link rel="stylesheet" href="{{asset('crm/assets/css/style.css')}}">
</head>

<body class="account-page">

    <div class="main-wrapper">
        <div class="account-content">
            <div class="d-flex flex-wrap w-100 vh-100 overflow-hidden account-bg-02">
                <div
                    class="d-flex align-items-center justify-content-center flex-wrap vh-100 overflow-auto p-4 w-50 bg-backdrop">
                    <form action="{{route('roles.store')}}" method="post" class="flex-fill">
                        @csrf
                        <div class="mx-auto mw-450">
                            <div class="text-center mb-4">
                                <img src="{{asset('crm/assets/img/logo/networsys-logo.png')}}" class="img-fluid" alt="Logo" width="100px">
                            </div>
                            <div class="mb-4">
                                <h4 class="mb-2 fs-20">Register</h4>
                                <p>Create new CRMS account</p>
                            </div>
                            @if ($errors->any())
                                <div class="alert alert-danger">
                                    <ul>
                                        @foreach ($errors->all() as $error)
                                            <li>{{ $error }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            @endif
                            <div class="mb-3">
                                <label class="col-form-label"> Name</label>
                                <div class="position-relative">
                                    <span class="input-icon-addon">
                                        <i class="ti ti-user"></i>
                                    </span>
                                    <input type="text"  class="form-control" name="name" value="{{ old('name') }}">
                                </div>
                            </div>

                            {{-- <div class="mt-2">
                                <h3>Permissions:</h3>
                                @foreach ($permissions as $permission)
                                    <label > <input type="checkbox" name="permission[{{ $permission->name}}]" value="{{$permission->name}}">{{ $permission->name}}</label><br>
                                   
                                @endforeach
                            </div> --}}

                            <div class="mt-2">
                                <h3>Permissions:</h3>
                                <div class="row">
                                    @foreach ($permissions->chunk(4) as $chunk) <!-- Split into chunks of 4 -->
                                        <div class="col-md-4"> <!-- Create a column for each chunk -->
                                            @foreach ($chunk as $permission)
                                                <label>
                                                    <input type="checkbox" name="permission[{{ $permission->name }}]" value="{{ $permission->name }}">
                                                    {{ $permission->name }}
                                                </label><br>
                                               
                                            @endforeach
                                            <div class="mt-5"></div>
                                           
                                        </div>
                                        
                                    @endforeach
                                </div>
                               
                            </div>

    

                            <div class="mb-3">
                                <button type="submit" class="btn btn-primary w-100">Sign Up</button>
                            </div>

                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>


    <script src="{{asset('crm/assets/js/jquery-3.7.1.min.js')}}" type="0e431469c4e9d38cc89e4e47-text/javascript"></script>

    <script src="{{asset('crm/assets/js/bootstrap.bundle.min.js')}}" type="0e431469c4e9d38cc89e4e47-text/javascript"></script>

    <script src="{{asset('crm/assets/js/feather.min.js')}}" type="0e431469c4e9d38cc89e4e47-text/javascript"></script>

    <script src="{{asset('crm/assets/js/jquery.slimscroll.min.js')}}" type="0e431469c4e9d38cc89e4e47-text/javascript"></script>

    <script src="{{asset('crm/assets/js/script.js')}}" type="0e431469c4e9d38cc89e4e47-text/javascript"></script>
    <script src="{{asset('crm/assets/cdn-cgi/scripts/7d0fa10a/cloudflare-static/rocket-loader.min.js')}}"
        data-cf-settings="0e431469c4e9d38cc89e4e47-|49" defer=""></script>
        <script>
            function generatePassword() {
                let chars = "abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789!@#$%^&*()";
                let password = "";
                for (let i = 0; i < 10; i++) {
                    password += chars.charAt(Math.floor(Math.random() * chars.length));
                }
                document.getElementById("password").value = password;
                document.getElementById("password_confirmation").value = password;
                
            }
        </script>
</body>

</html>