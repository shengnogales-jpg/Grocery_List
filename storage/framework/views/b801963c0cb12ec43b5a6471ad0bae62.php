<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <title><?php echo $__env->yieldContent('title', 'Grocery List'); ?> | GroceryApp</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        :root {
            --green: #2d9e5f;
            --green-dark: #1a7a46;
            --green-muted: rgba(45,158,95,0.12);
        }

        body {
            background: #f2f5f3;
            font-family: 'Segoe UI', system-ui, sans-serif;
        }

        /* Sidebar */
        .sidebar {
            width: 240px;
            min-height: 100vh;
            background: var(--green);
            position: fixed;
            top: 0;
            left: 0;
            z-index: 100;
            display: flex;
            flex-direction: column;
        }

        .sidebar .brand {
            padding: 22px 20px 18px;
            border-bottom: 1px solid rgba(255,255,255,0.15);
        }

        .sidebar .brand .brand-icon {
            width: 38px;
            height: 38px;
            background: rgba(255,255,255,0.2);
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.1rem;
            color: #fff;
            margin-bottom: 10px;
        }

        .sidebar .brand h5 {
            color: #fff;
            margin: 0 0 2px;
            font-weight: 700;
            font-size: 1rem;
        }

        .sidebar .brand small {
            color: rgba(255,255,255,0.6);
            font-size: 0.72rem;
        }

        .sidebar .nav {
            padding: 10px 12px;
            flex: 1;
        }

        .sidebar .nav-link {
            color: rgba(255,255,255,0.78);
            padding: 9px 12px;
            border-radius: 10px;
            font-size: 0.875rem;
            font-weight: 500;
            transition: all 0.15s;
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 2px;
        }

        .sidebar .nav-link i {
            font-size: 1rem;
            width: 18px;
            text-align: center;
        }

        .sidebar .nav-link:hover,
        .sidebar .nav-link.active {
            background: rgba(255,255,255,0.18);
            color: #fff;
        }

        .sidebar .nav-link.active {
            background: rgba(255,255,255,0.22);
            font-weight: 600;
        }

        .sidebar-footer {
            padding: 14px 12px;
            border-top: 1px solid rgba(255,255,255,0.15);
        }

        .sidebar-footer .btn-outline-light {
            border-radius: 10px;
            font-size: 0.85rem;
            padding: 7px 12px;
        }

        /* Main Content */
        .main-content {
            margin-left: 240px;
            min-height: 100vh;
        }

        /* Top Navbar */
        .top-navbar {
            background: #fff;
            border-bottom: 1px solid #e6ece9;
            padding: 13px 24px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            position: sticky;
            top: 0;
            z-index: 50;
        }

        .top-navbar .page-title {
            font-size: 0.95rem;
            font-weight: 600;
            color: #444;
            margin: 0;
        }

        .top-navbar .user-badge {
            display: flex;
            align-items: center;
            gap: 9px;
            background: #f4f7f5;
            border-radius: 30px;
            padding: 5px 14px 5px 6px;
        }

        .profile-img-sm {
            width: 30px;
            height: 30px;
            object-fit: cover;
            border-radius: 50%;
            border: 2px solid var(--green);
        }

        .top-navbar .user-name {
            font-size: 0.85rem;
            font-weight: 600;
            color: #333;
        }

        /* Page Content */
        .page-content {
            padding: 24px;
        }

        /* Cards */
        .card {
            border-radius: 14px;
            border: none;
        }

        .card.shadow-sm {
            box-shadow: 0 2px 12px rgba(0,0,0,0.06) !important;
        }

        /* Buttons */
        .btn-success {
            background-color: var(--green);
            border-color: var(--green);
            border-radius: 9px;
            font-weight: 500;
        }

        .btn-success:hover {
            background-color: var(--green-dark);
            border-color: var(--green-dark);
        }

        .btn-outline-primary { border-radius: 8px; }
        .btn-outline-danger  { border-radius: 8px; }

        /* Forms inside modals */
        .form-control, .form-select {
            border: 1.5px solid #e0e6e3;
            border-radius: 9px;
            background: #fafcfb;
        }

        .form-control:focus, .form-select:focus {
            border-color: var(--green);
            box-shadow: 0 0 0 3px var(--green-muted);
        }

        /* Modal */
        .modal-content {
            border-radius: 16px;
            border: none;
            box-shadow: 0 8px 40px rgba(0,0,0,0.14);
        }

        .modal-header {
            border-bottom: 1px solid #eef1ef;
            padding: 18px 22px;
        }

        .modal-footer {
            border-top: 1px solid #eef1ef;
            padding: 14px 22px;
        }

        /* Table */
        .table th {
            font-size: 0.78rem;
            text-transform: uppercase;
            letter-spacing: 0.04em;
            color: #888;
            font-weight: 600;
            border-bottom-width: 1px;
        }

        .table-light th {
            background: #f7faf8;
        }

        /* Badge */
        .badge.bg-success { background-color: var(--green) !important; }

        /* Stats icon circles */
        .stat-icon {
            width: 46px;
            height: 46px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.2rem;
            flex-shrink: 0;
        }

        /* Toast */
        .toast-container {
            position: fixed;
            top: 20px;
            right: 20px;
            z-index: 9999;
        }

        @media (max-width: 768px) {
            .sidebar { display: none; }
            .main-content { margin-left: 0; }
        }
    </style>
    <?php echo $__env->yieldContent('styles'); ?>
</head>
<body>

<!-- Sidebar -->
<div class="sidebar">
    <div class="brand">
        <div class="brand-icon"><i class="bi bi-cart3"></i></div>
        <h5>GroceryApp</h5>
        <small>Management System</small>
    </div>
    <ul class="nav flex-column mt-1">
        <li class="nav-item">
            <a href="<?php echo e(route('dashboard')); ?>" class="nav-link <?php echo e(request()->routeIs('dashboard') ? 'active' : ''); ?>">
                <i class="bi bi-speedometer2"></i> Dashboard
            </a>
        </li>
        <li class="nav-item">
            <a href="<?php echo e(route('grocery.index')); ?>" class="nav-link <?php echo e(request()->routeIs('grocery.*') ? 'active' : ''); ?>">
                <i class="bi bi-list-check"></i> My Grocery List
            </a>
        </li>
        <li class="nav-item">
            <a href="<?php echo e(route('users.index')); ?>" class="nav-link <?php echo e(request()->routeIs('users.*') ? 'active' : ''); ?>">
                <i class="bi bi-people"></i> Users
            </a>
        </li>
        <li class="nav-item">
            <a href="<?php echo e(route('profile.index')); ?>" class="nav-link <?php echo e(request()->routeIs('profile.*') ? 'active' : ''); ?>">
                <i class="bi bi-person-circle"></i> My Profile
            </a>
        </li>
    </ul>
    <div class="sidebar-footer">
        <form method="POST" action="<?php echo e(route('logout')); ?>">
            <?php echo csrf_field(); ?>
            <button type="submit" class="btn btn-sm btn-outline-light w-100">
                <i class="bi bi-box-arrow-left me-1"></i> Logout
            </button>
        </form>
    </div>
</div>

<!-- Main Content -->
<div class="main-content">
    <div class="top-navbar">
        <h6 class="page-title"><?php echo $__env->yieldContent('page-title', 'Dashboard'); ?></h6>
        <div class="user-badge">
            <img src="<?php echo e(asset('uploads/profiles/' . Auth::user()->profile_picture)); ?>"
                 alt="Profile" class="profile-img-sm">
            <span class="user-name"><?php echo e(Auth::user()->name); ?></span>
        </div>
    </div>

    <div class="page-content">
        <?php echo $__env->yieldContent('content'); ?>
    </div>
</div>

<!-- Toast Notifications -->
<div class="toast-container">
    <?php if(session('toast_success')): ?>
    <div class="toast align-items-center text-bg-success border-0 show" role="alert">
        <div class="d-flex">
            <div class="toast-body"><i class="bi bi-check-circle me-2"></i> <?php echo e(session('toast_success')); ?></div>
            <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
        </div>
    </div>
    <?php endif; ?>
    <?php if(session('toast_error')): ?>
    <div class="toast align-items-center text-bg-danger border-0 show" role="alert">
        <div class="d-flex">
            <div class="toast-body"><i class="bi bi-x-circle me-2"></i> <?php echo e(session('toast_error')); ?></div>
            <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
        </div>
    </div>
    <?php endif; ?>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
    document.querySelectorAll('.toast').forEach(function(toast) {
        setTimeout(function() {
            bootstrap.Toast.getOrCreateInstance(toast).hide();
        }, 4000);
    });
</script>
<?php echo $__env->yieldContent('scripts'); ?>
</body>
</html>
<?php /**PATH C:\xampp\htdocs\grocery-list\resources\views/layouts/app.blade.php ENDPATH**/ ?>