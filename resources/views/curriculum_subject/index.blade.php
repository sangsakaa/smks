<x-app-layout>
  <x-slot name="header">
    <h2 class="font-semibold text-xl text-gray-800 leading-tight">
      {{ __('Curriculum Subject') }}
    </h2>
  </x-slot>

  <div class="p-6 space-y-6">

    {{-- ================= SUMMARY CARDS ================= --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
      <div class="bg-white border rounded-xl p-4 shadow-sm">
        <p class="text-sm text-gray-500">Total Data</p>
        <p class="text-2xl font-bold text-gray-800">{{ $items->total() }}</p>
      </div>

      <div class="bg-white border rounded-xl p-4 shadow-sm">
        <p class="text-sm text-gray-500">Kelas X</p>
        <p class="text-2xl font-bold text-blue-600">
          {{ $items->where('grade_level', 10)->count() }}
        </p>
      </div>

      <div class="bg-white border rounded-xl p-4 shadow-sm">
        <p class="text-sm text-gray-500">Semester Ganjil</p>
        <p class="text-2xl font-bold text-green-600">
          {{ $items->where('semester', 'ganjil')->count() }}
        </p>
      </div>

      <div class="bg-white border rounded-xl p-4 shadow-sm">
        <p class="text-sm text-gray-500">Semester Genap</p>
        <p class="text-2xl font-bold text-purple-600">
          {{ $items->where('semester', 'genap')->count() }}
        </p>
      </div>
    </div>

    {{-- ================= HEADER ACTION ================= --}}
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
      <div>
        <h2 class="text-2xl font-bold text-gray-800">Curriculum Subject</h2>
        <p class="text-sm text-gray-500">Manajemen mata pelajaran berdasarkan kurikulum</p>
      </div>

      <div class="flex gap-2">
        <a href="{{ route('curriculum-subject.create') }}"
          class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg text-sm shadow">
          + Tambah
        </a>

        <a href="{{ route('curriculum-subject.collective.create') }}"
          class="px-4 py-2 bg-emerald-600 hover:bg-emerald-700 text-white rounded-lg text-sm shadow">
          + Tambah Kolektif
        </a>
      </div>
    </div>

    {{-- ================= TABLE ================= --}}
    <div class="bg-white border rounded-xl shadow-sm overflow-hidden">
      <div class="overflow-x-auto">
        <table class="min-w-full text-sm">
          <thead class="bg-gray-50 text-gray-600 uppercase text-xs tracking-wider">
            <tr>
              <th class="px-5 py-3 text-left">Curriculum</th>
              <th class="px-5 py-3 text-left">Subject</th>
              <th class="px-5 py-3 text-center">Grade</th>
              <th class="px-5 py-3 text-center">Semester</th>
              <th class="px-5 py-3 text-center">Aksi</th>
            </tr>
          </thead>

          <tbody class="divide-y divide-gray-100">
            @forelse ($items as $row)
            <tr class="hover:bg-gray-50 transition">
              <td class="px-5 py-4 font-medium text-gray-700">
                {{ $row->curriculum->name ?? '-' }}
              </td>

              <td class="px-5 py-4 text-gray-600">
                {{ $row->subject->name ?? '-' }}
              </td>

              <td class="px-5 py-4 text-center">
                <span class="px-3 py-1 text-xs font-semibold rounded-full bg-blue-100 text-blue-700">
                  Kelas {{ $row->grade_level }}
                </span>
              </td>

              <td class="px-5 py-4 text-center">
                <span class="px-3 py-1 text-xs font-semibold rounded-full
                {{ $row->semester == 'ganjil' ? 'bg-green-100 text-green-700' : 'bg-purple-100 text-purple-700' }}">
                  {{ ucfirst($row->semester) }}
                </span>
              </td>

              <td class="px-5 py-4 text-center">
                <div class="flex justify-center gap-2">

                  <a href="{{ route('curriculum-subject.show', $row->id) }}"
                    class="px-3 py-1 bg-indigo-500 hover:bg-indigo-600 text-white rounded-md text-xs">
                    Lihat
                  </a>

                  <a href="{{ route('curriculum-subject.edit', $row->id) }}"
                    class="px-3 py-1 bg-amber-500 hover:bg-amber-600 text-white rounded-md text-xs">
                    Edit
                  </a>

                  <form method="POST"
                    action="{{ route('curriculum-subject.destroy', $row->id) }}">
                    @csrf
                    @method('DELETE')
                    <button type="submit"
                      onclick="return confirm('Hapus data ini?')"
                      class="px-3 py-1 bg-red-600 hover:bg-red-700 text-white rounded-md text-xs">
                      Hapus
                    </button>
                  </form>

                </div>
              </td>
            </tr>
            @empty
            <tr>
              <td colspan="5" class="text-center py-10">
                <div class="flex flex-col items-center gap-2 text-gray-400">
                  <svg class="w-12 h-12 opacity-50" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                      d="M9 17v-6h13M9 5h13M5 5h.01M5 11h.01M5 17h.01" />
                  </svg>
                  <p class="text-sm">Belum ada data Curriculum Subject</p>
                </div>
              </td>
            </tr>
            @endforelse
          </tbody>
        </table>
      </div>
    </div>

    {{-- ================= PAGINATION ================= --}}
    <div>
      {{ $items->links() }}
    </div>

  </div>
</x-app-layout>