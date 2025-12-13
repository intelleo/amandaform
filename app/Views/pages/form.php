<?= $this->extend('layouts/page_layout') ?>

<?= $this->section('title') ?><?= esc($title) ?><?= $this->endSection() ?>

<?= $this->section('meta_description') ?>
<?= esc($meta_description) ?>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="page-content">
    <div class="flex items-center justify-between mb-6 max-md:flex-col max-md:items-start max-md:gap-4">
        <div>
            <h1 class="text-2xl font-bold text-gray-900"><?= esc($title) ?></h1>
            <p class="text-gray-600 mt-1">Kelola semua form yang telah Anda buat</p>
        </div>
        <button id="create-form-btn" data-action="create-form" class="bg-[#FFA15E] hover:bg-[#f7924b] text-white px-4 py-2 rounded-lg flex items-center gap-2 transition-colors cursor-pointer">
            <i class="fas fa-plus"></i>
            <span>Buat Form Baru</span>
        </button>
    </div>

    <!-- Placeholder Content -->
    <div id="empty-state" class="bg-white rounded-lg p-12 border border-gray-200 text-center">
        <div class="w-[12rem]  flex items-center justify-center mx-auto mb-4">
            <img src="<?= base_url('img/form.svg') ?>" alt="" class="w-[12rem]">
        </div>
       
        <h3 class="text-lg font-semibold text-gray-900 mb-2">Halaman Form</h3>
        <p class="text-gray-600">klik buat form baru untuk membuat form baru</p>
        
    </div>
</div>

<!-- Form Template Modal (Outside page-content, will be rendered in body) -->
<div id="formTemplateModal" class="fixed inset-0 bg-white/30 backdrop-blur-sm z-50 hidden flex items-center justify-center p-4">
    <div class="modal-content bg-white border-2 border-gray-200 rounded-2xl max-w-4xl w-full max-h-[90vh] overflow-y-auto transform transition-all duration-300 scale-95 opacity-0">
        <!-- Modal Header -->
        <div class="sticky top-0 bg-white border-b border-gray-200 px-6 py-4 flex items-center justify-between rounded-t-2xl">
            <div>
                <h2 class="text-2xl font-bold text-gray-900">Pilih Template Form</h2>
                <p class="text-sm text-gray-600 mt-1">Mulai dengan template yang sudah tersedia atau buat dari awal</p>
            </div>
            <button id="closeTemplateModal" class="text-gray-400 hover:text-gray-600 transition-colors">
                <i class="fas fa-times text-2xl"></i>
            </button>
        </div>

        <!-- Modal Body -->
        <div class="p-6">
            <!-- Template Grid -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <!-- Template: Surat Ijin Tugas -->
                <div data-template-id="6" class="group cursor-pointer border-2 border-gray-200 rounded-xl p-6 hover:border-[#FFA15E] hover:shadow-lg transition-all duration-300">
                    <div class="flex items-start gap-4">
                        <div class="w-14 h-14 bg-orange-50 rounded-xl flex items-center justify-center shrink-0 group-hover:bg-orange-100 transition-colors">
                            <i class="fas fa-briefcase text-[#FFA15E] text-2xl"></i>
                        </div>
                        <div class="flex-1">
                            <h3 class="font-semibold text-gray-900 mb-1 group-hover:text-[#FFA15E] transition-colors">Surat Ijin Tugas</h3>
                            <p class="text-sm text-gray-600 mb-3">Form ijin tugas / dinas luar untuk karyawan (Security Log)</p>
                            <span class="inline-block text-xs bg-orange-100 text-[#FFA15E] px-2 py-1 rounded-full">Official</span>
                        </div>
                    </div>
                </div>

                <!-- Template 1: Survey Kepuasan Pelanggan -->
                <div data-template-id="1" class="group cursor-pointer border-2 border-gray-200 rounded-xl p-6 hover:border-blue-500 hover:shadow-lg transition-all duration-300">
                    <div class="flex items-start gap-4">
                        <div class="w-14 h-14 bg-blue-50 rounded-xl flex items-center justify-center shrink-0 group-hover:bg-blue-100 transition-colors">
                            <i class="fas fa-smile text-blue-600 text-2xl"></i>
                        </div>
                        <div class="flex-1">
                            <h3 class="font-semibold text-gray-900 mb-1 group-hover:text-blue-600 transition-colors">Survey Kepuasan Pelanggan</h3>
                            <p class="text-sm text-gray-600 mb-3">Template untuk mengukur kepuasan pelanggan terhadap produk atau layanan</p>
                            <span class="inline-block text-xs bg-blue-100 text-blue-700 px-2 py-1 rounded-full">Survey</span>
                        </div>
                    </div>
                </div>

                <!-- Template 2: Formulir Pendaftaran -->
                <div data-template-id="2" class="group cursor-pointer border-2 border-gray-200 rounded-xl p-6 hover:border-green-500 hover:shadow-lg transition-all duration-300">
                    <div class="flex items-start gap-4">
                        <div class="w-14 h-14 bg-green-50 rounded-xl flex items-center justify-center shrink-0 group-hover:bg-green-100 transition-colors">
                            <i class="fas fa-user-plus text-green-600 text-2xl"></i>
                        </div>
                        <div class="flex-1">
                            <h3 class="font-semibold text-gray-900 mb-1 group-hover:text-green-600 transition-colors">Formulir Pendaftaran</h3>
                            <p class="text-sm text-gray-600 mb-3">Template untuk pendaftaran event, kursus, atau membership</p>
                            <span class="inline-block text-xs bg-green-100 text-green-700 px-2 py-1 rounded-full">Registration</span>
                        </div>
                    </div>
                </div>

                <!-- Template 3: Feedback Produk -->
                <div data-template-id="3" class="group cursor-pointer border-2 border-gray-200 rounded-xl p-6 hover:border-purple-500 hover:shadow-lg transition-all duration-300">
                    <div class="flex items-start gap-4">
                        <div class="w-14 h-14 bg-purple-50 rounded-xl flex items-center justify-center shrink-0 group-hover:bg-purple-100 transition-colors">
                            <i class="fas fa-comment-dots text-purple-600 text-2xl"></i>
                        </div>
                        <div class="flex-1">
                            <h3 class="font-semibold text-gray-900 mb-1 group-hover:text-purple-600 transition-colors">Feedback Produk</h3>
                            <p class="text-sm text-gray-600 mb-3">Template untuk mengumpulkan feedback dan saran tentang produk</p>
                            <span class="inline-block text-xs bg-purple-100 text-purple-700 px-2 py-1 rounded-full">Feedback</span>
                        </div>
                    </div>
                </div>

                <!-- Template 4: Kuesioner Riset -->
                <div data-template-id="4" class="group cursor-pointer border-2 border-gray-200 rounded-xl p-6 hover:border-orange-500 hover:shadow-lg transition-all duration-300">
                    <div class="flex items-start gap-4">
                        <div class="w-14 h-14 bg-orange-50 rounded-xl flex items-center justify-center shrink-0 group-hover:bg-orange-100 transition-colors">
                            <i class="fas fa-chart-line text-orange-600 text-2xl"></i>
                        </div>
                        <div class="flex-1">
                            <h3 class="font-semibold text-gray-900 mb-1 group-hover:text-orange-600 transition-colors">Kuesioner Riset</h3>
                            <p class="text-sm text-gray-600 mb-3">Template untuk riset pasar dan pengumpulan data penelitian</p>
                            <span class="inline-block text-xs bg-orange-100 text-orange-700 px-2 py-1 rounded-full">Research</span>
                        </div>
                    </div>
                </div>

                <!-- Template 5: Form Kontak -->
                <div data-template-id="5" class="group cursor-pointer border-2 border-gray-200 rounded-xl p-6 hover:border-indigo-500 hover:shadow-lg transition-all duration-300">
                    <div class="flex items-start gap-4">
                        <div class="w-14 h-14 bg-indigo-50 rounded-xl flex items-center justify-center shrink-0 group-hover:bg-indigo-100 transition-colors">
                            <i class="fas fa-envelope text-indigo-600 text-2xl"></i>
                        </div>
                        <div class="flex-1">
                            <h3 class="font-semibold text-gray-900 mb-1 group-hover:text-indigo-600 transition-colors">Form Kontak</h3>
                            <p class="text-sm text-gray-600 mb-3">Template sederhana untuk form kontak atau pertanyaan umum</p>
                            <span class="inline-block text-xs bg-indigo-100 text-indigo-700 px-2 py-1 rounded-full">Contact</span>
                        </div>
                    </div>
                </div>

                <!-- Blank Template -->
                <div data-template-id="0" class="group cursor-pointer border-2 border-dashed border-gray-300 rounded-xl p-6 hover:border-[#FFA15E] hover:shadow-lg transition-all duration-300">
                    <div class="flex items-start gap-4">
                        <div class="w-14 h-14 bg-gray-50 rounded-xl flex items-center justify-center shrink-0 group-hover:bg-orange-50 transition-colors">
                            <i class="fas fa-file text-gray-400 group-hover:text-[#FFA15E] text-2xl transition-colors"></i>
                        </div>
                        <div class="flex-1">
                            <h3 class="font-semibold text-gray-900 mb-1 group-hover:text-[#FFA15E] transition-colors">Form Kosong</h3>
                            <p class="text-sm text-gray-600 mb-3">Mulai dari awal dengan form kosong sesuai kebutuhan Anda</p>
                            <span class="inline-block text-xs bg-gray-100 text-gray-700 px-2 py-1 rounded-full">Blank</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    /* Modal Animation */
    .modal-show {
        transform: scale(1) !important;
        opacity: 1 !important;
    }
</style>

<script src="<?= base_url('js/form-data.js') ?>"></script>
<script src="<?= base_url('js/form-modal.js') ?>"></script>
<?= $this->endSection() ?>
