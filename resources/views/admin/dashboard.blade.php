@extends('admin.layout.app')
@section('content')

<div class="page-wrapper">
    <div class="content">
        				<!-- Welcome Wrap -->
				<div class="welcome-wrap mb-4">
					<div class=" d-flex align-items-center justify-content-between flex-wrap">
						<div class="mb-3">
							<h2 class="mb-1 text-white">Welcome Back, {{Auth::user()->name}}</h2>
							<p class="text-light">14 New Companies Subscribed Today !!!</p>
						</div>
						<div class="d-flex align-items-center flex-wrap mb-1">
							<a href="company.html" class="btn btn-dark btn-md me-2 mb-2">Companies</a>
							<a href="packages.html" class="btn btn-light btn-md mb-2">All Packages</a>
						</div>
					</div>
				</div>	
				<!-- /Welcome Wrap -->

        <div class="row">

            <!-- Total Companies -->
            <div class="col-xl-3 col-sm-6 d-flex">
                <div class="card flex-fill">
                    <div class="card-body">
                        <div class="d-flex align-items-center justify-content-between">
                            <span class="avatar avatar-md rounded bg-dark mb-3">
                                <i class="ti ti-building fs-16"></i>
                            </span>
                            <span class="badge bg-success fw-normal mb-3">
                                +19.01%
                            </span>
                        </div>
                        <div class="d-flex align-items-center justify-content-between">
                            <div>
                                <h2 class="mb-1">5468</h2>
                                <p class="fs-13">Total Companies</p>
                            </div>
                            <div class="company-bar1">5,10,7,5,10,7,5</div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- /Total Companies -->

            <!-- Active Companies -->
            <div class="col-xl-3 col-sm-6 d-flex">
                <div class="card flex-fill">
                    <div class="card-body">
                        <div class="d-flex align-items-center justify-content-between">
                            <span class="avatar avatar-md rounded bg-dark mb-3">
                                <i class="ti ti-carousel-vertical fs-16"></i>
                            </span>
                            <span class="badge bg-danger fw-normal mb-3">
                                -12%
                            </span>
                        </div>
                        <div class="d-flex align-items-center justify-content-between">
                            <div>
                                <h2 class="mb-1">4598</h2>
                                <p class="fs-13">Active Companies</p>
                            </div>
                            <div class="company-bar2">5,3,7,6,3,10,5</div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- /Active Companies -->

            <!-- Total Subscribers -->
            <div class="col-xl-3 col-sm-6 d-flex">
                <div class="card flex-fill">
                    <div class="card-body">
                        <div class="d-flex align-items-center justify-content-between">
                            <span class="avatar avatar-md rounded bg-dark mb-3">
                                <i class="ti ti-chalkboard-off fs-16"></i>
                            </span>
                            <span class="badge bg-success fw-normal mb-3">
                                +6%
                            </span>
                        </div>
                        <div class="d-flex align-items-center justify-content-between">
                            <div>
                                <h2 class="mb-1">3698</h2>
                                <p class="fs-13">Total Subscribers</p>
                            </div>
                            <div class="company-bar3">8,10,10,8,8,10,8</div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- /Total Subscribers -->

            <!-- Total Earnings -->
            <div class="col-xl-3 col-sm-6 d-flex">
                <div class="card flex-fill">
                    <div class="card-body">
                        <div class="d-flex align-items-center justify-content-between">
                            <span class="avatar avatar-md rounded bg-dark mb-3">
                                <i class="ti ti-businessplan fs-16"></i>
                            </span>
                            <span class="badge bg-danger fw-normal mb-3">
                                -16%
                            </span>
                        </div>
                        <div class="d-flex align-items-center justify-content-between">
                            <div>
                                <h2 class="mb-1">$89,878,58</h2>
                                <p class="fs-13">Total Earnings</p>
                            </div>
                            <div class="company-bar4">5,10,7,5,10,7,5</div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- /Total Earnings -->

        </div>
        <div class="row">
            <div class="col-md-12">
                <div class="page-header">
                    <div class="row align-items-center ">
                        <div class="col-md-4">
                            <h3 class="page-title">Project Dashboard</h3>
                        </div>
                        <div class="col-md-8 float-end ms-auto">
                            <div class="d-flex title-head">
                                <div class="daterange-picker d-flex align-items-center justify-content-center">
                                    <div class="form-sort me-2">
                                        <i class="ti ti-calendar"></i>
                                        <input type="text" class="form-control  date-range bookingrange">
                                    </div>
                                    <div class="head-icons mb-0">
                                        <a href="project-dashboard.php" data-bs-toggle="tooltip"
                                            data-bs-placement="top" data-bs-original-title="Refresh"><i
                                                class="ti ti-refresh-dot"></i></a>
                                        <a href="javascript:void(0);" data-bs-toggle="tooltip"
                                            data-bs-placement="top" data-bs-original-title="Collapse"
                                            id="collapse-header"><i class="ti ti-chevrons-up"></i></a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-md-7">
                <div class="card">
                    <div class="card-header border-0 pb-0">
                        <div class="d-flex align-items-center justify-content-between flex-wrap row-gap-3">
                            <h4><i class="ti ti-grip-vertical me-1"></i>Recent Projects</h4>
                            <div class="d-flex align-items-center flex-wrap row-gap-3">
                                <div class="dropdown me-2">
                                    <a class="dropdown-toggle" data-bs-toggle="dropdown"
                                        href="javascript:void(0);">
                                        <i class="ti ti-calendar-check me-2"></i>Last 7 days
                                    </a>
                                    <div class="dropdown-menu dropdown-menu-end">
                                        <a href="javascript:void(0);" class="dropdown-item">
                                            Last 15 days
                                        </a>
                                        <a href="javascript:void(0);" class="dropdown-item">
                                            Last 30 days
                                        </a>
                                    </div>
                                </div>
                                <a class="btn btn-primary" href="javascript:void(0);" data-bs-toggle="offcanvas"
                                    data-bs-target="#offcanvas_add">
                                    <i class="ti ti-square-rounded-plus me-1"></i>Add Project
                                </a>
                            </div>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive custom-table">
                            <table class="table dataTable" id="recent-project">
                                <thead class="thead-light">
                                    <tr>
                                        <th>Priority</th>
                                        <th>Name</th>
                                        <th>Client</th>
                                        <th>Due Date</th>
                                    </tr>
                                </thead>
                                <tbody>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-5 d-flex">
                <div class="card w-100">
                    <div class="card-header border-0 pb-0">
                        <div class="d-flex align-items-center justify-content-between flex-wrap row-gap-3">
                            <h4><i class="ti ti-grip-vertical me-1"></i>Project By Stage</h4>
                            <div class="dropdown">
                                <a class="dropdown-toggle" data-bs-toggle="dropdown" href="javascript:void(0);">
                                    <i class="ti ti-calendar-check me-2"></i>Last 30 days
                                </a>
                                <div class="dropdown-menu dropdown-menu-end">
                                    <a href="javascript:void(0);" class="dropdown-item">
                                        Last 15 days
                                    </a>
                                    <a href="javascript:void(0);" class="dropdown-item">
                                        Last 30 days
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="card-body">
                        <div id="contacts-analysis"></div>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>
@endsection