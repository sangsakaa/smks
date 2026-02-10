<x-app-layout>

  <x-slot name="header">
    @once
    @php
    $activeActivity = \App\Models\Activity::active();
    @endphp
    @endonce

    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-3">
      <div>
        <h2 class="font-semibold text-2xl text-gray-800 leading-tight flex items-center gap-2">
          <span>📊</span>
          <span>Dashboard Presensi</span>
        </h2>
        <p class="text-sm text-gray-500">
          Scan QR untuk presensi & pantau kehadiran hari ini
        </p>
      </div>

      <div class="text-sm">
        <span class="text-gray-600">Kegiatan Aktif:</span>

        @if($activeActivity)
        <span class="ml-1 inline-flex items-center px-3 py-1 rounded-full bg-emerald-100 text-emerald-700 font-medium text-xs">
          {{ $activeActivity->name }}
        </span>
        @else
        <span class="ml-1 inline-flex items-center px-3 py-1 rounded-full bg-red-100 text-red-600 font-medium text-xs">
          Tidak ada kegiatan aktif
        </span>
        @endif
      </div>
    </div>
  </x-slot>


  <div class="py-8">
    <div class="max-w-7xl mx-auto px-4">
      <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        {{-- SCANNER --}}
        <div class="bg-white rounded-xl shadow-sm p-6" id="scan-box">
          <h3 class="text-lg font-semibold text-center mb-1">📷 Scan QR Presensi</h3>
          <p class="text-sm text-gray-500 text-center mb-4">Arahkan kamera ke QR Code siswa</p>
          <div class="flex justify-center mb-4">
            <div id="reader" class="rounded-lg overflow-hidden border" style="width:280px"></div>
          </div>
          <p class="text-xs text-gray-500 text-center">⏱ Presensi otomatis setelah QR terbaca</p>
        </div>

        {{-- TABLE --}}
        <div class="lg:col-span-2 bg-white rounded-xl shadow-sm p-6">
          <div class="flex items-center justify-between mb-4">
            <h3 class="text-lg font-semibold">🧾 Data Presensi Hari Ini</h3>
          </div>

          <div id="attendance-table">
            <div class="text-gray-400 text-sm text-center py-10">⏳ Memuat data...</div>
          </div>

        </div>
      </div>
    </div>
  </div>

  {{-- SOUND --}}
  <audio id="sound-success" src="{{ asset('sounds/sound-success.mp3') }}" preload="auto"></audio>
  <audio id="sound-warning" src="{{ asset('sounds/sound-warning.mp3') }}" preload="auto"></audio>
  <audio id="sound-error" src="{{ asset('sounds/sound-error.mp3') }}" preload="auto"></audio>

  <script src="https://unpkg.com/html5-qrcode"></script>

  <script>
    document.addEventListener('DOMContentLoaded', () => {

      let scanned = false;
      let soundLocked = false;

      // SOUND
      const Sound = {
        success: document.getElementById('sound-success'),
        warning: document.getElementById('sound-warning'),
        error: document.getElementById('sound-error'),
        play(type) {
          if (soundLocked || !this[type]) return;
          soundLocked = true;
          Object.values(this).forEach(a => {
            if (a?.pause) {
              a.pause();
              a.currentTime = 0;
            }
          });
          this[type].play().catch(() => {});
          setTimeout(() => soundLocked = false, 1200);
        }
      };

      // unlock audio
      document.addEventListener('click', () => {
        document.querySelectorAll('audio').forEach(a => {
          a.play().then(() => {
            a.pause();
            a.currentTime = 0
          }).catch(() => {});
        });
      }, {
        once: true
      });

      // ALERT
      function showAlert(msg, type) {
        const box = document.createElement('div');
        box.className = `mb-3 p-3 rounded-lg text-sm ${
type==='success'?'bg-green-100 text-green-800':
type==='warning'?'bg-yellow-100 text-yellow-800':
'bg-red-100 text-red-800'
}`;
        box.innerText = msg;
        document.getElementById('scan-box').prepend(box);
        setTimeout(() => box.remove(), 2500);
      }

      // LOAD TABLE
      function loadTable() {
        fetch("{{ route('attendance.table') }}")
          .then(r => r.text())
          .then(html => {
            document.getElementById('attendance-table').innerHTML = html;
          });
      }

      // SEND SCAN
      async function sendScan(barcode) {
        try {
          const res = await fetch("{{ route('attendance.scan') }}", {
            method: "POST",
            headers: {
              "Content-Type": "application/json",
              "X-CSRF-TOKEN": "{{ csrf_token() }}"
            },
            body: JSON.stringify({
              barcode
            })
          });
          const data = await res.json();
          Sound.play(data.status);
          showAlert(data.message, data.status);
          loadTable();
        } catch (e) {
          Sound.play('error');
        }
      }

      // QR SCANNER
      const scanner = new Html5QrcodeScanner("reader", {
        fps: 10,
        qrbox: 250
      });
      scanner.render((decodedText) => {
        if (scanned) return;
        scanned = true;
        sendScan(decodedText);
        setTimeout(() => scanned = false, 1500);
      });

      loadTable();
    });
  </script>

</x-app-layout>