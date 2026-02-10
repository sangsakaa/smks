<x-app-layout>
  <x-slot name="header">
    <h2 class="font-semibold text-xl text-gray-800 leading-tight">
      Edit Kurikulum
    </h2>
  </x-slot>

  <div class="py-6">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

      <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
        <div class="p-6 text-gray-900">

          <form action="{{ route('curriculums.update', $curriculum->id) }}" method="POST">
            @csrf
            @method('PUT')

            {{-- Nama Kurikulum --}}
            <div class="mb-4">
              <label class="block font-medium mb-1">Nama Kurikulum</label>
              <input
                type="text"
                name="name"
                value="{{ old('name', $curriculum->name) }}"
                class="w-full border rounded p-2 focus:ring focus:ring-blue-300"
                required>
            </div>

            {{-- Jurusan --}}
            <div class="mb-4">
              <label class="block font-medium mb-1">Jurusan</label>
              <select
                name="major_id"
                class="w-full border rounded p-2 focus:ring focus:ring-blue-300">
                <option value="">-- Pilih Jurusan --</option>
                @foreach ($majors as $major)
                <option value="{{ $major->id }}"
                  {{ $curriculum->major_id == $major->id ? 'selected' : '' }}>
                  {{ $major->name }}
                </option>
                @endforeach
              </select>
            </div>

            {{-- Grid: Versi, Tahun Mulai, Tahun Akhir --}}
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">

              <div>
                <label class="block font-medium mb-1">Versi</label>
                <input
                  type="text"
                  name="version"
                  value="{{ old('version', $curriculum->version) }}"
                  class="w-full border rounded p-2 focus:ring focus:ring-blue-300">
              </div>

              <div>
                <label class="block font-medium mb-1">Tahun Mulai</label>
                <input
                  type="number"
                  name="start_year"
                  value="{{ old('start_year', $curriculum->start_year) }}"
                  class="w-full border rounded p-2 focus:ring focus:ring-blue-300">
              </div>

              <div>
                <label class="block font-medium mb-1">Tahun Akhir</label>
                <input
                  type="number"
                  name="end_year"
                  value="{{ old('end_year', $curriculum->end_year) }}"
                  class="w-full border rounded p-2 focus:ring focus:ring-blue-300">
              </div>

            </div>

            {{-- Catatan --}}
            <div class="mt-4">
              <label class="block font-medium mb-1">Catatan</label>
              <textarea
                name="notes"
                class="w-full border rounded p-2 h-28 focus:ring focus:ring-blue-300">{{ old('notes', $curriculum->notes) }}</textarea>
            </div>

            {{-- Status Aktif --}}
            <div class="mt-4 flex items-center">
              <input
                type="checkbox"
                name="is_active"
                value="1"
                class="mr-2"
                {{ $curriculum->is_active ? 'checked' : '' }}>
              <label class="font-medium">Aktif</label>
            </div>

            {{-- Tombol Submit --}}
            <div class="mt-6">
              <button
                class="px-4 py-2 bg-green-600 hover:bg-green-700 text-white rounded">
                Update Kurikulum
              </button>
            </div>

          </form>

        </div>
      </div>

    </div>
  </div>
</x-app-layout>