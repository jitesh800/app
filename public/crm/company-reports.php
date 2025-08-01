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

    <title>Networys crm</title>

    <script src="assets/js/theme-script.js" type="cf182c6a73aeaa0316110658-text/javascript"></script>

    <link rel="apple-touch-icon" sizes="180x180" href="assets/img/apple-touch-icon.png">

    <link rel="icon" href="assets/img/logo/networsys-logo.png" type="image/x-icon">
    <link rel="shortcut icon" type="image/x-icon" href="assets/img/logo/networsys-logo.png">

    <link rel="stylesheet" href="assets/css/bootstrap.min.css">

    <link rel="stylesheet" href="assets/plugins/tabler-icons/tabler-icons.css">

    <link rel="stylesheet" href="assets/plugins/fontawesome/css/fontawesome.min.css">
    <link rel="stylesheet" href="assets/plugins/fontawesome/css/all.min.css">

    <link rel="stylesheet" href="assets/css/dataTables.bootstrap5.min.css">

    <link rel="stylesheet" href="assets/plugins/daterangepicker/daterangepicker.css">

    <link rel="stylesheet" href="assets/plugins/select2/css/select2.min.css">

    <link rel="stylesheet" href="assets/plugins/bootstrap-tagsinput/bootstrap-tagsinput.css">

    <link rel="stylesheet" href="assets/css/bootstrap-datetimepicker.min.css">

    <link rel="stylesheet" href="assets/css/style.css">
</head>

<body>

    <div class="main-wrapper">

        <!-- header -->
        <?php include 'includes/header.php'; ?>

        <!-- sidebar -->
        <?php include 'includes/sidebar.php'; ?>


        <div class="page-wrapper">
            <div class="content">
                <div class="row">
                    <div class="col-md-12">

                        <div class="page-header">
                            <div class="row align-items-center">
                                <div class="col-sm-8">
                                    <h4 class="page-title">Company Report <span class="count-title">123</span></h4>
                                </div>
                                <div class="col-sm-4 text-sm-end">
                                    <div class="head-icons">
                                        <a href="company-reports.php" data-bs-toggle="tooltip" data-bs-placement="top"
                                            data-bs-original-title="Refresh"><i class="ti ti-refresh-dot"></i></a>
                                        <a href="javascript:void(0);" data-bs-toggle="tooltip" data-bs-placement="top"
                                            data-bs-original-title="Collapse" id="collapse-header"><i
                                                class="ti ti-chevrons-up"></i></a>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="card ">
                            <div class="card-header">

                                <div class="row">
                                    <div class="col-md-5 col-sm-4">
                                        <div class="icon-form mb-3 mb-sm-0">
                                            <span class="form-icon"><i class="ti ti-search"></i></span>
                                            <input type="text" class="form-control" placeholder="Search Company">
                                        </div>
                                    </div>
                                    <div class="col-md-7 col-sm-8">
                                        <div class="text-sm-end">
                                            <a href="download_report" class="btn btn-primary" data-bs-toggle="modal"
                                                data-bs-target="#download_report"><i
                                                    class="ti ti-file-download me-2"></i>Download Report</a>
                                        </div>
                                    </div>
                                </div>

                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-7 d-flex">
                                        <div class="card shadow flex-fill">
                                            <div
                                                class="card-header d-flex justify-content-between align-items-center flex-wrap row-gap-2">
                                                <h4>Contact by Year</h4>
                                                <div class="icon-form">
                                                    <span class="form-icon"><i class="ti ti-calendar"></i></span>
                                                    <input type="text" class="form-control bookingrange" placeholder="">
                                                </div>
                                            </div>
                                            <div class="card-body">
                                                <div id="company-year"></div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-5 d-flex">
                                        <div class="card shadow flex-fill">
                                            <div
                                                class="card-header d-flex justify-content-between align-items-center flex-wrap row-gap-2">
                                                <h4>Contact by Source</h4>
                                                <div class="icon-form ">
                                                    <span class="form-icon"><i class="ti ti-calendar"></i></span>
                                                    <input type="text" class="form-control bookingrange" placeholder="">
                                                </div>
                                            </div>
                                            <div class="card-body">
                                                <div id="leads-analysis"></div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="d-flex align-items-center justify-content-between flex-wrap mb-4 row-gap-2">
                                    <div class="d-flex align-items-center flex-wrap row-gap-2">
                                        <div class="dropdown me-2">
                                            <a href="javascript:void(0);" class="dropdown-toggle"
                                                data-bs-toggle="dropdown"><i
                                                    class="ti ti-sort-ascending-2 me-2"></i>Sort </a>
                                            <div class="dropdown-menu  dropdown-menu-start">
                                                <ul>
                                                    <li>
                                                        <a href="javascript:void(0);" class="dropdown-item">
                                                            <i class="ti ti-circle-chevron-right me-1"></i>Ascending
                                                        </a>
                                                    </li>
                                                    <li>
                                                        <a href="javascript:void(0);" class="dropdown-item">
                                                            <i class="ti ti-circle-chevron-right me-1"></i>Descending
                                                        </a>
                                                    </li>
                                                    <li>
                                                        <a href="javascript:void(0);" class="dropdown-item">
                                                            <i class="ti ti-circle-chevron-right me-1"></i>Recently
                                                            Viewed
                                                        </a>
                                                    </li>
                                                    <li>
                                                        <a href="javascript:void(0);" class="dropdown-item">
                                                            <i class="ti ti-circle-chevron-right me-1"></i>Recently
                                                            Added
                                                        </a>
                                                    </li>
                                                </ul>
                                            </div>
                                        </div>
                                        <div class="icon-form">
                                            <span class="form-icon"><i class="ti ti-calendar"></i></span>
                                            <input type="text" class="form-control bookingrange" placeholder="">
                                        </div>
                                    </div>
                                    <div class="d-flex align-items-center flex-wrap row-gap-2">
                                        <div class="dropdown me-2">
                                            <a href="javascript:void(0);" class="btn bg-soft-purple text-purple"
                                                data-bs-toggle="dropdown" data-bs-auto-close="outside"><i
                                                    class="ti ti-columns-3 me-2"></i>Manage Columns</a>
                                            <div class="dropdown-menu  dropdown-menu-md-end dropdown-md p-3">
                                                <h4 class="mb-2 fw-semibold">Want to manage datatables?</h4>
                                                <p class="mb-3">Please drag and drop your column to reorder your table
                                                    and enable see option as you want.</p>
                                                <div class="border-top pt-3">
                                                    <div class="d-flex align-items-center justify-content-between mb-3">
                                                        <p class="mb-0 d-flex align-items-center"><i
                                                                class="ti ti-grip-vertical me-2"></i>Name</p>
                                                        <div class="status-toggle">
                                                            <input type="checkbox" id="col-name" class="check">
                                                            <label for="col-name" class="checktoggle"></label>
                                                        </div>
                                                    </div>
                                                    <div class="d-flex align-items-center justify-content-between mb-3">
                                                        <p class="mb-0 d-flex align-items-center"><i
                                                                class="ti ti-grip-vertical me-2"></i>Phone</p>
                                                        <div class="status-toggle">
                                                            <input type="checkbox" id="col-phone" class="check">
                                                            <label for="col-phone" class="checktoggle"></label>
                                                        </div>
                                                    </div>
                                                    <div class="d-flex align-items-center justify-content-between mb-3">
                                                        <p class="mb-0 d-flex align-items-center"><i
                                                                class="ti ti-grip-vertical me-2"></i>Email</p>
                                                        <div class="status-toggle">
                                                            <input type="checkbox" id="col-email" class="check">
                                                            <label for="col-email" class="checktoggle"></label>
                                                        </div>
                                                    </div>
                                                    <div class="d-flex align-items-center justify-content-between mb-3">
                                                        <p class="mb-0 d-flex align-items-center"><i
                                                                class="ti ti-grip-vertical me-2"></i>Location</p>
                                                        <div class="status-toggle">
                                                            <input type="checkbox" id="col-tag" class="check">
                                                            <label for="col-tag" class="checktoggle"></label>
                                                        </div>
                                                    </div>
                                                    <div class="d-flex align-items-center justify-content-between mb-3">
                                                        <p class="mb-0 d-flex align-items-center"><i
                                                                class="ti ti-grip-vertical me-2"></i>Owner</p>
                                                        <div class="status-toggle">
                                                            <input type="checkbox" id="col-loc" class="check">
                                                            <label for="col-loc" class="checktoggle"></label>
                                                        </div>
                                                    </div>
                                                    <div class="d-flex align-items-center justify-content-between mb-3">
                                                        <p class="mb-0 d-flex align-items-center"><i
                                                                class="ti ti-grip-vertical me-2"></i>Source</p>
                                                        <div class="status-toggle">
                                                            <input type="checkbox" id="col-rate" class="check">
                                                            <label for="col-rate" class="checktoggle"></label>
                                                        </div>
                                                    </div>
                                                    <div class="d-flex align-items-center justify-content-between mb-3">
                                                        <p class="mb-0 d-flex align-items-center"><i
                                                                class="ti ti-grip-vertical me-2"></i>Won Deals</p>
                                                        <div class="status-toggle">
                                                            <input type="checkbox" id="col-owner" class="check"
                                                                checked="">
                                                            <label for="col-owner" class="checktoggle"></label>
                                                        </div>
                                                    </div>
                                                    <div class="d-flex align-items-center justify-content-between mb-3">
                                                        <p class="mb-0 d-flex align-items-center"><i
                                                                class="ti ti-grip-vertical me-2"></i>Lost Deals</p>
                                                        <div class="status-toggle">
                                                            <input type="checkbox" id="col-status" class="check">
                                                            <label for="col-status" class="checktoggle"></label>
                                                        </div>
                                                    </div>
                                                    <div class="d-flex align-items-center justify-content-between mb-3">
                                                        <p class="mb-0 d-flex align-items-center"><i
                                                                class="ti ti-grip-vertical me-2"></i>Date Created</p>
                                                        <div class="status-toggle">
                                                            <input type="checkbox" id="col-status" class="check">
                                                            <label for="col-status" class="checktoggle"></label>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="form-sorts dropdown">
                                            <a href="javascript:void(0);" data-bs-toggle="dropdown"
                                                data-bs-auto-close="outside"><i
                                                    class="ti ti-filter-share"></i>Filter</a>
                                            <div class="filter-dropdown-menu dropdown-menu  dropdown-menu-md-end p-3">
                                                <div class="filter-set-view">
                                                    <div class="filter-set-head">
                                                        <h4><i class="ti ti-filter-share"></i>Filter</h4>
                                                    </div>
                                                    <div class="accordion" id="accordionExample">
                                                        <div class="filter-set-content">
                                                            <div class="filter-set-content-head">
                                                                <a href="#" data-bs-toggle="collapse"
                                                                    data-bs-target="#collapseTwo" aria-expanded="true"
                                                                    aria-controls="collapseTwo">Country</a>
                                                            </div>
                                                            <div class="filter-set-contents accordion-collapse collapse show"
                                                                id="collapseTwo" data-bs-parent="#accordionExample">
                                                                <div class="filter-content-list">
                                                                    <div class="mb-2 icon-form">
                                                                        <span class="form-icon"><i
                                                                                class="ti ti-search"></i></span>
                                                                        <input type="text" class="form-control"
                                                                            placeholder="Search Country">
                                                                    </div>
                                                                    <ul>
                                                                        <li>
                                                                            <div class="filter-checks">
                                                                                <label class="checkboxs">
                                                                                    <input type="checkbox">
                                                                                    <span class="checkmarks"></span>
                                                                                    India
                                                                                </label>
                                                                            </div>
                                                                        </li>
                                                                        <li>
                                                                            <div class="filter-checks">
                                                                                <label class="checkboxs">
                                                                                    <input type="checkbox">
                                                                                    <span class="checkmarks"></span>
                                                                                    USA
                                                                                </label>
                                                                            </div>
                                                                        </li>
                                                                        <li>
                                                                            <div class="filter-checks">
                                                                                <label class="checkboxs">
                                                                                    <input type="checkbox">
                                                                                    <span class="checkmarks"></span>
                                                                                    France
                                                                                </label>
                                                                            </div>
                                                                        </li>
                                                                        <li>
                                                                            <div class="filter-checks">
                                                                                <label class="checkboxs">
                                                                                    <input type="checkbox">
                                                                                    <span class="checkmarks"></span>
                                                                                    United Kingdom
                                                                                </label>
                                                                            </div>
                                                                        </li>
                                                                        <li>
                                                                            <div class="filter-checks">
                                                                                <label class="checkboxs">
                                                                                    <input type="checkbox">
                                                                                    <span class="checkmarks"></span>
                                                                                    UAE
                                                                                </label>
                                                                            </div>
                                                                        </li>
                                                                        <li>
                                                                            <div class="filter-checks">
                                                                                <label class="checkboxs">
                                                                                    <input type="checkbox">
                                                                                    <span class="checkmarks"></span>
                                                                                    Italy
                                                                                </label>
                                                                            </div>
                                                                        </li>
                                                                        <li>
                                                                            <div class="filter-checks">
                                                                                <label class="checkboxs">
                                                                                    <input type="checkbox">
                                                                                    <span class="checkmarks"></span>
                                                                                    Japan
                                                                                </label>
                                                                            </div>
                                                                        </li>
                                                                        <li>
                                                                            <div class="filter-checks">
                                                                                <label class="checkboxs">
                                                                                    <input type="checkbox">
                                                                                    <span class="checkmarks"></span>
                                                                                    Germany
                                                                                </label>
                                                                            </div>
                                                                        </li>
                                                                    </ul>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="filter-set-content">
                                                            <div class="filter-set-content-head">
                                                                <a href="#" class="collapsed" data-bs-toggle="collapse"
                                                                    data-bs-target="#owner" aria-expanded="false"
                                                                    aria-controls="owner">Owner</a>
                                                            </div>
                                                            <div class="filter-set-contents accordion-collapse collapse"
                                                                id="owner" data-bs-parent="#accordionExample">
                                                                <div class="filter-content-list">
                                                                    <div class="mb-2 icon-form">
                                                                        <span class="form-icon"><i
                                                                                class="ti ti-search"></i></span>
                                                                        <input type="text" class="form-control"
                                                                            placeholder="Search Owner">
                                                                    </div>
                                                                    <ul>
                                                                        <li>
                                                                            <div class="filter-checks">
                                                                                <label class="checkboxs">
                                                                                    <input type="checkbox" checked="">
                                                                                    <span class="checkmarks"></span>
                                                                                    Hendry
                                                                                </label>
                                                                            </div>
                                                                        </li>
                                                                        <li>
                                                                            <div class="filter-checks">
                                                                                <label class="checkboxs">
                                                                                    <input type="checkbox">
                                                                                    <span class="checkmarks"></span>
                                                                                    Guillory
                                                                                </label>
                                                                            </div>
                                                                        </li>
                                                                        <li>
                                                                            <div class="filter-checks">
                                                                                <label class="checkboxs">
                                                                                    <input type="checkbox">
                                                                                    <span class="checkmarks"></span>
                                                                                    Jami
                                                                                </label>
                                                                            </div>
                                                                        </li>
                                                                        <li>
                                                                            <div class="filter-checks">
                                                                                <label class="checkboxs">
                                                                                    <input type="checkbox">
                                                                                    <span class="checkmarks"></span>
                                                                                    Theresa
                                                                                </label>
                                                                            </div>
                                                                        </li>
                                                                        <li>
                                                                            <div class="filter-checks">
                                                                                <label class="checkboxs">
                                                                                    <input type="checkbox">
                                                                                    <span class="checkmarks"></span>
                                                                                    Espinosa
                                                                                </label>
                                                                            </div>
                                                                        </li>
                                                                    </ul>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="filter-set-content">
                                                            <div class="filter-set-content-head">
                                                                <a href="#" class="collapsed" data-bs-toggle="collapse"
                                                                    data-bs-target="#Status" aria-expanded="false"
                                                                    aria-controls="Status">Status</a>
                                                            </div>
                                                            <div class="filter-set-contents accordion-collapse collapse"
                                                                id="Status" data-bs-parent="#accordionExample">
                                                                <div class="filter-content-list">
                                                                    <ul>
                                                                        <li>
                                                                            <div class="filter-checks">
                                                                                <label class="checkboxs">
                                                                                    <input type="checkbox" checked="">
                                                                                    <span class="checkmarks"></span>
                                                                                    Active
                                                                                </label>
                                                                            </div>
                                                                        </li>
                                                                        <li>
                                                                            <div class="filter-checks">
                                                                                <label class="checkboxs">
                                                                                    <input type="checkbox">
                                                                                    <span class="checkmarks"></span>
                                                                                    Inactive
                                                                                </label>
                                                                            </div>
                                                                        </li>
                                                                    </ul>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="filter-set-content">
                                                            <div class="filter-set-content-head">
                                                                <a href="#" class="collapsed" data-bs-toggle="collapse"
                                                                    data-bs-target="#collapseOne" aria-expanded="false"
                                                                    aria-controls="collapseOne">Rating</a>
                                                            </div>
                                                            <div class="filter-set-contents accordion-collapse collapse"
                                                                id="collapseOne" data-bs-parent="#accordionExample">
                                                                <div class="filter-content-list">
                                                                    <ul>
                                                                        <li>
                                                                            <div class="filter-checks">
                                                                                <label class="checkboxs">
                                                                                    <input type="checkbox" checked="">
                                                                                    <span class="checkmarks"></span>
                                                                                    <span class="rating">
                                                                                        <i
                                                                                            class="fa fa-star filled"></i>
                                                                                        <i
                                                                                            class="fa fa-star filled"></i>
                                                                                        <i
                                                                                            class="fa fa-star filled"></i>
                                                                                        <i
                                                                                            class="fa fa-star filled"></i>
                                                                                        <i
                                                                                            class="fa fa-star filled"></i>
                                                                                        <span>5.0</span>
                                                                                    </span>
                                                                                </label>
                                                                            </div>
                                                                        </li>
                                                                        <li>
                                                                            <div class="filter-checks">
                                                                                <label class="checkboxs">
                                                                                    <input type="checkbox">
                                                                                    <span class="checkmarks"></span>
                                                                                    <span class="rating">
                                                                                        <i
                                                                                            class="fa fa-star filled"></i>
                                                                                        <i
                                                                                            class="fa fa-star filled"></i>
                                                                                        <i
                                                                                            class="fa fa-star filled"></i>
                                                                                        <i
                                                                                            class="fa fa-star filled"></i>
                                                                                        <i class="fa fa-star"></i>
                                                                                        <span>4.0</span>
                                                                                    </span>
                                                                                </label>
                                                                            </div>
                                                                        </li>
                                                                        <li>
                                                                            <div class="filter-checks">
                                                                                <label class="checkboxs">
                                                                                    <input type="checkbox">
                                                                                    <span class="checkmarks"></span>
                                                                                    <span class="rating">
                                                                                        <i
                                                                                            class="fa fa-star filled"></i>
                                                                                        <i
                                                                                            class="fa fa-star filled"></i>
                                                                                        <i
                                                                                            class="fa fa-star filled"></i>
                                                                                        <i class="fa fa-star"></i>
                                                                                        <i class="fa fa-star"></i>
                                                                                        <span>3.0</span>
                                                                                    </span>
                                                                                </label>
                                                                            </div>
                                                                        </li>
                                                                        <li>
                                                                            <div class="filter-checks">
                                                                                <label class="checkboxs">
                                                                                    <input type="checkbox">
                                                                                    <span class="checkmarks"></span>
                                                                                    <span class="rating">
                                                                                        <i
                                                                                            class="fa fa-star filled"></i>
                                                                                        <i
                                                                                            class="fa fa-star filled"></i>
                                                                                        <i class="fa fa-star"></i>
                                                                                        <i class="fa fa-star"></i>
                                                                                        <i class="fa fa-star"></i>
                                                                                        <span>2.0</span>
                                                                                    </span>
                                                                                </label>
                                                                            </div>
                                                                        </li>
                                                                        <li>
                                                                            <div class="filter-checks">
                                                                                <label class="checkboxs">
                                                                                    <input type="checkbox">
                                                                                    <span class="checkmarks"></span>
                                                                                    <span class="rating">
                                                                                        <i
                                                                                            class="fa fa-star filled"></i>
                                                                                        <i class="fa fa-star"></i>
                                                                                        <i class="fa fa-star"></i>
                                                                                        <i class="fa fa-star"></i>
                                                                                        <i class="fa fa-star"></i>
                                                                                        <span>1.0</span>
                                                                                    </span>
                                                                                </label>
                                                                            </div>
                                                                        </li>
                                                                    </ul>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="filter-set-content">
                                                            <div class="filter-set-content-head">
                                                                <a href="#" class="collapsed" data-bs-toggle="collapse"
                                                                    data-bs-target="#collapseThree"
                                                                    aria-expanded="false"
                                                                    aria-controls="collapseThree">Tags</a>
                                                            </div>
                                                            <div class="filter-set-contents accordion-collapse collapse"
                                                                id="collapseThree" data-bs-parent="#accordionExample">
                                                                <div class="filter-content-list">
                                                                    <ul>
                                                                        <li>
                                                                            <div class="filter-checks">
                                                                                <label class="checkboxs">
                                                                                    <input type="checkbox" checked="">
                                                                                    <span class="checkmarks"></span>
                                                                                    Promotion
                                                                                </label>
                                                                            </div>
                                                                        </li>
                                                                        <li>
                                                                            <div class="filter-checks">
                                                                                <label class="checkboxs">
                                                                                    <input type="checkbox">
                                                                                    <span class="checkmarks"></span>
                                                                                    Rated
                                                                                </label>
                                                                            </div>
                                                                        </li>
                                                                        <li>
                                                                            <div class="filter-checks">
                                                                                <label class="checkboxs">
                                                                                    <input type="checkbox">
                                                                                    <span class="checkmarks"></span>
                                                                                    Rejected
                                                                                </label>
                                                                            </div>
                                                                        </li>
                                                                        <li>
                                                                            <div class="filter-checks">
                                                                                <label class="checkboxs">
                                                                                    <input type="checkbox">
                                                                                    <span class="checkmarks"></span>
                                                                                    Collab
                                                                                </label>
                                                                            </div>
                                                                        </li>
                                                                        <li>
                                                                            <div class="filter-checks">
                                                                                <label class="checkboxs">
                                                                                    <input type="checkbox">
                                                                                    <span class="checkmarks"></span>
                                                                                    Calls
                                                                                </label>
                                                                            </div>
                                                                        </li>
                                                                    </ul>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="filter-reset-btns">
                                                        <div class="row">
                                                            <div class="col-6">
                                                                <a href="#" class="btn btn-light">Reset</a>
                                                            </div>
                                                            <div class="col-6">
                                                                <a href="company-reports.php"
                                                                    class="btn btn-primary">Filter</a>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>


                                <div class="table-responsive custom-table">
                                    <table class="table" id="company_reports">
                                        <thead class="thead-light">
                                            <tr>
                                                <th class="no-sort">
                                                    <label class="checkboxs">
                                                        <input type="checkbox" id="select-all"><span
                                                            class="checkmarks"></span>
                                                    </label>
                                                </th>
                                                <th class="no-sort"></th>
                                                <th>Name</th>
                                                <th>Phone</th>
                                                <th>Email</th>
                                                <th>Location</th>
                                                <th>Owner</th>
                                                <th>Source </th>
                                                <th>Won Deals</th>
                                                <th>Lost Deals</th>
                                                <th>Date Created</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                        </tbody>
                                    </table>
                                </div>
                                <div class="row align-items-center">
                                    <div class="col-md-6">
                                        <div class="datatable-length"></div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="datatable-paginate"></div>
                                    </div>
                                </div>

                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>


        <div class="modal custom-modal fade" id="download_report" role="dialog">
            <div class="modal-dialog modal-dialog-centered" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Download Report</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"><span
                                aria-hidden="true">�</span></button>
                    </div>
                    <div class="modal-body">
                        <form action="#">
                            <div class="mb-3">
                                <label class="form-label">File Type <span class="text-danger">*</span></label>
                                <select class="select">
                                    <option>Download as PDF</option>
                                    <option>Download as Excel</option>
                                </select>
                            </div>
                            <div class="mb-3">
                                <h5>Filters</h5>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">File Type <span class="text-danger">*</span></label>
                                <select class="select">
                                    <option>All Fields</option>
                                    <option>Name</option>
                                    <option>Owner</option>
                                    <option>Location</option>
                                    <option>Phone</option>
                                    <option>Date Created</option>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Position<span class="text-danger">*</span></label>
                                <select class="select">
                                    <option>All Position</option>
                                    <option>Installer</option>
                                    <option>Senior Manager</option>
                                    <option>Test Engineer</option>
                                    <option>UI /UX Designer</option>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Source<span class="text-danger">*</span></label>
                                <select class="select">
                                    <option>All Source</option>
                                    <option>Google</option>
                                    <option>Campaigns </option>
                                    <option>Referrals</option>
                                    <option>Paid Social</option>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Select Year<span class="text-danger">*</span></label>
                                <select class="select">
                                    <option>2023</option>
                                    <option>2022</option>
                                    <option>2021</option>
                                </select>
                            </div>
                            <div class="col-lg-12 text-end modal-btn">
                                <button type="submit" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                                <button type="submit" class="btn btn-primary">Download Now</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>

    </div>


    <script src="assets/js/jquery-3.7.1.min.js" type="cf182c6a73aeaa0316110658-text/javascript"></script>

    <script src="assets/js/bootstrap.bundle.min.js" type="cf182c6a73aeaa0316110658-text/javascript"></script>

    <script src="assets/js/feather.min.js" type="cf182c6a73aeaa0316110658-text/javascript"></script>

    <script src="assets/js/jquery.slimscroll.min.js" type="cf182c6a73aeaa0316110658-text/javascript"></script>

    <script src="assets/js/jquery.dataTables.min.js" type="cf182c6a73aeaa0316110658-text/javascript"></script>
    <script src="assets/js/dataTables.bootstrap5.min.js" type="cf182c6a73aeaa0316110658-text/javascript"></script>

    <script src="assets/js/moment.min.js" type="cf182c6a73aeaa0316110658-text/javascript"></script>
    <script src="assets/plugins/daterangepicker/daterangepicker.js"
        type="cf182c6a73aeaa0316110658-text/javascript"></script>

    <script src="assets/js/bootstrap-datetimepicker.min.js" type="cf182c6a73aeaa0316110658-text/javascript"></script>

    <script src="assets/plugins/bootstrap-tagsinput/bootstrap-tagsinput.js"
        type="cf182c6a73aeaa0316110658-text/javascript"></script>

    <script src="assets/plugins/apexchart/apexcharts.min.js" type="cf182c6a73aeaa0316110658-text/javascript"></script>
    <script src="assets/plugins/apexchart/chart-data.js" type="cf182c6a73aeaa0316110658-text/javascript"></script>

    <script src="assets/plugins/select2/js/select2.min.js" type="cf182c6a73aeaa0316110658-text/javascript"></script>

    <script src="assets/js/jsonscript.js" type="cf182c6a73aeaa0316110658-text/javascript"></script>

    <script src="assets/js/script.js" type="cf182c6a73aeaa0316110658-text/javascript"></script>
    <script src="assets/cdn-cgi/scripts/7d0fa10a/cloudflare-static/rocket-loader.min.js"
        data-cf-settings="cf182c6a73aeaa0316110658-|49" defer=""></script>
</body>

</html>