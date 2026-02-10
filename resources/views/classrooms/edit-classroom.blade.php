<x-app-layout>
  <x-slot name="header">
    <h2 class="font-semibold text-xl text-gray-800 leading-tight">
      Pindah Kelas Siswa
    </h2>
  </x-slot>

  <div class="py-6">
    <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
      <div class="bg-white shadow-md rounded-lg p-6">

        <form action="{{ route('students.updateClassroom', $student->id) }}" method="POST">
          @csrf
          @method('PUT')

          <div class="mb-4">
            <label class="block text-gray-700 text-sm font-bold mb-2">Nama Siswa:</label>
            <input type="text" value="{{ $student->name }}" disabled
              class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight">
          </div>

          <div class="mb-4">
            <label class="block text-gray-700 text-sm font-bold mb-2" for="classroom_id">
              Pilih Kelas Baru:
            </label>
            <select name="classroom_id" id="classroom_id"
              class="shadow border rounded w-full py-2 px-3 text-gray-700">

              @foreach($classrooms
              ->sortBy([
              fn($c) => $c->class->name ?? '',
              fn($c) => $c->class->major->name ?? '',
              fn($c) => $c->period->semester ?? '',
              fn($c) => $c->period->academic_year ?? '',
              ]) as $classroom)

              <option value="{{ $classroom->id }}"
                {{ $student->classrooms->contains($classroom->id) ? 'selected' : '' }}>

                {{-- FORMAT: XII B Teknik Komputer dan Jaringan - 2025 Genap --}}
                {{ $classroom->class->name ?? '-' }}
                {{ $classroom->classroom }}
                {{ $classroom->class->major->name ?? '-' }}
                - {{ $classroom->period->academic_year ?? '-' }}
                {{ $classroom->period->semester ?? '-' }}

              </option>
              @endforeach
            </select>


            @error('classroom_id')
            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
            @enderror
          </div>

          <div class="flex items-center justify-end">
            <a href="{{ route('classrooms.show', $student->classrooms->first()->id ?? 1) }}"
              class="bg-gray-500 hover:bg-gray-600 text-white font-bold py-2 px-4 rounded mr-2">
              Batal
            </a>
            <button type="submit"
              class="bg-blue-500 hover:bg-blue-600 text-white font-bold py-2 px-4 rounded">
              Pindah Kelas
            </button>
          </div>
        </form>

      </div>
    </div>
  </div>
</x-app-layout>