<x-app-layout>
  <x-slot name="header">
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-3">
      <div>
        <h2 class="text-2xl font-bold text-gray-800 flex items-center gap-2">
          🏫 <span>Manajemen Classroom</span>
        </h2>
        <p class="text-sm text-gray-500">Struktur kelas, rombel, siswa, dan periode akademik</p>
      </div>

      @if($activePeriod)
      <div class="px-4 py-2 bg-gradient-to-r from-blue-500 to-indigo-600 text-white rounded-xl shadow text-sm">
        📅 Periode Aktif:
        <span class="font-semibold">
          {{ $activePeriod->academic_year }}/{{ $activePeriod->academic_year + 1 }}
          Semester {{ $activePeriod->semester }}
        </span>
      </div>
      @endif
    </div>
  </x-slot>

  <div class="py-6">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

      {{-- 🔹 Statistik --}}
      <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
        <div class="bg-white p-4 rounded-xl shadow border">
          <p class="text-gray-500 text-sm">Total Rombel</p>
          <p class="text-2xl font-bold text-blue-600">{{ $classrooms->total() }}</p>
        </div>

        <div class="bg-white p-4 rounded-xl shadow border">
          <p class="text-gray-500 text-sm">Total Siswa</p>
          <p class="text-2xl font-bold text-green-600">
            {{ $classrooms->sum('students_count') }}
          </p>
        </div>

        <div class="bg-white p-4 rounded-xl shadow border">
          <p class="text-gray-500 text-sm">Tingkat Aktif</p>
          <p class="text-2xl font-bold text-indigo-600">
            {{ $classrooms->groupBy('class_id')->count() }}
          </p>
        </div>

        <div class="bg-white p-4 rounded-xl shadow border">
          <p class="text-gray-500 text-sm">Jurusan Terlibat</p>
          <p class="text-2xl font-bold text-pink-600">
            {{ $classrooms->pluck('class.major.name')->unique()->count() }}
          </p>
        </div>
      </div>

      {{-- 🔹 Tabel Classroom --}}
      <div class="bg-white shadow-xl rounded-2xl overflow-hidden border">

        <div class="p-5 flex justify-between items-center border-b bg-gray-50">
          <h3 class="text-lg font-semibold text-gray-700">Struktur Rombel</h3>

          <a href="{{ route('classrooms.create') }}"
            class="px-4 py-2 bg-blue-600 text-white rounded-lg shadow hover:bg-blue-700 transition">
            + Tambah Rombel
          </a>
        </div>

        <div class="overflow-x-auto">
          <table class="w-full text-sm">
            <thead class="bg-gray-100 text-gray-600 uppercase text-xs">
              <tr>
                <th class="p-3 text-center">#</th>
                <th class="p-3">Kelas</th>
                <th class="p-3">Rombel</th>
                <th class="p-3 text-center">Siswa</th>
                <th class="p-3 text-center">Periode</th>
                <th class="p-3 text-center">Aksi</th>
              </tr>
            </thead>

            <tbody class="divide-y">
              @foreach ($classrooms as $item)
              <tr class="hover:bg-gray-50 transition">
                <td class="p-3 text-center font-semibold text-gray-500">
                  {{ $loop->iteration + ($classrooms->currentPage() - 1) * $classrooms->perPage() }}
                </td>

                {{-- KELAS --}}
                <td class="p-3">
                  <div class="font-semibold text-gray-800">
                    {{ $item->class->name ?? '-' }} {{ $item->classroom }}
                  </div>
                  <div class="text-xs text-gray-500">
                    {{ $item->class->major->name ?? 'Tanpa Jurusan' }}
                  </div>
                </td>

                {{-- ROMBEL --}}
                <td class="p-3">
                  <div class="font-semibold text-indigo-700">
                    {{ $item->classroom }}
                  </div>
                  <div class="text-xs text-gray-500">
                    Wali: {{ $item->homeroomTeacher->name ?? '-' }}
                  </div>
                </td>

                {{-- SISWA --}}
                <td class="p-3 text-center">
                  <span class="px-3 py-1 text-xs bg-green-100 text-green-700 rounded-full font-semibold">
                    {{ $item->students_count }} siswa
                  </span>
                  <div class="text-xs text-gray-400 mt-1">
                    Kapasitas: {{ $item->capacity ?? '-' }}
                  </div>
                </td>

                {{-- PERIODE --}}
                <td class="p-3 text-center">
                  <div class="px-3 py-1 text-xs bg-blue-100 text-blue-700 rounded-full font-semibold">
                    {{ $item->period->academic_year ?? '-' }}/{{ optional($item->period)->academic_year + 1 ?? '-' }}
                  </div>
                  <div class="text-xs text-gray-500 mt-1">
                    Semester {{ $item->period->semester ?? '-' }}
                  </div>
                </td>

                {{-- AKSI --}}
                <td class="p-3">
                  <div class="flex justify-center gap-3 text-sm font-semibold">
                    <a href="{{ route('classrooms.show', $item->id) }}" class="text-green-600 hover:underline">👁</a>
                    <a href="{{ route('classrooms.edit', $item->id) }}" class="text-blue-600 hover:underline">✏️</a>
                    <form action="{{ route('classrooms.destroy', $item->id) }}" method="POST"
                      onsubmit="return confirm('Yakin ingin menghapus rombel ini?')">
                      @csrf @method('DELETE')
                      <button class="text-red-600 hover:underline">🗑</button>
                    </form>
                  </div>
                </td>
              </tr>
              @endforeach
            </tbody>
          </table>
        </div>

        <div class="p-4 border-t bg-gray-50">
          {{ $classrooms->links() }}
        </div>
      </div>
    </div>
  </div>
</x-app-layout>