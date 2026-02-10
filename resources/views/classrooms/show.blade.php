<x-app-layout>
  <x-slot name="header">
    <h2 class="font-semibold text-xl text-gray-800 leading-tight">
      Detail Classroom : {{ $classroom->classroom }}
    </h2>
  </x-slot>

  <div class="py-8">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">

      {{-- ================= TOP ACTION BAR ================= --}}
      <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4">
        <a href="{{ route('classrooms.index') }}"
          class="inline-flex items-center gap-2 px-4 py-2 bg-gray-700 text-white rounded-lg hover:bg-gray-800 transition shadow">
          ← Kembali
        </a>

        <div class="flex flex-wrap gap-3">
          <a href="/classrooms/{{ $classroom->id }}/create-kolektif"
            class="px-4 py-2 bg-emerald-600 text-white rounded-lg hover:bg-emerald-700 transition shadow">
            + Tambah Siswa
          </a>

          <a href="{{ route('classrooms.pdf', $classroom->id) }}" target="_blank"
            class="px-4 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 transition shadow">
            📄 Data Siswa
          </a>

          <a href="{{ route('classrooms.kartuAkses', $classroom) }}" target="_blank"
            class="px-4 py-2 bg-rose-600 text-white rounded-lg hover:bg-rose-700 transition shadow">
            🎫 Cetak Kartu
          </a>
        </div>
      </div>

      {{-- ================= INFO CARDS ================= --}}
      <div class="grid md:grid-cols-3 gap-5">
        <div class="bg-gradient-to-r from-indigo-500 to-indigo-600 text-white p-5 rounded-xl shadow">
          <p class="text-sm opacity-80">Classroom</p>
          <p class="text-2xl font-bold">{{ $classroom->classroom }}</p>
        </div>

        <div class="bg-gradient-to-r from-emerald-500 to-emerald-600 text-white p-5 rounded-xl shadow">
          <p class="text-sm opacity-80">Kelas & Jurusan</p>
          <p class="text-lg font-semibold">
            {{ $classroom->class->name ?? '-' }} — {{ $classroom->class->major->name ?? '-' }}
          </p>
        </div>

        <div class="bg-gradient-to-r from-amber-500 to-amber-600 text-white p-5 rounded-xl shadow">
          <p class="text-sm opacity-80">Periode Akademik</p>
          <p class="text-lg font-semibold">
            {{ $classroom->period->academic_year ?? '-' }}
            {{ $classroom->period->semester ?? '-' }}
          </p>
        </div>
      </div>

      {{-- ================= STUDENT SECTION ================= --}}
      <div class="bg-white shadow-xl rounded-2xl p-6 space-y-6">

        {{-- Header --}}
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-3">
          <h3 class="text-lg font-semibold">Daftar Siswa</h3>

          <div class="flex items-center gap-4">
            <div class="bg-emerald-600 text-white px-3 py-1 rounded-full text-sm shadow">
              {{ $studentsInClass->count() }} Siswa
            </div>

            <input type="text" id="searchStudent" placeholder="🔍 Cari siswa...">
            <tbody id="studentTable">
              <script>
                document.addEventListener("DOMContentLoaded", function() {
                  const searchInput = document.getElementById("searchStudent");
                  const tableBody = document.getElementById("studentTable");
                  const rows = tableBody.getElementsByTagName("tr");

                  searchInput.addEventListener("keyup", function() {
                    const keyword = this.value.toLowerCase();
                    let visibleIndex = 1;

                    for (let i = 0; i < rows.length; i++) {
                      const row = rows[i];
                      const name = row.cells[1]?.textContent.toLowerCase() || "";
                      const nis = row.cells[2]?.textContent.toLowerCase() || "";

                      if (name.includes(keyword) || nis.includes(keyword)) {
                        row.style.display = "";

                        // 🔢 Update nomor otomatis setelah difilter
                        row.cells[0].textContent = visibleIndex++;
                      } else {
                        row.style.display = "none";
                      }
                    }
                  });
                });
              </script>



          </div>
        </div>

        {{-- Table --}}
        <div class="overflow-x-auto rounded-xl border border-gray-200">
          <div class="bg-white shadow-sm rounded-xl overflow-hidden border border-gray-200">
            <table class="w-full text-sm">

              <thead class="bg-gray-50 text-gray-600 uppercase text-xs tracking-wider">
                <tr>
                  <th class="px-4 py-3 text-center w-12">No</th>
                  <th class="px-4 py-3 text-left">Nama Siswa</th>
                  <th class="px-4 py-3 text-left">NIS</th>
                  <th class="px-4 py-3 text-center w-40">Aksi</th>
                </tr>
              </thead>

              <tbody id="studentTable" class="divide-y divide-gray-100">
                @forelse ($studentsInClass as $student)
                <tr class="hover:bg-gray-50 transition">

                  <!-- Nomor -->
                  <td class="px-4 py-3 text-center text-gray-400 font-medium">
                    {{ $loop->iteration }}
                  </td>

                  <!-- Nama -->
                  <td class="px-4 py-3">
                    <div class="font-semibold text-gray-800">{{ $student->name }}</div>
                  </td>

                  <!-- NIS -->
                  <td class="px-4 py-3">
                    <span class="inline-block bg-gray-100 text-gray-700 px-3 py-1 rounded-full text-xs font-medium">
                      {{ $student->nis }}
                    </span>
                  </td>

                  <!-- Aksi -->
                  <td class="px-4 py-3">
                    <div class="flex items-center justify-center gap-2">

                      <!-- Hapus -->
                      <button
                        onclick="event.preventDefault(); if(confirm('Hapus siswa dari kelas ini?')) document.getElementById('form-delete-{{ $student->id }}').submit();"
                        class="bg-red-500 hover:bg-red-600 text-white text-xs font-semibold px-3 py-1.5 rounded-lg shadow-sm transition">
                        Hapus
                      </button>

                      <form id="form-delete-{{ $student->id }}"
                        action="{{ route('classrooms.removeStudent', [$classroom->id, $student->id]) }}"
                        method="POST" class="hidden">
                        @csrf
                        @method('DELETE')
                      </form>

                      <!-- Pindah -->
                      <a href="{{ route('students.editClassroom', $student->id) }}"
                        class="bg-yellow-500 hover:bg-yellow-600 text-white text-xs font-semibold px-3 py-1.5 rounded-lg shadow-sm transition">
                        Pindah
                      </a>

                    </div>
                  </td>
                </tr>
                @empty
                <tr>
                  <td colspan="4" class="text-center py-14 text-gray-400">
                    <div class="text-lg font-semibold mb-1">Belum ada siswa</div>
                    <div class="text-sm">Klik <span class="font-semibold text-indigo-600">Tambah Siswa</span> untuk mengisi classroom.</div>
                  </td>
                </tr>
                @endforelse
              </tbody>
            </table>
          </div>

        </div>
      </div>
    </div>
  </div>
</x-app-layout>