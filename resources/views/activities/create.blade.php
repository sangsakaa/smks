<x-app-layout>
  <x-slot name="header">
    <h2 class="font-semibold text-xl text-gray-800 leading-tight">
      {{ __('Dashboard Presensi') }}
    </h2>
  </x-slot>

  <div class="py-12">
    <div class="max-w-5xl mx-auto sm:px-6 lg:px-8">
      <div class="bg-white shadow-sm sm:rounded-lg">
        <div class="p-6 text-gray-900">

          <form method="POST" action="{{ route('activities.store') }}" class="space-y-5">
            @csrf

            {{-- NAMA --}}
            <div>
              <label class="block text-sm font-medium text-gray-700">
                Nama Activity
              </label>
              <input type="text" name="name"
                class="mt-1 w-full rounded-lg border-gray-300"
                value="{{ old('name') }}" required>
            </div>

            {{-- CATEGORY --}}
            <div>
              <label class="block text-sm font-medium text-gray-700">
                Kategori
              </label>
              <select name="category"
                class="mt-1 w-full rounded-lg border-gray-300" required>
                <option value="">-- Pilih Kategori --</option>
                <option value="akademik">Akademik</option>
                <option value="ibadah">Ibadah</option>
                <option value="ekstrakurikuler">Ekstrakurikuler</option>
                <option value="lainnya">Lainnya</option>
              </select>
            </div>

            {{-- DESCRIPTION --}}
            <div>
              <label class="block text-sm font-medium text-gray-700">
                Deskripsi
              </label>
              <textarea name="description" rows="3"
                class="mt-1 w-full rounded-lg border-gray-300">{{ old('description') }}</textarea>
            </div>

            {{-- DEFAULT STATUS --}}
            <input type="hidden" name="is_active" value="0">

            {{-- ACTION --}}
            <div class="flex justify-end gap-3">
              <a href="{{ route('activities.index') }}"
                class="px-4 py-2 rounded-lg border border-gray-300 text-gray-600 hover:bg-gray-100">
                ← Kembali
              </a>

              <a href="{{ route('activities.index') }}"
                class="px-4 py-2 rounded-lg border text-gray-600">
                Batal
              </a>
              <button type="submit"
                class="px-4 py-2 rounded-lg bg-blue-600 text-white hover:bg-blue-700">
                Simpan
              </button>
            </div>

          </form>

        </div>
      </div>
    </div>
  </div>
</x-app-layout>