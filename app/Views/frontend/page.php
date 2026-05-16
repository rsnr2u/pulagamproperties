<?= $this->extend('frontend/layout') ?>

<?= $this->section('content') ?>

<!-- Inner Hero -->
<section class="inner-hero">
    <div class="container text-center">
        <h1 class="display-5"><?= esc($page['title']) ?></h1>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb justify-content-center mb-0">
                <li class="breadcrumb-item"><a href="<?= base_url() ?>" class="text-white opacity-75">Home</a></li>
                <li class="breadcrumb-item active text-warning" aria-current="page"><?= esc($page['title']) ?></li>
            </ol>
        </nav>
    </div>
</section>

<!-- Page Content -->
<section class="py-5 bg-white">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="legal-content-wrapper shadow-sm p-4 p-md-5 border rounded-4 bg-white">
                    <div class="content-body" style="line-height: 1.8; color: #444;">
                        <?= $page['content'] ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<style>
    .legal-content-wrapper h2 {
        font-size: 1.75rem;
        margin-top: 2.5rem;
        margin-bottom: 1.25rem;
        font-weight: 700;
        color: var(--brand-primary);
        border-bottom: 2px solid var(--brand-accent);
        display: inline-block;
        padding-bottom: 5px;
    }
    .legal-content-wrapper h3 {
        font-size: 1.25rem;
        margin-top: 1.5rem;
        margin-bottom: 1rem;
        font-weight: 600;
        color: #333;
    }
    .legal-content-wrapper p {
        margin-bottom: 1.25rem;
    }
    .legal-content-wrapper ul, .legal-content-wrapper ol {
        margin-bottom: 1.25rem;
        padding-left: 1.5rem;
    }
    .legal-content-wrapper li {
        margin-bottom: 0.5rem;
    }
    .breadcrumb-item + .breadcrumb-item::before {
        color: rgba(255, 255, 255, 0.5);
    }
</style>

<?= $this->endSection() ?>
