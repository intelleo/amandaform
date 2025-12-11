<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= isset($title) ? $title : 'Dashboard' ?> - AmandaForm</title>
    <link rel="stylesheet" href="<?= base_url('css/output.css') ?>">
    <link rel="stylesheet" href="<?= base_url("fonts/aws/css/all.css")?>">
    <style>
        /* Nonaktifkan semua transisi untuk mencegah animasi saat page load */
        .no-transition,
        .no-transition * {
            transition: none !important;
        }
    </style>
</head>
<body class="bg-gray-50 font-sans antialiased">
    <div class="flex h-screen overflow-hidden">
        
        <!-- Sidebar -->
        <aside id="sidebar" class="fixed lg:static inset-y-0 left-0 z-50 w-64 lg:w-64 bg-white border-r border-gray-200 transform -translate-x-full lg:translate-x-0 transition-all duration-300 ease-in-out">
            <div class="flex flex-col h-full">
                <!-- Logo -->
                <div class="w-full flex justify-center items-center h-[70px] border-b border-gray-200 overflow-hidden">
                    <img src="<?= base_url('img/logohitam.png') ?>" id="sidebarLogo" alt="Logo" class="w-[5rem] lg:w-[5rem] transition-all duration-300">
                </div>

                <!-- Menu Label -->
                <div class="px-6 pt-6 pb-2 overflow-hidden">
                    <span id="menuLabel" class="text-xs font-semibold text-gray-400 uppercase tracking-wider transition-opacity duration-300">MENU</span>
                </div>

                <!-- Navigation -->
                <nav class="flex-1 px-4 py-2 overflow-y-auto overflow-x-hidden">
                    <ul class="space-y-1">
                        <!-- Dashboard -->
                        <li>
                            <a href="/dashboard" data-route="/dashboard" class="flex items-center gap-3 px-4 py-3 text-[#FFA15E] bg-orange-50 rounded-lg group transition-all duration-300" title="Dashboard">
                                <i class="fas fa-th-large text-lg flex-shrink-0"></i>
                                <span class="font-medium sidebar-text transition-opacity duration-300">Dashboard</span>
                            </a>
                            <!-- Submenu -->
                            <!-- <ul class="ml-4 mt-2 space-y-1 sidebar-submenu transition-all duration-300">
                                <li>
                                    <a href="#" class="flex items-center gap-3 px-4 py-2 text-sm text-[#FFA15E] bg-orange-50 rounded-lg transition-all duration-300" title="Ecommerce">
                                        <span class="sidebar-text">Ecommerce</span>
                                    </a>
                                </li>
                            </ul> -->
                        </li>

                        <!-- Form -->
                        <li>
                            <a href="/form" data-route="/form" class="flex items-center gap-3 px-4 py-3 text-gray-600 hover:bg-gray-50 rounded-lg group transition-all duration-300" title="Form">
                                <i class="fa-regular fa-file-lines text-lg"></i>
                                <span class="font-medium sidebar-text transition-opacity duration-300">Form</span>
                            </a>
                        </li>
                        <li>
                            <a href="/riwayat" data-route="/riwayat" class="flex items-center gap-3 px-4 py-3 text-gray-600 hover:bg-gray-50 rounded-lg group transition-all duration-300" title="Riwayat">
                               <i class="fa-solid fa-clock-rotate-left text-lg"></i>
                                <span class="font-medium sidebar-text transition-opacity duration-300">Riwayat</span>
                            </a>
                        </li>
                        <li>
                            <a href="/profile" data-route="/profile" class="flex items-center gap-3 px-4 py-3 text-gray-600 hover:bg-gray-50 rounded-lg group transition-all duration-300" title="Profile">
                              <i class="fa-regular fa-user text-lg"></i>
                                <span class="font-medium sidebar-text transition-opacity duration-300">Profile</span>
                            </a>
                        </li>

                </nav>
            </div>
        </aside>

        <!-- Main Content -->
        <div class="flex-1 flex flex-col overflow-hidden">
            
            <!-- Header -->
            <header class="h-[70px] bg-white border-b border-gray-200 sticky top-0 z-40 py-2 px-2">
                <div class="flex items-center justify-between ">
                    <!-- Left: Menu Toggle & Search -->
                    <div class="flex items-center gap-4 flex-1">
                        <!-- Mobile Menu Toggle -->
                        <button id="sidebarToggle" class="lg:hidden text-gray-600 hover:text-gray-900 ">
                            <i class="fas fa-bars text-xl "></i>
                        </button>

                        <!-- Hamburger for Desktop -->
                        <button id="sidebarToggleDesktop" class="hidden lg:block text-gray-600 hover:text-gray-900 cursor-pointer">
                            <i class="fa-solid fa-bars-staggered text-xl"></i>
                        </button>

                        <!-- Search Bar -->
                        <div class="relative flex-1 max-w-md hidden sm:block">
                            <input 
                                type="text" 
                                placeholder="Search or type command..." 
                                class="w-full pl-10 pr-16 py-2 border border-gray-200 rounded-lg focus:outline-none focus:border-[#FFA15E] focus:ring-1 focus:ring-[#FFA15E] text-sm"
                            >
                            <i class="fas fa-search absolute left-3 top-1/2 -translate-y-1/2 text-gray-400"></i>
                            <span class="absolute right-3 top-1/2 -translate-y-1/2 text-xs text-gray-400 border border-gray-200 px-2 py-1 rounded">⌘K</span>
                        </div>
                    </div>

                    <!-- Right: Dark Mode, Notifications, User -->
                    <div class="flex items-center gap-3 sm:gap-4">
                        <!-- Dark Mode Toggle -->
                        <!-- <button class="p-2 text-gray-600 hover:bg-gray-100 rounded-lg transition-colors">
                            <i class="far fa-moon text-lg"></i>
                        </button> -->

                        <!-- Notifications -->
                        <button class="relative p-2 text-gray-600 hover:bg-gray-100 rounded-lg transition-colors">
                          <!-- nnti akan sperti ini jika ada notifikasi surat -->
                            <i class="far fa-bell text-lg"></i>
                            <span class="absolute top-1 right-1 w-2 h-2 bg-orange-500 rounded-full"></span>
                        </button>

                        <!-- User Profile -->
                        <div class="flex items-center gap-2 sm:gap-3 cursor-pointer hover:bg-gray-50 rounded-lg p-2 transition-colors">
                            <div class="hidden sm:block text-right">
                                <p class="text-sm font-medium text-gray-800">Salman Asmandi</p>
                            </div>
                            <img src="<?= base_url('img/user.png') ?>" alt="User" class="w-10 h-10 rounded-full object-cover border-2 border-gray-200">
                            <i class="fas fa-chevron-down text-xs text-gray-400 hidden sm:block"></i>
                        </div>
                    </div>
                </div>
            </header>

            <!-- Main Content Container untuk SPA -->
            <main id="app-content" class="flex-1 overflow-y-auto bg-gray-50 p-6" style="transition: opacity 0.15s ease-in-out;">
                <!-- Konten akan di-load oleh SPA Router -->
            </main>
        </div>
    </div>

    <!-- Sidebar Overlay for Mobile -->
    <div id="sidebarOverlay" class="fixed inset-0 bg-black bg-opacity-50 z-40 lg:hidden hidden"></div>

    <script src="<?= base_url('js/template.js') ?>"></script>
    <script src="<?= base_url('js/spa.js') ?>"></script>

</body>
</html>