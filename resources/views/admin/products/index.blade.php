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
                            @can('product-create')
                            <button class="btn btn-sm btn-soft-primary"> <a href="{{route('products.create')}}">Create Post</a></button>
                            @endcan
                          
                        </div>
                    </div>
                   
                    <div class="card-body">
                        @include('admin.layout.message')
                        <div class="table-responsive">
                            <table class="table text-nowrap datatable">
                                <thead class="table-primary">
                                    <tr>
                                        <th scope="col">Id</th>
                                        <th scope="col">Product Name</th>
                                        <th scope="col">Created On</th>
                                        <th scope="col">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @php
                                    $count = 1;
                                    @endphp
                                    @foreach ($products as $product)
                                    <tr>
                                        <th scope="row">{{$count++}}</th>
                                        <td>{{$product->name}}</td>
                                        <td>{{$product->created_at}}</td>
                                        <td>
                                            <div class="hstack gap-2 fs-15">
                                                <a href="javascript:void(0);"
                                                    class="btn btn-icon btn-sm btn-light"><i
                                                        class="feather-eye"></i></a>
                                                        @can('product-edit')
                                                        <a href="{{route('products.edit',$product->id)}}"
                                                            class="btn btn-icon btn-sm btn-light"><i
                                                                class="feather-edit"></i></a>
                                                        @endcan

                                                        @can('product-delete')
                                                        <form action="{{route('products.destroy',$product->id)}}" method="post">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button class="btn btn-icon btn-sm btn-light"><i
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