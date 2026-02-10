<x-app-layout>
  <x-slot name="header">
    <h2 class="text-2xl font-semibold text-gray-800 tracking-tight">
      Dashboard Presensi
    </h2>
  </x-slot>

  <div class="py-10 bg-gray-50 min-h-screen flex justify-center">
    <div class="w-full max-w-5xl px-4 sm:px-6 lg:px-8 grid grid-cols-1 md:grid-cols-2 gap-8">

      {{-- ================= LEFT GRID: STAT CARDS ================= --}}
      <div class="space-y-6">
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">

          {{-- Siswa Sudah Voting --}}
          <div class="bg-white rounded-2xl shadow-sm p-5 flex items-center justify-between border-l-4 border-green-500">
            <div>
              <p class="text-sm text-gray-500">Sudah Voting</p>
              <p class="text-3xl font-semibold text-green-600 mt-1">{{ $votedCount ?? 0 }}</p>
            </div>
            <div class="text-green-500 text-2xl">✅</div>
          </div>

          {{-- Siswa Belum Voting --}}
          <div class="bg-white rounded-2xl shadow-sm p-5 flex items-center justify-between border-l-4 border-yellow-400">
            <div>
              <p class="text-sm text-gray-500">Belum Voting</p>
              <p class="text-3xl font-semibold text-yellow-500 mt-1">{{ $notVotedCount ?? 0 }}</p>
            </div>
            <div class="text-yellow-500 text-2xl">⏳</div>
          </div>

        </div>
      </div>

      {{-- ================= RIGHT GRID: SCANNER ================= --}}
      <div class="bg-white rounded-2xl shadow-md p-8 border border-gray-100 text-center flex flex-col items-center">

        <div class="flex justify-center mb-4">
          <div class="bg-gray-100 text-gray-700 w-14 h-14 flex items-center justify-center rounded-xl text-2xl shadow-sm">
            📷
          </div>
        </div>

        @if(session('error'))
        <div class="mb-6 p-3 bg-red-50 border border-red-200 text-red-600 rounded-lg text-sm">
          {{ session('error') }}
        </div>
        @endif

        {{-- Scanner Box --}}
        <div class="w-full flex justify-center">
          <div id="reader"
            class="w-full max-w-sm aspect-square rounded-xl border-2 border-dashed border-gray-200 shadow-inner bg-gray-50">
          </div>
        </div>

        <form id="scanForm" method="POST" action="{{ route('scan.login') }}">
          @csrf
          <input type="hidden" name="barcode" id="barcode">
        </form>

        <p id="status" class="mt-5 text-sm text-gray-500"></p>
      </div>

    </div>
  </div>

  {{-- ================= SCRIPT ================= --}}
  <script src="https://unpkg.com/html5-qrcode" type="text/javascript"></script>
  <script>
    let scanner;

    function onScanSuccess(decodedText) {
      document.getElementById('status').innerHTML =
        "<span class='text-green-600 font-medium'>QR Terdeteksi:</span> " + decodedText;

      document.getElementById('barcode').value = decodedText;

      if (scanner) {
        scanner.clear().then(() => {
          document.getElementById('scanForm').submit();
        });
      }
    }

    function onScanFailure(error) {
      // tetap scanning
    }

    scanner = new Html5QrcodeScanner("reader", {
      fps: 10,
      qrbox: 260
    }, false);

    scanner.render(onScanSuccess, onScanFailure);
  </script>
</x-app-layout>