<x-app-layout>
  <x-slot name="header">
    <h2 class="font-semibold text-2xl text-gray-800 leading-tight">
      📋 Monitoring Izin Keluar Siswa
    </h2>
  </x-slot>

  <div class="py-6">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
      <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
      {{-- ================= DASHBOARD STATS ================= --}}
      <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
        <div class="bg-gradient-to-r from-red-500 to-red-600 text-white p-5 rounded-xl shadow">
          <p class="text-sm opacity-80">Sedang Keluar</p>
          <p class="text-3xl font-bold">
            {{ $permissions->where('status','out')->count() }}
          </p>
        </div>

        <div class="bg-gradient-to-r from-green-500 to-green-600 text-white p-5 rounded-xl shadow">
          <p class="text-sm opacity-80">Sudah Kembali</p>
          <p class="text-3xl font-bold">
            {{ $permissions->where('status','done')->count() }}
          </p>
        </div>

        <div class="bg-gradient-to-r from-blue-500 to-blue-600 text-white p-5 rounded-xl shadow">
          <p class="text-sm opacity-80">Total Hari Ini</p>
          <p class="text-3xl font-bold">
            {{ $permissions->count() }}
          </p>
        </div>
      </div>

      {{-- ================= SCANNER PANEL ================= --}}
      <div class="bg-white shadow-xl rounded-xl p-6 border">
        <div class="flex items-center justify-between mb-4">
          <h3 class="text-lg font-semibold text-gray-700">📷 Scan QR / Barcode</h3>
          <span class="text-sm text-gray-400">Mode Real-Time</span>
        </div>

        <div class="grid md:grid-cols-2 gap-8">

          {{-- CAMERA --}}
          <div class="flex flex-col items-center">
            <div id="reader" class="w-full max-w-sm rounded-lg overflow-hidden border"></div>
            <p class="text-xs text-gray-400 mt-2">Arahkan kamera ke QR siswa</p>
          </div>

          {{-- MANUAL INPUT --}}
          <div class="space-y-4">
            <div>
              <label class="text-sm text-gray-500">Scan Manual</label>
              <input type="text" id="barcode"
                class="w-full mt-1 border-gray-300 rounded-lg shadow-sm focus:ring focus:ring-blue-200"
                placeholder="Gunakan scanner barcode..."
                autofocus>
            </div>

            <div>
              <label class="text-sm text-gray-500">Alasan (Opsional)</label>
              <input type="text" id="reason"
                class="w-full mt-1 border-gray-300 rounded-lg shadow-sm focus:ring focus:ring-blue-200"
                placeholder="Contoh: Keperluan keluarga">
            </div>

            <div id="scan-result"></div>
          </div>
        </div>
      </div>

      {{-- ================= TABLE ================= --}}
      <div class="bg-white shadow-xl rounded-xl p-6 border">
        <h3 class="text-lg font-semibold text-gray-700 mb-4">📄 Riwayat Izin</h3>

        <div class="overflow-x-auto">
          <table class="min-w-full text-sm">
            <thead>
              <tr class="bg-gray-100 text-gray-600 text-xs uppercase">
                <th class="px-4 py-3">#</th>
                <th class="px-4 py-3">Siswa</th>
                <th class="px-4 py-3">Tanggal</th>
                <th class="px-4 py-3">Keluar</th>
                <th class="px-4 py-3">Kembali</th>
                <th class="px-4 py-3">Durasi</th>
                <th class="px-4 py-3">Alasan</th>
                <th class="px-4 py-3 text-center">Status</th>
                <th class="px-4 py-3 text-center">Aksi</th>
              </tr>
            </thead>
            <tbody class="divide-y">
              @forelse($permissions as $item)
              @php
              $out = $item->out_time ? \Carbon\Carbon::parse($item->out_time) : null;
              $back = $item->back_time ? \Carbon\Carbon::parse($item->back_time) : null;
              $duration = ($out && $back) ? $out->diffInMinutes($back).' menit' : '-';
              @endphp
              <tr class="hover:bg-gray-50 transition">
                <td class="px-4 py-3">{{ $loop->iteration }}</td>
                <td class="px-4 py-3 font-semibold text-gray-800">
                  {{ $item->student->name ?? '-' }}
                </td>
                <td class="px-4 py-3">{{ $item->date }}</td>
                <td class="px-4 py-3 text-red-600 font-medium">
                  {{ $item->out_time ?? '-' }}
                </td>
                <td class="px-4 py-3 text-green-600 font-medium">
                  {{ $item->back_time ?? '-' }}
                </td>
                <td class="px-4 py-3">{{ $duration }}</td>
                <td class="px-4 py-3 text-gray-600">{{ $item->reason }}</td>
                <td class="px-4 py-3 text-center">
                  @if($item->status == 'out')
                  <span class="px-3 py-1 text-xs rounded-full bg-red-100 text-red-700 font-semibold animate-pulse">
                    Sedang Keluar
                  </span>
                  @else
                  <span class="px-3 py-1 text-xs rounded-full bg-green-100 text-green-700 font-semibold">
                    Sudah Kembali
                  </span>
                  @endif
                </td>
                <td class="px-4 py-3 text-center">
                  <form action="{{ route('permissions.destroy', $item->id) }}" method="POST" class="delete-form inline">
                    @csrf
                    @method('DELETE')
                    <button type="button"
                      class="delete-btn bg-red-500 hover:bg-red-600 text-white px-3 py-1 rounded text-xs shadow">
                      🗑 Hapus
                    </button>
                  </form>
                </td>
              </tr>
              @empty
              <tr>
                <td colspan="8" class="text-center py-8 text-gray-400">
                  Belum ada data izin hari ini
                </td>
              </tr>
              @endforelse
            </tbody>
          </table>
        </div>

        <div class="mt-4">
          {{ $permissions->links() }}
        </div>
      </div>
    </div>
  </div>

  {{-- ================= QR LIBRARY ================= --}}
  <script src="https://unpkg.com/html5-qrcode"></script>

  <script>
    let cooldown = false;
    const COOLDOWN_MS = 5000;
    let scanner;

    function showAlert(type, msg) {
      document.getElementById('scan-result').innerHTML =
        `<div class="p-3 rounded-lg text-white ${type==='success'?'bg-green-500':'bg-red-500'} shadow">${msg}</div>`;
    }

    function startCooldown() {
      cooldown = true;
      setTimeout(() => cooldown = false, COOLDOWN_MS);
    }

    function kirimScan(kode) {
      if (cooldown) return;

      startCooldown();

      fetch("{{ route('permission.scan') }}", {
          method: "POST",
          headers: {
            "X-CSRF-TOKEN": "{{ csrf_token() }}",
            "Content-Type": "application/json"
          },
          body: JSON.stringify({
            barcode: kode,
            reason: document.getElementById('reason').value
          })
        })
        .then(res => res.json())
        .then(data => {
          showAlert(data.status, data.message);
          if (data.status === 'success') {
            new Audio("https://actions.google.com/sounds/v1/cartoon/wood_plank_flicks.ogg").play();
          }
          setTimeout(() => location.reload(), 2000);
        })
        .catch(() => cooldown = false);
    }

    function onScanSuccess(decodedText) {
      kirimScan(decodedText);
    }

    window.addEventListener('load', () => {
      scanner = new Html5QrcodeScanner("reader", {
        fps: 10,
        qrbox: 250
      });
      scanner.render(onScanSuccess);
    });

    document.getElementById('barcode').addEventListener('keypress', e => {
      if (e.key === 'Enter') {
        e.preventDefault();
        kirimScan(e.target.value);
        e.target.value = '';
      }
    });
  </script>
  <script>
    document.addEventListener("DOMContentLoaded", function() {
      const buttons = document.querySelectorAll(".delete-btn");

      buttons.forEach(btn => {
        btn.addEventListener("click", function() {
          let form = this.closest("form");

          Swal.fire({
            title: "Yakin hapus data ini?",
            text: "Data izin tidak bisa dikembalikan!",
            icon: "warning",
            showCancelButton: true,
            confirmButtonColor: "#d33",
            cancelButtonColor: "#3085d6",
            confirmButtonText: "Ya, Hapus!",
            cancelButtonText: "Batal"
          }).then((result) => {
            if (result.isConfirmed) {
              form.submit();
            }
          });
        });
      });
    });
  </script>
</x-app-layout>