<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?? 'Admin - Family Directory' ?></title>
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- DataTables CSS -->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">
    <!-- Custom styles -->
    <style>
        :root {
            --primary-color: #4e73df;
            --secondary-color: #858796;
            --success-color: #1cc88a;
            --info-color: #36b9cc;
            --warning-color: #f6c23e;
            --danger-color: #e74a3b;
            --light-color: #f8f9fc;
            --dark-color: #5a5c69;
        }
        
        body {
            font-family: 'Nunito', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif;
            background-color: var(--light-color);
        }
        
        /* Sidebar */
        #sidebar {
            min-height: 100vh;
            background: #4e73df;
            background: linear-gradient(180deg, var(--primary-color) 0%, #224abe 100%);
            color: white;
            transition: all 0.3s;
        }
        
        #sidebar .sidebar-brand {
            height: 4.375rem;
            text-decoration: none;
            font-size: 1.2rem;
            font-weight: 800;
            padding: 1.5rem 1rem;
            text-align: center;
            text-transform: uppercase;
            letter-spacing: 0.05rem;
            z-index: 1;
            color: white;
        }
        
        #sidebar .nav-item {
            position: relative;
        }
        
        #sidebar .nav-link {
            color: rgba(255, 255, 255, 0.8);
            padding: 1rem;
            font-size: 0.85rem;
            font-weight: 700;
            text-transform: uppercase;
            border-left: 0.25rem solid transparent;
            transition: all 0.3s;
        }
        
        #sidebar .nav-link:hover {
            color: white;
            background: rgba(255, 255, 255, 0.1);
        }
        
        #sidebar .nav-link.active {
            color: white;
            border-left-color: white;
            background: rgba(255, 255, 255, 0.1);
        }
        
        #sidebar .nav-link i {
            margin-right: 0.5rem;
            width: 1.5rem;
            text-align: center;
        }
        
        #sidebar .nav-link.collapsed {
            color: rgba(255, 255, 255, 0.8);
        }
        
        #sidebar .nav-link.collapsed:hover {
            color: white;
        }
        
        #sidebar .collapse-inner {
            padding: 0.5rem 0;
            min-width: 10rem;
        }
        
        #sidebar .collapse-inner .collapse-item {
            padding: 0.5rem 1rem;
            margin: 0 0.5rem;
            display: block;
            color: rgba(255, 255, 255, 0.8);
            text-decoration: none;
            border-radius: 0.35rem;
            font-size: 0.85rem;
            font-weight: 600;
            text-transform: none;
        }
        
        #sidebar .collapse-inner .collapse-item:hover,
        #sidebar .collapse-inner .collapse-item.active {
            background-color: rgba(255, 255, 255, 0.1);
            color: white;
        }
        
        /* Topbar */
        .topbar {
            height: 4.375rem;
            box-shadow: 0 0.15rem 1.75rem 0 rgba(58, 59, 69, 0.15);
            background-color: white;
            z-index: 1000;
        }
        
        .topbar #sidebarToggleTop {
            height: 2.5rem;
            width: 2.5rem;
            margin: 1rem;
            color: var(--dark-color);
            background: none;
            border: none;
            border-radius: 0.35rem;
        }
        
        .topbar #sidebarToggleTop:hover {
            background-color: #eaecf4;
        }
        
        .topbar .topbar-divider {
            width: 0;
            border-right: 1px solid #e3e6f0;
            height: calc(4.375rem - 2rem);
            margin: auto 1rem;
        }
        
        .topbar .nav-item {
            position: relative;
        }
        
        .topbar .nav-item .nav-link {
            height: 4.375rem;
            display: flex;
            align-items: center;
            padding: 0 0.75rem;
            color: var(--dark-color);
            font-weight: 600;
        }
        
        .topbar .nav-item .nav-link:hover {
            color: var(--primary-color);
        }
        
        .topbar .nav-item .nav-link .badge-counter {
            position: absolute;
            transform: scale(0.7);
            transform-origin: top right;
            right: 0.25rem;
            margin-top: -0.25rem;
        }
        
        .topbar .dropdown-list {
            padding: 0;
            border: none;
            overflow: hidden;
            width: 20rem;
        }
        
        .topbar .dropdown-list .dropdown-header {
            background-color: var(--primary-color);
            border: 1px solid var(--primary-color);
            padding: 0.75rem 1rem;
            font-weight: 700;
            color: white;
        }
        
        .topbar .dropdown-list .dropdown-item {
            white-space: normal;
            padding: 0.5rem 1rem;
            border-bottom: 1px solid #eaecf4;
            line-height: 1.3rem;
        }
        
        .topbar .dropdown-list .dropdown-item .icon-circle {
            height: 2.5rem;
            width: 2.5rem;
            border-radius: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        .topbar .dropdown-list .dropdown-item .text-truncate {
            max-width: 13.375rem;
        }
        
        .topbar .dropdown-list .dropdown-item:active {
            background-color: #eaecf4;
            color: #3a3b45;
        }
        
        /* Main Content */
        #content {
            width: 100%;
            padding: 1.5rem;
            min-height: calc(100vh - 4.375rem);
            margin-top: 4.375rem;
            margin-left: 14rem;
            transition: all 0.3s;
        }
        
        #content.active {
            margin-left: 0;
            width: 100%;
        }
        
        /* Cards */
        .card {
            border: none;
            border-radius: 0.5rem;
            box-shadow: 0 0.15rem 1.75rem 0 rgba(58, 59, 69, 0.15);
            margin-bottom: 1.5rem;
        }
        
        .card-header {
            background-color: #f8f9fc;
            border-bottom: 1px solid #e3e6f0;
            padding: 1rem 1.25rem;
            font-weight: 600;
            color: var(--dark-color);
            border-radius: 0.5rem 0.5rem 0 0 !important;
        }
        
        .card-body {
            padding: 1.25rem;
        }
        
        /* Stats Cards */
        .card-stats {
            border-left: 0.25rem solid var(--primary-color);
        }
        
        .card-stats .card-body {
            padding: 1rem 1.25rem;
        }
        
        .card-stats .row {
            align-items: center;
        }
        
        .card-stats .col-auto {
            padding-right: 0.5rem;
        }
        
        .card-stats .icon-circle {
            height: 3.5rem;
            width: 3.5rem;
            border-radius: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            color: white;
        }
        
        .card-stats .icon-circle.primary {
            background-color: var(--primary-color);
        }
        
        .card-stats .icon-circle.success {
            background-color: var(--success-color);
        }
        
        .card-stats .icon-circle.info {
            background-color: var(--info-color);
        }
        
        .card-stats .icon-circle.warning {
            background-color: var(--warning-color);
        }
        
        .card-stats .h5 {
            font-size: 1.25rem;
            font-weight: 600;
            margin-bottom: 0.25rem;
        }
        
        .card-stats .text-xs {
            font-size: 0.8rem;
            color: var(--secondary-color);
            text-transform: uppercase;
            font-weight: 600;
            letter-spacing: 0.05rem;
        }
        
        /* Tables */
        .table {
            margin-bottom: 0;
        }
        
        .table th {
            border-top: none;
            font-weight: 600;
            font-size: 0.7rem;
            text-transform: uppercase;
            color: var(--secondary-color);
            padding: 0.75rem 1rem;
            white-space: nowrap;
        }
        
        .table td {
            padding: 1rem;
            vertical-align: middle;
            border-color: #e3e6f0;
        }
        
        .table .avatar {
            width: 2.5rem;
            height: 2.5rem;
            border-radius: 50%;
            background-color: #eaecf4;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 600;
            color: var(--dark-color);
            text-transform: uppercase;
        }
        
        /* Buttons */
        .btn {
            font-weight: 500;
            padding: 0.375rem 0.75rem;
            font-size: 0.85rem;
            border-radius: 0.35rem;
        }
        
        .btn-sm {
            padding: 0.25rem 0.5rem;
            font-size: 0.75rem;
        }
        
        .btn-primary {
            background-color: var(--primary-color);
            border-color: var(--primary-color);
        }
        
        .btn-success {
            background-color: var(--success-color);
            border-color: var(--success-color);
        }
        
        .btn-info {
            background-color: var(--info-color);
            border-color: var(--info-color);
        }
        
        .btn-warning {
            background-color: var(--warning-color);
            border-color: var(--warning-color);
            color: #1f2d3d;
        }
        
        .btn-danger {
            background-color: var(--danger-color);
            border-color: var(--danger-color);
        }
        
        /* Alerts */
        .alert {
            border: none;
            border-left: 0.25rem solid transparent;
            border-radius: 0.35rem;
            margin-bottom: 1.5rem;
        }
        
        .alert-primary {
            border-left-color: var(--primary-color);
        }
        
        .alert-success {
            border-left-color: var(--success-color);
        }
        
        .alert-warning {
            border-left-color: var(--warning-color);
        }
        
        .alert-danger {
            border-left-color: var(--danger-color);
        }
        
        /* Forms */
        .form-control, .form-select {
            border: 1px solid #d1d3e2;
            border-radius: 0.35rem;
            padding: 0.5rem 0.75rem;
            font-size: 0.85rem;
            height: calc(1.5em + 0.75rem + 2px);
        }
        
        .form-control:focus, .form-select:focus {
            border-color: #bac8f3;
            box-shadow: 0 0 0 0.2rem rgba(78, 115, 223, 0.25);
        }
        
        /* Pagination */
        .pagination .page-link {
            color: var(--primary-color);
            border: 1px solid #d1d3e2;
            margin: 0 0.2rem;
            border-radius: 0.35rem;
            font-size: 0.85rem;
        }
        
        .pagination .page-item.active .page-link {
            background-color: var(--primary-color);
            border-color: var(--primary-color);
        }
        
        /* Responsive */
        @media (max-width: 768px) {
            #content {
                margin-left: 0;
            }
            
            #content.active {
                margin-left: -14rem;
            }
        }
        
        /* Custom Scrollbar */
        ::-webkit-scrollbar {
            width: 0.5rem;
            height: 0.5rem;
        }
        
        ::-webkit-scrollbar-track {
            background: #f1f1f1;
        }
        
        ::-webkit-scrollbar-thumb {
            background: #b8b9c3;
            border-radius: 0.25rem;
        }
        
        ::-webkit-scrollbar-thumb:hover {
            background: #a2a3aa;
        }
    </style>
    
    <?= $this->renderSection('styles') ?>
</head>
<body id="page-top">
    <!-- Page Wrapper -->
    <div id="wrapper">
        <!-- Sidebar -->
        <ul class="navbar-nav bg-gradient-primary sidebar sidebar-dark accordion" id="accordionSidebar">
            <!-- Sidebar - Brand -->
            <a class="sidebar-brand d-flex align-items-center justify-content-center" href="<?= site_url('admin/dashboard') ?>">
                <div class="sidebar-brand-icon">
                    <i class="fas fa-users"></i>
                </div>
                <div class="sidebar-brand-text mx-3">Family Directory</div>
            </a>

            <!-- Divider -->
            <hr class="sidebar-divider my-0">

            <!-- Nav Item - Dashboard -->
            <li class="nav-item <?= (url_is('admin/dashboard*') ? 'active' : '') ?>">
                <a class="nav-link" href="<?= site_url('admin/dashboard') ?>">
                    <i class="fas fa-fw fa-tachometer-alt"></i>
                    <span>Dashboard</span>
                </a>
            </li>

            <!-- Divider -->
            <hr class="sidebar-divider">

            <!-- Heading -->
            <div class="sidebar-heading">
                User Management
            </div>

            <!-- Nav Item - Users Collapse Menu -->
            <li class="nav-item <?= (url_is('admin/users*') ? 'active' : '')">
                <a class="nav-link<?= (url_is('admin/users*') ? '' : ' collapsed') ?>" href="#" data-bs-toggle="collapse" data-bs-target="#collapseUsers"
                   aria-expanded="<?= (url_is('admin/users*') ? 'true' : 'false') ?>" aria-controls="collapseUsers">
                    <i class="fas fa-fw fa-users"></i>
                    <span>Users</span>
                </a>
                <div id="collapseUsers" class="collapse <?= (url_is('admin/users*') ? 'show' : '') ?>" aria-labelledby="headingUsers" data-parent="#accordionSidebar">
                    <div class="bg-white py-2 collapse-inner rounded">
                        <h6 class="collapse-header">User Management:</h6>
                        <a class="collapse-item <?= (url_is('admin/users') ? 'active' : '') ?>" href="<?= site_url('admin/users') ?>">All Users</a>
                        <a class="collapse-item <?= (url_is('admin/users/pending') ? 'active' : '') ?>" href="<?= site_url('admin/users/pending') ?>">
                            Pending Approval
                            <?php 
                            $pendingCount = (new \App\Models\UserModel())
                                ->where('role', 'pending')
                                ->countAllResults();
                            if ($pendingCount > 0): ?>
                                <span class="badge bg-danger text-white rounded-pill ms-2"><?= $pendingCount ?></span>
                            <?php endif; ?>
                        </a>
                        <a class="collapse-item <?= (url_is('admin/users/create') ? 'active' : '') ?>" href="<?= site_url('admin/users/create') ?>">Add New User</a>
                    </div>
                </div>
            </li>

            <!-- Nav Item - Notices -->
            <li class="nav-item <?= (url_is('admin/notices*') ? 'active' : '')">
                <a class="nav-link" href="<?= site_url('admin/notices') ?>">
                    <i class="fas fa-fw fa-bullhorn"></i>
                    <span>Notices</span>
                </a>
            </li>

            <!-- Nav Item - Email -->
            <li class="nav-item <?= (url_is('admin/email*') ? 'active' : '')">
                <a class="nav-link <?= (url_is('admin/email*') ? '' : 'collapsed') ?>" href="#" data-bs-toggle="collapse" data-bs-target="#collapseEmail" 
                   aria-expanded="<?= (url_is('admin/email*') ? 'true' : 'false') ?>" aria-controls="collapseEmail">
                    <i class="fas fa-fw fa-envelope"></i>
                    <span>Email</span>
                </a>
                <div id="collapseEmail" class="collapse <?= (url_is('admin/email*') ? 'show' : '') ?>" aria-labelledby="headingEmail" data-parent="#accordionSidebar">
                    <div class="bg-white py-2 collapse-inner rounded">
                        <h6 class="collapse-header">Email Management:</h6>
                        <a class="collapse-item <?= (url_is('admin/email/compose') ? 'active' : '') ?>" href="<?= site_url('admin/email/compose') ?>">Compose</a>
                        <a class="collapse-item <?= (url_is('admin/email/logs') ? 'active' : '') ?>" href="<?= site_url('admin/email/logs') ?>">Email Logs</a>
                    </div>
                </div>
            </li>

            <!-- Divider -->
            <hr class="sidebar-divider d-none d-md-block">

            <!-- Sidebar Toggler (Sidebar) -->
            <div class="text-center d-none d-md-inline">
                <button class="rounded-circle border-0" id="sidebarToggle"></button>
            </div>
        </ul>
        <!-- End of Sidebar -->

        <!-- Content Wrapper -->
        <div id="content">
            <!-- Topbar -->
            <nav class="navbar navbar-expand topbar mb-4 static-top shadow">
                <!-- Sidebar Toggle (Topbar) -->
                <button id="sidebarToggleTop" class="btn btn-link d-md-none rounded-circle me-3">
                    <i class="fa fa-bars"></i>
                </button>

                <!-- Topbar Search -->
                <form class="d-none d-sm-inline-block form-inline me-auto ms-md-3 my-2 my-md-0 mw-100 navbar-search">
                    <div class="input-group">
                        <input type="text" class="form-control bg-light border-0 small" placeholder="Search for..." aria-label="Search" aria-describedby="basic-addon2">
                        <button class="btn btn-primary" type="button">
                            <i class="fas fa-search fa-sm"></i>
                        </button>
                    </div>
                </form>

                <!-- Topbar Navbar -->
                <ul class="navbar-nav ms-auto">
                    <!-- Nav Item - Search Dropdown (Visible Only XS) -->
                    <li class="nav-item dropdown no-arrow d-sm-none">
                        <a class="nav-link dropdown-toggle" href="#" id="searchDropdown" role="button" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                            <i class="fas fa-search fa-fw"></i>
                        </a>
                        <!-- Dropdown - Messages -->
                        <div class="dropdown-menu dropdown-menu-right p-3 shadow animated--grow-in" aria-labelledby="searchDropdown">
                            <form class="form-inline me-auto w-100 navbar-search">
                                <div class="input-group">
                                    <input type="text" class="form-control bg-light border-0 small" placeholder="Search for..." aria-label="Search" aria-describedby="basic-addon2">
                                    <div class="input-group-append">
                                        <button class="btn btn-primary" type="button">
                                            <i class="fas fa-search fa-sm"></i>
                                        </button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </li>

                    <!-- Nav Item - Alerts -->
                    <li class="nav-item dropdown no-arrow mx-1">
                        <a class="nav-link dropdown-toggle" href="#" id="alertsDropdown" role="button" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                            <i class="fas fa-bell fa-fw"></i>
                            <!-- Counter - Alerts -->
                            <span class="badge badge-danger badge-counter">3+</span>
                        </a>
                        <!-- Dropdown - Alerts -->
                        <div class="dropdown-list dropdown-menu dropdown-menu-end shadow animated--grow-in" aria-labelledby="alertsDropdown">
                            <h6 class="dropdown-header">
                                Alerts Center
                            </h6>
                            <a class="dropdown-item d-flex align-items-center" href="#">
                                <div class="me-3">
                                    <div class="icon-circle bg-primary">
                                        <i class="fas fa-file-alt text-white"></i>
                                    </div>
                                </div>
                                <div>
                                    <div class="small text-gray-500">December 12, 2023</div>
                                    <span class="font-weight-bold">A new monthly report is ready to download!</span>
                                </div>
                            </a>
                            <a class="dropdown-item d-flex align-items-center" href="#">
                                <div class="me-3">
                                    <div class="icon-circle bg-success">
                                        <i class="fas fa-donate text-white"></i>
                                    </div>
                                </div>
                                <div>
                                    <div class="small text-gray-500">December 7, 2023</div>
                                    $290.29 has been deposited into your account!
                                </div>
                            </a>
                            <a class="dropdown-item d-flex align-items-center" href="#">
                                <div class="me-3">
                                    <div class="icon-circle bg-warning">
                                        <i class="fas fa-exclamation-triangle text-white"></i>
                                    </div>
                                </div>
                                <div>
                                    <div class="small text-gray-500">December 2, 2023</div>
                                    Spending Alert: We've noticed unusually high spending for your account.
                                </div>
                            </a>
                            <a class="dropdown-item text-center small text-gray-500" href="#">Show All Alerts</a>
                        </div>
                    </li>

                    <div class="topbar-divider d-none d-sm-block"></div>

                    <!-- Nav Item - User Information -->
                    <li class="nav-item dropdown no-arrow">
                        <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                            <span class="me-2 d-none d-lg-inline text-gray-600 small"><?= session()->get('name') ?></span>
                            <div class="avatar">
                                <?= strtoupper(substr(session()->get('name'), 0, 1)) ?>
                            </div>
                        </a>
                        <!-- Dropdown - User Information -->
                        <div class="dropdown-menu dropdown-menu-end shadow animated--grow-in" aria-labelledby="userDropdown">
                            <a class="dropdown-item" href="<?= site_url('profile') ?>">
                                <i class="fas fa-user fa-sm fa-fw me-2 text-gray-400"></i>
                                Profile
                            </a>
                            <a class="dropdown-item" href="#">
                                <i class="fas fa-cogs fa-sm fa-fw me-2 text-gray-400"></i>
                                Settings
                            </a>
                            <a class="dropdown-item" href="#">
                                <i class="fas fa-list fa-sm fa-fw me-2 text-gray-400"></i>
                                Activity Log
                            </a>
                            <div class="dropdown-divider"></div>
                            <a class="dropdown-item" href="#" data-bs-toggle="modal" data-bs-target="#logoutModal">
                                <i class="fas fa-sign-out-alt fa-sm fa-fw me-2 text-gray-400"></i>
                                Logout
                            </a>
                        </div>
                    </li>
                </ul>
            </nav>
            <!-- End of Topbar -->

            <!-- Begin Page Content -->
            <div class="container-fluid">
                <?php if (session()->getFlashdata('success')): ?>
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <?= session()->getFlashdata('success') ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                <?php endif; ?>
                
                <?php if (session()->getFlashdata('error')): ?>
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <?= session()->getFlashdata('error') ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                <?php endif; ?>
                
                <?= $this->renderSection('content') ?>
            </div>
            <!-- /.container-fluid -->
        </div>
        <!-- End of Content Wrapper -->
    </div>
    <!-- End of Page Wrapper -->

    <!-- Scroll to Top Button-->
    <a class="scroll-to-top rounded" href="#page-top">
        <i class="fas fa-angle-up"></i>
    </a>

    <!-- Logout Modal-->
    <div class="modal fade" id="logoutModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Ready to Leave?</h5>
                    <button class="close" type="button" data-bs-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">×</span>
                    </button>
                </div>
                <div class="modal-body">Select "Logout" below if you are ready to end your current session.</div>
                <div class="modal-footer">
                    <button class="btn btn-secondary" type="button" data-bs-dismiss="modal">Cancel</button>
                    <a class="btn btn-primary" href="<?= site_url('logout') ?>">Logout</a>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap core JavaScript-->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- DataTables JS -->
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
    
    <!-- Custom scripts -->
    <script>
        // Toggle the side navigation
        const sidebarToggle = document.body.querySelector('#sidebarToggle');
        if (sidebarToggle) {
            sidebarToggle.addEventListener('click', event => {
                event.preventDefault();
                document.body.classList.toggle('sidebar-toggled');
                document.querySelector('.sidebar').classList.toggle('toggled');
                
                if (document.querySelector('.sidebar').classList.contains('toggled')) {
                    document.querySelector('.sidebar .collapse').classList.remove('show');
                }
            });
        }

        // Toggle the side navigation for mobile
        const sidebarToggleTop = document.body.querySelector('#sidebarToggleTop');
        if (sidebarToggleTop) {
            sidebarToggleTop.addEventListener('click', event => {
                event.preventDefault();
                document.body.classList.toggle('sidebar-toggled');
                document.querySelector('.sidebar').classList.toggle('toggled');
                
                if (document.querySelector('.sidebar').classList.contains('toggled')) {
                    document.querySelector('.sidebar .collapse').classList.remove('show');
                }
            });
        }

        // Close any open menu accordions when window is resized below 768px
        window.addEventListener('resize', () => {
            if (window.innerWidth < 768) {
                const openedDropdown = document.querySelector('.sidebar .collapse.show');
                if (openedDropdown) {
                    openedDropdown.classList.remove('show');
                }
            }
            
            // Toggle the side navigation when window is resized below 480px
            if (window.innerWidth < 480 && !document.querySelector('.sidebar').classList.contains('toggled')) {
                document.body.classList.add('sidebar-toggled');
                document.querySelector('.sidebar').classList.add('toggled');
                document.querySelector('.sidebar .collapse').classList.remove('show');
            }
        });

        // Prevent the content wrapper from scrolling when the fixed side navigation hovered over
        document.querySelector('.sidebar').addEventListener('mousewheel', function(e) {
            if (this.scrollTop === 0 && e.deltaY < 0) {
                e.preventDefault();
            } else if (this.scrollHeight === this.scrollTop + this.clientHeight && e.deltaY > 0) {
                e.preventDefault();
            }
        });

        // Initialize DataTables
        $(document).ready(function() {
            $('.datatable').DataTable({
                responsive: true,
                pageLength: 10,
                lengthMenu: [[10, 25, 50, -1], [10, 25, 50, 'All']],
                language: {
                    search: "_INPUT_",
                    searchPlaceholder: "Search...",
                },
                dom: "<'row'<'col-sm-12 col-md-6'l><'col-sm-12 col-md-6'f>>" +
                     "<'row'<'col-sm-12'tr>>" +
                     "<'row'<'col-sm-12 col-md-5'i><'col-sm-12 col-md-7'p>>",
            });
            
            // Enable tooltips
            var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
            var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
                return new bootstrap.Tooltip(tooltipTriggerEl);
            });
            
            // Enable popovers
            var popoverTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="popover"]'));
            var popoverList = popoverTriggerList.map(function (popoverTriggerEl) {
                return new bootstrap.Popover(popoverTriggerEl);
            });
        });
        
        // Auto-hide alerts after 5 seconds
        window.setTimeout(function() {
            $(".alert").fadeTo(500, 0).slideUp(500, function(){
                $(this).remove();
            });
        }, 5000);
    </script>
    
    <?= $this->renderSection('scripts') ?>
</body>
</html>
