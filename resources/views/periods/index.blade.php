<x-app-layout>
  <x-slot name="header">
    <div class="flex items-center justify-between">
      <div>
        <h2 class="text-2xl font-bold text-gray-800">
          Manajemen Periode Akademik
        </h2>
        <p class="text-sm text-gray-500">
          Kelola semester dan tahun akademik aktif
        </p>
      </div>

      <a href="{{ route('periods.create') }}"
        class="inline-flex items-center gap-2 px-4 py-2 bg-blue-600 text-white text-sm font-semibold rounded-lg shadow hover:bg-blue-700 transition">
        + Tambah Periode
      </a>
    </div>
  </x-slot>

  <div class="py-8">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

      {{-- 🔹 INFO CARDS --}}
      <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <div class="bg-white p-5 rounded-xl shadow-sm border">
          <p class="text-sm text-gray-500">Total Periode</p>
          <p class="text-2xl font-bold text-gray-800">{{ $periods->count() }}</p>
        </div>

        <div class="bg-white p-5 rounded-xl shadow-sm border">
          <p class="text-sm text-gray-500">Periode Aktif</p>
          <p class="text-2xl font-bold text-green-600">
            {{ $periods->where('is_active', true)->count() }}
          </p>
        </div>

        <div class="bg-white p-5 rounded-xl shadow-sm border">
          <p class="text-sm text-gray-500">Tahun Akademik Terakhir</p>
          <p class="text-2xl font-bold text-indigo-600">
            {{ $periods->last()?->academic_year ?? '-' }}
          </p>
        </div>
      </div>

      {{-- 🔹 TABLE CARD --}}
      <div class="bg-white shadow-sm rounded-xl border overflow-hidden">
        <div class="px-6 py-4 border-b bg-gray-50">
          <h3 class="text-lg font-semibold text-gray-700">
            Daftar Periode
          </h3>
        </div>

        <div class="overflow-x-auto">
          <table class="min-w-full text-sm">
            <thead class="bg-gray-100 text-gray-600 uppercase text-xs">
              <tr>
                <th class="px-6 py-3 text-left">#</th>
                <th class="px-6 py-3 text-left">Semester</th>
                <th class="px-6 py-3 text-left">Tahun Akademik</th>
                <th class="px-6 py-3 text-center">Status</th>
                <th class="px-6 py-3 text-center">Aksi</th>
              </tr>
            </thead>

            <tbody class="divide-y divide-gray-200">
              @forelse ($periods as $period)
              <tr class="hover:bg-gray-50 transition">
                <td class="px-6 py-4">{{ $loop->iteration }}</td>
                <td class="px-6 py-4 font-medium text-gray-800">
                  Semester {{ $period->semester }}
                </td>
                <td class="px-6 py-4">{{ $period->academic_year }}</td>

                {{-- STATUS --}}
                <td class="px-6 py-4 text-center">
                  @if($period->is_active)
                  <span class="px-3 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-700">
                    ● Aktif
                  </span>
                  @else
                  <form action="{{ route('periods.active', $period->id) }}" method="POST">
                    @csrf
                    @method('PATCH')
                    <button class="px-3 py-1 text-xs font-semibold rounded-full bg-gray-200 text-gray-700 hover:bg-blue-600 hover:text-white transition">
                      Jadikan Aktif
                    </button>
                  </form>
                  @endif
                </td>

                {{-- AKSI --}}
                <td class="px-6 py-4">
                  <div class="flex justify-center gap-2">

                    <a href="{{ route('periods.show', $period->id) }}"
                      class="px-3 py-1.5 text-xs font-semibold bg-indigo-500 text-white rounded-lg hover:bg-indigo-600 transition">
                      Detail
                    </a>

                    <a href="{{ route('periods.edit', $period->id) }}"
                      class="px-3 py-1.5 text-xs font-semibold bg-yellow-500 text-white rounded-lg hover:bg-yellow-600 transition">
                      Edit
                    </a>

                    <form action="{{ route('periods.destroy', $period->id) }}" method="POST"
                      onsubmit="return confirm('Hapus periode ini?')">
                      @csrf
                      @method('DELETE')
                      <button class="px-3 py-1.5 text-xs font-semibold bg-red-500 text-white rounded-lg hover:bg-red-600 transition">
                        Hapus
                      </button>
                    </form>

                  </div>
                </td>
              </tr>
              @empty
              <tr>
                <td colspan="5" class="px-6 py-10 text-center text-gray-400">
                  Belum ada periode dibuat.
                </td>
              </tr>
              @endforelse
            </tbody>
          </table>
        </div>
      </div>

    </div>
  </div>
</x-app-layout>