<x-app-layout>
  <x-slot name="header">
    <div class="flex flex-col md:flex-row md:justify-between md:items-center gap-3">
      <div>
        <h2 class="text-2xl font-bold text-gray-800">👩‍🏫 Manajemen Guru</h2>
        <p class="text-sm text-gray-500">Kelola data guru, NIP, QR Code, dan kartu akses</p>
      </div>
    </div>
  </x-slot>

  <div class="py-8">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

      {{-- 🔹 STATISTIK --}}
      <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <div class="bg-white p-5 rounded-2xl shadow border">
          <p class="text-sm text-gray-500">Total Guru</p>
          <h3 class="text-2xl font-bold text-gray-800">{{ $teachers->total() }}</h3>
        </div>
        <div class="bg-white p-5 rounded-2xl shadow border">
          <p class="text-sm text-gray-500">Sudah Punya NIP</p>
          <h3 class="text-2xl font-bold text-indigo-600">{{ $teachers->whereNotNull('nip')->count() }}</h3>
        </div>
        <div class="bg-white p-5 rounded-2xl shadow border">
          <p class="text-sm text-gray-500">QR Code Aktif</p>
          <h3 class="text-2xl font-bold text-green-600">{{ $teachers->whereNotNull('barcode')->count() }}</h3>
        </div>
      </div>

      {{-- 🔹 ACTION BAR --}}
      <div class="bg-white shadow rounded-2xl p-4 border flex flex-wrap gap-3 justify-between items-center">
        <div>
          <h3 class="font-semibold text-gray-700">Daftar Guru</h3>
          <p class="text-sm text-gray-500">Manajemen data dan identitas guru</p>
        </div>

        <div class="flex flex-wrap gap-2">
          <form action="{{ route('teachers.generate-nip') }}" method="POST">
            @csrf
            <button onclick="return confirm('Generate NIP untuk semua guru tanpa NIP?')"
              class="px-4 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 shadow text-sm">
              ⚡ Generate NIP
            </button>
          </form>

          <form action="{{ route('teachers.generate-barcode-bulk') }}" method="POST">
            @csrf
            <button onclick="return confirm('Generate QR semua guru tanpa QR?')"
              class="px-4 py-2 bg-purple-600 text-white rounded-lg hover:bg-purple-700 shadow text-sm">
              ⚡ Generate QR
            </button>
          </form>

          <a href="{{ route('teachers.cards.download') }}"
            class="px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 text-sm shadow">
            🪪 Download Kartu
          </a>

          <a href="{{ route('teachers.create') }}"
            class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 shadow text-sm">
            + Tambah Guru
          </a>
        </div>
      </div>

      {{-- 🔹 TABLE --}}
      <div class="bg-white shadow-xl rounded-2xl border overflow-hidden">
        <div class="overflow-x-auto">
          <table class="w-full text-sm">
            <thead class="bg-gray-100 text-gray-600 uppercase text-xs tracking-wider">
              <tr>
                <th class="p-4 text-left">Guru</th>
                <th class="p-4 text-center">NIP</th>
                <th class="p-4 text-center">Kontak</th>
                <th class="p-4 text-center">QR Code</th>
                <th class="p-4 text-center">Aksi</th>
              </tr>
            </thead>

            <tbody class="divide-y">
              @forelse ($teachers as $teacher)
              <tr class="hover:bg-gray-50 transition">

                {{-- GURU --}}
                <td class="p-4">
                  <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-full bg-indigo-100 flex items-center justify-center font-bold text-indigo-600">
                      {{ strtoupper(substr($teacher->name,0,1)) }}
                    </div>
                    <div>
                      <div class="font-semibold text-gray-800">{{ $teacher->name }}</div>
                      <div class="text-xs text-gray-500">ID Guru: {{ $teacher->id }}</div>
                    </div>
                  </div>
                </td>

                {{-- NIP --}}
                <td class="p-4 text-center">
                  @if($teacher->nip)
                  <span class="px-3 py-1 text-xs rounded-full bg-indigo-100 text-indigo-700 font-semibold">
                    {{ $teacher->nip }}
                  </span>
                  @else
                  <span class="text-gray-400 text-xs">Belum ada</span>
                  @endif
                </td>

                {{-- KONTAK --}}
                <td class="p-4 text-center text-gray-600">
                  {{ $teacher->phone ?? '-' }}
                </td>

                {{-- QR --}}
                <td class="p-4 text-center">
                  @if($teacher->barcode)
                  <img src="{{ asset('storage/teachers/qr/teacher_'.$teacher->barcode.'.png') }}"
                    class="w-16 mx-auto border rounded-lg shadow-sm">
                  <span class="text-[10px] text-green-600 font-semibold">QR Aktif</span>
                  @else
                  <span class="text-xs text-gray-400">Belum ada</span>
                  @endif
                </td>

                {{-- AKSI --}}
                <td class="p-4 text-center">
                  <div class="flex flex-wrap justify-center gap-2 text-xs">

                    <a href="{{ route('teachers.show',$teacher) }}"
                      class="px-3 py-1 bg-gray-200 hover:bg-gray-300 rounded">👁</a>

                    <a href="{{ route('teachers.card', $teacher) }}"
                      class="px-3 py-1 bg-green-600 text-white hover:bg-green-700 rounded">Kartu</a>

                    @if($teacher->nip)
                    <form action="{{ route('teachers.generate-barcode', $teacher) }}" method="POST">
                      @csrf
                      <button onclick="return confirm('Generate QR guru ini?')"
                        class="px-3 py-1 bg-indigo-100 text-indigo-700 hover:bg-indigo-200 rounded">
                        QR
                      </button>
                    </form>
                    @endif

                    <a href="{{ route('teachers.edit',$teacher) }}"
                      class="px-3 py-1 bg-blue-100 text-blue-700 hover:bg-blue-200 rounded">Edit</a>

                    <form action="{{ route('teachers.destroy',$teacher) }}" method="POST">
                      @csrf @method('DELETE')
                      <button onclick="return confirm('Hapus guru ini?')"
                        class="px-3 py-1 bg-red-100 text-red-700 hover:bg-red-200 rounded">
                        Hapus
                      </button>
                    </form>
                  </div>
                </td>
              </tr>
              @empty
              <tr>
                <td colspan="5" class="p-10 text-center text-gray-500">
                  Belum ada data guru
                </td>
              </tr>
              @endforelse
            </tbody>
          </table>
        </div>

        <div class="p-4 border-t">
          {{ $teachers->links() }}
        </div>
      </div>

    </div>
  </div>
</x-app-layout>