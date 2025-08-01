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

            <div class="col-xl-9">
                <div class="card">
                    <div class="card-header justify-content-between">
                        @can('user-create')
                        <div class="card-title">
                            <button class="btn  btn-sm btn-soft-primary "> <a href="{{route('users.create')}}" class="">Create User</a></button>
                         </div>
                        @endcan
                    </div>
                   
                    <div class="card-body">
                        @include('admin.layout.message')
                        <div class="table-responsive">
                            <table class="table text-nowrap datatable table-striped mb-0">
                                <thead class="table-primary">
                                    <tr>
                                        <th scope="col">Id</th>
                                        <th scope="col">User Name</th>
                                        <th scope="col">Email Id</th>
                                        <th scope="col">Created On</th>
                                        <th scope="col">Role</th>
                                        <th scope="col">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @php
                                    $count = 1;
                                    @endphp
                                    @foreach ($users as $user)
                                    <tr>
                                        <th scope="row">{{$count++}}</th>
                                        <td>{{$user->name}}</td>
                                        <td>{{$user->email}}</td>
                                        <td>{{$user->created_at}}</td>
                                        <td>
                                            @foreach ($user->getRoleNames() as $role )
                                                <span class="badge bg-soft-primary">{{$role}}</span>
                                                
                                            @endforeach
                                        </td>
                                        <td>
                                            <div class="hstack gap-2 fs-15">
                                              
                                                        @can('user-edit')
                                                        <a href="{{route('users.edit',$user->id)}}"
                                                            class="btn btn-icon btn-sm btn-light"><i
                                                                class="feather-edit"></i></a>
                                                        @endcan
                                                        @can('user-delete')
                                                        <form action="{{route('users.destroy',$user->id)}}" method="post">
                                                            @csrf
                                                            @method('DELETE')
                                                           <button class="btn btn-icon btn-sm btn-light">
                                                            <i class="feather-trash"></i>
                                                        </button>
                                                        </form>
                                                        @endcan
                                               
                                            </div>
                                        </td>
                                    </tr>    
                                    @endforeach


                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
            {{-- <div class="col-xl-4 col-lg-12 " >

                <div class="card" style="position: sticky;top:60px;height:auto">
                    <div class="card-body">
                        <div class="settings-sidebar">
                        
                            <div class="list-group list-group-flush settings-sidebar">
                                
                                <form>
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
                                            <select class="form-select" required>
                                                <option value="user" selected>User</option>
                                                <option value="admin">Admin</option>
                                                <option value="manager">Manager</option>
                                                <option value="editor">Editor</option>
                                            </select>
                                        </div>
                                    </div>
            
                                    
                        
                                    <button type="submit" class="btn btn-primary w-100">Register</button>
                                </form>
                            </div>      
                        </div>
                    </div>
                </div>
            </div> --}}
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