<?php ob_start(); ?>

<div class="row justify-content-center mt-4">
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm rounded-4 p-4 p-md-5">
            <h3 class="mb-3">Edit Post</h3>

            <form action="/edit-post" method="POST">
                <input type="hidden" name="id" value="<?= (int)$post['id'] ?>">

                <div class="mb-3">
                    <label class="form-label fw-semibold">Content</label>
                    <textarea
                        name="content"
                        class="form-control rounded-3"
                        rows="4"
                        required
                    ><?= htmlspecialchars($post['content'] ?? '') ?></textarea>
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary rounded-pill px-4">
                        Save Changes
                    </button>
                    <a href="/posts" class="btn btn-outline-secondary rounded-pill px-4">
                        Cancel
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>

<?php
$content = ob_get_clean();
include __DIR__ . '/../layout.php';
?>