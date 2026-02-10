<x-app-layout>
  <x-slot name="header">
    <h2 class="font-semibold text-xl text-gray-800 leading-tight">
      {{ __('Edit Periode') }}
    </h2>
  </x-slot>

  <div class="py-6">
    <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">

      <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
        <div class="p-6 text-gray-900">

          <h1 class="text-lg font-bold mb-4">Edit Periode</h1>

          <form action="{{ route('periods.update', $period->id) }}" method="POST" class="space-y-4">
            @csrf
            @method('PUT')

            {{-- Semester --}}
            <div>
              <label class="block font-medium mb-1">Semester</label>
              <select name="semester"
                class="w-full rounded-md border-gray-300">
                <option value="Ganjil" {{ $period->semester == 'Ganjil' ? 'selected' : '' }}>Ganjil</option>
                <option value="Genap" {{ $period->semester == 'Genap' ? 'selected' : '' }}>Genap</option>
              </select>
            </div>

            {{-- Tahun Akademik --}}
            <div>
              <label class="block font-medium mb-1">Tahun Akademik</label>
              <input type="number" name="academic_year"
                class="w-full rounded-md border-gray-300"
                value="{{ $period->academic_year }}">
            </div>

            <div class="flex gap-3 mt-4">
              <a href="{{ route('periods.index') }}"
                class="px-4 py-2 bg-gray-500 hover:bg-gray-600 text-white rounded-md">
                Kembali
              </a>

              <button type="submit"
                class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-md">
                Perbarui
              </button>
            </div>

          </form>

        </div>
      </div>

    </div>
  </div>
</x-app-layout>