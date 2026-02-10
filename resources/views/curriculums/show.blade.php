<x-app-layout>
  <x-slot name="header">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
      <h2 class="font-semibold text-xl text-gray-800">
        Detail Curriculum: {{ $curriculum->name }}
      </h2>

      <a href="/curriculums"
        class="inline-flex items-center px-4 py-2 bg-gray-100 hover:bg-gray-200 text-gray-700 text-sm font-medium rounded-lg transition">
        ← Kembali
      </a>
    </div>
  </x-slot>

  <div class="py-6">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

      <!-- CARD -->
      <div class="bg-white shadow-sm rounded-xl p-6 space-y-8">

        <!-- INFORMASI CURRICULUM -->
        <section>
          <h3 class="text-lg font-semibold text-gray-800 mb-4">
            Informasi Curriculum
          </h3>

          <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            <div class="bg-gray-50 rounded-lg p-4">
              <p class="text-sm font-medium text-gray-600">Nama</p>
              <p class="font-semibold text-gray-800 mt-1">
                {{ $curriculum->name }}
              </p>
            </div>

            <div class="bg-gray-50 rounded-lg p-4">
              <p class="text-sm font-medium text-gray-600">Deskripsi</p>
              <p class="text-gray-800 mt-1">
                {{ $curriculum->description ?? '-' }}
              </p>
            </div>

            <div class="bg-gray-50 rounded-lg p-4">
              <p class="text-sm font-medium text-gray-600">Jurusan</p>
              <p class="text-gray-800 mt-1">
                {{ $curriculum->major->name ?? '-' }}
              </p>
            </div>

            <div class="bg-gray-50 rounded-lg p-4">
              <p class="text-sm font-medium text-gray-600">Tahun</p>
              <p class="text-gray-800 mt-1">
                {{ $curriculum->start_year ?? '-' }} –
                {{ $curriculum->end_year ?? '-' }}
              </p>
            </div>
          </div>
        </section>

        <!-- DIVIDER -->
        <div class="border-t"></div>

        <!-- DAFTAR MATA PELAJARAN -->
        <section>
          <div class="flex items-center justify-between mb-4">
            <h3 class="text-lg font-semibold text-gray-800">
              Daftar Mata Pelajaran
            </h3>

            <span class="text-sm text-gray-500">
              Total: {{ $curriculum->curriculumSubjects->count() }} Mapel
            </span>
          </div>

          <!-- TABLE RESPONSIVE -->
          <div class="overflow-x-auto">
            <table class="min-w-full border border-gray-200 rounded-lg overflow-hidden">
              <thead class="bg-gray-100 text-gray-700 text-sm">
                <tr>
                  <th class="px-4 py-3 text-left">Mata Pelajaran</th>
                  <th class="px-4 py-3 text-center">Tingkat</th>
                  <th class="px-4 py-3 text-center">Semester</th>
                  <th class="px-4 py-3 text-center">Jam/Minggu</th>
                  <th class="px-4 py-3 text-center">SKS</th>
                </tr>
              </thead>

              <tbody class="divide-y text-sm">
                @forelse ($curriculum->curriculumSubjects as $cs)
                <tr class="hover:bg-gray-50 transition">
                  <td class="px-4 py-3 font-medium text-gray-800">
                    {{ $cs->subject->name ?? '-' }}
                  </td>
                  <td class="px-4 py-3 text-center">
                    {{ $cs->grade_level }}
                  </td>
                  <td class="px-4 py-3 text-center">
                    {{ $cs->semester }}
                  </td>
                  <td class="px-4 py-3 text-center">
                    {{ $cs->hours_per_week ?? '-' }}
                  </td>
                  <td class="px-4 py-3 text-center">
                    {{ $cs->semester_credit ?? '-' }}
                  </td>
                </tr>
                @empty
                <tr>
                  <td colspan="5" class="text-center py-6 text-gray-500">
                    Tidak ada mata pelajaran.
                  </td>
                </tr>
                @endforelse
              </tbody>
            </table>
          </div>
        </section>

      </div>
    </div>
  </div>
</x-app-layout>