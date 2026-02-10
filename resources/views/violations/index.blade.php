<x-app-layout>
  <x-slot name="header">
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-3">

      {{-- Judul --}}
      <div class="flex items-center gap-3">
        <div class="text-2xl">📋</div>
        <div>
          <h2 class="text-xl font-bold text-gray-800">
            {{ __('Daftar Pelanggaran Siswa') }}
          </h2>
          <p class="text-sm text-gray-500">Monitoring pelanggaran dan poin siswa</p>
        </div>
      </div>

      {{-- Periode Aktif --}}
      @if($activePeriod)
      <div class="bg-gradient-to-r from-blue-500 to-indigo-500 text-white px-4 py-2 rounded-xl shadow text-sm">
        <span class="font-semibold">Periode Aktif</span><br>
        {{ $activePeriod->academic_year }}/{{ $activePeriod->academic_year + 1 }} — {{ $activePeriod->semester }}
      </div>
      @endif

    </div>
  </x-slot>

  <div class="py-8">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
      <div class="bg-white shadow-lg border border-gray-100 rounded-2xl">

        <div class="p-6">

          {{-- Notifikasi --}}
          @if(session('success'))
          <div class="mb-5 p-4 rounded-xl bg-green-50 border border-green-200 text-green-700 shadow-sm">
            ✅ {{ session('success') }}
          </div>
          @endif

          {{-- Header atas --}}
          <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4 mb-6">

            <h2 class="text-lg font-bold text-gray-700">Daftar Pelanggaran</h2>

            <div class="flex flex-wrap items-center gap-2">

              {{-- Search --}}
              <form action="{{ route('violations.index') }}" method="GET" class="flex items-center">
                <input type="text" name="search" value="{{ request('search') }}"
                  placeholder="Cari siswa / pelanggaran..."
                  class="border border-gray-300 rounded-xl px-4 py-2 text-sm focus:ring-indigo-500 focus:border-indigo-500 w-52 md:w-64 shadow-sm">
                <button type="submit"
                  class="ml-2 px-4 py-2 bg-gray-700 hover:bg-gray-800 text-white text-sm rounded-xl shadow">
                  🔍
                </button>
              </form>

              {{-- Tombol --}}
              <a href="{{ route('violations.create') }}"
                class="px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-medium rounded-xl shadow">
                + Pelanggaran
              </a>

              <a href="{{ route('violations.createKolektif') }}"
                class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium rounded-xl shadow">
                + Kolektif
              </a>

              <a href="/pelanggaran/kolektif"
                class="px-4 py-2 bg-sky-600 hover:bg-sky-700 text-white text-sm font-medium rounded-xl shadow">
                Data Kolektif
              </a>
            </div>
          </div>

          {{-- Tabel --}}
          <div class="overflow-x-auto rounded-xl border border-gray-200">
            <table class="min-w-full text-sm text-gray-700">
              <thead class="bg-gray-50 text-gray-600 uppercase text-xs tracking-wider">
                <tr>
                  <th class="px-4 py-3 text-center">No</th>
                  <th class="px-4 py-3">Siswa</th>
                  <th class="px-4 py-3">Kode</th>
                  <th class="px-4 py-3">Pelanggaran</th>
                  <th class="px-4 py-3 text-center">Bobot</th>
                  <th class="px-4 py-3">Periode</th>
                  <th class="px-4 py-3 text-center">Tanggal</th>
                  <th class="px-4 py-3 text-center">Aksi</th>
                </tr>
              </thead>

              <tbody class="divide-y divide-gray-100">
                @forelse($violations as $v)
                <tr class="hover:bg-gray-50 transition">

                  <td class="px-4 py-3 text-center font-medium">{{ $loop->iteration }}</td>

                  <td class="px-4 py-3 font-semibold text-gray-800">
                    {{ $v->student->name }}
                  </td>

                  <td class="px-4 py-3 text-gray-500">
                    {{ $v->kode_registrasi ?? '-' }}
                  </td>

                  <td class="px-4 py-3">
                    {{ $v->violationType->name }}
                  </td>

                  <td class="px-4 py-3 text-center">
                    <span class="px-3 py-1 text-xs font-bold rounded-full bg-red-100 text-red-600">
                      {{ $v->violationType->score_weight }}
                    </span>
                  </td>

                  <td class="px-4 py-3 text-gray-600">
                    {{ $v->period->semester }} - {{ $v->period->academic_year }}
                  </td>

                  <td class="px-4 py-3 text-center">
                    {{ \Carbon\Carbon::parse($v->violation_date)->format('d M Y') }}
                  </td>

                  <td class="px-4 py-3">
                    <div class="flex justify-center gap-2">

                      <a href="{{ route('violations.edit', $v->id) }}"
                        class="p-2 bg-yellow-400 hover:bg-yellow-500 text-white rounded-lg shadow">
                        ✏️
                      </a>

                      <button type="button"
                        onclick="confirmDelete({{ $v->id }})"
                        class="p-2 bg-red-500 hover:bg-red-600 text-white rounded-lg shadow">
                        🗑
                      </button>

                      <form id="delete-form-{{ $v->id }}"
                        action="{{ route('violations.destroy', $v->id) }}"
                        method="POST"
                        class="hidden">
                        @csrf
                        @method('DELETE')
                      </form>
                      <script>
                        function confirmDelete(id) {
                          Swal.fire({
                            title: 'Hapus data?',
                            text: "Data pelanggaran tidak bisa dikembalikan!",
                            icon: 'warning',
                            showCancelButton: true,
                            confirmButtonColor: '#e3342f',
                            cancelButtonColor: '#6c757d',
                            confirmButtonText: 'Ya, hapus!',
                            cancelButtonText: 'Batal',
                            reverseButtons: true
                          }).then((result) => {
                            if (result.isConfirmed) {
                              document.getElementById('delete-form-' + id).submit();
                            }
                          });
                        }
                      </script>
                    </div>
                  </td>

                </tr>
                @empty
                <tr>
                  <td colspan="8" class="text-center py-10 text-gray-400">
                    🚫 Belum ada data pelanggaran
                  </td>
                </tr>
                @endforelse
              </tbody>
            </table>
          </div>

          {{-- Pagination --}}
          <div class="mt-6">
            {{ $violations->links() }}
          </div>

        </div>
      </div>
    </div>
  </div>
</x-app-layout>