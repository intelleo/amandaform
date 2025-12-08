<?= $this->extend('layouts/page_layout') ?>

<?= $this->section('title') ?><?= esc($title) ?><?= $this->endSection() ?>

<?= $this->section('meta_description') ?>
<?= esc($meta_description) ?>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="flex items-center justify-between mb-6">
    <div>
        <h1 class="text-2xl font-bold text-gray-900"><?= esc($title) ?></h1>
        <p class="text-gray-600 mt-1">Kelola semua form yang telah Anda buat</p>
    </div>
    <button class="bg-[#FFA15E] hover:bg-[#f7924b] text-white px-4 py-2 rounded-lg flex items-center gap-2 transition-colors">
        <i class="fas fa-plus"></i>
        <span>Buat Form Baru</span>
    </button>
</div>

<!-- Placeholder Content -->
<div class="bg-white rounded-lg p-12 border border-gray-200 text-center">
    <div class="w-20 h-20 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
        <i class="fas fa-file-alt text-gray-400 text-3xl"></i>
    </div>
    <h3 class="text-lg font-semibold text-gray-900 mb-2">Halaman Form</h3>
    <p class="text-gray-600">Konten halaman form akan segera hadir...</p>
</div>
<?= $this->endSection() ?>
