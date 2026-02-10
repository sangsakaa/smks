<x-app-layout>
  <x-slot name="header">
    <h2 class="font-semibold text-xl text-gray-800 leading-tight">
      Tambah Classroom
    </h2>
  </x-slot>

  <div class="py-8">
    <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
      <div class="bg-white shadow-md rounded-xl overflow-hidden">

        {{-- HEADER CARD --}}
        <div class="px-6 py-4 border-b bg-gray-50">
          <h3 class="text-lg font-semibold text-gray-700">Form Data Classroom</h3>
          @if($activePeriod)
          <p class="text-sm text-gray-500 mt-1">
            Periode Aktif:
            <span class="font-medium text-blue-600">
              {{ $activePeriod->academic_year }}/{{ $activePeriod->academic_year + 1 }}
              — {{ $activePeriod->semester }}
            </span>
          </p>
          @endif
        </div>

        {{-- BODY FORM --}}
        <div class="p-6">
          <form action="{{ route('classrooms.store') }}" method="POST" class="space-y-5">
            @csrf

            {{-- Classroom Name --}}
            <div>
              <label class="block text-sm font-medium text-gray-700 mb-1">
                Nama Classroom
              </label>
              <input type="text" name="classroom"
                class="w-full border-gray-300 rounded-lg shadow-sm focus:ring focus:ring-blue-200 focus:border-blue-400"
                placeholder="Contoh: X TKJ 1" required>
            </div>

            {{-- Class --}}
            <div>
              <label class="block text-sm font-medium text-gray-700 mb-1">
                Pilih Class
              </label>
              <select name="class_id"
                class="w-full border-gray-300 rounded-lg shadow-sm focus:ring focus:ring-blue-200 focus:border-blue-400"
                required>
                <option value="">-- Pilih Class --</option>
                @foreach ($classes as $class)
                <option value="{{ $class->id }}">
                  {{ $class->name }} — {{ $class->major->name }}
                </option>
                @endforeach
              </select>
            </div>

            {{-- Hidden Period --}}
            @if($activePeriod)
            <input type="hidden" name="period_id" value="{{ $activePeriod->id }}">
            @endif

            {{-- Actions --}}
            <div class="flex justify-end gap-3 pt-4 border-t">
              <a href="{{ route('classrooms.index') }}"
                class="px-4 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300">
                Batal
              </a>

              <button type="submit"
                class="px-5 py-2 bg-blue-600 text-white rounded-lg shadow hover:bg-blue-700 transition">
                💾 Simpan Classroom
              </button>
            </div>

          </form>
        </div>

      </div>
    </div>
  </div>
</x-app-layout>