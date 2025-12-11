// ============================================
// SIDEBAR TOGGLE FUNCTIONALITY
// ============================================

// Ambil elemen-elemen yang diperlukan
const sidebar = document.getElementById("sidebar");
const sidebarToggle = document.getElementById("sidebarToggle");
const sidebarToggleDesktop = document.getElementById("sidebarToggleDesktop");
const sidebarOverlay = document.getElementById("sidebarOverlay");

// ============================================
// LOCALSTORAGE - Simpan & Muat Status Sidebar
// ============================================
const SIDEBAR_STATE_KEY = "sidebarCollapsed";

// Fungsi untuk menyimpan status sidebar ke localStorage
function saveSidebarState(isCollapsed) {
  localStorage.setItem(SIDEBAR_STATE_KEY, isCollapsed ? "true" : "false");
}

// Fungsi untuk memuat status sidebar dari localStorage
function loadSidebarState() {
  const savedState = localStorage.getItem(SIDEBAR_STATE_KEY);
  return savedState === "true";
}

// Fungsi untuk menerapkan status collapsed ke sidebar
function applySidebarState(isCollapsed) {
  const sidebarNavLinks = sidebar.querySelectorAll("nav a");

  if (isCollapsed) {
    // Terapkan mode mini (Desktop Only)
    sidebar.classList.add("sidebar-collapsed", "lg:w-20");
    sidebar.classList.remove("lg:w-64");

    // Ubah warna button hamburger ke orange
    sidebarToggleDesktop?.classList.remove("text-gray-600");
    sidebarToggleDesktop?.classList.add("text-[#FFA15E]");

    // Atur posisi icon di tengah (Desktop Only)
    sidebarNavLinks.forEach((el) => {
      el.classList.add("lg:justify-center");
    });

    // Sembunyikan semua elemen text (Desktop Only)
    // HAPUS opacity-0 karena itu menyembunyikan text di mobile juga!
    document.querySelectorAll(".sidebar-text").forEach((el) => {
      el.classList.add("lg:hidden");
    });

    // Sembunyikan submenu (Desktop Only)
    document.querySelectorAll(".sidebar-submenu").forEach((el) => {
      el.classList.add("lg:hidden");
    });

    // Kecilkan ukuran logo (Desktop Only)
    // HAPUS remove("w-[5rem]") agar ukuran mobile tetap terjaga!
    // Ganti class lg:w-[5rem] (desktop besar) menjadi lg:w-10 (desktop kecil)
    const logo = document.getElementById("sidebarLogo");
    if (logo) {
      logo.classList.remove("lg:w-[5rem]");
      logo.classList.add("lg:w-10");
    }
  } else {
    // Terapkan mode penuh
    sidebar.classList.remove("sidebar-collapsed", "lg:w-20");
    sidebar.classList.add("lg:w-64");

    // Kembalikan warna button hamburger ke abu-abu
    sidebarToggleDesktop?.classList.remove("text-[#FFA15E]");
    sidebarToggleDesktop?.classList.add("text-gray-600");

    // Kembalikan alignment nav links
    sidebarNavLinks.forEach((el) => {
      el.classList.remove("lg:justify-center");
    });

    // Tampilkan semua elemen text
    document.querySelectorAll(".sidebar-text").forEach((el) => {
      el.classList.remove("lg:hidden");
    });

    // Tampilkan submenu
    document.querySelectorAll(".sidebar-submenu").forEach((el) => {
      el.classList.remove("lg:hidden");
    });

    // Kembalikan ukuran logo
    const logo = document.getElementById("sidebarLogo");
    if (logo) {
      logo.classList.remove("lg:w-10");
      logo.classList.add("lg:w-[5rem]");
    }
  }
}

// ============================================
// INISIALISASI - Muat Status dari LocalStorage
// ============================================
// Terapkan status sidebar yang tersimpan saat halaman dimuat
document.addEventListener("DOMContentLoaded", () => {
  const isCollapsed = loadSidebarState();
  if (isCollapsed) {
    // Nonaktifkan animasi sementara untuk menghindari animasi saat refresh
    sidebar.classList.add("no-transition");

    // Terapkan state tanpa animasi
    applySidebarState(true);

    // Aktifkan kembali animasi setelah state diterapkan
    // Gunakan setTimeout untuk memastikan class sudah diterapkan
    setTimeout(() => {
      sidebar.classList.remove("no-transition");
    }, 50);
  }
});

// ============================================
// TOGGLE MOBILE (Slide In/Out)
// ============================================
// Fungsi untuk membuka/menutup sidebar di mode mobile
sidebarToggle?.addEventListener("click", () => {
  sidebar.classList.toggle("-translate-x-full");
  sidebarOverlay.classList.toggle("hidden");
});

// ============================================
// TOGGLE DESKTOP (Mini Sidebar Mode)
// ============================================
// Fungsi untuk mengubah sidebar antara mode penuh dan mode mini (hanya icon)
sidebarToggleDesktop?.addEventListener("click", () => {
  const isCollapsed = sidebar.classList.contains("sidebar-collapsed");

  // Toggle status dan simpan ke localStorage
  applySidebarState(!isCollapsed);
  saveSidebarState(!isCollapsed);
});

// ============================================
// OVERLAY CLICK (Mobile Only)
// ============================================
// Tutup sidebar ketika overlay diklik (hanya di mobile)
sidebarOverlay?.addEventListener("click", () => {
  sidebar.classList.add("-translate-x-full");
  sidebarOverlay.classList.add("hidden");
});
