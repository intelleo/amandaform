<?= $this->extend('layouts/page_layout') ?>

<?= $this->section('title') ?><?= esc($title) ?><?= $this->endSection() ?>

<?= $this->section('meta_description') ?>
<?= esc($meta_description) ?>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="mb-6">
    <h1 class="text-2xl font-bold text-gray-900"><?= esc($title) ?></h1>
    <p class="text-gray-600 mt-1">Lihat semua aktivitas dan riwayat form Anda</p>
</div>

<!-- Placeholder Content -->
<div class="bg-white rounded-lg p-12 border border-gray-200 text-center">
    <div class="w-20 h-20 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
        <i class="fas fa-clock-rotate-left text-gray-400 text-3xl"></i>
    </div>
    <h3 class="text-lg font-semibold text-gray-900 mb-2">Halaman Riwayat</h3>
    <p class="text-gray-600">Konten halaman riwayat akan segera hadir...</p>
</div>
<?= $this->endSection() ?>
