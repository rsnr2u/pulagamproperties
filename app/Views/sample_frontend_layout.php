<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Frontend Layout - Lumina Real Estate</title>
    <!-- Backend Framework (Bootstrap 5) -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Custom Frontend CSS -->
    <link rel="stylesheet" href="<?= base_url('frontend/css/app.css') ?>">
</head>
<body class="bg-gray-50 text-dark">

    <!-- Frontend Navbar -->
    <nav class="bg-white shadow">
        <div class="container px-4 py-3">
            <a href="<?= base_url() ?>" class="fw-bold fs-5 text-blue-900">LUMINA FRONTEND</a>
        </div>
    </nav>

    <!-- Main Content Area -->
    <main class="container px-4 py-3 min-h-screen">
        <?= $this->renderSection('content') ?>
    </main>

    <!-- Frontend Footer -->
    <footer class="bg-blue-900 text-white py-3 mt-5">
        <div class="container px-4 text-center">
            <p>&copy; <?= date('Y') ?> Lumina Real Estate. All rights reserved.</p>
        </div>
    </footer>

    <!-- Custom Frontend JS -->
    <script src="<?= base_url('frontend/js/app.js') ?>"></script>
</body>
</html>
