<x-app-layout>
  <x-slot name="header">
    <h2 class="font-semibold text-xl text-gray-800 leading-tight">
      Dashboard Kandidat OSIS
    </h2>
  </x-slot>

  <div class="py-8 px-6 max-w-7xl mx-auto space-y-6">

    {{-- HEADER SECTION --}}
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
      <div>
        <h2 class="text-3xl font-bold text-gray-800">Daftar Kandidat OSIS</h2>
        <p class="text-gray-500 text-sm mt-1">Kelola kandidat untuk pemilihan yang sedang berlangsung</p>
      </div>

      <a href="{{ route('candidates.create') }}"
        class="inline-flex items-center gap-2 bg-blue-600 hover:bg-blue-700 text-white px-5 py-2.5 rounded-xl shadow transition font-semibold">
        ＋ Tambah Kandidat
      </a>
    </div>

    {{-- PERIODE INFO --}}
    @if($period)
    <div class="bg-gradient-to-r from-blue-50 to-blue-100 border border-blue-200 rounded-2xl p-5 flex justify-between items-center">
      <div>
        <p class="text-sm text-blue-700">Periode Pemilihan Aktif</p>
        <p class="text-lg font-bold text-blue-800">
          {{ $period->name }} ({{ $period->year_start }}/{{ $period->year_end }})
        </p>
      </div>
      <span class="text-xs bg-blue-600 text-white px-3 py-1 rounded-full shadow">
        AKTIF
      </span>
    </div>
    @else
    <div class="p-4 bg-red-50 border border-red-200 rounded-xl text-sm text-red-600">
      Tidak ada periode pemilihan yang aktif
    </div>
    @endif

    {{-- ALERT --}}
    @if(session('success'))
    <div class="p-4 rounded-xl bg-green-50 text-green-700 border border-green-200">
      {{ session('success') }}
    </div>
    @endif

    {{-- TABLE CARD --}}
    <div class="bg-white shadow-lg rounded-2xl border border-gray-100 overflow-hidden">

      <div class="overflow-x-auto">
        <table class="min-w-full text-sm text-gray-700">
          <thead class="bg-gray-50 text-xs uppercase tracking-wide text-gray-500">
            <tr>
              <th class="px-6 py-4 w-16 text-left">No</th>
              <th class="px-6 py-4 text-left">Nama Kandidat</th>
              <th class="px-6 py-4 text-left">Visi</th>
              <th class="px-6 py-4 text-left">Misi</th>
              <th class="px-6 py-4 text-center w-56">Aksi</th>
            </tr>
          </thead>

          <tbody class="divide-y divide-gray-100">
            @forelse($candidates as $candidate)
            <tr class="hover:bg-gray-50 transition">
              <td class="px-6 py-4 font-medium text-gray-800">
                {{ $loop->iteration }}
              </td>

              <td class="px-6 py-4 font-semibold text-gray-800">
                {{ optional($candidate->candidateable)->name ?? 'Tidak ada data' }}
              </td>

              <td class="px-6 py-4 text-gray-600 max-w-xs">
                <div class="truncate" title="{{ $candidate->vision }}">
                  {{ $candidate->vision }}
                </div>
              </td>

              <td class="px-6 py-4 text-gray-600 max-w-xs">
                <div class="truncate" title="{{ $candidate->mission }}">
                  {{ $candidate->mission }}
                </div>
              </td>

              <td class="px-6 py-4">
                <div class="flex justify-center gap-2">
                  <a href="{{ route('candidates.show', $candidate) }}"
                    class="px-3 py-1.5 text-xs font-semibold rounded-lg bg-indigo-100 text-indigo-700 hover:bg-indigo-200 transition">
                    Detail
                  </a>

                  <a href="{{ route('candidates.edit', $candidate) }}"
                    class="px-3 py-1.5 text-xs font-semibold rounded-lg bg-yellow-100 text-yellow-700 hover:bg-yellow-200 transition">
                    Edit
                  </a>

                  <form action="{{ route('candidates.destroy', $candidate) }}" method="POST"
                    onsubmit="return confirm('Yakin hapus kandidat ini?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit"
                      class="px-3 py-1.5 text-xs font-semibold rounded-lg bg-red-100 text-red-700 hover:bg-red-200 transition">
                      Hapus
                    </button>
                  </form>
                </div>
              </td>
            </tr>
            @empty
            <tr>
              <td colspan="5" class="px-6 py-12 text-center text-gray-400">
                Belum ada kandidat pada periode ini
              </td>
            </tr>
            @endforelse
          </tbody>
        </table>
      </div>
    </div>
  </div>
</x-app-layout>