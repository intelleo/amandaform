// Guard clause to prevent execution in non-browser environments or re-execution
if (typeof window !== "undefined" && !window.formModalScriptRunning) {
  window.formModalScriptRunning = true;

  (function () {
    // ============================================
    // STATE MANAGEMENT
    // ============================================
    let isModalOpen = false;

    // Use global configuration or fallback to empty array
    const formTemplates =
      window.FormConfig && window.FormConfig.templates
        ? window.FormConfig.templates
        : [];

    // ============================================
    // MODAL FUNCTIONS
    // ============================================
    function openTemplateModal() {
      const modal = document.getElementById("formTemplateModal");
      const grid = document.getElementById("templateGrid");

      if (modal) {
        // Render templates only if grid exists (Dynamic Mode)
        if (grid) {
          grid.innerHTML = formTemplates
            .map(
              (t) => `
            <div class="group relative bg-white border border-gray-200 rounded-xl p-6 cursor-pointer hover:border-[#FFA15E] hover:shadow-md transition-all duration-300" 
                 onclick="formModal.selectTemplate(${t.id})"
                 data-template-id="${t.id}">
              <div class="flex items-start gap-4">
                <div class="w-12 h-12 rounded-lg bg-orange-50 flex items-center justify-center text-[#FFA15E] group-hover:scale-110 transition-transform duration-300">
                  <i class="fas ${t.icon} text-xl"></i>
                </div>
                <div class="flex-1">
                  <h3 class="text-lg font-semibold text-gray-900 group-hover:text-[#FFA15E] transition-colors mb-2">${t.name}</h3>
                  <p class="text-sm text-gray-500 leading-relaxed">${t.description}</p>
                </div>
              </div>
            </div>
          `
            )
            .join("");
        }

        // Show modal
        modal.classList.remove("hidden");
        // Trigger reflow for animation
        void modal.offsetWidth;
        const content = modal.querySelector("div");
        if (content) {
          content.classList.remove("opacity-0", "scale-95");
          content.classList.add("opacity-100", "scale-100");
        }
        isModalOpen = true;
      }
    }

    function closeTemplateModal() {
      const modal = document.getElementById("formTemplateModal");
      if (modal) {
        const modalContent = modal.querySelector("div");
        modalContent.classList.remove("opacity-100", "scale-100");
        modalContent.classList.add("opacity-0", "scale-95");

        setTimeout(() => {
          modal.classList.add("hidden");
          isModalOpen = false;
        }, 200);
      }
    }

    function selectTemplate(templateId) {
      const template = formTemplates.find((t) => t.id === templateId);

      if (template) {
        console.log("Template dipilih:", template);

        // Close modal
        closeTemplateModal();

        // Show form builder
        showFormBuilder(template);
      }
    }

    async function showFormBuilder(template) {
      const targetElement = document.getElementById("empty-state");
      if (!targetElement) return;

      // Special Layout for "Surat Ijin Tugas" (ID 6)
      // Fetches HTML from server-side partial view
      if (template.id === 6) {
        // Show Loading State
        targetElement.innerHTML = `
          <div class="flex flex-col items-center justify-center w-full h-full text-gray-500">
            <i class="fas fa-spinner fa-spin text-4xl mb-4 text-[#FFA15E]"></i>
            <p>Memuat formulir...</p>
          </div>
        `;

        try {
          const response = await fetch(`/api/templates/${template.id}`);
          if (!response.ok) throw new Error("Gagal mengambil template");

          const html = await response.text();
          if (html.trim()) {
            targetElement.outerHTML = html;
            return;
          }
        } catch (err) {
          console.error(err);
          targetElement.innerHTML = `
                <div class="text-center text-red-500 p-8">
                    <p>Terjadi kesalahan saat memuat form.</p>
                    <button onclick="location.reload()" class="mt-4 underline">Muat Ulang</button>
                </div>
            `;
          return;
        }
      }

      // Safe access to getQuestions
      const questionsHtml =
        window.FormConfig && window.FormConfig.getQuestions
          ? window.FormConfig.getQuestions(template.id)
          : '<p class="text-gray-500 italic">Gagal memuat pertanyaan.</p>';

      // Standard Form Builder for ALL templates
      targetElement.outerHTML = `
    <div class="form-builder-container">
      <!-- Form Builder Header -->
      <div class="bg-white rounded-lg border border-gray-200 p-6 mb-6">
        <div class="flex items-center justify-between mb-4">
          <div>
            <h2 class="text-xl font-bold text-gray-900">Buat Form: ${template.name}</h2>
            <p class="text-sm text-gray-600 mt-1">${template.description}</p>
          </div>
          <button onclick="location.reload()" class="text-gray-600 hover:text-gray-900 transition-colors">
            <i class="fas fa-times text-xl"></i>
          </button>
        </div>
        
        <!-- Form Title Input -->
        <div class="mb-4">
          <label class="block text-sm font-medium text-gray-700 mb-2">Judul Form</label>
          <input type="text" 
                 placeholder="Masukkan judul form Anda" 
                 value="${template.name}"
                 class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#FFA15E] focus:border-transparent">
        </div>
        
        <!-- Form Description Input -->
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-2">Deskripsi Form</label>
          <textarea 
            placeholder="Masukkan deskripsi form Anda" 
            rows="3"
            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#FFA15E] focus:border-transparent">${template.description}</textarea>
        </div>
      </div>
      
      <!-- Form Fields -->
      <div class="bg-white rounded-lg border border-gray-200 p-6 mb-6">
        <div class="flex items-center justify-between mb-4">
          <h3 class="text-lg font-semibold text-gray-900">Pertanyaan Form</h3>
          <button class="bg-[#FFA15E] hover:bg-[#f7924b] text-white px-4 py-2 rounded-lg flex items-center gap-2 transition-colors text-sm">
            <i class="fas fa-plus"></i>
            <span>Tambah Pertanyaan</span>
          </button>
        </div>
        
        <!-- Sample Questions -->
        <div class="space-y-4">
          ${questionsHtml}
        </div>
      </div>
      
      <!-- Action Buttons -->
      <div class="flex items-center justify-between">
        <button onclick="location.reload()" class="px-6 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50 transition-colors">
          Batal
        </button>
        <div class="flex gap-3">
          <button class="px-6 py-2 border border-[#FFA15E] text-[#FFA15E] rounded-lg hover:bg-orange-50 transition-colors">
            Simpan Draft
          </button>
          <button class="px-6 py-2 bg-[#FFA15E] hover:bg-[#f7924b] text-white rounded-lg transition-colors">
            Publikasikan Form
          </button>
        </div>
      </div>
    </div>
  `;
    }

    // ============================================
    // EVENT LISTENERS (Event Delegation)
    // ============================================

    // Event delegation untuk semua klik
    document.addEventListener("click", (e) => {
      // Tombol "Buat Form Baru"
      const createFormButton = e.target.closest('[data-action="create-form"]');
      if (createFormButton) {
        e.preventDefault();
        openTemplateModal();
        return;
      }

      // Tombol close modal
      if (e.target.closest("#closeTemplateModal")) {
        closeTemplateModal();
        return;
      }

      // Template card
      const templateCard = e.target.closest("[data-template-id]");
      if (templateCard) {
        const templateId = parseInt(templateCard.dataset.templateId);
        selectTemplate(templateId);
        return;
      }

      // Backdrop click
      const modal = document.getElementById("formTemplateModal");
      if (modal && e.target === modal) {
        closeTemplateModal();
        return;
      }
    });

    // ESC key
    document.addEventListener("keydown", (e) => {
      if (e.key === "Escape" && isModalOpen) {
        closeTemplateModal();
      }
    });

    // Export functions
    window.formModal = {
      open: openTemplateModal,
      close: closeTemplateModal,
      selectTemplate: selectTemplate,
      templates: formTemplates,
    };
  })(); // End of IIFE wrapper
}
