<?= $this->extend('layouts/page_layout') ?>

<?= $this->section('title') ?><?= esc($title) ?><?= $this->endSection() ?>

<?= $this->section('meta_description') ?>
<?= esc($meta_description) ?>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<!-- Header -->
<div class="flex items-center justify-between mb-6">
    <div>
        <h1 class="text-2xl font-bold text-gray-900">Dashboard</h1>
        <p class="text-gray-600 mt-1">Selamat datang kembali! Berikut ringkasan aktivitas Anda.</p>
    </div>
    <button class="bg-[#FFA15E] hover:bg-[#f7924b] text-white px-4 py-2 rounded-lg flex items-center gap-2 transition-colors">
        <i class="fas fa-plus"></i>
        <span>Buat Form Baru</span>
    </button>
</div>

<!-- Stats Cards -->
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
    <!-- Total Form -->
    <div class="bg-white rounded-lg p-6 border border-gray-200 hover:shadow-lg transition-shadow">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm text-gray-600 mb-1">Total Form</p>
                <h3 class="text-3xl font-bold text-gray-900"><?= number_format($stats['total_forms']) ?></h3>
                <p class="text-xs text-green-600 mt-2 flex items-center gap-1">
                    <i class="fas fa-arrow-up text-xs"></i>
                    12% dari bulan lalu
                </p>
            </div>
            <div class="w-12 h-12 bg-blue-50 rounded-full flex items-center justify-center">
                <i class="fas fa-file-alt text-blue-600 text-xl"></i>
            </div>
        </div>
    </div>

    <!-- Form Aktif -->
    <div class="bg-white rounded-lg p-6 border border-gray-200 hover:shadow-lg transition-shadow">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm text-gray-600 mb-1">Form Aktif</p>
                <h3 class="text-3xl font-bold text-gray-900"><?= number_format($stats['active_forms']) ?></h3>
                <p class="text-xs text-gray-500 mt-2">Sedang berjalan</p>
            </div>
            <div class="w-12 h-12 bg-green-50 rounded-full flex items-center justify-center">
                <i class="fas fa-check-circle text-green-600 text-xl"></i>
            </div>
        </div>
    </div>

    <!-- Total Responden -->
    <div class="bg-white rounded-lg p-6 border border-gray-200 hover:shadow-lg transition-shadow">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm text-gray-600 mb-1">Total Responden</p>
                <h3 class="text-3xl font-bold text-gray-900"><?= number_format($stats['total_respondents']) ?></h3>
                <p class="text-xs text-green-600 mt-2 flex items-center gap-1">
                    <i class="fas fa-arrow-up text-xs"></i>
                    8% dari bulan lalu
                </p>
            </div>
            <div class="w-12 h-12 bg-purple-50 rounded-full flex items-center justify-center">
                <i class="fas fa-users text-purple-600 text-xl"></i>
            </div>
        </div>
    </div>

    <!-- Form Selesai -->
    <div class="bg-white rounded-lg p-6 border border-gray-200 hover:shadow-lg transition-shadow">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm text-gray-600 mb-1">Form Selesai</p>
                <h3 class="text-3xl font-bold text-gray-900"><?= number_format($stats['completed_forms']) ?></h3>
                <p class="text-xs text-gray-500 mt-2">Bulan ini</p>
            </div>
            <div class="w-12 h-12 bg-orange-50 rounded-full flex items-center justify-center">
                <i class="fas fa-clipboard-check text-[#FFA15E] text-xl"></i>
            </div>
        </div>
    </div>
</div>

<!-- Main Content Grid -->
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <!-- Recent Activities -->
    <div class="lg:col-span-2 bg-white rounded-lg p-6 border border-gray-200">
        <div class="flex items-center justify-between mb-4">
            <h2 class="text-lg font-semibold text-gray-900">Aktivitas Terbaru</h2>
            <button class="text-sm text-[#FFA15E] hover:text-[#f7924b]">Lihat Semua</button>
        </div>
        <div class="space-y-4">
            <?php foreach ($activities as $activity): ?>
            <!-- Activity Item -->
            <div class="flex items-start gap-4 p-3 hover:bg-gray-50 rounded-lg transition-colors">
                <div class="w-10 h-10 <?= $activity['icon_bg'] ?> rounded-full flex items-center justify-center shrink-0">
                    <i class="fas <?= $activity['icon'] ?> <?= $activity['icon_color'] ?>"></i>
                </div>
                <div class="flex-1">
                    <p class="text-sm font-medium text-gray-900"><?= esc($activity['title']) ?></p>
                    <p class="text-xs text-gray-500 mt-1"><?= esc($activity['time']) ?></p>
                </div>
                <?php if ($activity['badge']): ?>
                <span class="text-xs bg-green-100 text-green-700 px-2 py-1 rounded-full"><?= esc($activity['badge']) ?></span>
                <?php endif; ?>
            </div>
            <?php endforeach; ?>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="bg-white rounded-lg p-6 border border-gray-200">
        <h2 class="text-lg font-semibold text-gray-900 mb-4">Quick Actions</h2>
        <div class="space-y-3">
            <button class="w-full flex items-center gap-3 p-3 border border-gray-200 rounded-lg hover:border-[#FFA15E] hover:bg-orange-50 transition-colors group">
                <div class="w-10 h-10 bg-blue-50 group-hover:bg-blue-100 rounded-lg flex items-center justify-center">
                    <i class="fas fa-plus text-blue-600"></i>
                </div>
                <div class="text-left">
                    <p class="text-sm font-medium text-gray-900">Buat Form Baru</p>
                    <p class="text-xs text-gray-500">Mulai form kosong</p>
                </div>
            </button>

            <button class="w-full flex items-center gap-3 p-3 border border-gray-200 rounded-lg hover:border-[#FFA15E] hover:bg-orange-50 transition-colors group">
                <div class="w-10 h-10 bg-green-50 group-hover:bg-green-100 rounded-lg flex items-center justify-center">
                    <i class="fas fa-list text-green-600"></i>
                </div>
                <div class="text-left">
                    <p class="text-sm font-medium text-gray-900">Lihat Semua Form</p>
                    <p class="text-xs text-gray-500">Kelola form Anda</p>
                </div>
            </button>

            <button class="w-full flex items-center gap-3 p-3 border border-gray-200 rounded-lg hover:border-[#FFA15E] hover:bg-orange-50 transition-colors group">
                <div class="w-10 h-10 bg-purple-50 group-hover:bg-purple-100 rounded-lg flex items-center justify-center">
                    <i class="fas fa-chart-bar text-purple-600"></i>
                </div>
                <div class="text-left">
                    <p class="text-sm font-medium text-gray-900">Lihat Statistik</p>
                    <p class="text-xs text-gray-500">Analisis data</p>
                </div>
            </button>

            <button class="w-full flex items-center gap-3 p-3 border border-gray-200 rounded-lg hover:border-[#FFA15E] hover:bg-orange-50 transition-colors group">
                <div class="w-10 h-10 bg-orange-50 group-hover:bg-orange-100 rounded-lg flex items-center justify-center">
                    <i class="fas fa-download text-[#FFA15E]"></i>
                </div>
                <div class="text-left">
                    <p class="text-sm font-medium text-gray-900">Export Data</p>
                    <p class="text-xs text-gray-500">Download laporan</p>
                </div>
            </button>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
