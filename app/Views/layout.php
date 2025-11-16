<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <title><?= $title ?? 'AuthBoard' ?></title>

    <!-- Bootstrap CSS -->
    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">

    <!-- Existing custom styles (sir er design jeno thake) -->
    <link rel="stylesheet" href="/assets/style.css">
</head>
<body class="bg-light">

<div class="container py-4">

    <!-- Top Navbar -->
    <header class="mb-4">
        <nav class="navbar navbar-expand-lg navbar-light bg-white p-3 shadow-sm rounded">
            <div class="container-fluid">
                <a class="navbar-brand fw-bold" href="/dashboard">AuthBoard</a>

                <?php if (!empty($_SESSION['user'])): ?>
                    <div class="d-flex gap-2">
                        <a class="btn btn-primary btn-sm" href="/dashboard">Dashboard</a>
                        <a class="btn btn-outline-danger btn-sm" href="/logout">Logout</a>
                    </div>
                <?php endif; ?>
            </div>
        </nav>
    </header>

    <!-- Flash messages (success / error) -->
    <?php if (!empty($_SESSION['success']) || !empty($_SESSION['error'])): ?>
        <div class="mt-2">
            <?php if (!empty($_SESSION['success'])): ?>
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <?= htmlspecialchars($_SESSION['success']) ?>
                    <?php unset($_SESSION['success']); ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>

            <?php if (!empty($_SESSION['error'])): ?>
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <?= htmlspecialchars($_SESSION['error']) ?>
                    <?php unset($_SESSION['error']); ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>
        </div>
    <?php endif; ?>

    <!-- Main page content -->
    <main class="mt-3">
        <?= $content ?>
    </main>

    <!-- Footer -->
    <footer class="mt-4 text-center text-muted small">
        AuthBoard - teaching project
    </footer>

</div>

<!-- Bootstrap JS (alerts etc) -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>