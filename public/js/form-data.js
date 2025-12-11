/**
 * FORM CONFIGURATION DATA
 * Berisi data template form dan pertanyaan-pertanyaan default.
 * File ini terpisah dari logika modal agar mudah dikelola.
 */

window.FormConfig = {
  // Daftar Template Form yang tersedia
  templates: [
    {
      id: 1,
      name: "Survey Kepuasan Pelanggan",
      description: "Formulir standar untuk mengumpulkan feedback pelanggan.",
      icon: "fa-smile",
    },
    {
      id: 2,
      name: "Formulir Pendaftaran",
      description: "Template pendaftaran peserta event atau member baru.",
      icon: "fa-user-plus",
    },
    {
      id: 3,
      name: "Pengajuan Cuti",
      description: "Formulir pengajuan cuti tahunan atau sakit.",
      icon: "fa-calendar-minus",
    },
    {
      id: 4,
      name: "Laporan Absensi",
      description: "Template untuk rekap kehadiran karyawan.",
      icon: "fa-user-clock",
    },
    {
      id: 5,
      name: "Laporan Lembur",
      description: "Formulir pencatatan jam lembur karyawan.",
      icon: "fa-business-time",
    },
    {
      id: 6,
      name: "Surat Ijin Tugas / Dinas Luar",
      description: "Surat ijin resmi untuk tugas dinas luar kantor.",
      icon: "fa-file-signature",
    },
  ],

  // Fungsi untuk mengambil daftar pertanyaan berdasarkan ID Template
  getQuestions: function (templateId) {
    const questions = {
      1: [
        // Survey Kepuasan Pelanggan
        {
          type: "rating",
          question: "Seberapa puas Anda dengan layanan kami?",
          required: true,
        },
        {
          type: "textarea",
          question: "Apa yang paling Anda sukai dari produk/layanan kami?",
          required: false,
        },
        {
          type: "textarea",
          question: "Apa yang perlu kami tingkatkan?",
          required: false,
        },
      ],
      2: [
        // Formulir Pendaftaran
        {
          type: "text",
          question: "Nama Lengkap",
          required: true,
        },
        {
          type: "email",
          question: "Email",
          required: true,
        },
        {
          type: "text",
          question: "Nomor Telepon",
          required: true,
        },
      ],
      6: [
        // Surat Ijin Tugas / Dinas Luar
        {
          type: "date",
          question: "Tanggal",
          required: true,
        },
        {
          type: "time",
          question: "Jam Keluar",
          required: true,
        },
        {
          type: "time",
          question: "Jam Masuk (Rencana Kembali)",
          required: true,
        },
        {
          type: "text",
          question: "Nama Karyawan",
          required: true,
        },
        {
          type: "text",
          question: "NIK",
          required: true,
        },
        {
          type: "text",
          question: "Jabatan / Bagian",
          required: true,
        },
        {
          type: "textarea",
          question: "Tujuan Dinas",
          required: true,
        },
      ],
    };

    // Default ke template 1 jika ID tidak ada
    const templateQuestions = questions[templateId] || questions[1];

    // Generate HTML untuk pertanyaan
    return templateQuestions
      .map(
        (q, index) => `
    <div class="border border-gray-200 rounded-lg p-4 hover:border-[#FFA15E] transition-colors">
      <div class="flex items-start justify-between mb-3">
        <div class="flex-1">
          <div class="flex items-center gap-2 mb-2">
            <span class="text-sm font-medium text-gray-500">Pertanyaan ${
              index + 1
            }</span>
            ${
              q.required
                ? '<span class="text-xs bg-red-100 text-red-700 px-2 py-0.5 rounded-full">Wajib</span>'
                : ""
            }
          </div>
          <input type="text" 
                 value="${q.question}"
                 class="w-full text-gray-900 font-medium border-0 border-b border-transparent hover:border-gray-300 focus:border-[#FFA15E] focus:ring-0 px-0 py-1">
        </div>
        <div class="flex items-center gap-2 ml-4">
          <button class="text-gray-400 hover:text-gray-600 transition-colors">
            <i class="fas fa-grip-vertical"></i>
          </button>
          <button class="text-gray-400 hover:text-red-600 transition-colors">
            <i class="fas fa-trash"></i>
          </button>
        </div>
      </div>
      
      <div class="flex items-center gap-4 text-sm">
        <select class="border border-gray-300 rounded px-3 py-1 text-gray-700">
          <option value="text" ${
            q.type === "text" ? "selected" : ""
          }>Teks Pendek</option>
          <option value="textarea" ${
            q.type === "textarea" ? "selected" : ""
          }>Teks Panjang</option>
          <option value="email" ${
            q.type === "email" ? "selected" : ""
          }>Email</option>
          <option value="date" ${
            q.type === "date" ? "selected" : ""
          }>Tanggal</option>
          <option value="time" ${
            q.type === "time" ? "selected" : ""
          }>Jam</option>
          <option value="rating" ${
            q.type === "rating" ? "selected" : ""
          }>Rating</option>
          <option value="choice" ${
            q.type === "choice" ? "selected" : ""
          }>Pilihan Ganda</option>
        </select>
        
        <label class="flex items-center gap-2 cursor-pointer">
          <input type="checkbox" ${
            q.required ? "checked" : ""
          } class="rounded text-[#FFA15E] focus:ring-[#FFA15E]">
          <span class="text-gray-700">Wajib diisi</span>
        </label>
      </div>
    </div>
  `
      )
      .join("");
  },
};
