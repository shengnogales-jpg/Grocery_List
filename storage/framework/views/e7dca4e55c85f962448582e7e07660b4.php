<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $__env->yieldContent('title'); ?> | GroceryApp</title>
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
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Segoe UI', system-ui, sans-serif;
        }
        .auth-wrap {
            width: 100%;
            max-width: 400px;
            padding: 16px;
        }
        .auth-card {
            background: #fff;
            border-radius: 20px;
            box-shadow: 0 4px 30px rgba(0,0,0,0.09);
            overflow: hidden;
        }
        .auth-top {
            background: var(--green);
            padding: 30px 32px 28px;
            color: #fff;
        }
        .auth-top .app-icon {
            width: 42px;
            height: 42px;
            background: rgba(255,255,255,0.2);
            border-radius: 11px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 14px;
            font-size: 1.3rem;
        }
        .auth-top h2 {
            font-size: 1.4rem;
            font-weight: 700;
            margin-bottom: 3px;
        }
        .auth-top p {
            font-size: 0.84rem;
            opacity: 0.78;
            margin: 0;
        }
        .auth-body {
            padding: 28px 32px 32px;
        }
        .form-label {
            font-size: 0.78rem;
            font-weight: 700;
            letter-spacing: 0.05em;
            text-transform: uppercase;
            color: #666;
            margin-bottom: 5px;
        }
        .form-control, .form-select {
            border: 1.5px solid #e0e6e3;
            border-radius: 10px;
            padding: 10px 13px;
            font-size: 0.9rem;
            background: #fafcfb;
        }
        .form-control:focus, .form-select:focus {
            border-color: var(--green);
            box-shadow: 0 0 0 3px var(--green-muted);
            background: #fff;
        }
        .btn-green {
            background: var(--green);
            border: none;
            border-radius: 10px;
            color: #fff;
            font-weight: 600;
            font-size: 0.93rem;
            padding: 11px;
            width: 100%;
            transition: background 0.2s, transform 0.1s;
        }
        .btn-green:hover {
            background: var(--green-dark);
            color: #fff;
            transform: translateY(-1px);
        }
        .form-check-input:checked {
            background-color: var(--green);
            border-color: var(--green);
        }
        .link-green {
            color: var(--green);
            font-weight: 600;
            text-decoration: none;
        }
        .link-green:hover { text-decoration: underline; }
        .toast-container {
            position: fixed;
            top: 20px;
            right: 20px;
            z-index: 9999;
        }
    </style>
</head>
<body>
<div class="auth-wrap">
    <div class="auth-card">
        <?php echo $__env->yieldContent('content'); ?>
    </div>
</div>

<div class="toast-container">
    <?php if(session('toast_success')): ?>
    <div class="toast align-items-center text-bg-success border-0 show" role="alert">
        <div class="d-flex">
            <div class="toast-body"><i class="bi bi-check-circle me-2"></i> <?php echo e(session('toast_success')); ?></div>
            <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
        </div>
    </div>
    <?php endif; ?>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
    document.querySelectorAll('.toast').forEach(t => setTimeout(() => bootstrap.Toast.getOrCreateInstance(t).hide(), 4000));
</script>
</body>
</html>
<?php /**PATH C:\xampp\htdocs\grocery-list\resources\views/layouts/auth.blade.php ENDPATH**/ ?>