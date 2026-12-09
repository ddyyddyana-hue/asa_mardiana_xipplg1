

<?php $__env->startSection('title', 'Dashboard'); ?>

<?php $__env->startSection('content'); ?>

<h2 class="page-title">Dashboard</h2>

<div class="welcome-card">

    <div class="welcome-text">
        <h3>
            Selamat Datang<br>
            di Jurusan PPLG
        </h3>

        <p>
            Pengembangan Perangkat Lunak dan Gim
        </p>
    </div>

    <div class="computer">
        🖥️
    </div>

</div>

<div class="stats">

    <div class="stat-card">
        <div class="stat-icon">⚙️</div>
        <p>Siswa</p>
    </div>

    <div class="stat-card">
        <div class="stat-icon">👤</div>
        <p>Guru</p>
    </div>

    <div class="stat-card">
        <div class="stat-icon">🏆</div>
        <p>Berprestasi</p>
    </div>

</div>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.pplg', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\pcppl\project-asasmardiana-laravel13\resources\views/portofolio/dashboard.blade.php ENDPATH**/ ?>