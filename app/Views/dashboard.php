<?php ob_start(); ?>

<div class="row justify-content-center mt-4">
    <div class="col-lg-8">

        <div class="card border-0 shadow-lg rounded-4 p-4 p-md-5 mb-3">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <div>
                    <h3 class="mb-1">
                        Hi, <?= htmlspecialchars($user['name'] ?? 'User') ?> 👋
                    </h3>
                    <p class="text-muted mb-0">
                        You're logged in as <?= htmlspecialchars($user['email'] ?? '') ?>
                    </p>
                </div>
                <span class="badge bg-success-subtle text-success rounded-pill d-none d-md-inline">
                    Online
                </span>
            </div>

            <div class="row g-3 mb-4">
                <div class="col-6 col-md-4">
                    <div class="border rounded-4 p-3 text-center bg-light">
                        <div class="small text-muted mb-1">Total Posts</div>
                        <div class="h5 mb-0">
                            <?= (int)($stats['posts'] ?? 0) ?>
                        </div>
                    </div>
                </div>
                <div class="col-6 col-md-4">
                    <div class="border rounded-4 p-3 text-center bg-light">
                        <div class="small text-muted mb-1">Member Since</div>
                        <div class="h6 mb-0">
                            <?= htmlspecialchars($user['created_at'] ?? '—') ?>
                        </div>
                    </div>
                </div>
            </div>

            <div class="d-flex flex-wrap gap-2">
                <a href="/create-post" class="btn btn-primary rounded-pill px-4">
                    + Create New Post
                </a>
                <a href="/posts" class="btn btn-outline-secondary rounded-pill px-4">
                    View All Posts
                </a>
            </div>
        </div>

        <div class="card border-0 shadow-sm rounded-4 p-4">
            <h5 class="mb-2">Email Testing</h5>
            <p class="text-muted small mb-3">
                Test your Mailtrap integration by sending a test email.
            </p>
            <a href="/test-mail" class="btn btn-sm btn-outline-primary rounded-pill px-3">
                Send Test Email
            </a>
        </div>

    </div>
</div>

<?php
$content = ob_get_clean();
include __DIR__ . '/layout.php';
?>