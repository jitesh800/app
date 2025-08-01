@if (!empty(session('success')))
    <div class="alert alert-success d-flex align-items-center" role="alert">
        <i class="feather-check-circle flex-shrink-0 me-2"></i>
        <div> {{session('success')}}</div>
    </div>
@endif
@if (!empty(session('error')))
    <div id="alertBox" class="alert alert-danger alert-dismissible fade show py-2  fs-6 mt-4" role="alert">
        <strong>Error:</strong> {{ session('error') }}
    </div>
    

@endif

