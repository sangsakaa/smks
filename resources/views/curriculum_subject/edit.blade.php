<x-app-layout>
  <x-slot name="header">
    <h2 class="font-semibold text-xl text-gray-800 leading-tight">
      Edit Curriculum Subject
    </h2>
  </x-slot>

  <div class="py-6">
    <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">

      <div class="bg-white shadow-sm sm:rounded-lg">
        <div class="p-6 text-gray-900">

          <h2 class="text-lg font-semibold mb-4">Form Edit Mata Pelajaran Kurikulum</h2>
          {{-- Success Notification --}}
          @if (session('success'))
          <div class="mb-4 p-4 rounded-lg bg-green-100 text-green-800 border border-green-300">
            {{ session('success') }}
          </div>
          @endif
          {{-- Validation Errors --}}
          @if ($errors->any())
          <div class="mb-4 p-4 rounded-lg bg-red-100 text-red-800 border border-red-300">
            <strong class="font-semibold">Terjadi kesalahan:</strong>
            <ul class="mt-2 list-disc list-inside text-sm">
              @foreach ($errors->all() as $error)
              <li>{{ $error }}</li>
              @endforeach
            </ul>
          </div>
          @endif

          <form method="POST" action="{{ route('curriculum-subject.update', $curriculumSubject->id) }}" class="space-y-5">
            @csrf
            @method('PUT')

            {{-- Curriculum --}}
            <div>
              <label class="block font-medium text-gray-700 mb-1">Curriculum</label>
              <select name="curriculum_id"
                class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500">
                @foreach($curriculums as $c)
                <option value="{{ $c->id }}"
                  {{ $curriculumSubject->curriculum_id == $c->id ? 'selected' : '' }}>
                  {{ $c->name }}
                </option>
                @endforeach
              </select>
            </div>

            {{-- Subject --}}
            <div>
              <label class="block font-medium text-gray-700 mb-1">Subject</label>
              <select name="subject_id"
                class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500">
                @foreach($subjects as $s)
                <option value="{{ $s->id }}"
                  {{ $curriculumSubject->subject_id == $s->id ? 'selected' : '' }}>
                  {{ $s->name }}
                </option>
                @endforeach
              </select>
            </div>

            {{-- Grade Level --}}
            <div>
              <label class="block font-medium text-gray-700 mb-1">Tingkat Kelas</label>
              <select name="grade_level"
                class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500">
                <option value="">Pilih Tingkat</option>
                <option value="10" {{ $curriculumSubject->grade_level == 10 ? 'selected' : '' }}>Kelas 10</option>
                <option value="11" {{ $curriculumSubject->grade_level == 11 ? 'selected' : '' }}>Kelas 11</option>
                <option value="12" {{ $curriculumSubject->grade_level == 12 ? 'selected' : '' }}>Kelas 12</option>
              </select>
            </div>

            {{-- Semester --}}
            <div>
              <label class="block font-medium text-gray-700 mb-1">Semester</label>
              <select name="semester"
                class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500">
                <option value="">Pilih Semester</option>
                <option value="1" {{ $curriculumSubject->semester == '1' ? 'selected' : '' }}>1 (Ganjil)</option>
                <option value="2" {{ $curriculumSubject->semester == '2' ? 'selected' : '' }}>2 (Genap)</option>

              </select>
            </div>

            {{-- Hours Per Week --}}
            <div>
              <label class="block font-medium text-gray-700 mb-1">Jam Pelajaran / Minggu</label>
              <input type="number" name="hours_per_week"
                value="{{ $curriculumSubject->hours_per_week }}"
                class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500">
            </div>

            {{-- Semester Credit --}}
            <div>
              <label class="block font-medium text-gray-700 mb-1">SKS (Semester Credit)</label>
              <input type="number" name="semester_credit"
                value="{{ $curriculumSubject->semester_credit }}"
                class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500">
            </div>

            {{-- Is Compulsory --}}
            <div>
              <label class="block font-medium text-gray-700 mb-1">Wajib?</label>
              <select name="is_compulsory"
                class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500">
                <option value="1" {{ $curriculumSubject->is_compulsory ? 'selected' : '' }}>Ya, Wajib</option>
                <option value="0" {{ !$curriculumSubject->is_compulsory ? 'selected' : '' }}>Tidak Wajib</option>
              </select>
            </div>

            {{-- Notes --}}
            <div>
              <label class="block font-medium text-gray-700 mb-1">Catatan</label>
              <textarea name="notes" rows="3"
                class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500">{{ $curriculumSubject->notes }}</textarea>
            </div>

            {{-- Submit --}}
            <div>
              <button
                class="px-5 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg shadow-sm transition">
                Update
              </button>
            </div>

          </form>

        </div>
      </div>

    </div>
  </div>

</x-app-layout>