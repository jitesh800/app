@extends('admin.layout.app')
@section('content')
<div class="page-wrapper cardhead">
    <div class="content container-fluid">

        <div class="page-header">
            <div class="row">
                <div class="col">
                    <h3 class="page-title">Profile Details</h3>
                </div>
            </div>
        </div>

 
        <div class="row">
            <div class="col-xl-4 col-lg-12 " >

                <div class="card" style="position: sticky;top:60px;height:auto">
                    <div class="card-body">
                        <div class="settings-sidebar">
                        
                            <div class="list-group list-group-flush settings-sidebar">
                                @include('admin.layout.message')
                                <form action="{{route('updateProfile')}}" method="post" class="flex-fill">
                                    @csrf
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
                                        <label class="form-label">Full Name</label>
                                        <div class="input-group">
                                            <span class="input-group-text"><i class="fas fa-user"></i></span>
                                            <input type="text" class="form-control" placeholder="Enter your name" required name="name" value="{{Auth::user()->name}}">
                                        </div>
                                    </div>
                        
                                    <div class="mb-3">
                                        <label class="form-label">Email Address</label>
                                        <div class="input-group">
                                            <span class="input-group-text"><i class="fas fa-envelope"></i></span>
                                            <input type="email" class="form-control" placeholder="Enter your email" required name="email" value="{{Auth::user()->email}}">
                                        </div>
                                    </div>
                        
                                    <div class="mb-3">
                                        <label class="form-label">New Password</label>
                                        <div class="input-group">
                                            <span class="input-group-text"><i class="fas fa-lock"></i></span>
                                            <input type="password" class="form-control" id="password" placeholder="Enter password" required name="password">
                                            <span class="input-group-text" onclick="togglePassword('password')"><i class="fas fa-eye"></i></span>
                                        </div>
                                    </div>
                        
                                    <div class="mb-3">
                                        <label class="form-label">Confirm Password</label>
                                        <div class="input-group">
                                            <span class="input-group-text"><i class="fas fa-lock"></i></span>
                                            <input type="password" class="form-control" id="confirm_password" placeholder="Confirm password" required name="password_confirmation">
                                            <span class="input-group-text" onclick="togglePassword('confirm_password')"><i class="fas fa-eye"></i></span>
                                        </div>
                                    </div>
            
                                    <div class="mb-3 ">
                                        <label class="form-label ">Role</label>
                                        @foreach (Auth::user()->getRoleNames() as $role )
                                        <button class="btn btn-soft-primary btn-sm ms-3">{{$role}}</button>
                                        @endforeach
                                       
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Two Factor Authentication</label>
                                          <div class="form-check form-check-md form-switch">
                                            <input class="form-check-input" type="checkbox" role="switch" id="switch-md" {{Auth::user()->enable_two_factor_auth === 1 ? "checked" : ""}} name="enable_two_factor_auth" value="1">
                                            <label class="form-check-label" for="switch-md" id="twoFactorLabel">{{Auth::user()->enable_two_factor_auth === 1 ? "Enabled" : "Disabled"}}</label>
                                        </div>
                                    </div>
            
                                    <button type="submit" class="btn btn-primary w-100">Update Profile</button>
                                </form>
                            </div>      
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<script>
    function togglePassword(id) {
        const input = document.getElementById(id);
        input.type = input.type === "password" ? "text" : "password";
    }
</script>

@endsection
@section('script')
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
    $(document).ready(function(){
        $('#switch-md').change(function(){
            var status = $(this).is(':checked') ? 1 : 0;
            
            $.ajax({
                url: "{{ route('updateTwoFactor') }}",
                type: "POST",
                data: {
                    _token: "{{ csrf_token() }}",
                    enable_two_factor_auth: status
                },
                success: function(response) {
                    // Update the label text based on response
                    if (response.enabled == 1) {
                        $('#twoFactorLabel').text('Enabled');
                    } else {
                        $('#twoFactorLabel').text('Disabled');
                    }
                },
                error: function(xhr) {
                    console.error(xhr.responseText);
                }
            });
        });
    });
    </script>
@endsection