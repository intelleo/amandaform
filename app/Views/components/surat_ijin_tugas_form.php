<div class="form-builder-container w-full  md:p-8 overflow-y-auto bg-gray-50 md:bg-transparent">
  <!-- Desktop Version (visible on medium screens and up) -->
  <div class="hidden md:block max-w-[300mm] mx-auto bg-white shadow-lg border border-gray-300 p-8 md:p-12 relative">
    <!-- Close Button -->
    <button
      id="close-custom-form"
      type="button"
      class="cursor-pointer absolute top-4 right-4 text-gray-400 hover:text-red-600 transition-colors"
    >
      <i class="fas fa-times text-xl"></i>
    </button>

    <!-- HEADER -->
    <div class="flex items-center justify-between pb-4">
      <div class="w-[140px]">
        <!-- Logo Placeholder -->
        <div class="px-4 py-2 text-center text-sm font-bold">
          <img src="../../img/logohitam.png" alt="Logo" class="w-22" />
        </div>
      </div>
      <div class="flex-1 text-center pt-2">
        <h1 class="text-2xl font-bold tracking-wider uppercase">
          SURAT IJIN TUGAS / DINAS LUAR
        </h1>
      </div>
      <div class="w-[120px]"></div>
    </div>

    <!-- FORM CONTAINER -->
    <form
      id="custom-surat-form-desktop"
      class="space-y-8"
      onsubmit="event.preventDefault();"
    >
      <!-- BOX GRID: Tanggal | Jam Masuk | Jam Keluar -->
      <div class="border-1 border-gray-900">
        <!-- Labels Row -->
        <div
          class="grid grid-cols-1 md:grid-cols-3 text-center border-gray-900 font-bold"
        >
          <div
            class="p-2 border-b-1 md:border-b-0 md:border-r-1 border-gray-900 flex flex-col gap-[1rem] justify-center items-center"
          >
            <p>TANGGAL</p>
            <input
              type="date"
              class="text-center font-normal border-0 focus:ring-0 bg-transparent p-2 placeholder-gray-400 font-mono"
              placeholder="Pilih Tanggal"
            />
          </div>
          <div
            class="p-2 border-b-1 md:border-b-0 md:border-r-1 border-gray-900 flex flex-col gap-[1rem] justify-center items-center"
          >
            JAM MASUK *)
            <div class="flex items-center justify-center gap-1  w-full">
              <input
                type="text"
                class="font-normal outline-0 text-center border-dotted rounded-md border-0 focus:ring-0 bg-transparent focus:border-1 focus:border-[#FFA15E]  font-mono w-[50px] block  "
                placeholder="08:00"
              />
              <span class="font-normal">WITA</span>
            </div>
          </div>
          <div
            class="p-2 border-b-1 md:border-b-0 md:border-r-1 border-gray-900 flex flex-col gap-[1rem] justify-center items-center"
          >
            JAM KELUAR *)
            <div class="flex items-center justify-center gap-2 w-full">
              <input
                type="text"
                class="font-normal outline-0 text-center border-dotted rounded-md border-0 focus:ring-0 bg-transparent focus:border-1 focus:border-[#FFA15E]  font-mono w-[50px] block "
                placeholder="17:00"
              />
              <span class="font-normal">WITA</span>
            </div>
          </div>
        </div>
      </div>

      <!-- DETAILS LIST -->
      <div class="space-y-4 px-2 md:px-6">
        <div class="flex flex-col md:flex-row md:items-center gap-2">
          <label class="w-32 font-medium">Nama</label>
          <span class="hidden md:block">:</span>
          <input
            type="text"
            class="outline-0 flex-1 border-0 border-b border-black border-dotted focus:border-1 focus:border-[#FFA15E] px-2 py-2 bg-transparent placeholder-gray-400"
            placeholder="Nama Karyawan"
          />
        </div>
        <div class="flex flex-col md:flex-row md:items-center gap-2">
          <label class="w-32 font-medium">N I K</label>
          <span class="hidden md:block">:</span>
          <input
            type="text"
            class="outline-0 flex-1 border-0 border-b border-black border-dotted focus:border-1 focus:border-[#FFA15E] px-2 py-2 bg-transparent placeholder-gray-400"
            placeholder="Nomor Induk Karyawan"
          />
        </div>
        <div class="flex flex-col md:flex-row md:items-center gap-2">
          <label class="w-32 font-medium">Jabatan / Bagian</label>
          <span class="hidden md:block">:</span>
          <input
            type="text"
            class="outline-0 flex-1 border-0 border-b border-black border-dotted focus:border-1 focus:border-[#FFA15E] px-2 py-2 bg-transparent placeholder-gray-400"
            placeholder="Jabatan"
          />
        </div>
        <div class="flex flex-col md:flex-row md:items-start gap-2">
          <label class="w-32 font-medium pt-2">Tujuan</label>
          <span class="hidden md:block pt-2">:</span>
          <textarea
            rows="2"
            class="outline-0 flex-1 border-0 border-b border-black border-dotted focus:border-1 focus:border-[#FFA15E] px-2 py-2 bg-transparent placeholder-gray-400 resize-none"
            placeholder="Tujuan dan Keperluan"
          ></textarea>
        </div>
      </div>

      <!-- SIGNATURES -->
      <div class="flex gap-8 pt-12 pb-8 justify-between">
        <div>
          <p class="mb-20 font-medium">Yang Mengajukan<br />Karyawan</p>
          <div class="border-b border-black border-dotted w-[200px]"></div>
        </div>
        <div>
          <p class="mb-20 font-medium">Mengetahui & Menyetujui<br />Atasan</p>
          <div class="border-b border-black border-dotted w-[200px]"></div>
        </div>
      </div>

      <!-- FOOTER NOTES -->
      <div class="text-sm text-gray-600 italic px-2 md:px-6">
        <p>*) Diisi dan dicatat Security</p>
      </div>

      <!-- ACTION BUTTONS -->
      <div
        class="flex justify-end gap-3 pt-8 border-t border-gray-200 mt-8 no-print"
      >
        <button
          type="button"
          class="px-6 py-2 border border-[#FFA15E] text-[#FFA15E] rounded-lg hover:bg-orange-50 transition-colors cursor-pointer"
        >
          Simpan Draft
        </button>
        <button
          type="button"
          onclick="submitToPrint()"
          class="px-6 py-2 bg-[#FFA15E] hover:bg-[#f7924b] text-white rounded-lg transition-colors shadow-md cursor-pointer"
        >
          Publikasikan & Cetak PDF
        </button>
      </div>
    </form>
  </div>

  <!-- Mobile Version (visible on small screens) -->
  <div class="md:hidden w-full mx-auto bg-white shadow-md rounded-lg p-4  relative">
    <!-- Close Button -->
    <button
      id="close-custom-form-mobile"
      type="button"
      class="cursor-pointer absolute top-4 right-4 text-gray-400 hover:text-red-600 transition-colors"
    >
      <i class="fas fa-times text-xl"></i>
    </button>

    <!-- HEADER -->
    <div class="text-center pb-6">
      <img src="../../img/logohitam.png" alt="Logo" class="w-20 mx-auto mb-3" />
      <h1 class="text-xl font-bold tracking-wider uppercase text-gray-800">
        Surat Ijin Tugas / Dinas Luar
      </h1>
    </div>

    <!-- FORM CONTAINER -->
    <form id="custom-surat-form-mobile" class="space-y-4" onsubmit="event.preventDefault();">
      <!-- Tanggal & Jam Section -->
      <div class="grid grid-cols-1 gap-4">
        <div>
          <label for="tanggal" class="block text-sm font-medium text-gray-700 mb-1">Tanggal</label>
          <input
            type="date"
            id="tanggal"
            class="w-full px-3 py-2 border border-gray-300 rounded-lg shadow-sm focus:outline-none focus:ring-[#FFA15E] focus:border-[#FFA15E] sm:text-sm"
          />
        </div>
        <div class="grid grid-cols-2 gap-4">
          <div>
            <label for="jam-masuk" class="block text-sm font-medium text-gray-700 mb-1">Jam Masuk *</label>
            <div class="flex rounded-lg shadow-sm">
              <input
                type="text"
                id="jam-masuk"
                class="flex-1 min-w-0 px-3 py-2 border border-gray-300 rounded-l-lg focus:outline-none focus:ring-[#FFA15E] focus:border-[#FFA15E] sm:text-sm"
                placeholder="08:00"
              />
              <span class="inline-flex items-center px-3 rounded-r-lg border border-l-0 border-gray-300 bg-gray-50 text-gray-500 sm:text-sm">
                WITA
              </span>
            </div>
          </div>
          <div>
            <label for="jam-keluar" class="block text-sm font-medium text-gray-700 mb-1">Jam Keluar *</label>
            <div class="flex rounded-lg shadow-sm">
              <input
                type="text"
                id="jam-keluar"
                class="flex-1 min-w-0 px-3 py-2 border border-gray-300 rounded-l-lg focus:outline-none focus:ring-[#FFA15E] focus:border-[#FFA15E] sm:text-sm"
                placeholder="17:00"
              />
              <span class="inline-flex items-center px-3 rounded-r-lg border border-l-0 border-gray-300 bg-gray-50 text-gray-500 sm:text-sm">
                WITA
              </span>
            </div>
          </div>
        </div>
      </div>

      <!-- Divider -->
      <hr class="border-gray-200" />

      <!-- Details Section -->
      <div class="space-y-4">
        <div>
          <label for="nama" class="block text-sm font-medium text-gray-700 mb-1">Nama</label>
          <input
            type="text"
            id="nama"
            class="w-full px-3 py-2 border border-gray-300 rounded-lg shadow-sm focus:outline-none focus:ring-[#FFA15E] focus:border-[#FFA15E] sm:text-sm"
            placeholder="Masukkan nama karyawan"
          />
        </div>
        <div>
          <label for="nik" class="block text-sm font-medium text-gray-700 mb-1">NIK</label>
          <input
            type="text"
            id="nik"
            class="w-full px-3 py-2 border border-gray-300 rounded-lg shadow-sm focus:outline-none focus:ring-[#FFA15E] focus:border-[#FFA15E] sm:text-sm"
            placeholder="Masukkan Nomor Induk Karyawan"
          />
        </div>
        <div>
          <label for="jabatan" class="block text-sm font-medium text-gray-700 mb-1">Jabatan / Bagian</label>
          <input
            type="text"
            id="jabatan"
            class="w-full px-3 py-2 border border-gray-300 rounded-lg shadow-sm focus:outline-none focus:ring-[#FFA15E] focus:border-[#FFA15E] sm:text-sm"
            placeholder="Masukkan jabatan atau bagian"
          />
        </div>
        <div>
          <label for="tujuan" class="block text-sm font-medium text-gray-700 mb-1">Tujuan</label>
          <textarea
            id="tujuan"
            rows="3"
            class="w-full px-3 py-2 border border-gray-300 rounded-lg shadow-sm focus:outline-none focus:ring-[#FFA15E] focus:border-[#FFA15E] sm:text-sm resize-none"
            placeholder="Jelaskan tujuan dan keperluan dinas luar"
          ></textarea>
        </div>
      </div>
      
      <!-- Signatures Section (Simplified) -->
      <!-- <div class="pt-4 space-y-4">
        <div class="text-center">
          <p class="text-sm text-gray-600 mb-2">Yang Mengajukan</p>
          <div class="border-b-2 border-dotted border-gray-400 w-48 mx-auto"></div>
          <p class="text-xs text-gray-500 mt-1">Karyawan</p>
        </div>
        <div class="text-center">
          <p class="text-sm text-gray-600 mb-2">Mengetahui & Menyetujui</p>
          <div class="border-b-2 border-dotted border-gray-400 w-48 mx-auto"></div>
          <p class="text-xs text-gray-500 mt-1">Atasan</p>
        </div>
      </div> -->

      <!-- Footer Notes -->
      <div class="text-xs text-gray-500 italic">
        <p>*) Wajib diisi dan dicatat oleh Security</p>
      </div>

      <!-- ACTION BUTTONS -->
      <div class="flex gap-3 pt-4">
        <button
          type="button"
          class="flex-1 px-4 py-2 border border-[#FFA15E] text-[#FFA15E] bg-white rounded-lg hover:bg-orange-50 transition-colors cursor-pointer font-medium"
        >
          Simpan Draft
        </button>
        <button
          type="button"
          onclick="submitToPrint()"
          class="flex-1 px-4 py-2 bg-[#FFA15E] hover:bg-[#e68a41] text-white rounded-lg transition-colors shadow-md cursor-pointer font-medium"
        >
          Cetak PDF
        </button>
      </div>
    </form>
  </div>
</div>

