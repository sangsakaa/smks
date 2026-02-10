<x-app-layout>
  <x-slot name="header">
    <div class="flex items-center justify-between">
      <div>
        <h2 class="text-2xl font-bold text-gray-800">📘 Manajemen Kurikulum</h2>
        <p class="text-sm text-gray-500">Kelola data kurikulum, jurusan, dan struktur pembelajaran</p>
      </div>
    </div>
  </x-slot>

  <div class="py-6">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

      {{-- 🔷 STATISTIK --}}
      <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
        <div class="bg-white shadow rounded-xl p-5 border-l-4 border-blue-500">
          <p class="text-sm text-gray-500">Total Kurikulum</p>
          <p class="text-2xl font-bold text-gray-800">{{ $curriculums->total() }}</p>
        </div>

        <div class="bg-white shadow rounded-xl p-5 border-l-4 border-green-500">
          <p class="text-sm text-gray-500">Kurikulum Aktif</p>
          <p class="text-2xl font-bold text-green-600">
            {{ $curriculums->where('is_active', true)->count() }}
          </p>
        </div>

        <div class="bg-white shadow rounded-xl p-5 border-l-4 border-gray-400">
          <p class="text-sm text-gray-500">Non Aktif</p>
          <p class="text-2xl font-bold text-gray-700">
            {{ $curriculums->where('is_active', false)->count() }}
          </p>
        </div>
      </div>

      {{-- 🔷 CARD UTAMA --}}
      <div class="bg-white shadow-sm rounded-xl overflow-hidden">

        {{-- ACTION BAR --}}
        <div class="p-5 border-b flex flex-wrap gap-3 items-center justify-between bg-gray-50">
          <h3 class="font-semibold text-gray-700">Daftar Kurikulum</h3>

          <div class="flex gap-2 flex-wrap">
            <a href="{{ route('curriculums.create') }}"
              class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg text-sm shadow">
              + Kurikulum
            </a>

            <a href="{{ route('curriculum-subject.create') }}"
              class="px-4 py-2 bg-green-600 hover:bg-green-700 text-white rounded-lg text-sm shadow">
              + Mapel Kurikulum
            </a>

            <a href="{{ route('curriculum-subject.index') }}"
              class="px-4 py-2 bg-emerald-600 hover:bg-emerald-700 text-white rounded-lg text-sm shadow">
              Daftar Mapel
            </a>
          </div>
        </div>

        {{-- TABLE --}}
        <div class="overflow-x-auto">
          <table class="min-w-full text-sm text-gray-700">
            <thead class="bg-gray-100 text-gray-600 text-xs uppercase">
              <tr>
                <th class="px-4 py-3 text-left">Nama Kurikulum</th>
                <th class="px-4 py-3 text-left">Jurusan</th>
                <th class="px-4 py-3 text-left">Versi</th>
                <th class="px-4 py-3 text-left">Periode</th>
                <th class="px-4 py-3 text-left">Status</th>
                <th class="px-4 py-3 text-center">Aksi</th>
              </tr>
            </thead>

            <tbody class="divide-y">
              @forelse ($curriculums as $item)
              <tr class="hover:bg-gray-50 transition">

                <td class="px-4 py-3">
                  <p class="font-semibold text-gray-800">{{ $item->name }}</p>
                  <p class="text-xs text-gray-500">ID: {{ $item->id }}</p>
                </td>

                <td class="px-4 py-3">
                  <span class="px-2 py-1 text-xs bg-indigo-100 text-indigo-700 rounded">
                    {{ $item->major->name ?? 'Umum' }}
                  </span>
                </td>

                <td class="px-4 py-3">
                  {{ $item->version ?? '-' }}
                </td>

                <td class="px-4 py-3">
                  <span class="text-gray-600">
                    {{ $item->start_year }} — {{ $item->end_year }}
                  </span>
                </td>

                <td class="px-4 py-3">
                  @if ($item->is_active)
                  <span class="px-2 py-1 text-xs font-semibold bg-green-100 text-green-700 rounded-full">
                    Aktif
                  </span>
                  @else
                  <span class="px-2 py-1 text-xs font-semibold bg-gray-200 text-gray-600 rounded-full">
                    Tidak Aktif
                  </span>
                  @endif
                </td>

                <td class="px-4 py-3 text-center space-x-2">
                  <a href="{{ route('curriculums.show', $item->id) }}"
                    class="text-blue-600 hover:text-blue-800 text-sm font-medium">Lihat</a>

                  <a href="{{ route('curriculums.edit', $item->id) }}"
                    class="text-yellow-600 hover:text-yellow-800 text-sm font-medium">Edit</a>

                  <form action="{{ route('curriculums.destroy', $item->id) }}"
                    method="POST" class="inline">
                    @csrf
                    @method('DELETE')
                    <button onclick="return confirm('Yakin hapus kurikulum ini?')"
                      class="text-red-600 hover:text-red-800 text-sm font-medium">
                      Hapus
                    </button>
                  </form>
                </td>
              </tr>
              @empty
              <tr>
                <td colspan="6" class="text-center py-6 text-gray-500">
                  Belum ada data kurikulum.
                </td>
              </tr>
              @endforelse
            </tbody>
          </table>
        </div>

        {{-- PAGINATION --}}
        <div class="p-4 border-t bg-gray-50">
          {{ $curriculums->links() }}
        </div>
      </div>

    </div>
  </div>
</x-app-layout>