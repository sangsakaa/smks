@php
// Hitung berdasarkan kondisi real scan
$totalHadir = $presensi->whereNotNull('check_in_time')->count();
$totalMasuk = $presensi->whereNotNull('check_in_time')->whereNull('check_out_time')->count();
$totalSelesai = $presensi->whereNotNull('check_out_time')->count();
@endphp

{{-- INFO SESSION AKTIF --}}
@if(isset($activeSession))
<div class="mb-3 p-3 bg-indigo-50 border border-indigo-100 rounded-lg text-sm">
  <div class="font-semibold text-indigo-700">
    🎯 Session Aktif: {{ $activeActivity->name ?? '-' }}
  </div>
  <div class="text-gray-600">
    Session ID: {{ $activeSession->id }}
  </div>
</div>
@endif

<div class="grid grid-cols-1 sm:grid-cols-3 gap-3 mb-4 text-sm">
  <div class="bg-green-50 border border-green-100 rounded-lg p-3">
    <div class="text-green-600 font-semibold">Total Hadir</div>
    <div class="text-2xl font-bold text-green-700">{{ $totalHadir }}</div>
  </div>

  <div class="bg-yellow-50 border border-yellow-100 rounded-lg p-3">
    <div class="text-yellow-600 font-semibold">Sedang Mengikuti</div>
    <div class="text-2xl font-bold text-yellow-700">{{ $totalMasuk }}</div>
  </div>

  <div class="bg-blue-50 border border-blue-100 rounded-lg p-3">
    <div class="text-blue-600 font-semibold">Selesai</div>
    <div class="text-2xl font-bold text-blue-700">{{ $totalSelesai }}</div>
  </div>
</div>

<h3 class="text-lg font-semibold">
  🧾 Data Presensi Session Aktif Hari Ini
  <span class="text-sm text-gray-500 font-normal">
    ({{ $totalHadir }} siswa hadir)
  </span>
</h3>

@if($presensi->count())
<div class="overflow-x-auto rounded-lg border">
  <table class="min-w-full text-sm">
    <thead class="bg-gray-50 text-gray-600">
      <tr>
        <th class="px-4 py-3 text-left">#</th>
        <th class="px-4 py-3 text-left">Nama Siswa</th>
        <th class="px-4 py-3 text-left">Check In</th>
        <th class="px-4 py-3 text-left">Check Out</th>
        <th class="px-4 py-3 text-left">Status</th>
        <th class="px-4 py-3 text-left">Tanggal</th>
      </tr>
    </thead>
    <tbody class="divide-y">
      @foreach($presensi as $item)
      <tr class="hover:bg-gray-50">
        <td class="px-4 py-2">{{ $loop->iteration }}</td>

        <td class="px-4 py-2 font-medium text-gray-800">
          {{ $item->student->name ?? '—' }}
        </td>

        {{-- CHECK IN --}}
        <td class="px-4 py-2">
          {{ $item->check_in_time
              ? \Carbon\Carbon::createFromFormat('H:i:s', $item->check_in_time)->format('H:i')
              : '-' }}
        </td>

        {{-- CHECK OUT --}}
        <td class="px-4 py-2">
          {{ $item->check_out_time
              ? \Carbon\Carbon::createFromFormat('H:i:s', $item->check_out_time)->format('H:i')
              : '-' }}
        </td>

        {{-- STATUS SESUAI LOGIC SCAN --}}
        <td class="px-4 py-2">
          @if(!$item->check_in_time)
          <span class="px-2 py-1 text-xs rounded bg-gray-100 text-gray-600">Belum Masuk</span>
          @elseif($item->check_in_time && !$item->check_out_time)
          <span class="px-2 py-1 text-xs rounded bg-yellow-100 text-yellow-700">Sedang Mengikuti</span>
          @else
          <span class="px-2 py-1 text-xs rounded bg-blue-100 text-blue-700">Selesai</span>
          @endif
        </td>

        {{-- TANGGAL --}}
        <td class="px-4 py-2 text-gray-500">
          {{ \Carbon\Carbon::parse($item->date)->translatedFormat('d F Y') }}
        </td>
      </tr>
      @endforeach
    </tbody>
  </table>
</div>
@else
<div class="text-gray-500 text-sm text-center py-10">
  🚫 Belum ada presensi pada session aktif hari ini
</div>
@endif