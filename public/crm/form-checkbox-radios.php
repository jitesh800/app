<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description"
        content="Streamline your business with our advanced CRM template. Easily integrate and customize to manage sales, support, and customer interactions efficiently. Perfect for any business size">
    <meta name="keywords"
        content="Advanced CRM template, customer relationship management, business CRM, sales optimization, customer support software, CRM integration, customizable CRM, business tools, enterprise CRM solutions">
    <meta name="author" content="Dreams Technologies">
    <meta name="robots" content="index, follow">

    <title>Form Checkbox Radios | CRMS - Advanced Bootstrap 5 Admin Template for Customer Management</title>

    <script src="assets/js/theme-script.js" type="bd8bf45f7c30c6a0d11af6db-text/javascript"></script>

    <link rel="apple-touch-icon" sizes="180x180" href="assets/img/apple-touch-icon.png">

    <link rel="icon" href="assets/img/favicon.png" type="image/x-icon">
    <link rel="shortcut icon" type="image/x-icon" href="assets/img/favicon.png">

    <link rel="stylesheet" href="assets/css/bootstrap.min.css">

    <link rel="stylesheet" href="assets/plugins/select2/css/select2.min.css">

    <link rel="stylesheet" href="assets/css/animate.css">

    <link rel="stylesheet" href="assets/plugins/tabler-icons/tabler-icons.css">

    <link rel="stylesheet" href="assets/css/dataTables.bootstrap5.min.css">

    <link rel="stylesheet" href="assets/plugins/fontawesome/css/fontawesome.min.css">
    <link rel="stylesheet" href="assets/plugins/fontawesome/css/all.min.css">

    <link rel="stylesheet" href="assets/css/style.css">
</head>

<body>
    <div id="global-loader">
        <div class="whirly-loader"> </div>
    </div>

    <div class="main-wrapper">

        <div class="header">

            <div class="header-left active">
                <a href="index.php" class="logo logo-normal">
                    <img src="assets/img/logo.svg" alt="Logo">
                    <img src="assets/img/white-logo.svg" class="white-logo" alt="Logo">
                </a>
                <a href="index.php" class="logo-small">
                    <img src="assets/img/logo-small.svg" alt="Logo">
                </a>
                <a id="toggle_btn" href="javascript:void(0);">
                    <i class="ti ti-arrow-bar-to-left"></i>
                </a>
            </div>

            <a id="mobile_btn" class="mobile_btn" href="#sidebar">
                <span class="bar-icon">
                    <span></span>
                    <span></span>
                    <span></span>
                </span>
            </a>
            <div class="header-user">
                <ul class="nav user-menu">

                    <li class="nav-item nav-search-inputs me-auto">
                        <div class="top-nav-search">
                            <a href="javascript:void(0);" class="responsive-search">
                                <i class="fa fa-search"></i>
                            </a>
                            <form action="#" class="dropdown">
                                <div class="searchinputs" id="dropdownMenuClickable">
                                    <input type="text" placeholder="Search">
                                    <div class="search-addon">
                                        <button type="submit"><i class="ti ti-command"></i></button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </li>


                    <li class="nav-item nav-list">
                        <ul class="nav">
                            <li class="dark-mode-list">
                                <a href="javascript:void(0);" id="dark-mode-toggle" class="dark-mode-toggle">
                                    <i class="ti ti-sun light-mode active"></i>
                                    <i class="ti ti-moon dark-mode"></i>
                                </a>
                            </li>
                            <li class="nav-item dropdown">
                                <a href="javascript:void(0);" class="btn btn-header-list" data-bs-toggle="dropdown">
                                    <i class="ti ti-layout-grid-add"></i>
                                </a>
                                <div class="dropdown-menu dropdown-menu-end menus-info">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <ul class="menu-list">
                                                <li>
                                                    <a href="contacts.php">
                                                        <div class="menu-details">
                                                            <span class="menu-list-icon bg-violet">
                                                                <i class="ti ti-user-up"></i>
                                                            </span>
                                                            <div class="menu-details-content">
                                                                <p>Contacts</p>
                                                                <span>Add New Contact</span>
                                                            </div>
                                                        </div>
                                                    </a>
                                                </li>
                                                <li>
                                                    <a href="pipeline.php">
                                                        <div class="menu-details">
                                                            <span class="menu-list-icon bg-green">
                                                                <i class="ti ti-timeline-event-exclamation"></i>
                                                            </span>
                                                            <div class="menu-details-content">
                                                                <p>Pipline</p>
                                                                <span>Add New Pipline</span>
                                                            </div>
                                                        </div>
                                                    </a>
                                                </li>
                                                <li>
                                                    <a href="activities.php">
                                                        <div class="menu-details">
                                                            <span class="menu-list-icon bg-pink">
                                                                <i class="ti ti-bounce-right"></i>
                                                            </span>
                                                            <div class="menu-details-content">
                                                                <p>Activities</p>
                                                                <span>Add New Activity</span>
                                                            </div>
                                                        </div>
                                                    </a>
                                                </li>
                                                <li>
                                                    <a href="analytics.php">
                                                        <div class="menu-details">
                                                            <span class="menu-list-icon bg-info">
                                                                <i class="ti ti-analyze"></i>
                                                            </span>
                                                            <div class="menu-details-content">
                                                                <p>Analytics</p>
                                                                <span>Shows All Information</span>
                                                            </div>
                                                        </div>
                                                    </a>
                                                </li>
                                                <li>
                                                    <a href="projects.php">
                                                        <div class="menu-details">
                                                            <span class="menu-list-icon bg-danger">
                                                                <i class="ti ti-atom-2"></i>
                                                            </span>
                                                            <div class="menu-details-content">
                                                                <p>Projects</p>
                                                                <span>Add New Project</span>
                                                            </div>
                                                        </div>
                                                    </a>
                                                </li>
                                            </ul>
                                        </div>
                                        <div class="col-md-6">
                                            <ul class="menu-list">
                                                <li>
                                                    <a href="deals.php">
                                                        <div class="menu-details">
                                                            <span class="menu-list-icon bg-info">
                                                                <i class="ti ti-medal"></i>
                                                            </span>
                                                            <div class="menu-details-content">
                                                                <p>Deals</p>
                                                                <span>Add New Deals</span>
                                                            </div>
                                                        </div>
                                                    </a>
                                                </li>
                                                <li>
                                                    <a href="leads.php">
                                                        <div class="menu-details">
                                                            <span class="menu-list-icon bg-secondary">
                                                                <i class="ti ti-chart-arcs"></i>
                                                            </span>
                                                            <div class="menu-details-content">
                                                                <p>Leads</p>
                                                                <span>Add New Leads</span>
                                                            </div>
                                                        </div>
                                                    </a>
                                                </li>
                                                <li>
                                                    <a href="companies.php">
                                                        <div class="menu-details">
                                                            <span class="menu-list-icon bg-tertiary">
                                                                <i class="ti ti-building-community"></i>
                                                            </span>
                                                            <div class="menu-details-content">
                                                                <p>Company</p>
                                                                <span>Add New Company</span>
                                                            </div>
                                                        </div>
                                                    </a>
                                                </li>
                                                <li>
                                                    <a href="tasks.php">
                                                        <div class="menu-details">
                                                            <span class="menu-list-icon bg-success">
                                                                <i class="ti ti-list-check"></i>
                                                            </span>
                                                            <div class="menu-details-content">
                                                                <p>Tasks</p>
                                                                <span>Add New Task</span>
                                                            </div>
                                                        </div>
                                                    </a>
                                                </li>
                                                <li>
                                                    <a href="campaign.php">
                                                        <div class="menu-details">
                                                            <span class="menu-list-icon bg-purple">
                                                                <i class="ti ti-brand-campaignmonitor"></i>
                                                            </span>
                                                            <div class="menu-details-content">
                                                                <p>Campaign</p>
                                                                <span>Add New Campaign</span>
                                                            </div>
                                                        </div>
                                                    </a>
                                                </li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                            </li>
                            <li class="nav-item">
                                <a href="faq.php" class="btn btn-help">
                                    <i class="ti ti-help-hexagon"></i>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="lead-reports.php" class="btn btn-chart-pie">
                                    <i class="ti ti-chart-pie"></i>
                                </a>
                            </li>
                        </ul>
                    </li>


                    <li class="nav-item nav-item-email nav-item-box">
                        <a href="email.php">
                            <i class="ti ti-message-circle-exclamation"></i>
                            <span class="badge rounded-pill">14</span>
                        </a>
                    </li>


                    <li class="nav-item dropdown nav-item-box">
                        <a href="javascript:void(0);" class="nav-link" data-bs-toggle="dropdown">
                            <i class="ti ti-bell"></i>
                            <span class="badge rounded-pill">13</span>
                        </a>
                        <div class="dropdown-menu dropdown-menu-end notification-dropdown">
                            <div class="topnav-dropdown-header">
                                <h4 class="notification-title">Notifications</h4>
                            </div>
                            <div class="noti-content">
                                <ul class="notification-list">
                                    <li class="notification-message">
                                        <a href="activities.php">
                                            <div class="media d-flex">
                                                <span class="avatar flex-shrink-0">
                                                    <img src="assets/img/profiles/avatar-02.jpg" alt="Profile">
                                                    <span class="badge badge-info rounded-pill"></span>
                                                </span>
                                                <div class="media-body flex-grow-1">
                                                    <p class="noti-details">Ray Arnold left 6 comments on Isla Nublar
                                                        SOC2 compliance report</p>
                                                    <p class="noti-time">Last Wednesday at 9:42 am</p>
                                                </div>
                                            </div>
                                        </a>
                                    </li>
                                    <li class="notification-message">
                                        <a href="activities.php">
                                            <div class="media d-flex">
                                                <span class="avatar flex-shrink-0">
                                                    <img src="assets/img/profiles/avatar-03.jpg" alt="Profile">
                                                </span>
                                                <div class="media-body flex-grow-1">
                                                    <p class="noti-details">Denise Nedry replied to Anna Srzand</p>
                                                    <p class="noti-sub-details">�Oh, I finished de-bugging the phones,
                                                        but the system's compiling for eighteen minutes, or twenty. So,
                                                        some minor systems may go on and off for a while.�</p>
                                                    <p class="noti-time">Last Wednesday at 9:42 am</p>
                                                </div>
                                            </div>
                                        </a>
                                    </li>
                                    <li class="notification-message">
                                        <a href="activities.php">
                                            <div class="media d-flex">
                                                <span class="avatar flex-shrink-0">
                                                    <img alt="" src="assets/img/profiles/avatar-06.jpg">
                                                </span>
                                                <div class="media-body flex-grow-1">
                                                    <p class="noti-details">John Hammond attached a file to Isla Nublar
                                                        SOC2 compliance report</p>
                                                    <div class="noti-pdf">
                                                        <div class="noti-pdf-icon">
                                                            <span><i class="ti ti-chart-pie"></i></span>
                                                        </div>
                                                        <div class="noti-pdf-text">
                                                            <p>EY_review.pdf</p>
                                                            <span>2mb</span>
                                                        </div>
                                                    </div>
                                                    <p class="noti-time">Last Wednesday at 9:42 am</p>
                                                </div>
                                            </div>
                                        </a>
                                    </li>
                                </ul>
                            </div>
                            <div class="topnav-dropdown-footer">
                                <a href="activities.php" class="view-link">View all</a>
                                <a href="javascript:void(0);" class="clear-link">Clear all</a>
                            </div>
                        </div>
                    </li>


                    <li class="nav-item dropdown has-arrow main-drop">
                        <a href="javascript:void(0);" class="nav-link userset" data-bs-toggle="dropdown">
                            <span class="user-info">
                                <span class="user-letter">
                                    <img src="assets/img/profiles/avatar-20.jpg" alt="Profile">
                                </span>
                                <span class="badge badge-success rounded-pill"></span>
                            </span>
                        </a>
                        <div class="dropdown-menu menu-drop-user">
                            <div class="profilename">
                                <a class="dropdown-item" href="index.php">
                                    <i class="ti ti-layout-2"></i> Dashboard
                                </a>
                                <a class="dropdown-item" href="profile.php">
                                    <i class="ti ti-user-pin"></i> My Profile
                                </a>
                                <a class="dropdown-item" href="login.php">
                                    <i class="ti ti-lock"></i> Logout
                                </a>
                            </div>
                        </div>
                    </li>

                </ul>
            </div>

            <div class="dropdown mobile-user-menu">
                <a href="javascript:void(0);" class="nav-link dropdown-toggle" data-bs-toggle="dropdown"
                    aria-expanded="false"><i class="fa fa-ellipsis-v"></i></a>
                <div class="dropdown-menu">
                    <a class="dropdown-item" href="index.php">
                        <i class="ti ti-layout-2"></i> Dashboard
                    </a>
                    <a class="dropdown-item" href="profile.php">
                        <i class="ti ti-user-pin"></i> My Profile
                    </a>
                    <a class="dropdown-item" href="login.php">
                        <i class="ti ti-lock"></i> Logout
                    </a>
                </div>
            </div>

        </div>


        <div class="sidebar" id="sidebar">
            <div class="sidebar-inner slimscroll">
                <div id="sidebar-menu" class="sidebar-menu">
                    <ul>
                        <li class="clinicdropdown">
                            <a href="profile.php">
                                <img src="assets/img/profiles/avatar-14.jpg" class="img-fluid" alt="Profile">
                                <div class="user-names">
                                    <h5>Adrian Davies</h5>
                                    <h6>Tech Lead</h6>
                                </div>
                            </a>
                        </li>
                    </ul>
                    <ul>
                        <li>
                            <h6 class="submenu-hdr">Main Menu</h6>
                            <ul>
                                <li class="submenu">
                                    <a href="javascript:void(0);">
                                        <i class="ti ti-layout-2"></i><span>Dashboard</span><span
                                            class="menu-arrow"></span>
                                    </a>
                                    <ul>
                                        <li><a href="index.php">Deals Dashboard</a></li>
                                        <li><a href="leads-dashboard.php">Leads Dashboard</a></li>
                                        <li><a href="project-dashboard.php">Project Dashboard</a></li>
                                    </ul>
                                </li>
                                <li class="submenu">
                                    <a href="javascript:void(0);"><i
                                            class="ti ti-brand-airtable"></i><span>Application</span><span
                                            class="menu-arrow"></span></a>
                                    <ul>
                                        <li><a href="chat.php">Chat</a></li>
                                        <li class="submenu submenu-two">
                                            <a href="javascript:void(0);">Call<span
                                                    class="menu-arrow inside-submenu"></span></a>
                                            <ul>
                                                <li><a href="video-call.php">Video Call</a></li>
                                                <li><a href="audio-call.php">Audio Call</a></li>
                                                <li><a href="call-history.php">Call History</a></li>
                                            </ul>
                                        </li>
                                        <li><a href="calendar.php">Calendar</a></li>
                                        <li><a href="email.php">Email</a></li>
                                        <li><a href="todo.php">To Do</a></li>
                                        <li><a href="notes.php">Notes</a></li>
                                        <li><a href="file-manager.php">File Manager</a></li>
                                    </ul>
                                </li>
                            </ul>
                        </li>
                        <li>
                            <h6 class="submenu-hdr">CRM</h6>
                            <ul>
                                <li>
                                    <a href="contacts.php"><i class="ti ti-user-up"></i><span>Contacts</span></a>
                                </li>
                                <li>
                                    <a href="companies.php"><i
                                            class="ti ti-building-community"></i><span>Companies</span></a>
                                </li>
                                <li>
                                    <a href="deals.php"><i class="ti ti-medal"></i><span>Deals</span></a>
                                </li>
                                <li>
                                    <a href="leads.php"><i class="ti ti-chart-arcs"></i><span>Leads</span></a>
                                </li>
                                <li>
                                    <a href="pipeline.php"><i
                                            class="ti ti-timeline-event-exclamation"></i><span>Pipeline</span></a>
                                </li>
                                <li>
                                    <a href="campaign.php"><i
                                            class="ti ti-brand-campaignmonitor"></i><span>Campaign</span></a>
                                </li>
                                <li>
                                    <a href="projects.php"><i class="ti ti-atom-2"></i><span>Projects</span></a>
                                </li>
                                <li>
                                    <a href="tasks.php"><i class="ti ti-list-check"></i><span>Tasks</span></a>
                                </li>
                                <li>
                                    <a href="proposals.php"><i class="ti ti-file-star"></i><span>Proposals</span></a>
                                </li>
                                <li>
                                    <a href="contracts.php"><i class="ti ti-file-check"></i><span>Contracts</span></a>
                                </li>
                                <li>
                                    <a href="estimations.php"><i
                                            class="ti ti-file-report"></i><span>Estimations</span></a>
                                </li>
                                <li>
                                    <a href="invoices.php"><i class="ti ti-file-invoice"></i><span>Invoices</span></a>
                                </li>
                                <li>
                                    <a href="payments.php"><i class="ti ti-report-money"></i><span>Payments</span></a>
                                </li>
                                <li>
                                    <a href="analytics.php"><i class="ti ti-chart-bar"></i><span>Analytics</span></a>
                                </li>
                                <li>
                                    <a href="activities.php"><i
                                            class="ti ti-bounce-right"></i><span>Activities</span></a>
                                </li>
                            </ul>
                        </li>
                        <li>
                            <h6 class="submenu-hdr">Reports</h6>
                            <ul>
                                <li class="submenu">
                                    <a href="javascript:void(0);">
                                        <i class="ti ti-file-invoice"></i><span>Reports</span><span
                                            class="menu-arrow"></span>
                                    </a>
                                    <ul>
                                        <li><a href="lead-reports.php">Lead Reports</a></li>
                                        <li><a href="deal-reports.php">Deal Reports</a></li>
                                        <li><a href="contact-reports.php">Contact Reports</a></li>
                                        <li><a href="company-reports.php">Company Reports</a></li>
                                        <li><a href="project-reports.php">Project Reports</a></li>
                                        <li><a href="task-reports.php">Task Reports</a></li>
                                    </ul>
                                </li>
                            </ul>
                        </li>
                        <li>
                            <h6 class="submenu-hdr">CRM Settings</h6>
                            <ul>
                                <li><a href="sources.php"><i class="ti ti-artboard"></i><span>Sources</span></a></li>
                                <li><a href="lost-reason.php"><i class="ti ti-message-exclamation"></i><span>Lost
                                            Reason</span></a></li>
                                <li><a href="contact-stage.php"><i class="ti ti-steam"></i><span>Contact
                                            Stage</span></a></li>
                                <li><a href="industry.php"><i
                                            class="ti ti-building-factory"></i><span>Industry</span></a></li>
                                <li><a href="calls.php"><i class="ti ti-phone-check"></i><span>Calls</span></a></li>
                            </ul>
                        </li>
                        <li>
                            <h6 class="submenu-hdr">User Management</h6>
                            <ul>
                                <li><a href="manage-users.php"><i class="ti ti-users"></i><span>Manage Users</span></a>
                                </li>
                                <li><a href="roles-permissions.php"><i class="ti ti-navigation-cog"></i><span>Roles &
                                            Permissions</span></a></li>
                                <li><a href="delete-request.php"><i class="ti ti-flag-question"></i><span>Delete
                                            Request</span></a></li>
                            </ul>
                        </li>
                        <li>
                            <h6 class="submenu-hdr">Membership</h6>
                            <ul>
                                <li class="submenu">
                                    <a href="javascript:void(0);">
                                        <i class="ti ti-file-invoice"></i><span>Membership</span><span
                                            class="menu-arrow"></span>
                                    </a>
                                    <ul>
                                        <li><a href="membership-plans.php">Membership Plans</a></li>
                                        <li><a href="membership-addons.php">Membership Addons</a></li>
                                        <li><a href="membership-transactions.php">Transactions</a></li>
                                    </ul>
                                </li>
                            </ul>
                        </li>
                        <li>
                            <h6 class="submenu-hdr">Content</h6>
                            <ul>
                                <li><a href="pages.php"><i class="ti ti-page-break"></i><span>Pages</span></a></li>
                                <li class="submenu">
                                    <a href="javascript:void(0);">
                                        <i class="ti ti-map-pin-pin"></i><span>Location</span><span
                                            class="menu-arrow"></span>
                                    </a>
                                    <ul>
                                        <li><a href="countries.php">Countries</a></li>
                                        <li><a href="states.php">States</a></li>
                                        <li><a href="cities.php">Cities</a></li>
                                    </ul>
                                </li>
                                <li><a href="testimonials.php"><i class="ti ti-quote"></i><span>Testimonials</span></a>
                                </li>
                                <li><a href="faq.php"><i class="ti ti-question-mark"></i><span>FAQ</span></a></li>
                            </ul>
                        </li>
                        <li>
                            <h6 class="submenu-hdr">Support</h6>
                            <ul>
                                <li><a href="contact-messages.php"><i class="ti ti-page-break"></i><span>Contact
                                            Messages</span></a></li>
                                <li><a href="tickets.php"><i class="ti ti-ticket"></i><span>Tickets</span></a></li>
                            </ul>
                        </li>
                        <li>
                            <h6 class="submenu-hdr">Settings</h6>
                            <ul>
                                <li class="submenu">
                                    <a href="javascript:void(0);">
                                        <i class="ti ti-settings-cog"></i><span>General Settings</span><span
                                            class="menu-arrow"></span>
                                    </a>
                                    <ul>
                                        <li><a href="profile.php">Profile</a></li>
                                        <li><a href="security.php">Security</a></li>
                                        <li><a href="notifications.php">Notifications</a></li>
                                        <li><a href="connected-apps.php">Connected Apps</a></li>
                                    </ul>
                                </li>
                                <li class="submenu">
                                    <a href="javascript:void(0);">
                                        <i class="ti ti-world-cog"></i><span>Website Settings</span><span
                                            class="menu-arrow"></span>
                                    </a>
                                    <ul>
                                        <li><a href="company-settings.php">Company Settings</a></li>
                                        <li><a href="localization.php">Localization</a></li>
                                        <li><a href="prefixes.php">Prefixes</a></li>
                                        <li><a href="preference.php">Preference</a></li>
                                        <li><a href="appearance.php">Appearance</a></li>
                                        <li><a href="language.php">Language</a></li>
                                    </ul>
                                </li>
                                <li class="submenu">
                                    <a href="javascript:void(0);">
                                        <i class="ti ti-apps"></i><span>App Settings</span><span
                                            class="menu-arrow"></span>
                                    </a>
                                    <ul>
                                        <li><a href="invoice-settings.php">Invoice Settings</a></li>
                                        <li><a href="printers.php">Printers</a></li>
                                        <li><a href="custom-fields.php">Custom Fields</a></li>
                                    </ul>
                                </li>
                                <li class="submenu">
                                    <a href="javascript:void(0);">
                                        <i class="ti ti-device-laptop"></i><span>System Settings</span><span
                                            class="menu-arrow"></span>
                                    </a>
                                    <ul>
                                        <li><a href="email-settings.php">Email Settings</a></li>
                                        <li><a href="sms-gateways.php">SMS Gateways</a></li>
                                        <li><a href="gdpr-cookies.php">GDPR Cookies</a></li>
                                    </ul>
                                </li>
                                <li class="submenu">
                                    <a href="javascript:void(0);">
                                        <i class="ti ti-moneybag"></i><span>Financial Settings</span><span
                                            class="menu-arrow"></span>
                                    </a>
                                    <ul>
                                        <li><a href="payment-gateways.php">Payment Gateways</a></li>
                                        <li><a href="bank-accounts.php">Bank Accounts</a></li>
                                        <li><a href="tax-rates.php">Tax Rates</a></li>
                                        <li><a href="currencies.php">Currencies</a></li>
                                    </ul>
                                </li>
                                <li class="submenu">
                                    <a href="javascript:void(0);">
                                        <i class="ti ti-flag-cog"></i><span>Other Settings</span><span
                                            class="menu-arrow"></span>
                                    </a>
                                    <ul>
                                        <li><a href="storage.php">Storage</a></li>
                                        <li><a href="ban-ip-address.php">Ban IP Address</a></li>
                                    </ul>
                                </li>
                            </ul>
                        </li>
                        <li>
                            <h6 class="submenu-hdr">Pages</h6>
                            <ul>
                                <li class="submenu">
                                    <a href="javascript:void(0);">
                                        <i class="ti ti-lock-square-rounded"></i><span>Authentication</span><span
                                            class="menu-arrow"></span>
                                    </a>
                                    <ul>
                                        <li><a href="login.php">Login</a></li>
                                        <li><a href="register.php">Register</a></li>
                                        <li><a href="forgot-password.php">Forgot Password</a></li>
                                        <li><a href="reset-password.php">Reset Password</a></li>
                                        <li><a href="email-verification.php">Email Verification</a></li>
                                        <li><a href="two-step-verification.php">2 Step Verification</a></li>
                                        <li><a href="lock-screen.php">Lock Screen</a></li>
                                    </ul>
                                </li>
                                <li class="submenu">
                                    <a href="javascript:void(0);">
                                        <i class="ti ti-error-404"></i><span>Error Pages</span><span
                                            class="menu-arrow"></span>
                                    </a>
                                    <ul>
                                        <li><a href="error-404.php">404 Error</a></li>
                                        <li><a href="error-500.php">500 Error</a></li>
                                    </ul>
                                </li>
                                <li><a href="blank-page.php"><i class="ti ti-apps"></i><span>Blank Page</span></a></li>
                                <li><a href="coming-soon.php"><i class="ti ti-device-laptop"></i><span>Coming
                                            Soon</span></a></li>
                                <li><a href="under-maintenance.php"><i class="ti ti-moneybag"></i><span>Under
                                            Maintenance</span></a></li>
                            </ul>
                        </li>
                        <li>
                            <h6 class="submenu-hdr">UI Interface</h6>
                            <ul>
                                <li class="submenu">
                                    <a href="javascript:void(0);">
                                        <i class="ti ti-adjustments-check"></i><span>Base UI</span><span
                                            class="menu-arrow"></span>
                                    </a>
                                    <ul>
                                        <li><a href="ui-alerts.php">Alerts</a></li>
                                        <li><a href="ui-accordion.php">Accordion</a></li>
                                        <li><a href="ui-avatar.php">Avatar</a></li>
                                        <li><a href="ui-badges.php">Badges</a></li>
                                        <li><a href="ui-borders.php">Border</a></li>
                                        <li><a href="ui-buttons.php">Buttons</a></li>
                                        <li><a href="ui-buttons-group.php">Button Group</a></li>
                                        <li><a href="ui-breadcrumb.php">Breadcrumb</a></li>
                                        <li><a href="ui-cards.php">Card</a></li>
                                        <li><a href="ui-carousel.php">Carousel</a></li>
                                        <li><a href="ui-colors.php">Colors</a></li>
                                        <li><a href="ui-dropdowns.php">Dropdowns</a></li>
                                        <li><a href="ui-grid.php">Grid</a></li>
                                        <li><a href="ui-images.php">Images</a></li>
                                        <li><a href="ui-lightbox.php">Lightbox</a></li>
                                        <li><a href="ui-media.php">Media</a></li>
                                        <li><a href="ui-modals.php">Modals</a></li>
                                        <li><a href="ui-offcanvas.php">Offcanvas</a></li>
                                        <li><a href="ui-pagination.php">Pagination</a></li>
                                        <li><a href="ui-popovers.php">Popovers</a></li>
                                        <li><a href="ui-progress.php">Progress</a></li>
                                        <li><a href="ui-placeholders.php">Placeholders</a></li>
                                        <li><a href="ui-rangeslider.php">Range Slider</a></li>
                                        <li><a href="ui-spinner.php">Spinner</a></li>
                                        <li><a href="ui-sweetalerts.php">Sweet Alerts</a></li>
                                        <li><a href="ui-nav-tabs.php">Tabs</a></li>
                                        <li><a href="ui-toasts.php">Toasts</a></li>
                                        <li><a href="ui-tooltips.php">Tooltips</a></li>
                                        <li><a href="ui-typography.php">Typography</a></li>
                                        <li><a href="ui-video.php">Video</a></li>
                                    </ul>
                                </li>
                                <li class="submenu">
                                    <a href="javascript:void(0);">
                                        <i class="ti ti-box-align-bottom"></i><span>Advanced UI</span><span
                                            class="menu-arrow"></span>
                                    </a>
                                    <ul>
                                        <li><a href="ui-ribbon.php">Ribbon</a></li>
                                        <li><a href="ui-clipboard.php">Clipboard</a></li>
                                        <li><a href="ui-drag-drop.php">Drag & Drop</a></li>
                                        <li><a href="ui-rangeslider.php">Range Slider</a></li>
                                        <li><a href="ui-rating.php">Rating</a></li>
                                        <li><a href="ui-text-editor.php">Text Editor</a></li>
                                        <li><a href="ui-counter.php">Counter</a></li>
                                        <li><a href="ui-scrollbar.php">Scrollbar</a></li>
                                        <li><a href="ui-stickynote.php">Sticky Note</a></li>
                                        <li><a href="ui-timeline.php">Timeline</a></li>
                                    </ul>
                                </li>
                                <li class="submenu">
                                    <a href="javascript:void(0);"><i class="ti ti-chart-donut-2"></i>
                                        <span>Charts</span><span class="menu-arrow"></span>
                                    </a>
                                    <ul>
                                        <li><a href="chart-apex.php">Apex Charts</a></li>
                                        <li><a href="chart-c3.php">Chart C3</a></li>
                                        <li><a href="chart-js.php">Chart Js</a></li>
                                        <li><a href="chart-morris.php">Morris Charts</a></li>
                                        <li><a href="chart-flot.php">Flot Charts</a></li>
                                        <li><a href="chart-peity.php">Peity Charts</a></li>
                                    </ul>
                                </li>
                                <li class="submenu">
                                    <a href="javascript:void(0);"><i class="ti ti-icons"></i>
                                        <span>Icons</span><span class="menu-arrow"></span>
                                    </a>
                                    <ul>
                                        <li><a href="icon-fontawesome.php">Fontawesome Icons</a></li>
                                        <li><a href="icon-feather.php">Feather Icons</a></li>
                                        <li><a href="icon-ionic.php">Ionic Icons</a></li>
                                        <li><a href="icon-material.php">Material Icons</a></li>
                                        <li><a href="icon-pe7.php">Pe7 Icons</a></li>
                                        <li><a href="icon-simpleline.php">Simpleline Icons</a></li>
                                        <li><a href="icon-themify.php">Themify Icons</a></li>
                                        <li><a href="icon-weather.php">Weather Icons</a></li>
                                        <li><a href="icon-typicon.php">Typicon Icons</a></li>
                                        <li><a href="icon-flag.php">Flag Icons</a></li>
                                    </ul>
                                </li>
                                <li class="submenu">
                                    <a href="javascript:void(0);" class="subdrop active">
                                        <i class="ti ti-forms"></i><span>Forms</span><span class="menu-arrow"></span>
                                    </a>
                                    <ul>
                                        <li class="submenu submenu-two">
                                            <a href="javascript:void(0);" class="subdrop active">Form Elements<span
                                                    class="menu-arrow inside-submenu"></span></a>
                                            <ul>
                                                <li><a href="form-basic-inputs.php">Basic Inputs</a></li>
                                                <li><a href="form-checkbox-radios.php" class="active">Checkbox &
                                                        Radios</a></li>
                                                <li><a href="form-input-groups.php">Input Groups</a></li>
                                                <li><a href="form-grid-gutters.php">Grid & Gutters</a></li>
                                                <li><a href="form-select.php">Form Select</a></li>
                                                <li><a href="form-mask.php">Input Masks</a></li>
                                                <li><a href="form-fileupload.php">File Uploads</a></li>
                                            </ul>
                                        </li>
                                        <li class="submenu submenu-two">
                                            <a href="javascript:void(0);">Layouts<span
                                                    class="menu-arrow inside-submenu"></span></a>
                                            <ul>
                                                <li><a href="form-horizontal.php">Horizontal Form</a></li>
                                                <li><a href="form-vertical.php">Vertical Form</a></li>
                                                <li><a href="form-floating-labels.php">Floating Labels</a></li>
                                            </ul>
                                        </li>
                                        <li><a href="form-validation.php">Form Validation</a></li>
                                        <li><a href="form-select2.php">Select2</a></li>
                                        <li><a href="form-wizard.php">Form Wizard</a></li>
                                    </ul>
                                </li>
                                <li class="submenu">
                                    <a href="javascript:void(0);"><i class="ti ti-table"></i><span>Tables</span><span
                                            class="menu-arrow"></span></a>
                                    <ul>
                                        <li><a href="tables-basic.php">Basic Tables </a></li>
                                        <li><a href="data-tables.php">Data Table </a></li>
                                    </ul>
                                </li>
                            </ul>
                        </li>
                        <li>
                            <h6 class="submenu-hdr">Help</h6>
                            <ul>
                                <li><a href="javascript:void(0);"><i
                                            class="ti ti-file-type-doc"></i><span>Documentation</span></a></li>
                                <li><a href="javascript:void(0);"><i class="ti ti-arrow-capsule"></i><span>Changelog
                                            v2.2</span></a></li>
                                <li class="submenu">
                                    <a href="javascript:void(0);"><i class="ti ti-brand-databricks"></i><span>Multi
                                            Level</span><span class="menu-arrow"></span></a>
                                    <ul>
                                        <li><a href="javascript:void(0);">Level 1.1</a></li>
                                        <li class="submenu submenu-two"><a href="javascript:void(0);">Level 1.2<span
                                                    class="menu-arrow inside-submenu"></span></a>
                                            <ul>
                                                <li><a href="javascript:void(0);">Level 2.1</a></li>
                                                <li class="submenu submenu-two submenu-three"><a
                                                        href="javascript:void(0);">Level 2.2<span
                                                            class="menu-arrow inside-submenu inside-submenu-two"></span></a>
                                                    <ul>
                                                        <li><a href="javascript:void(0);">Level 3.1</a></li>
                                                        <li><a href="javascript:void(0);">Level 3.2</a></li>
                                                    </ul>
                                                </li>
                                            </ul>
                                        </li>
                                    </ul>
                                </li>
                            </ul>
                        </li>
                    </ul>
                </div>
            </div>
        </div>

        <div class="page-wrapper cardhead">
            <div class="content container-fluid">

                <div class="page-header">
                    <div class="row">
                        <div class="col">
                            <h3 class="page-title">Checks & Radios</h3>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-xl-6">
                        <div class="card">
                            <div class="card-header justify-content-between">
                                <h5 class="card-title">Checkbox</h5>
                            </div>
                            <div class="card-body">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" value="" id="flexCheckDefault">
                                    <label class="form-check-label" for="flexCheckDefault">
                                        Default checkbox
                                    </label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" value="" id="flexCheckChecked"
                                        checked="">
                                    <label class="form-check-label" for="flexCheckChecked">
                                        Checked checkbox
                                    </label>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-6">
                        <div class="card">
                            <div class="card-header justify-content-between">
                                <h5 class="card-title">Disabled</h5>
                            </div>
                            <div class="card-body">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" value="" id="flexCheckDisabled"
                                        disabled="">
                                    <label class="form-check-label" for="flexCheckDisabled">
                                        Disabled checkbox
                                    </label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" value=""
                                        id="flexCheckCheckedDisabled" checked="" disabled="">
                                    <label class="form-check-label" for="flexCheckCheckedDisabled">
                                        Disabled checked checkbox
                                    </label>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-6">
                        <div class="card">
                            <div class="card-header justify-content-between">
                                <h5 class="card-title">Radios</h5>
                            </div>
                            <div class="card-body">
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="flexRadioDefault"
                                        id="flexRadioDefault1">
                                    <label class="form-check-label" for="flexRadioDefault1">
                                        Default radio
                                    </label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="flexRadioDefault"
                                        id="flexRadioDefault2" checked="">
                                    <label class="form-check-label" for="flexRadioDefault2">
                                        Default checked radio
                                    </label>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-6">
                        <div class="card">
                            <div class="card-header justify-content-between">
                                <h5 class="card-title">Radios</h5>
                            </div>
                            <div class="card-body">
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="flexRadioDisabled"
                                        id="flexRadioDisabled" disabled="">
                                    <label class="form-check-label" for="flexRadioDisabled">
                                        Disabled radio
                                    </label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="flexRadioDisabled"
                                        id="flexRadioCheckedDisabled" checked="" disabled="">
                                    <label class="form-check-label" for="flexRadioCheckedDisabled">
                                        Disabled checked radio
                                    </label>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-6">
                        <div class="card">
                            <div class="card-header justify-content-between">
                                <h5 class="card-title">Default (stacked)</h5>
                            </div>
                            <div class="card-body">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" value="" id="defaultCheck1">
                                    <label class="form-check-label" for="defaultCheck1">
                                        Default checkbox
                                    </label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" value="" id="defaultCheck2"
                                        disabled="">
                                    <label class="form-check-label" for="defaultCheck2">
                                        Disabled checkbox
                                    </label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="exampleRadios"
                                        id="exampleRadios1" value="option1" checked="">
                                    <label class="form-check-label" for="exampleRadios1">
                                        Default radio
                                    </label>
                                </div>
                                <div class="form-check mb-0">
                                    <input class="form-check-input" type="radio" name="exampleRadios"
                                        id="exampleRadios3" value="option3" disabled="">
                                    <label class="form-check-label" for="exampleRadios3">
                                        Disabled radio
                                    </label>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-6">
                        <div class="card">
                            <div class="card-header justify-content-between">
                                <h5 class="card-title">Switches</h5>
                            </div>
                            <div class="card-body">
                                <div class="form-check form-switch">
                                    <input class="form-check-input" type="checkbox" role="switch"
                                        id="flexSwitchCheckDefault">
                                    <label class="form-check-label" for="flexSwitchCheckDefault">Default switch
                                        checkbox input</label>
                                </div>
                                <div class="form-check form-switch">
                                    <input class="form-check-input" type="checkbox" role="switch"
                                        id="flexSwitchCheckChecked" checked="">
                                    <label class="form-check-label" for="flexSwitchCheckChecked">Checked switch
                                        checkbox input</label>
                                </div>
                                <div class="form-check form-switch">
                                    <input class="form-check-input" type="checkbox" role="switch"
                                        id="flexSwitchCheckDisabled" disabled="">
                                    <label class="form-check-label" for="flexSwitchCheckDisabled">Disabled
                                        switch
                                        checkbox input</label>
                                </div>
                                <div class="form-check form-switch mb-0">
                                    <input class="form-check-input" type="checkbox" role="switch"
                                        id="flexSwitchCheckCheckedDisabled" checked="" disabled="">
                                    <label class="form-check-label" for="flexSwitchCheckCheckedDisabled">Disabled
                                        checked switch checkbox input</label>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-xxl-4 col-xl-12 col-lg-12 col-md-12 col-sm-12">
                        <div class="card">
                            <div class="card-header justify-content-between">
                                <div class="card-title">
                                    Checkbox Sizes
                                </div>
                            </div>
                            <div class="card-body d-sm-flex align-items-center justify-content-between">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" value="" id="checkebox-sm"
                                        checked="">
                                    <label class="form-check-label" for="checkebox-sm">
                                        Default
                                    </label>
                                </div>
                                <div class="form-check form-check-md d-flex align-items-center">
                                    <input class="form-check-input" type="checkbox" value="" id="checkebox-md"
                                        checked="">
                                    <label class="form-check-label" for="checkebox-md">
                                        Medium
                                    </label>
                                </div>
                                <div class="form-check form-check-lg d-flex align-items-center">
                                    <input class="form-check-input" type="checkbox" value="" id="checkebox-lg"
                                        checked="">
                                    <label class="form-check-label" for="checkebox-lg">
                                        Large
                                    </label>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-xxl-4 col-xl-12 col-lg-12 col-md-12 col-sm-12">
                        <div class="card">
                            <div class="card-header justify-content-between">
                                <div class="card-title">
                                    Radio Sizes
                                </div>
                            </div>
                            <div class="card-body d-sm-flex align-items-center justify-content-between">
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="Radio" id="Radio-sm">
                                    <label class="form-check-label" for="Radio-sm">
                                        Default
                                    </label>
                                </div>
                                <div class="form-check form-check-md">
                                    <input class="form-check-input" type="radio" name="Radio" id="Radio-md">
                                    <label class="form-check-label" for="Radio-md">
                                        Medium
                                    </label>
                                </div>
                                <div class="form-check form-check-lg">
                                    <input class="form-check-input" type="radio" name="Radio" id="Radio-lg" checked="">
                                    <label class="form-check-label" for="Radio-lg">
                                        Large
                                    </label>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-xxl-4 col-xl-12 col-lg-12 col-md-12 col-sm-12">
                        <div class="card">
                            <div class="card-header justify-content-between">
                                <div class="card-title">
                                    Switch Sizes
                                </div>
                            </div>
                            <div class="card-body d-sm-flex align-item-center justify-content-between">
                                <div class="form-check form-switch">
                                    <input class="form-check-input" type="checkbox" role="switch" id="switch-sm">
                                    <label class="form-check-label" for="switch-sm">Default</label>
                                </div>
                                <div class="form-check form-check-md form-switch">
                                    <input class="form-check-input" type="checkbox" role="switch" id="switch-md">
                                    <label class="form-check-label" for="switch-md">Medium</label>
                                </div>
                                <div class="form-check form-check-lg form-switch">
                                    <input class="form-check-input" type="checkbox" role="switch" id="switch-lg">
                                    <label class="form-check-label" for="switch-lg">Large</label>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-6">
                        <div class="card">
                            <div class="card-header justify-content-between">
                                <h5 class="card-title">Inline</h5>
                            </div>
                            <div class="card-body">
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="checkbox" id="inlineCheckbox1"
                                        value="option1">
                                    <label class="form-check-label" for="inlineCheckbox1">1</label>
                                </div>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="checkbox" id="inlineCheckbox2"
                                        value="option2">
                                    <label class="form-check-label" for="inlineCheckbox2">2</label>
                                </div>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="checkbox" id="inlineCheckbox3" value="option3"
                                        disabled="">
                                    <label class="form-check-label" for="inlineCheckbox3">3 (disabled)</label>
                                </div>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" name="inlineRadioOptions"
                                        id="inlineRadio1" value="option1">
                                    <label class="form-check-label" for="inlineRadio1">1</label>
                                </div>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" name="inlineRadioOptions"
                                        id="inlineRadio2" value="option2">
                                    <label class="form-check-label" for="inlineRadio2">2</label>
                                </div>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" name="inlineRadioOptions"
                                        id="inlineRadio3" value="option3" disabled="">
                                    <label class="form-check-label" for="inlineRadio3">3 (disabled)</label>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-6">
                        <div class="card">
                            <div class="card-header justify-content-between">
                                <h5 class="card-title">Without labels</h5>
                            </div>
                            <div class="card-body">
                                <span class="me-3">
                                    <input class="form-check-input" type="checkbox" id="checkboxNoLabel" value=""
                                        aria-label="...">
                                </span>
                                <span>
                                    <input class="form-check-input" type="radio" name="radioNoLabel" id="radioNoLabel1"
                                        value="" aria-label="...">
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>


    <script src="assets/js/jquery-3.7.1.min.js" type="bd8bf45f7c30c6a0d11af6db-text/javascript"></script>

    <script src="assets/js/feather.min.js" type="bd8bf45f7c30c6a0d11af6db-text/javascript"></script>

    <script src="assets/js/jquery.slimscroll.min.js" type="bd8bf45f7c30c6a0d11af6db-text/javascript"></script>

    <script src="assets/plugins/select2/js/select2.min.js" type="bd8bf45f7c30c6a0d11af6db-text/javascript"></script>

    <script src="assets/js/jquery.dataTables.min.js" type="bd8bf45f7c30c6a0d11af6db-text/javascript"></script>
    <script src="assets/js/dataTables.bootstrap5.min.js" type="bd8bf45f7c30c6a0d11af6db-text/javascript"></script>

    <script src="assets/js/bootstrap.bundle.min.js" type="bd8bf45f7c30c6a0d11af6db-text/javascript"></script>

    <script src="assets/js/script.js" type="bd8bf45f7c30c6a0d11af6db-text/javascript"></script>
    <script src="assets/cdn-cgi/scripts/7d0fa10a/cloudflare-static/rocket-loader.min.js"
        data-cf-settings="bd8bf45f7c30c6a0d11af6db-|49" defer=""></script>
</body>

</html>