@extends('admin.layout.app')
@section('content')
<div class="page-wrapper cardhead">
    <div class="content container-fluid">

        <div class="page-header">
            <div class="row">
                <div class="col">
                    <h3 class="page-title">Create User</h3>
                </div>
            </div>
        </div>

 
        <div class="row">
            <div class="col-xl-4 col-lg-12 " >

                <div class="card" style="position: sticky;top:60px;height:auto">
                    <div class="card-body">
                        <div class="settings-sidebar">
                        
                            <div class="list-group list-group-flush settings-sidebar">
                                
                                <form action="{{route('registerSave')}}" method="post" class="flex-fill">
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
                                            <input type="text" class="form-control" placeholder="Enter your name" required name="name">
                                        </div>
                                    </div>
                        
                                    <div class="mb-3">
                                        <label class="form-label">Email Address</label>
                                        <div class="input-group">
                                            <span class="input-group-text"><i class="fas fa-envelope"></i></span>
                                            <input type="email" class="form-control" placeholder="Enter your email" required name="email">
                                        </div>
                                    </div>
                        
                                    <div class="mb-3">
                                        <label class="form-label">Password</label>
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
            
                                    <div class="mb-3">
                                        <label class="form-label">Select Role</label>
                                        <div class="input-group">
                                            <span class="input-group-text"><i class="fas fa-user-tag"></i></span>
                                            <select class="form-select" required  name="role">
                                                @foreach ($roles as $role )
                                                <option value="{{$role->name}}">{{$role->name}}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
            
                                    
                        
                                    <button type="submit" class="btn btn-primary w-100">Register</button>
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