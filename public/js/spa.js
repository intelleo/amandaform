// ============================================
// SPA ROUTER SYSTEM
// ============================================

// Konfigurasi Routes - mapping URL ke API endpoint
const routes = {
  "/": "/api/pages/dashboard",
  "/dashboard": "/api/pages/dashboard",
  "/form": "/api/pages/form",
  "/riwayat": "/api/pages/riwayat",
  "/profile": "/api/pages/profile",
};

// State Management
let currentPage = "dashboard";
let isLoading = false;

// ============================================
// HELPER FUNCTIONS
// ============================================

// Fungsi untuk mendapatkan base URL
function getBaseUrl() {
  // Ambil base URL dari tag <base> jika ada, atau dari window.location
  const baseTag = document.querySelector("base");
  if (baseTag) {
    return baseTag.href;
  }
  return window.location.origin + "/";
}

// Fungsi untuk build full URL
function buildUrl(path) {
  const baseUrl = getBaseUrl();
  return baseUrl + path.replace(/^\//, "");
}

// ============================================
// LOADING STATE
// ============================================

// Tampilkan loading indicator
function showLoading() {
  const appContainer = document.getElementById("app-content");
  if (!appContainer) return;

  appContainer.innerHTML = `
    <div class="flex items-center justify-center h-full min-h-[400px]">
      <div class="text-center">
        <div class="inline-block animate-spin rounded-full h-12 w-12 border-b-2 border-[#FFA15E]"></div>
        <p class="mt-4 text-gray-600">Memuat halaman...</p>
      </div>
    </div>
  `;
}

// Tampilkan error message
function showError(message = "Gagal memuat halaman") {
  const appContainer = document.getElementById("app-content");
  if (!appContainer) return;

  appContainer.innerHTML = `
    <div class="flex items-center justify-center h-full min-h-[400px]">
      <div class="text-center">
        <div class="w-16 h-16 bg-red-50 rounded-full flex items-center justify-center mx-auto mb-4">
          <i class="fas fa-exclamation-triangle text-red-500 text-2xl"></i>
        </div>
        <h3 class="text-lg font-semibold text-gray-900 mb-2">Oops!</h3>
        <p class="text-gray-600 mb-4">${message}</p>
        <button onclick="location.reload()" class="bg-[#FFA15E] hover:bg-[#f7924b] text-white px-4 py-2 rounded-lg transition-colors">
          Muat Ulang
        </button>
      </div>
    </div>
  `;
}

// ============================================
// AJAX FUNCTIONS
// ============================================

// Fungsi untuk load konten dari server via AJAX
async function loadPageContent(apiEndpoint) {
  try {
    const url = buildUrl(apiEndpoint);
    const response = await fetch(url, {
      method: "GET",
      headers: {
        "X-Requested-With": "XMLHttpRequest", // Menandakan ini AJAX request
      },
    });

    if (!response.ok) {
      throw new Error(`HTTP error! status: ${response.status}`);
    }

    const html = await response.text();
    return html;
  } catch (error) {
    console.error("Error loading page:", error);
    throw error;
  }
}

// ============================================
// METADATA FUNCTIONS
// ============================================

// Fungsi untuk extract metadata dari HTML response
function extractMetadata(html) {
  const parser = new DOMParser();
  const doc = parser.parseFromString(html, "text/html");

  return {
    title: doc.querySelector("title")?.textContent || "AmandaForm",
    metaDescription:
      doc.querySelector('meta[name="description"]')?.content || "",
    metaKeywords: doc.querySelector('meta[name="keywords"]')?.content || "",
  };
}

// Fungsi untuk apply metadata ke halaman
function applyMetadata(metadata) {
  // Update page title
  if (metadata.title) {
    document.title = metadata.title;
  }

  // Update meta description
  let metaDesc = document.querySelector('meta[name="description"]');
  if (metaDesc && metadata.metaDescription) {
    metaDesc.content = metadata.metaDescription;
  } else if (metadata.metaDescription) {
    metaDesc = document.createElement("meta");
    metaDesc.name = "description";
    metaDesc.content = metadata.metaDescription;
    document.head.appendChild(metaDesc);
  }

  // Update meta keywords
  let metaKeys = document.querySelector('meta[name="keywords"]');
  if (metaKeys && metadata.metaKeywords) {
    metaKeys.content = metadata.metaKeywords;
  } else if (metadata.metaKeywords) {
    metaKeys = document.createElement("meta");
    metaKeys.name = "keywords";
    metaKeys.content = metadata.metaKeywords;
    document.head.appendChild(metaKeys);
  }
}

// Fungsi untuk extract content dari HTML (tanpa head)
function extractContent(html) {
  const parser = new DOMParser();
  const doc = parser.parseFromString(html, "text/html");

  // Ambil content dari body atau dari .page-wrapper
  const pageWrapper = doc.querySelector(".page-wrapper");
  if (pageWrapper) {
    return pageWrapper.innerHTML;
  }

  return doc.body.innerHTML;
}

// ============================================
// ROUTER FUNCTIONS
// ============================================

// Fungsi untuk render halaman
async function renderPage(route) {
  if (isLoading) return; // Prevent multiple simultaneous loads

  const appContainer = document.getElementById("app-content");
  if (!appContainer) return;

  const apiEndpoint = routes[route] || routes["/dashboard"];

  // Fade out
  appContainer.style.opacity = "0";
  isLoading = true;

  // Tampilkan loading setelah fade out
  setTimeout(async () => {
    showLoading();

    try {
      // Load konten dari server
      const html = await loadPageContent(apiEndpoint);

      // Extract metadata dan content
      const metadata = extractMetadata(html);
      const content = extractContent(html);

      // Apply metadata (update title, meta tags)
      applyMetadata(metadata);

      // Render konten
      appContainer.innerHTML = content;

      // Fade in
      appContainer.style.opacity = "1";

      // Update current page dan navigation
      const pageName = route.replace(/^\//, "") || "dashboard";
      currentPage = pageName;
      updateActiveNavigation(pageName);
    } catch (error) {
      // Tampilkan error
      showError("Gagal memuat halaman. Silakan coba lagi.");
      appContainer.style.opacity = "1";
    } finally {
      isLoading = false;
    }
  }, 150);
}

// Fungsi untuk update active state navigation
function updateActiveNavigation(page) {
  // Hapus semua active state
  document.querySelectorAll("nav a").forEach((link) => {
    link.classList.remove("text-[#FFA15E]", "bg-orange-50");
    link.classList.add("text-gray-600");
  });

  // Tambah active state ke link yang sesuai
  const activeLink = document.querySelector(`nav a[data-route="/${page}"]`);
  if (activeLink) {
    activeLink.classList.remove("text-gray-600");
    activeLink.classList.add("text-[#FFA15E]", "bg-orange-50");
  }
}

// Fungsi untuk navigasi
function navigateTo(route) {
  // Update URL tanpa reload
  window.history.pushState({}, "", route);

  // Render halaman baru
  renderPage(route);
}

// ============================================
// EVENT LISTENERS
// ============================================

// Handle browser back/forward button
window.addEventListener("popstate", () => {
  renderPage(window.location.pathname);
});

// Inisialisasi SPA saat DOM ready
document.addEventListener("DOMContentLoaded", () => {
  // Render halaman pertama
  const initialRoute = window.location.pathname;
  renderPage(initialRoute);

  // Intercept semua klik pada navigation links
  document.addEventListener("click", (e) => {
    const link = e.target.closest("a[data-route]");
    if (link) {
      e.preventDefault();
      const route = link.getAttribute("data-route");
      navigateTo(route);
    }
  });
});
