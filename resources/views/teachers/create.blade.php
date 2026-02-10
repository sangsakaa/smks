<x-app-layout>
  <x-slot name="header">
    <div class="flex items-center justify-between">
      <h2 class="font-semibold text-xl text-gray-800">Tambah Guru</h2>

      <a href="{{ route('teachers.index') }}"
        class="px-4 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 transition">
        ← Kembali
      </a>
    </div>
  </x-slot>

  <div class="py-6">
    <div class="max-w-3xl mx-auto bg-white p-6 shadow rounded-xl">
      <form method="POST" action="{{ route('teachers.store') }}">
        @csrf

        @include('teachers._form')

        <div class="mt-6 flex justify-end gap-3">
          <a href="{{ route('teachers.index') }}"
            class="px-4 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300">
            Batal
          </a>

          <button type="submit"
            class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
            💾 Simpan
          </button>
        </div>
      </form>
    </div>
  </div>
</x-app-layout>