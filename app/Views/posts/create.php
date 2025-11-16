<?php ob_start(); ?>

<div class="d-flex justify-content-center mt-4">
    <div class="card border-0 shadow-lg rounded-4 p-4 p-md-5 w-100" style="max-width: 720px;">
        
        <div class="d-flex justify-content-between align-items-center mb-3">
            <div>
                <h3 class="mb-1">Create a New Post</h3>
                <p class="text-muted small mb-0">Share what’s on your mind with your friends.</p>
            </div>
            <span class="badge bg-primary-subtle text-primary rounded-pill d-none d-md-inline">
                New
            </span>
        </div>

        <form action="/create-post" method="POST" enctype="multipart/form-data" class="mt-3">

            <div class="mb-3">
                <label class="form-label fw-semibold">Status Text</label>
                <textarea
                    name="content"
                    class="form-control rounded-3"
                    rows="4"
                    placeholder="What's on your mind?"
                    required
                ></textarea>
            </div>

            <div class="mb-4">
                <label class="form-label fw-semibold">Upload Image <span class="text-muted">(optional)</span></label>
                <input type="file" name="image" class="form-control rounded-3">
                <div class="form-text">
                    JPG, PNG or GIF — up to 5 MB.
                </div>
            </div>

            <div class="d-flex align-items-center gap-2">
                <button type="submit" class="btn btn-primary rounded-pill px-4">
                    Post
                </button>
                <a href="/posts" class="btn btn-outline-secondary rounded-pill px-4">
                    View All Posts
                </a>
            </div>

        </form>
    </div>
</div>

<?php
$content = ob_get_clean();
include __DIR__ . '/../layout.php';
?>