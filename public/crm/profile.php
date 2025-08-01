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

    <script src="assets/js/theme-script.js" type="e8a68eec96b2708d73354b47-text/javascript"></script>

    <link rel="apple-touch-icon" sizes="180x180" href="assets/img/apple-touch-icon.png">

    <link rel="icon" href="assets/img/logo/networsys-logo.png" type="image/x-icon">
    <link rel="shortcut icon" type="image/x-icon" href="assets/img/logo/networsys-logo.png">

    <link rel="stylesheet" href="assets/css/bootstrap.min.css">

    <link rel="stylesheet" href="assets/plugins/tabler-icons/tabler-icons.css">

    <link rel="stylesheet" href="assets/plugins/fontawesome/css/fontawesome.min.css">
    <link rel="stylesheet" href="assets/plugins/fontawesome/css/all.min.css">

    <link rel="stylesheet" href="assets/css/feather.css">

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
                                <div class="col-sm-4">
                                    <h4 class="page-title">Settings</h4>
                                </div>
                                <div class="col-sm-8 text-sm-end">
                                    <div class="head-icons">
                                        <a href="profile.php" data-bs-toggle="tooltip" data-bs-placement="top"
                                            data-bs-original-title="Refresh"><i class="ti ti-refresh-dot"></i></a>
                                        <a href="javascript:void(0);" data-bs-toggle="tooltip" data-bs-placement="top"
                                            data-bs-original-title="Collapse" id="collapse-header"><i
                                                class="ti ti-chevrons-up"></i></a>
                                    </div>
                                </div>
                            </div>
                        </div>


                        <div class="card">
                            <div class="card-body pb-0 pt-2">
                                <ul class="nav nav-tabs nav-tabs-bottom">
                                    <li class="nav-item me-3">
                                        <a href="profile.php" class="nav-link px-0 active">
                                            <i class="ti ti-settings-cog me-2"></i>General Settings
                                        </a>
                                    </li>
                                    <!-- <li class="nav-item me-3">
                                        <a href="company-settings.php" class="nav-link px-0">
                                            <i class="ti ti-world-cog me-2"></i>Website Settings
                                        </a>
                                    </li>
                                    <li class="nav-item me-3">
                                        <a href="invoice-settings.php" class="nav-link px-0">
                                            <i class="ti ti-apps me-2"></i>App Settings
                                        </a>
                                    </li>
                                    <li class="nav-item me-3">
                                        <a href="email-settings.php" class="nav-link px-0">
                                            <i class="ti ti-device-laptop me-2"></i>System Settings
                                        </a>
                                    </li>
                                    <li class="nav-item me-3">
                                        <a href="payment-gateways.php" class="nav-link px-0">
                                            <i class="ti ti-moneybag me-2"></i>Financial Settings
                                        </a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="storage.php" class="nav-link px-0">
                                            <i class="ti ti-flag-cog me-2"></i>Other Settings
                                        </a>
                                    </li> -->
                                </ul>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-xl-3 col-lg-12 theiaStickySidebar">

                                <div class="card">
                                    <div class="card-body">
                                        <div class="settings-sidebar">
                                            <h4 class="fw-semibold mb-3">General Settings</h4>
                                            <div class="list-group list-group-flush settings-sidebar">
                                                <a href="profile.php" class="fw-medium active">Profile</a>
                                                <!-- <a href="security.php" class="fw-medium">Security</a>
                                                <a href="notifications.php" class="fw-medium">Notifications</a>
                                                <a href="connected-apps.php" class="fw-medium">Connected Apps</a> -->
                                            </div>
                                        </div>
                                    </div>
                                </div>

                            </div>
                            <div class="col-xl-9 col-lg-12">

                                <div class="card">
                                    <div class="card-body">
                                        <h4 class="fw-semibold mb-3">Profile Settings</h4>
                                        <form action="profile.php">
                                            <div class="border-bottom mb-3 pb-3">
                                                <h5 class="fw-semibold mb-1">Employee Information</h5>
                                                <p>Provide the information below</p>
                                            </div>
                                            <div class="mb-3">
                                                <div class="profile-upload">
                                                    <div class="profile-upload-img">
                                                        <span><i class="ti ti-photo"></i></span>
                                                        <img id="ImgPreview" src="assets/img/profiles/avatar-02.jpg"
                                                            alt="img" class="preview1">
                                                        <button type="button" id="removeImage1" class="profile-remove">
                                                            <i class="feather-x"></i>
                                                        </button>
                                                    </div>
                                                    <div class="profile-upload-content">
                                                        <label class="profile-upload-btn">
                                                            <i class="ti ti-file-broken"></i> Upload File
                                                            <input type="file" id="imag" class="input-img">
                                                        </label>
                                                        <p>JPG, GIF or PNG. Max size of 800K</p>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="border-bottom mb-3">
                                                <div class="row">
                                                    <div class="col-md-4">
                                                        <div class="mb-3">
                                                            <label class="form-label">
                                                                First Name <span class="text-danger">*</span>
                                                            </label>
                                                            <input type="text" class="form-control">
                                                        </div>
                                                    </div>
                                                    <div class="col-md-4">
                                                        <div class="mb-3">
                                                            <label class="form-label">
                                                                Last Name <span class="text-danger">*</span>
                                                            </label>
                                                            <input type="text" class="form-control">
                                                        </div>
                                                    </div>
                                                    <div class="col-md-4">
                                                        <div class="mb-3">
                                                            <label class="form-label">
                                                                User Name <span class="text-danger">*</span>
                                                            </label>
                                                            <input type="text" class="form-control">
                                                        </div>
                                                    </div>
                                                    <div class="col-md-4">
                                                        <div class="mb-3">
                                                            <label class="form-label">
                                                                Phone Number <span class="text-danger">*</span>
                                                            </label>
                                                            <input type="text" class="form-control">
                                                        </div>
                                                    </div>
                                                    <div class="col-md-4">
                                                        <div class="mb-3">
                                                            <label class="form-label">
                                                                Email <span class="text-danger">*</span>
                                                            </label>
                                                            <input type="text" class="form-control">
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="border-bottom mb-3 pb-3">
                                                <h5 class="fw-semibold mb-1">Address</h5>
                                                <p>Please enter the address details</p>
                                            </div>
                                            <div class="row">
                                                <div class="col-md-12">
                                                    <div class="mb-3">
                                                        <label class="form-label">
                                                            Address <span class="text-danger">*</span>
                                                        </label>
                                                        <input type="text" class="form-control">
                                                    </div>
                                                </div>
                                                <div class="col-lg-3 col-md-6">
                                                    <div class="mb-3">
                                                        <label class="form-label">
                                                            Country <span class="text-danger">*</span>
                                                        </label>
                                                        <input type="text" class="form-control">
                                                    </div>
                                                </div>
                                                <div class="col-lg-3 col-md-6">
                                                    <div class="mb-3">
                                                        <label class="form-label">
                                                            State / Province <span class="text-danger">*</span>
                                                        </label>
                                                        <input type="text" class="form-control">
                                                    </div>
                                                </div>
                                                <div class="col-lg-3 col-md-6">
                                                    <div class="mb-3">
                                                        <label class="form-label">
                                                            City <span class="text-danger">*</span>
                                                        </label>
                                                        <input type="text" class="form-control">
                                                    </div>
                                                </div>
                                                <div class="col-lg-3 col-md-6">
                                                    <div class="mb-3">
                                                        <label class="form-label">
                                                            Postal Code <span class="text-danger">*</span>
                                                        </label>
                                                        <input type="text" class="form-control">
                                                    </div>
                                                </div>
                                            </div>
                                            <div>
                                                <a href="#" class="btn btn-light me-2">Cancel</a>
                                                <button type="submit" class="btn btn-primary">Save Changes</button>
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

    </div>


    <script src="assets/js/jquery-3.7.1.min.js" type="e8a68eec96b2708d73354b47-text/javascript"></script>

    <script src="assets/js/bootstrap.bundle.min.js" type="e8a68eec96b2708d73354b47-text/javascript"></script>

    <script src="assets/js/feather.min.js" type="e8a68eec96b2708d73354b47-text/javascript"></script>

    <script src="assets/js/profile-upload.js" type="e8a68eec96b2708d73354b47-text/javascript"></script>

    <script src="assets/js/jquery.slimscroll.min.js" type="e8a68eec96b2708d73354b47-text/javascript"></script>

    <script src="assets/plugins/theia-sticky-sidebar/ResizeSensor.js"
        type="e8a68eec96b2708d73354b47-text/javascript"></script>
    <script src="assets/plugins/theia-sticky-sidebar/theia-sticky-sidebar.js"
        type="e8a68eec96b2708d73354b47-text/javascript"></script>

    <script src="assets/js/script.js" type="e8a68eec96b2708d73354b47-text/javascript"></script>
    <script src="assets/cdn-cgi/scripts/7d0fa10a/cloudflare-static/rocket-loader.min.js"
        data-cf-settings="e8a68eec96b2708d73354b47-|49" defer=""></script>
</body>

</html>