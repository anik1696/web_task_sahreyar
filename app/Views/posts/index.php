<?php ob_start(); ?>

<div class="row justify-content-center mt-4">
    <div class="col-lg-8">

        <div class="d-flex justify-content-between align-items-center mb-3">
            <h3>All Posts</h3>
            <a href="/create-post" class="btn btn-primary rounded-pill">+ Create Post</a>
        </div>

        <?php if (empty($posts)): ?>
            <div class="card border-0 shadow-sm rounded-4 p-4 text-center">
                <p class="fw-semibold mb-1">No posts yet.</p>
                <p class="text-muted small mb-3">Be the first one to share something.</p>
                <a href="/create-post" class="btn btn-primary rounded-pill px-4">
                    Create your first post
                </a>
            </div>
        <?php else: ?>

            <?php foreach ($posts as $post): ?>
                <div class="card border-0 shadow-sm rounded-4 mb-3">
                    <div class="card-body">

                        <!-- Top: user + time + edit/delete -->
                        <div class="d-flex justify-content-between mb-2">
                            <div>
                                <strong><?= htmlspecialchars($post['name']) ?></strong><br>
                                <span class="text-muted small">
                                    <?= htmlspecialchars($post['created_at'] ?? '') ?>
                                </span>
                            </div>

                            <?php if ((int)$post['user_id'] === (int)$user['id']): ?>
                                <div class="d-flex gap-2">
                                    <a href="/edit-post?id=<?= (int)$post['id'] ?>"
                                       class="btn btn-sm btn-warning">
                                        ✏ Edit
                                    </a>
                                    <a href="/delete-post?id=<?= (int)$post['id'] ?>"
                                       class="btn btn-sm btn-danger"
                                       onclick="return confirm('Delete this post?');">
                                        🗑 Delete
                                    </a>
                                </div>
                            <?php endif; ?>
                        </div>

                        <!-- Content -->
                        <p class="mb-3" style="white-space:pre-wrap;">
                            <?= nl2br(htmlspecialchars($post['content'] ?? '')) ?>
                        </p>

                        <!-- Optional image -->
                        <?php if (!empty($post['image'])): ?>
                            <div class="mb-3">
                                <img src="/<?= htmlspecialchars($post['image']) ?>"
                                     class="img-fluid rounded-3"
                                     style="max-height:360px;object-fit:cover;">
                            </div>
                        <?php endif; ?>

                        <!-- LIKE BUTTON -->
                        <div class="mb-2">
                            <form action="/like" method="POST" class="d-inline">
                                <input type="hidden" name="post_id" value="<?= (int)$post['id'] ?>">
                                <button class="btn btn-sm btn-outline-primary rounded-pill">
                                    <?= $post['liked'] ? '👎 Unlike' : '👍 Like' ?>
                                    (<?= (int)$post['like_count'] ?>)
                                </button>
                            </form>
                        </div>

                        <!-- COMMENT FORM -->
                        <form action="/comment" method="POST" class="mt-2">
                            <input type="hidden" name="post_id" value="<?= (int)$post['id'] ?>">
                            <div class="d-flex gap-2">
                                <input type="text"
                                       name="comment"
                                       class="form-control form-control-sm rounded-pill"
                                       placeholder="Write a comment..."
                                       required>
                                <button class="btn btn-sm btn-primary rounded-pill">Send</button>
                            </div>
                        </form>

                        <!-- SHOW COMMENTS -->
                        <?php if (!empty($post['comments'])): ?>
                            <div class="mt-3">
                                <?php foreach ($post['comments'] as $c): ?>
                                    <div class="bg-light p-2 rounded-3 mb-1">
                                        <strong><?= htmlspecialchars($c['name']) ?>:</strong>
                                        <?= htmlspecialchars($c['comment']) ?>
                                        <div class="small text-muted">
                                            <?= htmlspecialchars($c['created_at']) ?>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>

                    </div>
                </div>
            <?php endforeach; ?>

        <?php endif; ?>

    </div>
</div>

<?php
$content = ob_get_clean();
include __DIR__ . '/../layout.php';
?>