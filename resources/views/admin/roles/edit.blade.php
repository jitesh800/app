@extends('admin.layout.app')
@section('content')
<div class="page-wrapper cardhead">
    <div class="content container-fluid">

        <div class="page-header">
            <div class="row">
                <div class="col">
                    <h3 class="page-title">Create Role With Permission</h3>
                </div>
            </div>
        </div>

 
        <div class="row">
            <div class="col-xl-6 col-lg-12 " >

                <div class="card" style="position: sticky;top:60px;height:auto">
                    <div class="card-body">
                        <div class="settings-sidebar">
                        
                            <div class="list-group list-group-flush settings-sidebar">
                                
                                <form action="{{route('roles.update',$role->id)}}" method="post" class="flex-fill">
                                    @csrf
                                    @method('PUT')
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
                                        <div class="input-group">
                                            <span class="input-group-text"><i class="fas fa-user"></i></span>
                                            <input type="text" class="form-control" placeholder="Enter Role" required name="name" value="{{ $role->name }}">
                                        </div>
                                    </div>

                                    <div class="mt-2">
                                        <h5 class="page-title mb-4">Permissions: </h5>
                                        {{-- <h3>:</h3> --}}
                                        <div class="row">
                                            @foreach ($permissions->chunk(4) as $chunk) <!-- Split into chunks of 4 -->
                                                <div class="col-md-4"> <!-- Create a column for each chunk -->
                                                    @foreach ($chunk as $permission)
                                                        {{-- <label>
                                                            <input type="checkbox" name="permission[{{ $permission->name }}]" value="{{ $permission->name }}">
                                                            {{ $permission->name }}
                                                        </label><br> --}}

                                                        <div class="form-check form-check-md d-flex align-items-center">
                                                            <input class="form-check-input" type="checkbox"  id="checkebox-md"
                                                            name="permission[{{ $permission->name}}]" value="{{$permission->name}}" {{$role->hasPermissionTo($permission->name) ? 'checked' : ''}}>
                                                            <label class="form-check-label" for="checkebox-md">
                                                                {{ $permission->name }}
                                                            </label>
                                                        </div>
                                                       
                                                    @endforeach
                                                    <div class="mt-5"></div>

                                                </div>
                                                
                                            @endforeach
                                        </div>
                                       
                                    </div>
                                    <div class="text-start">
                                        <button class="btn btn-primary btn-sm"  onclick="goBack()">Back</button>
                                        <button type="submit" class="btn btn-primary btn-sm">Update permission</button>
                                    </div>
                                   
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