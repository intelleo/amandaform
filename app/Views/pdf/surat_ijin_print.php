<div class="hidden md:block max-w-[300mm] mx-auto bg-white shadow-lg border border-gray-300 p-8 md:p-12 relative">

  <!-- HEADER -->
  <div class="flex items-center justify-between pb-4">
    <div class="w-[140px]">
      <div class="px-4 py-2 text-center text-sm font-bold">
        <img src="../../img/logohitam.png" alt="Logo" class="w-22 mx-auto" />
      </div>
    </div>
    <div class="flex-1 text-center pt-2">
      <h1 class="text-2xl font-bold tracking-wider uppercase">
        SURAT IJIN TUGAS / DINAS LUAR
      </h1>
    </div>
    <div class="w-[120px]"></div>
  </div>

  <!-- BOX GRID -->
  <div class="border border-gray-900 mb-8">
    <div class="grid grid-cols-3 text-center font-bold">
      <div class="p-2 border-r border-b border-gray-900">TANGGAL</div>
      <div class="p-2 border-r border-b border-gray-900">JAM MASUK *)</div>
      <div class="p-2 border-b border-gray-900">JAM KELUAR *)</div>
    </div>
    <div class="grid grid-cols-3 text-center">
      <div class="p-3 font-mono">
        <?= !empty($tanggal) ? date('d-m-Y', strtotime($tanggal)) : '-' ?>
      </div>
      <div class="p-3 flex justify-center gap-1 font-mono">
        <span><?= !empty($jam_masuk) ? esc($jam_masuk) : '--:--' ?></span>
        <span>WITA</span>
      </div>
      <div class="p-3 flex justify-center gap-1 font-mono">
        <span><?= !empty($jam_keluar) ? esc($jam_keluar) : '--:--' ?></span>
        <span>WITA</span>
      </div>
    </div>
  </div>

  <!-- DETAILS -->
  <div class="space-y-4 px-6">

    <div class="flex items-center gap-2">
      <div class="w-32 font-medium">Nama</div>
      <span>:</span>
      <div class="flex-1 border-b border-dotted border-black px-2 py-1">
        <?= !empty($nama) ? esc($nama) : '-' ?>
      </div>
    </div>

    <div class="flex items-center gap-2">
      <div class="w-32 font-medium">N I K</div>
      <span>:</span>
      <div class="flex-1 border-b border-dotted border-black px-2 py-1">
        <?= !empty($nik) ? esc($nik) : '-' ?>
      </div>
    </div>

    <div class="flex items-center gap-2">
      <div class="w-32 font-medium">Jabatan / Bagian</div>
      <span>:</span>
      <div class="flex-1 border-b border-dotted border-black px-2 py-1">
        <?= !empty($jabatan) ? esc($jabatan) : '-' ?>
      </div>
    </div>

    <div class="flex items-start gap-2">
      <div class="w-32 font-medium pt-1">Tujuan</div>
      <span class="pt-1">:</span>
      <div class="flex-1 border-b border-dotted border-black px-2 py-1 whitespace-pre-line">
        <?= !empty($tujuan) ? esc($tujuan) : '-' ?>
      </div>
    </div>

  </div>

  <!-- SIGNATURE -->
  <div class="flex justify-between gap-8 pt-16 pb-10 px-6">
    <div class="text-center">
      <p class="mb-20 font-medium">Yang Mengajukan<br>Karyawan</p>
      <div class="border-b border-dotted border-black w-[200px] mx-auto">
        <p class="mt-1 font-semibold uppercase">
          <?= !empty($nama) ? esc($nama) : 'KARYAWAN' ?>
        </p>
      </div>
    </div>

    <div class="text-center">
      <p class="mb-20 font-medium">Mengetahui & Menyetujui<br>Atasan</p>
      <div class="border-b border-dotted border-black w-[200px] mx-auto"></div>
    </div>
  </div>

  <!-- FOOTER -->
  <div class="text-sm text-gray-600 italic px-6">
    *) Diisi dan dicatat oleh Security
  </div>

</div>
