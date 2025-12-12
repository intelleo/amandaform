<div class="form-builder-container w-full p-4 md:p-8 overflow-y-auto">
  <div
    class="max-w-[300mm] mx-auto bg-white shadow-lg border border-gray-300 p-8 md:p-12 relative"
  >
    <!-- Close Button -->
    <button
      onclick="location.reload()"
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
      id="custom-surat-form"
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
            <input
              type="time"
              class="font-normal text-center border-0 focus:ring-0 bg-transparent p-2 font-mono"
            />
          </div>
          <div
            class="p-2 border-b-1 md:border-b-0 md:border-r-1 border-gray-900 flex flex-col gap-[1rem] justify-center items-center"
          >
            JAM KELUAR *)
            <input
              type="time"
              class="font-normal text-center border-0 focus:ring-0 bg-transparent p-2 font-mono"
            />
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
          class="px-6 py-2 bg-[#FFA15E] hover:bg-[#f7924b] text-white rounded-lg transition-colors shadow-md cursor-pointer"
        >
          Publikasikan Form
        </button>
      </div>
    </form>
  </div>
</div>
