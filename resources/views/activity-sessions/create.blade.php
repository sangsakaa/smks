<x-app-layout>
  <x-slot name="header">
    <div class="flex items-center justify-between">
      <div>
        <h2 class="text-2xl font-bold text-gray-800">
          Tambah Sesi Kegiatan
        </h2>
        <p class="text-sm text-gray-500 mt-1">
          Tambahkan sesi baru untuk kegiatan:
          <span class="font-semibold text-indigo-600">{{ $activity->name }}</span>
        </p>
      </div>

      <a href="{{ url()->previous() }}"
        class="px-4 py-2 bg-gray-100 hover:bg-gray-200 text-sm rounded-lg shadow-sm">
        ← Kembali
      </a>
    </div>
  </x-slot>

  <div class="py-10">
    <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">

      {{-- Card Container --}}
      <div class="bg-white border border-gray-100 shadow-xl rounded-2xl overflow-hidden">

        {{-- Header Card --}}
        <div class="px-6 py-5 border-b bg-gradient-to-r from-indigo-50 to-white">
          <h3 class="text-lg font-semibold text-gray-700">
            Form Tambah Session
          </h3>
          <p class="text-sm text-gray-500">
            Isi detail sesi seperti nama, tanggal, dan waktu kegiatan.
          </p>
        </div>

        {{-- Body Form --}}
        <div class="p-8">
          <form action="{{ route('activity-sessions.store') }}" method="POST" class="space-y-6">
            @csrf

            {{-- Hidden Activity ID --}}
            <input type="hidden" name="activity_id" value="{{ $activity->id }}">

            {{-- Include Form Fields --}}
            @include('activity-sessions._form')

            {{-- Action Buttons --}}
            <div class="flex justify-end gap-3 pt-4 border-t">
              <a href="{{ url()->previous() }}"
                class="px-5 py-2 bg-gray-200 hover:bg-gray-300 rounded-lg text-sm">
                Batal
              </a>
              <button type="submit"
                class="px-6 py-2 bg-indigo-600 hover:bg-indigo-700 text-white rounded-lg shadow-md text-sm font-semibold">
                💾 Simpan Session
              </button>
            </div>
          </form>
        </div>

      </div>
    </div>
  </div>
</x-app-layout>