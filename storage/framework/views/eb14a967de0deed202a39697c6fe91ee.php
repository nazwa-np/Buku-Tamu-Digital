<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $__env->yieldContent('judul', 'Registrasi Tamu'); ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet">
    <link rel="stylesheet" href="<?php echo e('css/app.css'); ?>">
</head>
<body>
    <div class="container-fluid">
        <div class="row">
            <nav class="col-md-2 d-none d-md-block sidebar py-4">
                <div class="text-center mb-4">
                    <i class="bi bi-person-badge fs-1 text-white"></i>
                    <h5 class="text-white mt-2">Registrasi Tamu</h5>
                </div>

                <ul class="nav flex-column px-3">
                    <li class="nav-item mb-2">
                        <a class="nav-link rounded" href="<?php echo e(route('tamu.beranda')); ?>">
                            <i class="bi bi-house-door me-2"></i> Beranda
                        </a>
                    </li>
                    <li class="nav-item mb-2">
                        <a class="nav-link rounded" href="<?php echo e(route('tamu.create')); ?>">
                            <i class="bi bi-person-plus me-2"></i> Registrasi 
                        </a>
                    </li>
                    <li class="nav-item mb-2">
                        <a class="nav-link rounded" href="<?php echo e(route('tamu.ekspor')); ?>">
                            <i class="bi bi-download me-2"></i> Ekspor Data
                        </a>
                    </li>
                </ul>
            </nav>

            <main class="col-md-10 ms-sm-auto px-4 py-4">
                <?php if(session('sukses')): ?>
                    <div class="alert alert-success alert-dismissible fade show">
                        <?php echo e(session('sukses')); ?>

                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>

                <?php echo $__env->yieldContent('konten'); ?>
            </main>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
<?php /**PATH C:\laragon\www\BukuTamu Digital\BukuTamu Digital\resources\views/layouts/app.blade.php ENDPATH**/ ?>