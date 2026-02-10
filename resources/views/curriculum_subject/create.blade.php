<x-app-layout>
  <x-slot name="header">
    <h2 class="font-semibold text-xl text-gray-800 leading-tight">
      Tambah Curriculum Subject
    </h2>
  </x-slot>

  <div class="py-6">
    <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">

      <div class="bg-white shadow-sm sm:rounded-lg">
        <div class="p-6 text-gray-900">

          <h2 class="text-lg font-semibold mb-4">Form Tambah Mata Pelajaran Kurikulum</h2>

          <form method="POST" action="{{ route('curriculum-subject.store') }}" class="space-y-5">
            @csrf

            {{-- Curriculum --}}
            <div>
              <label class="block font-medium text-gray-700 mb-1">Curriculum</label>
              <select name="curriculum_id"
                class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500">
                @foreach($curriculums as $c)
                <option value="{{ $c->id }}">{{ $c->name }}</option>
                @endforeach
              </select>
            </div>

            {{-- Subject --}}
            <div>
              <label class="block font-medium text-gray-700 mb-1">Subject</label>
              <select name="subject_id"
                class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500">
                @foreach($subjects as $s)
                <option value="{{ $s->id }}">{{ $s->name }}</option>
                @endforeach
              </select>
            </div>

            {{-- Grade Level --}}
            <div>
              <label class="block font-medium text-gray-700 mb-1">Tingkat Kelas</label>
              <select name="grade_level"
                class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500">
                <option value="">Pilih Tingkat</option>
                <option value="10">Kelas 10</option>
                <option value="11">Kelas 11</option>
                <option value="12">Kelas 12</option>
              </select>
            </div>

            {{-- Semester --}}
            <div>
              <label class="block font-medium text-gray-700 mb-1">Semester</label>
              <select name="semester"
                class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500">
                <option value="">Pilih Semester</option>
                <option value="1">1 (Ganjil)</option>
                <option value="2">2 (Genap)</option>
                
              </select>
            </div>

            {{-- Hours Per Week --}}
            <div>
              <label class="block font-medium text-gray-700 mb-1">Jam Pelajaran / Minggu</label>
              <input type="number" name="hours_per_week"
                class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500"
                placeholder="Contoh: 4">
            </div>

            {{-- Semester Credit --}}
            <div>
              <label class="block font-medium text-gray-700 mb-1">SKS (Semester Credit)</label>
              <input type="number" name="semester_credit"
                class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500"
                placeholder="Contoh: 2">
            </div>

            {{-- Is Compulsory --}}
            <div>
              <label class="block font-medium text-gray-700 mb-1">Wajib?</label>
              <select name="is_compulsory"
                class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500">
                <option value="1">Ya, Wajib</option>
                <option value="0">Tidak Wajib</option>
              </select>
            </div>

            {{-- Notes --}}
            <div>
              <label class="block font-medium text-gray-700 mb-1">Catatan</label>
              <textarea name="notes" rows="3"
                class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500"
                placeholder="Tambahkan catatan jika diperlukan"></textarea>
            </div>

            {{-- Submit --}}
            <div>
              <button
                class="px-5 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg shadow-sm transition">
                Simpan
              </button>
            </div>

          </form>

        </div>
      </div>

    </div>
  </div>

</x-app-layout>