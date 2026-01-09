<?php $currentPage = isset($currentPage) ? $currentPage : ''; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>AI Gateway | <?php echo isset($pageTitle) ? $pageTitle : 'Control Panel'; ?></title>

    <!-- Google Font: Manrope -->
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700&display=swap" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fortawesome/fontawesome-free@5.15.4/css/all.min.css">
    <!-- Ionicons -->
    <link rel="stylesheet" href="https://code.ionicframework.com/ionicons/2.0.1/css/ionicons.min.css">
    <!-- Tempusdominus Bbootstrap 4 -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/css/adminlte.min.css">
    <!-- DataTables -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/datatables.net-bs4@1.13.10/css/dataTables.bootstrap4.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/datatables.net-responsive-bs4@2.5.0/css/responsive.bootstrap4.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@ttskch/select2-bootstrap4-theme@1.6.2/dist/select2-bootstrap4.min.css">

    <style>
        :root {
            --accent: #1c7ed6;
            --accent-soft: #d5e9ff;
            --surface: #0f172a;
            --text-strong: #0b1220;
            --text-soft: #4b5563;
        }
        body {
            font-family: 'Manrope', sans-serif;
            background: #f6f8fb;
        }
        .main-header.navbar {
            background: linear-gradient(90deg, #0f172a 0%, #1c7ed6 100%);
        }
        .main-header .navbar-nav .nav-link {
            color: #e8edf6;
        }
        .brand-link {
            background: #0f172a;
            border-bottom: none;
        }
        .brand-link .brand-text {
            font-weight: 700;
            letter-spacing: 0.5px;
        }
        .main-sidebar {
            background: #0b1220;
        }
        .nav-sidebar .nav-item>.nav-link.active {
            background-color: var(--accent);
            color: #fff;
            box-shadow: inset 0 0 0 1px rgba(255,255,255,0.05);
        }
        .nav-sidebar .nav-item>.nav-link {
            color: #a5b4c0;
        }
        .nav-sidebar .nav-item>.nav-link:hover {
            color: #fff;
        }
        .content-header h1 {
            font-weight: 700;
            color: var(--surface);
        }
        .breadcrumb {
            background: transparent;
            padding-left: 0;
        }
        .card {
            border: none;
            box-shadow: 0 10px 30px rgba(15,23,42,0.08);
            border-radius: 12px;
        }
        .info-box {
            border-radius: 12px;
            box-shadow: 0 8px 20px rgba(15,23,42,0.06);
        }
        .badge-soft {
            background-color: var(--accent-soft);
            color: var(--accent);
        }
        .table thead th {
            border-top: none;
            color: #4b5563;
            font-weight: 600;
        }
        .btn-primary {
            background-color: var(--accent);
            border-color: var(--accent);
        }
        .btn-outline-primary {
            color: var(--accent);
            border-color: var(--accent);
        }
        .btn-outline-primary:hover {
            background-color: var(--accent);
            color: #fff;
        }
        .status-dot {
            display: inline-block;
            width: 10px;
            height: 10px;
            border-radius: 50%;
            margin-right: 6px;
        }
    </style>
</head>
<body class="hold-transition sidebar-mini layout-fixed">
<div class="wrapper">
    <!-- Navbar -->
    <nav class="main-header navbar navbar-expand navbar-dark">
        <ul class="navbar-nav">
            <li class="nav-item">
                <a class="nav-link" data-widget="pushmenu" href="#" role="button"><i class="fas fa-bars"></i></a>
            </li>
        </ul>
        <form class="form-inline ml-3 d-none d-md-block">
            <div class="input-group input-group-sm">
                <input class="form-control form-control-navbar" type="search" placeholder="Buscar en AI Gateway" aria-label="Search">
                <div class="input-group-append">
                    <button class="btn btn-navbar" type="submit">
                        <i class="fas fa-search"></i>
                    </button>
                </div>
            </div>
        </form>
        <ul class="navbar-nav ml-auto">
            <li class="nav-item dropdown">
                <a class="nav-link" data-toggle="dropdown" href="#">
                    <i class="far fa-bell"></i>
                    <span class="badge badge-warning navbar-badge">5</span>
                </a>
                <div class="dropdown-menu dropdown-menu-lg dropdown-menu-right">
                    <span class="dropdown-header">5 alertas</span>
                    <div class="dropdown-divider"></div>
                    <a href="#" class="dropdown-item">
                        <i class="fas fa-exclamation-triangle mr-2 text-warning"></i> Límite de tokens al 80%
                    </a>
                    <div class="dropdown-divider"></div>
                    <a href="#" class="dropdown-item">
                        <i class="fas fa-database mr-2 text-info"></i> Nuevo dominio registrado
                    </a>
                    <div class="dropdown-divider"></div>
                    <a href="#" class="dropdown-item dropdown-footer">Ver todas</a>
                </div>
            </li>
            <li class="nav-item dropdown user-menu">
                    <a href="#" class="nav-link dropdown-toggle" data-toggle="dropdown">
                    <img src="https://i.pravatar.cc/150?img=11" class="user-image img-circle elevation-2" alt="User Image">
                    <span class="d-none d-md-inline text-white">Operations</span>
                </a>
                <ul class="dropdown-menu dropdown-menu-lg dropdown-menu-right">
                    <li class="user-header text-white" style="background: linear-gradient(135deg, #0f172a 0%, #1c7ed6 100%);">
                        <img src="https://i.pravatar.cc/150?img=11" class="img-circle elevation-2" alt="User Image">
                        <p>
                            AI Gateway Admin
                            <small>Enterprise Control</small>
                        </p>
                    </li>
                    <li class="user-footer">
                        <a href="#" class="btn btn-default btn-flat">Perfil</a>
                        <a href="#" class="btn btn-default btn-flat float-right">Salir</a>
                    </li>
                </ul>
            </li>
        </ul>
    </nav>
    <!-- /.navbar -->

    <!-- Main Sidebar Container -->
    <aside class="main-sidebar sidebar-dark-primary elevation-4">
        <a href="<?php echo base_url('index.php?page=dashboard'); ?>" class="brand-link">
            <span class="brand-text font-weight-light">AI Gateway</span>
        </a>

        <div class="sidebar">
            <div class="user-panel mt-3 pb-3 mb-3 d-flex">
                <div class="image">
                    <img src="https://i.pravatar.cc/64?img=47" class="img-circle elevation-2" alt="User Image">
                </div>
                <div class="info">
                    <a href="#" class="d-block">Global Ops</a>
                    <span class="badge badge-soft">Admin</span>
                </div>
            </div>

            <nav class="mt-2">
                <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
                    <li class="nav-item">
                        <a href="<?php echo base_url('index.php?page=dashboard'); ?>" class="nav-link <?php echo $currentPage === 'dashboard' ? 'active' : ''; ?>">
                            <i class="nav-icon fas fa-tachometer-alt"></i>
                            <p>Dashboard</p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="<?php echo base_url('index.php?page=domains'); ?>" class="nav-link <?php echo $currentPage === 'domains' ? 'active' : ''; ?>">
                            <i class="nav-icon fas fa-globe"></i>
                            <p>Domains</p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="<?php echo base_url('index.php?page=tasks'); ?>" class="nav-link <?php echo $currentPage === 'tasks' ? 'active' : ''; ?>">
                            <i class="nav-icon fas fa-tasks"></i>
                            <p>AI Tasks</p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="<?php echo base_url('index.php?page=models'); ?>" class="nav-link <?php echo $currentPage === 'models' ? 'active' : ''; ?>">
                            <i class="nav-icon fas fa-robot"></i>
                            <p>AI Models</p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="<?php echo base_url('index.php?page=routing'); ?>" class="nav-link <?php echo $currentPage === 'routing' ? 'active' : ''; ?>">
                            <i class="nav-icon fas fa-random"></i>
                            <p>Routing</p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="<?php echo base_url('index.php?page=usage'); ?>" class="nav-link <?php echo $currentPage === 'usage' ? 'active' : ''; ?>">
                            <i class="nav-icon fas fa-stream"></i>
                            <p>Usage Logs</p>
                        </a>
                    </li>
                </ul>
            </nav>
        </div>
    </aside>
