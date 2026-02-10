<x-app-layout>
  <x-slot name="header">
    <div class="flex justify-between items-center">
      <h2 class="font-semibold text-xl text-gray-800">
        Detail Guru
      </h2>

      <a href="{{ route('teachers.index') }}"
        class="px-4 py-2 bg-gray-200 rounded-lg hover:bg-gray-300">
        ← Kembali
      </a>
    </div>
  </x-slot>

  <div class="py-8">
    <div class="max-w-5xl mx-auto sm:px-6 lg:px-8">
      <div class="bg-white shadow-xl rounded-2xl p-8 border">

        <div class="grid md:grid-cols-3 gap-8">

          {{-- PROFIL GURU --}}
          <div class="md:col-span-2">
            <h3 class="text-lg font-bold text-gray-700 border-b pb-3 mb-4">
              Informasi Guru
            </h3>

            <div class="grid grid-cols-2 gap-6 text-sm">
              <div>
                <p class="text-gray-500">Nama Lengkap</p>
                <p class="font-semibold text-gray-800">{{ $teacher->name }}</p>
              </div>

              <div>
                <p class="text-gray-500">NIP</p>
                <p class="font-semibold text-gray-800">{{ $teacher->nip ?? '-' }}</p>
              </div>

              <div>
                <p class="text-gray-500">No HP</p>
                <p>{{ $teacher->phone ?? '-' }}</p>
              </div>

              <div>
                <p class="text-gray-500">Email</p>
                <p>{{ $teacher->email ?? '-' }}</p>
              </div>

              <div class="col-span-2">
                <p class="text-gray-500">Alamat</p>
                <p>{{ $teacher->address ?? '-' }}</p>
              </div>
            </div>
          </div>

          {{-- QR CODE --}}
          <div class="flex flex-col items-center justify-center border-l pl-8">

            <h3 class="text-md font-semibold text-gray-700 mb-4">
              QR Code Guru
            </h3>

            @if($teacher->barcode)
            <div class="bg-gray-50 p-4 rounded-xl shadow-inner text-center">
              <img src="{{ asset('storage/teachers/qr/teacher_'.$teacher->barcode.'.png') }}"
                class="w-52 mx-auto rounded-lg border p-2">

              <p class="text-xs text-gray-500 mt-3">
                Scan untuk identitas guru
              </p>

              <div class="mt-4 flex flex-col gap-2">
                <a href="{{ asset('storage/teachers/qr/teacher_'.$teacher->barcode.'.png') }}"
                  download
                  class="px-3 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 text-sm">
                  ⬇ Download QR
                </a>

                <form action="{{ route('teachers.generate-barcode', $teacher) }}" method="POST">
                  @csrf
                  <button onclick="return confirm('Generate ulang QR?')"
                    class="px-3 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 text-sm w-full">
                    🔄 Generate Ulang
                  </button>
                </form>
              </div>
            </div>
            @else
            <div class="text-center">
              <p class="text-sm text-gray-400 mb-4">QR belum dibuat</p>

              @if($teacher->nip)
              <form action="{{ route('teachers.generate-barcode', $teacher) }}" method="POST">
                @csrf
                <button class="px-4 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700">
                  Generate QR
                </button>
              </form>
              @endif
            </div>
            @endif

          </div>
        </div>

        {{-- ACTION BUTTONS --}}
        <div class="mt-10 flex justify-end gap-3 border-t pt-6">

          <a href="{{ route('teachers.edit',$teacher) }}"
            class="px-5 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 shadow">
            Edit Data
          </a>

          <form action="{{ route('teachers.destroy',$teacher) }}" method="POST">
            @csrf @method('DELETE')
            <button onclick="return confirm('Hapus guru ini?')"
              class="px-5 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 shadow">
              Hapus
            </button>
          </form>
        </div>

      </div>
    </div>
  </div>
</x-app-layout>