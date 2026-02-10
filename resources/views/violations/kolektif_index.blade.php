<x-app-layout>
  <x-slot name="header">
    <div class="flex items-center justify-between">
      <div>
        <h2 class="text-xl font-bold text-gray-800">Profil Pelanggaran Kolektif</h2>
        <p class="text-sm text-gray-500">Daftar data berdasarkan kode registrasi kolektif</p>
      </div>
      <div class="text-3xl">🧾</div>
    </div>
  </x-slot>

  <div class="py-8">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
      <div class="bg-white shadow-lg border border-gray-100 rounded-2xl">

        <div class="p-6">

          {{-- Title Section --}}
          <div class="flex items-center justify-between mb-6">
            <h3 class="text-lg font-semibold text-gray-700">
              Data Registrasi Kolektif
            </h3>
            <div class="text-sm text-gray-400">
              Total Data: <span class="font-semibold text-gray-700">{{ $data->count() }}</span>
            </div>
          </div>

          {{-- Table --}}
          <div class="overflow-x-auto border border-gray-200 rounded-xl">
            <table class="min-w-full text-sm text-gray-700">
              <thead class="bg-gray-50 text-gray-600 uppercase text-xs tracking-wider">
                <tr>
                  <th class="px-4 py-3 text-center w-12">No</th>
                  <th class="px-4 py-3">Kode Registrasi</th>
                  <th class="px-4 py-3 text-center w-48">Aksi</th>
                </tr>
              </thead>

              <tbody class="divide-y divide-gray-100">
                @forelse ($data as $item)
                <tr class="hover:bg-gray-50 transition">

                  <td class="px-4 py-3 text-center font-medium">
                    {{ $loop->iteration }}
                  </td>

                  <td class="px-4 py-3">
                    <span class="px-3 py-1 bg-indigo-50 text-indigo-600 rounded-lg font-semibold text-sm">
                      {{ $item->kode_registrasi }}
                    </span>
                  </td>

                  <td class="px-4 py-3">
                    <div class="flex items-center justify-center gap-2">

                      {{-- Cetak --}}
                      <a
                        href="{{ url('/pelanggaran/kolektif/' . $item->kode_registrasi . '/cetak') }}"
                        target="_blank"
                        class="flex items-center gap-1 px-3 py-1.5 text-xs font-medium bg-blue-600 text-white rounded-lg hover:bg-blue-700 shadow transition">
                        🖨 Cetak
                      </a>

                      {{-- Delete --}}
                      <form
                        action="{{ route('pelanggaran.kolektif.destroy', $item->kode_registrasi) }}"
                        method="POST"
                        onsubmit="return confirm('Yakin ingin menghapus data pelanggaran kolektif ini?')">
                        @csrf
                        @method('DELETE')

                        <button
                          type="submit"
                          class="flex items-center gap-1 px-3 py-1.5 text-xs font-medium bg-red-600 text-white rounded-lg hover:bg-red-700 shadow transition">
                          🗑 Hapus
                        </button>
                      </form>

                    </div>
                  </td>
                </tr>
                @empty
                <tr>
                  <td colspan="3" class="px-4 py-10 text-center text-gray-400">
                    <div class="flex flex-col items-center gap-2">
                      <div class="text-4xl">📭</div>
                      <div>Belum ada data pelanggaran kolektif</div>
                    </div>
                  </td>
                </tr>
                @endforelse
              </tbody>
            </table>
          </div>

        </div>
      </div>
    </div>
  </div>
</x-app-layout>