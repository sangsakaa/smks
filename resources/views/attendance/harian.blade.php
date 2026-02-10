<x-app-layout>
  <x-slot name="header">
    @once
    @php $activeActivity = \App\Models\Activity::active(); @endphp
    @endonce

    <div class="bg-white rounded-2xl shadow-sm p-5">
      <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">

        <div>
          <h2 class="text-2xl font-bold text-gray-800 flex items-center gap-2">
            📊 Dashboard Presensi
          </h2>
          <p class="text-sm text-gray-500 mt-1">
            Monitoring kehadiran siswa secara real-time hari ini
          </p>
        </div>

        <div class="flex flex-col sm:flex-row sm:items-center gap-3">

          <div class="text-sm">
            <span class="text-gray-600">Kegiatan Aktif:</span>
            @if($activeActivity)
            <span class="ml-1 px-3 py-1 rounded-full bg-emerald-100 text-emerald-700 font-semibold text-xs">
              {{ $activeActivity->name }}
            </span>
            @else
            <span class="ml-1 px-3 py-1 rounded-full bg-red-100 text-red-600 font-semibold text-xs">
              Tidak ada kegiatan aktif
            </span>
            @endif
            
          </div>

          <a href="{{ route('attendance.scan') }}"
            class="inline-flex items-center gap-2 rounded-xl bg-gradient-to-r from-emerald-600 to-teal-500 px-5 py-2.5 text-white text-sm font-medium shadow-md hover:scale-[1.02] transition">
            <i class="fas fa-qrcode"></i>
            Scan Presensi
          </a>
          <a href="{{ route('permission.scan') }}"
            class="inline-flex items-center gap-2 rounded-xl bg-gradient-to-r from-emerald-600 to-teal-500 px-5 py-2.5 text-white text-sm font-medium shadow-md hover:scale-[1.02] transition">
            <i class="fas fa-qrcode"></i>
            Scan Izin Siswa
          </a>



        </div>
      </div>
    </div>
  </x-slot>

  <div class="py-8 px-10 space-y-10">

    {{-- HERO SUMMARY --}}
    <div class="relative overflow-hidden rounded-3xl p-8 shadow-xl bg-gradient-to-br from-emerald-600 via-teal-500 to-cyan-500 text-white">
      <div class="absolute -top-10 -right-10 w-40 h-40 bg-white/10 rounded-full blur-2xl"></div>

      <div class="flex flex-col md:flex-row justify-between items-center gap-6 relative z-10">
        <div>
          <h3 class="text-2xl font-bold">Presensi Hari Ini</h3>
          <p class="text-emerald-100 text-sm mt-1">{{ now()->translatedFormat('l, d F Y') }}</p>
        </div>

        <div class="flex gap-12 text-center">
          <div>
            <p class="text-4xl font-extrabold">{{ $persentaseHadir }}%</p>
            <p class="text-xs uppercase tracking-wider text-white/80">Kehadiran</p>
          </div>
          <div>
            <p class="text-4xl font-extrabold">{{ $totalSiswa }}</p>
            <p class="text-xs uppercase tracking-wider text-white/80">Total Siswa</p>
          </div>
        </div>
      </div>
    </div>

    {{-- QUICK STATS --}}
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-6 -mt-6 relative z-10">
      <x-stat-card color="green" icon="fa-user-check" label="Hadir" :value="$hadir" />
      <x-stat-card color="blue" icon="fa-envelope-open-text" label="Izin" :value="$izin" />
      <x-stat-card color="yellow" icon="fa-procedures" label="Sakit" :value="$sakit" />
      <x-stat-card color="red" icon="fa-user-times" label="Alpa" :value="$alpa" />
    </div>

    {{-- REKAP PER KELAS --}}
    <div>
      <h3 class="text-lg font-semibold text-gray-700 mb-5">Rekap Presensi per Kelas</h3>

      <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-6">
        @foreach ($rekapKelas as $kelas)
        @php $persen = $kelas['total'] ? round(($kelas['hadir']/$kelas['total'])*100) : 0; @endphp

        <div class="bg-white rounded-2xl p-5 shadow-sm hover:shadow-md transition border border-gray-100">
          <div class="flex justify-between items-center mb-3">
            <h4 class="font-semibold text-gray-800">{{ $kelas['namaKelas'] }}</h4>
            <span class="text-xs px-2 py-1 bg-gray-100 rounded-full text-gray-500">
              {{ $kelas['total'] }} siswa
            </span>
          </div>

          <p class="text-3xl font-bold text-emerald-600">{{ $persen }}%</p>
          <p class="text-xs text-gray-400 mb-3">Tingkat Kehadiran</p>

          <div class="w-full bg-gray-100 rounded-full h-2 mb-4">
            <div class="bg-gradient-to-r from-emerald-500 to-teal-400 h-2 rounded-full"
              style="width: {{ $persen }}%"></div>
          </div>

          <div class="flex flex-wrap gap-1 text-xs font-medium">
            <span class="px-2 py-0.5 rounded-full bg-green-100 text-green-700">H {{ $kelas['hadir'] }}</span>
            <span class="px-2 py-0.5 rounded-full bg-blue-100 text-blue-700">I {{ $kelas['izin'] }}</span>
            <span class="px-2 py-0.5 rounded-full bg-yellow-100 text-yellow-700">S {{ $kelas['sakit'] }}</span>
            <span class="px-2 py-0.5 rounded-full bg-red-100 text-red-700">A {{ $kelas['alpa'] }}</span>
          </div>
        </div>
        @endforeach
      </div>
    </div>

    {{-- GLOBAL PROGRESS --}}
    <div class="bg-white rounded-3xl shadow-sm border border-gray-100 p-7">
      <div class="grid md:grid-cols-3 gap-6 items-center">
        <div>
          <p class="text-sm text-gray-500">Kehadiran Total Hari Ini</p>
          <p class="text-3xl font-bold text-emerald-600 mt-1">
            {{ $hadir }} / {{ $totalSiswa }}
          </p>
        </div>

        <div class="md:col-span-2">
          <div class="w-full bg-gray-100 rounded-full h-4">
            <div class="bg-gradient-to-r from-emerald-500 to-teal-400 h-4 rounded-full"
              style="width: {{ $persentaseHadir }}%"></div>
          </div>
        </div>
      </div>
    </div>

    {{-- TABLE --}}
    <div class="bg-white shadow-sm rounded-3xl border border-gray-100 overflow-hidden">
      <div class="px-6 py-4 border-b bg-white flex justify-between items-center">
        <div>
          <h4 class="font-semibold text-gray-800">Detail Presensi Siswa</h4>
          <p class="text-xs text-gray-400">{{ $classrooms->count() }} data siswa</p>
        </div>
      </div>

      <div class="overflow-x-auto">
        <table class="min-w-full text-sm">
          <thead class="bg-gray-50 text-gray-500 uppercase text-xs tracking-wider">
            <tr>
              <th class="px-4 py-3 text-center">#</th>
              <th class="px-4 py-3 text-left">Siswa</th>
              <th class="px-4 py-3 text-center">Kelas</th>
              <th class="px-4 py-3 text-center">Sesi</th>
              <th class="px-4 py-3 text-center">Masuk</th>
              <th class="px-4 py-3 text-center">Pulang</th>
              <th class="px-4 py-3 text-center">Status</th>
              <th class="px-4 py-3 text-center">Aksi</th>
            </tr>
          </thead>

          <tbody class="divide-y">
            @foreach ($classrooms as $cs)
            @php $attendance = $presensi->get($cs->student_id); @endphp
            <tr class="hover:bg-emerald-50/40 transition">
              <td class="px-4 py-3 text-center text-gray-500">{{ $loop->iteration }}</td>
              <td class="px-4 py-3 font-medium">{{ $cs->student->name }}</td>
              <td class="px-4 py-3 text-center">{{ $cs->classroom->class->name }} {{ $cs->classroom->classroom }}</td>
              <td class="px-4 py-3 text-center">{{ $attendance?->activitySession?->activity?->name ?? '-' }}</td>
              <td class="px-4 py-3 text-center font-mono">{{ $attendance?->check_in_time ?? '—' }}</td>
              <td class="px-4 py-3 text-center font-mono">{{ $attendance?->check_out_time ?? '—' }}</td>
              <td class="px-4 py-3 text-center">
                @php
                $statusClass = match($attendance->status ?? null) {
                'hadir'=>'bg-green-100 text-green-700',
                'izin'=>'bg-blue-100 text-blue-700',
                'sakit'=>'bg-yellow-100 text-yellow-700',
                'alpa'=>'bg-red-100 text-red-700',
                default=>'bg-gray-100 text-gray-600'
                };
                @endphp
                <span class="px-3 py-1 rounded-full text-xs font-semibold {{ $statusClass }}">
                  {{ ucfirst($attendance->status ?? 'belum') }}
                </span>
              </td>
              <td class="px-4 py-3">
                <div class="grid grid-cols-2 gap-1">
                  @foreach (['hadir'=>'green','izin'=>'blue','sakit'=>'yellow','alpa'=>'red'] as $status=>$color)
                  <form action="{{ route('attendance.setStatus') }}" method="POST">
                    @csrf
                    <input type="hidden" name="student_id" value="{{ $cs->student_id }}">
                    <input type="hidden" name="status" value="{{ $status }}">
                    <button class="w-full text-xs py-1 rounded bg-{{ $color }}-100 text-{{ $color }}-700 hover:bg-{{ $color }}-200">
                      {{ ucfirst($status) }}
                    </button>
                  </form>
                  @endforeach
                </div>
              </td>
            </tr>
            @endforeach
          </tbody>
        </table>
      </div>
    </div>

  </div>
</x-app-layout>