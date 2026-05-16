<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= get_setting('site_name', 'Lumina Admin') ?> - Login</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;700&display=swap" rel="stylesheet">
    <!-- Custom Admin Styles -->
    <link rel="stylesheet" href="<?= base_url('admin/css/admin.css?v=1.1') ?>">
</head>
<body class="login-page-bg min-vh-100 d-flex align-items-center justify-content-center">
    
    <!-- Background Decorators -->
    <div class="position-absolute top-0 start-0 w-100 h-100 overflow-hidden pointer-events-none z-n1">
        <div class="position-absolute login-blob blob-top-left rounded-circle"></div>
        <div class="position-absolute login-blob blob-bottom-right rounded-circle"></div>
    </div>

    <!-- Login Container -->
    <div class="container-fluid d-flex justify-content-center px-3 z-1">
        
        <div class="login-wrapper w-100" style="max-width: 420px;">
            <div class="text-center mb-4">
                <h1 class="fs-2 fw-bold tracking-tight mb-2 text-white">
                    <span class="text-uppercase"><?= get_setting('site_name', 'Lumina') ?></span>
                    <span class="text-gold">ADMIN</span>
                </h1>
                <p class="text-white-50">Welcome back. Please enter your details.</p>
            </div>

            <!-- Card -->
            <div class="card login-glass-card shadow-lg border-0 rounded-4 p-4 p-md-5">
                
                <?php if(session()->getFlashdata('error')): ?>
                    <div class="alert alert-danger custom-alert py-2 px-3 small border-0 rounded-3 mb-4" role="alert">
                        <?= session()->getFlashdata('error') ?>
                    </div>
                <?php endif; ?>

                <form action="<?= base_url('admin/auth/login') ?>" method="POST">
                    <?= csrf_field() ?>
                    
                    <div class="mb-4">
                        <label class="form-label small fw-medium text-light mb-2">Username</label>
                        <input type="text" name="username" class="form-control custom-input px-3 py-2" placeholder="Enter your username" required>
                    </div>

                    <div class="mb-4">
                        <label class="form-label small fw-medium text-light mb-2">Password</label>
                        <input type="password" name="password" class="form-control custom-input px-3 py-2" placeholder="••••••••" required>
                    </div>

                    <div class="mt-5">
                        <button type="submit" class="btn btn-gold w-100 fw-bold py-2 rounded-3 shadow-sm transition-all">
                            Sign In
                        </button>
                    </div>
                </form>

            </div>

            <p class="text-center mt-4 mb-0 small text-white-50">
                &copy; <?= date('Y') ?> <?= get_setting('site_name', 'Pulagam Properties') ?>. All rights reserved.
            </p>
        </div>

    </div>

</body>
</html>
