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
      const emptyState = document.getElementById("empty-state");
      const createBtn = document.getElementById("create-form-btn");
      const parentContainer = document.querySelector(".page-content");

      if (!emptyState || !parentContainer) return;

      // Helper to close form builder
      const closeFormBuilder = () => {
        const activeForm = document.querySelector(".form-builder-container");
        if (activeForm) activeForm.remove();

        emptyState.classList.remove("hidden");
        if (createBtn) createBtn.classList.remove("hidden");
      };

      // Helper to inject form and set up close handler
      const injectForm = (html) => {
        emptyState.classList.add("hidden");
        if (createBtn) createBtn.classList.add("hidden");

        emptyState.insertAdjacentHTML("afterend", html);

        // Attach close handlers
        // 1. Custom Form Close Button
        const customCloseBtn = document.getElementById("close-custom-form");
        const customCloseBtnMobile = document.getElementById(
          "close-custom-form-mobile"
        );

        if (customCloseBtn) {
          customCloseBtn.addEventListener("click", closeFormBuilder);
        }

        if (customCloseBtnMobile) {
          customCloseBtnMobile.addEventListener("click", closeFormBuilder);
        }

        // 2. Standard Form Close Button (if applicable)
        const standardCloseBtns = document.querySelectorAll(
          ".close-standard-form"
        );
        standardCloseBtns.forEach((btn) => {
          btn.addEventListener("click", closeFormBuilder);
        });
      };

      // Special Layout for "Surat Ijin Tugas" (ID 6)
      if (template.id === 6) {
        // Show Loading State (temporarily inside empty state is fine, or overlay)
        // ideally we might want a spinner, but let's just fetch

        try {
          const response = await fetch(`/api/templates/${template.id}`);
          if (!response.ok) throw new Error("Gagal mengambil template");

          const html = await response.text();
          if (html.trim()) {
            injectForm(html);

            // --- Logic for Surat Ijin Tugas (ID 6) ---

            // 1. Sync Desktop <-> Mobile Inputs
            const desktopForm = document.getElementById(
              "custom-surat-form-desktop"
            );
            const mobileForm = document.getElementById(
              "custom-surat-form-mobile"
            );

            function syncFormData(sourceForm, targetForm) {
              const sourceInputs =
                sourceForm.querySelectorAll("input, textarea");
              sourceInputs.forEach((sourceInput) => {
                const targetInput = targetForm.querySelector(
                  `#${sourceInput.id}`
                );
                if (targetInput) {
                  targetInput.value = sourceInput.value;
                }
              });
            }

            if (desktopForm && mobileForm) {
              desktopForm.addEventListener("input", () =>
                syncFormData(desktopForm, mobileForm)
              );
              mobileForm.addEventListener("input", () =>
                syncFormData(mobileForm, desktopForm)
              );
            }

            // 2. Bind Name to Signature
            const nameInputDesktop = document.querySelector(
              "#custom-surat-form-desktop #nama"
            );
            const nameInputMobile = document.querySelector(
              "#custom-surat-form-mobile #nama"
            );

            function updateSignature(nameVal) {
              const display =
                nameVal && nameVal.trim() !== "" ? nameVal : "Karyawan";
              const sigDesktop = document.getElementById(
                "signature-name-desktop"
              );
              const sigMobile = document.getElementById(
                "signature-name-mobile"
              );

              if (sigDesktop) sigDesktop.textContent = display;
              if (sigMobile) sigMobile.textContent = display;
            }

            if (nameInputDesktop)
              nameInputDesktop.addEventListener("input", (e) =>
                updateSignature(e.target.value)
              );
            if (nameInputMobile)
              nameInputMobile.addEventListener("input", (e) =>
                updateSignature(e.target.value)
              );

            // 3. Define submitToPrint (Global)
            window.submitToPrint = function () {
              const form = document.createElement("form");
              form.method = "POST";
              form.action = "/form/print-preview";
              form.target = "_blank";

              const fields = [
                "tanggal",
                "jam-masuk",
                "jam-keluar",
                "nama",
                "nik",
                "jabatan",
                "tujuan",
              ];

              fields.forEach((id) => {
                // Try desktop input first
                let input = document.querySelector(
                  `#custom-surat-form-desktop #${id}`
                );
                if (!input) {
                  input = document.querySelector(
                    `#custom-surat-form-mobile #${id}`
                  );
                }

                if (input) {
                  const hiddenField = document.createElement("input");
                  hiddenField.type = "hidden";
                  hiddenField.name = id.replace(/-/g, "_");
                  hiddenField.value = input.value;
                  form.appendChild(hiddenField);
                }
              });

              document.body.appendChild(form);
              form.submit();
              document.body.removeChild(form);
            };

            return;
          }
        } catch (err) {
          console.error(err);
          alert("Gagal memuat form. Silakan coba lagi.");
          return;
        }
      }

      // Safe access to questions
      const questionsHtml =
        window.FormConfig && window.FormConfig.getQuestions
          ? window.FormConfig.getQuestions(template.id)
          : '<p class="text-gray-500 italic">Gagal memuat pertanyaan.</p>';

      // Standard Form Builder HTML
      const standardHtml = `
    <div class="form-builder-container">
      <!-- Form Builder Header -->
      <div class="bg-white rounded-lg border border-gray-200 p-6 mb-6">
        <div class="flex items-center justify-between mb-4">
          <div>
            <h2 class="text-xl font-bold text-gray-900">Buat Form: ${template.name}</h2>
            <p class="text-sm text-gray-600 mt-1">${template.description}</p>
          </div>
          <button type="button" class="close-standard-form text-gray-600 hover:text-gray-900 transition-colors">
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
        <button type="button" class="close-standard-form px-6 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50 transition-colors">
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

      injectForm(standardHtml);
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
