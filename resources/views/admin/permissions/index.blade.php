@extends('admin.layout.app')
@section('content')
<div class="page-wrapper cardhead">
    <div class="content container-fluid">

        <div class="page-header">
            <div class="row">
                <div class="col">
                    <h3 class="page-title">Basic Tables</h3>
                </div>
            </div>
        </div>

 
        <div class="row">
         
            <div class="col-xl-8">
                <div class="card">
                    <div class="card-header justify-content-between">
                        <div class="card-title">
                            @can('role-create')
                            <button class="btn  btn-sm btn-soft-primary"> <a href="{{route('permissions.create')}}">Create Permissions</a></button>
                            @endcan
                         
                        </div>
                    </div>
                   
                    <div class="card-body">
                        @include('admin.layout.message')
                        <div class="table-responsive">
                            <table class="table text-nowrap datatable table-striped mb-0">
                                <thead class="table-primary ">
                                    <tr>
                                        <th scope="col">Id</th>
                                        <th scope="col"> Name</th>
                                        <th scope="col">Created At</th>
                                        <th scope="col">Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @php
                                    $count = 1;
                                    @endphp
                                    @foreach ($permissions as $permission)
                                    <tr>
                                        <th scope="row">{{$count++}}</th>
                                        <td>{{$permission->name}}</td>
                                        <td>{{$permission->created_at}}</td>
                                        <td>
                                            <div class="hstack gap-2 fs-15">
                                                        @can('role-edit')
                                                        <a href="{{route('permissions.edit',$permission->id)}}"
                                                            class="btn btn-icon btn-sm btn-light "><i
                                                                class="feather-edit"></i></a>
                                                        @endcan

                                                        @can('role-delete')
                                                        <form action="{{route('permissions.destroy',$permission->id)}}" method="post">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button class="btn btn-icon btn-sm btn-light "><i
                                                                class="feather-trash"></i>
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

        </div>


    </div>
</div>
@endsection