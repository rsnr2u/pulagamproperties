<?= $this->extend('admin/layout') ?>

<?= $this->section('content') ?>
<div class="mb-3">
    <a href="<?= base_url('admin/blogs') ?>" class="d-inline-flex align-items-center g-1 text-secondary hover:text-primary small transition mb-2">
        <i data-lucide="arrow-left" class="w-4 h-4"></i>
        Back to Blogs
    </a>
    <h1 class="fs-4 fw-bold text-dark"><?= $title ?></h1>
</div>

<div class="bg-white rounded-3 shadow-sm border border-slate-100 overflow-d-none max-w-4xl">
    <form action="<?= isset($blog) ? base_url('admin/blogs/update/' . $blog['id']) : base_url('admin/blogs/store') ?>" method="POST" enctype="multipart/form-data" class="p-2 space-y-6">
        <?= csrf_field() ?>
        
        <?php if (session()->getFlashdata('errors')) : ?>
            <div class="p-2 bg-rose-100 border-start-4 border-endose-500 text-rose-700 small rounded">
                <ul class="list-disc pl-5">
                    <?php foreach (session()->getFlashdata('errors') as $error) : ?>
                        <li><?= esc($error) ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <div class="space-y-6">
            <!-- Blog Title -->
            <div>
                <label for="title" class="d-block small fw-medium text-secondary mb-1">Post Title</label>
                <input class="form-control" type="text" name="title" id="title" value="<?= old('title', $blog['title'] ?? '') ?>" 
                    class="w-100 px-2 py-2 rounded border border-slate-200 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition outline-none" 
                    placeholder="e.g. The Future of Sustainable Living" required>
            </div>

            <!-- Status -->
            <div class="w-1/3">
                <label for="status" class="d-block small fw-medium text-secondary mb-1">Status</label>
                <select class="form-select" name="status" id="status" class="w-100 px-2 py-2 rounded border border-slate-200 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition outline-none">
                    <option value="published" <?= old('status', $blog['status'] ?? '') === 'published' ? 'selected' : '' ?>>Published</option>
                    <option value="draft" <?= old('status', $blog['status'] ?? '') === 'draft' ? 'selected' : '' ?>>Draft</option>
                </select>
            </div>

            <!-- Featured Image -->
            <div>
                <label class="d-block small fw-medium text-secondary mb-1">Featured Image</label>
                <div class="mt-1 flex justify-content-center px-2 pt-5 pb-6 border-2 border-slate-300 border-dashed rounded">
                    <div class="space-y-1 text-center">
                        <i data-lucide="image" class="mx-auto h-12 w-12 text-secondary"></i>
                        <div class="flex small text-secondary">
                            <label for="image" class="position-relative cursor-pointer bg-white rounded fw-medium text-primary hover:text-primary focus-within:outline-none">
                                <span>Upload featured image</span>
                                <input class="form-control sr-only">
                            </label>
                            <p class="pl-1">or drag and drop</p>
                        </div>
                        <p class="small text-muted text-secondary">PNG, JPG, GIF up to 10MB</p>
                    </div>
                </div>
                
                <?php if (isset($blog) && !empty($blog['image'])) : ?>
                    <div class="mt-3 w-48 aspect-video rounded overflow-d-none border border-slate-200">
                        <img src="<?= base_url('uploads/blogs/' . $blog['image']) ?>" class="object-cover w-100 h-100">
                    </div>
                <?php endif; ?>
            </div>

            <!-- Content -->
            <div>
                <label for="content" class="d-block small fw-medium text-secondary mb-1">Content</label>
                <textarea class="form-control w-100 px-2 py-2 rounded border border-slate-200 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition outline-none font-mono small leading-relaxed" 
                    placeholder="Write your article content here..." required><?= old('content', $blog['content'] ?? '') ?></textarea>
                <p class="mt-2 small text-muted text-secondary fst-italic">Supports HTML and basic formatting.</p>
            </div>
        </div>

        <div class="flex justify-content-end pt-4 border-top border-slate-100">
            <button type="submit" class="bg-primary text-white hover:bg-indigo-700 text-white px-2 py-2 rounded fw-medium transition shadow-sm shadow-indigo-200">
                <?= isset($blog) ? 'Update Post' : 'Publish Post' ?>
            </button>
        </div>
    </form>
</div>
<?= $this->endSection() ?>
