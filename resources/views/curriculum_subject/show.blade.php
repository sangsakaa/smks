<x-app-layout>
  <x-slot name="header">
    <h2 class="font-semibold text-xl text-gray-800 leading-tight">
      Detail Curriculum Subject
    </h2>
  </x-slot>

  <div class="py-6">
    <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
      <div class="bg-white shadow-sm sm:rounded-lg">
        <div class="p-6 text-gray-800">

          {{-- Header --}}
          <div class="mb-6 border-b pb-4">
            <h3 class="text-lg font-semibold text-gray-900">
              Informasi Mata Pelajaran
            </h3>
            <p class="text-sm text-gray-500">
              Detail kurikulum dan mata pelajaran yang terdaftar
            </p>
          </div>

          {{-- Content --}}
          <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
              <p class="text-sm text-gray-500">Curriculum</p>
              <p class="font-medium">{{ $item->curriculum->name }}</p>
            </div>

            <div>
              <p class="text-sm text-gray-500">Subject</p>
              <p class="font-medium">{{ $item->subject->name }}</p>
            </div>

            <div>
              <p class="text-sm text-gray-500">Grade Level</p>
              <p class="font-medium">Kelas {{ $item->grade_level }}</p>
            </div>

            <div>
              <p class="text-sm text-gray-500">Semester</p>
              <p class="font-medium">Semester {{ $item->semester }}</p>
            </div>

            <div>
              <p class="text-sm text-gray-500">Hours / Week</p>
              <p class="font-medium">{{ $item->hours_per_week }} Jam</p>
            </div>

            <div>
              <p class="text-sm text-gray-500">Semester Credit</p>
              <p class="font-medium">{{ $item->semester_credit }}</p>
            </div>

            <div class="md:col-span-2">
              <p class="text-sm text-gray-500">Notes</p>
              <p class="font-medium">
                {{ $item->notes ?? '-' }}
              </p>
            </div>
          </div>

          {{-- Footer --}}
          <div class="mt-6 flex justify-end">
            <a href="{{ route('curriculum-subject.index') }}"
              class="inline-flex items-center px-4 py-2 bg-gray-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700 transition">
              Kembali
            </a>
          </div>

        </div>
      </div>
    </div>
  </div>
</x-app-layout>