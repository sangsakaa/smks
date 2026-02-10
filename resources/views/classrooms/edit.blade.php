<x-app-layout>
  <x-slot name="header">
    <h2 class="font-semibold text-xl text-gray-800 leading-tight">
      Edit Classroom
    </h2>
  </x-slot>

  <div class="py-8">
    <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
      <div class="bg-white shadow-md rounded-xl overflow-hidden">

        <div class="px-6 py-4 border-b bg-gray-50">
          <h3 class="text-lg font-semibold text-gray-700">Edit Data Classroom</h3>
          @if($activePeriod)
          <p class="text-sm text-gray-500 mt-1">
            Periode Aktif:
            <span class="font-medium text-blue-600">
              {{ $activePeriod->full_academic_year }} — {{ $activePeriod->semester }}
            </span>
          </p>
          @endif
        </div>

        <div class="p-6">
          <form action="{{ route('classrooms.update', $classroom->id) }}" method="POST" class="space-y-5">
            @csrf
            @method('PUT')

            <div>
              <label class="block text-sm font-medium text-gray-700 mb-1">Nama Classroom</label>
              <input type="text" name="classroom"
                value="{{ old('classroom', $classroom->classroom) }}"
                class="w-full border-gray-300 rounded-lg shadow-sm focus:ring focus:ring-blue-200 focus:border-blue-400" required>
            </div>

            <div>
              <label class="block text-sm font-medium text-gray-700 mb-1">Class</label>
              <select name="class_id"
                class="w-full border-gray-300 rounded-lg shadow-sm focus:ring focus:ring-blue-200 focus:border-blue-400" required>
                @foreach ($classes as $class)
                <option value="{{ $class->id }}"
                  {{ $classroom->class_id == $class->id ? 'selected' : '' }}>
                  {{ $class->name }} — {{ $class->major->name }}
                </option>
                @endforeach
              </select>
            </div>

            <input type="hidden" name="period_id" value="{{ $classroom->period_id }}">

            <div class="flex justify-end gap-3 pt-4 border-t">
              <a href="{{ route('classrooms.index') }}"
                class="px-4 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300">
                Batal
              </a>

              <button type="submit"
                class="px-5 py-2 bg-yellow-500 text-white rounded-lg shadow hover:bg-yellow-600 transition">
                ✏️ Update Classroom
              </button>
            </div>

          </form>
        </div>

      </div>
    </div>
  </div>
</x-app-layout>