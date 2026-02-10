<x-app-layout>
  <x-slot name="header">
    <h2 class="font-semibold text-xl text-gray-800 leading-tight">
      {{ __('Tambah Peserta Kolektif') }}
    </h2>
  </x-slot>

  <div class="py-6">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
      <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
        <div class="p-6 text-gray-900">

          {{-- TOP BAR --}}
          <div class="flex justify-between items-center mb-4">
            <h2 class="text-xl font-bold">
              Tambah Peserta Kolektif <br>
              <span class="text-base font-medium text-gray-600">
                {{ $classrooms->class->name ?? '-' }} -
                {{ $classrooms->class->major->name ?? '-' }}
              </span>
            </h2>

            <a href="{{ route('classrooms.show', $classrooms->id) }}"
              class="px-4 py-2 bg-gray-600 text-white rounded-lg hover:bg-gray-700 shadow">
              ⬅ Kembali
            </a>
          </div>

          <form id="studentForm" action="{{ route('classrooms.store-kolektif') }}" method="POST">
            @csrf
            <input type="hidden" name="classroom_id" value="{{ $classrooms->id }}">

            {{-- INFO + SEARCH --}}
            <div class="flex flex-col md:flex-row md:items-center justify-between gap-3 mb-3">
              <div class="text-sm text-gray-600">
                Total siswa:
                <span class="font-semibold text-indigo-600">{{ $students->count() }}</span>
              </div>

              <div class="relative">
                <span class="absolute left-3 top-2.5 text-gray-400">🔍</span>
                <input type="text" id="searchStudent"
                  placeholder="Cari nama atau NIS..."
                  class="pl-9 pr-4 py-2 border rounded-lg focus:ring-2 focus:ring-indigo-500 w-full md:w-64">
              </div>
            </div>

            {{-- ACTION BUTTONS --}}
            <div class="flex flex-wrap gap-2 mb-3">
              <button type="button" id="selectAll"
                class="px-3 py-1.5 bg-emerald-600 text-white text-sm rounded-lg hover:bg-emerald-700">
                ✅ Pilih Semua
              </button>

              <button type="button" id="clearAll"
                class="px-3 py-1.5 bg-rose-600 text-white text-sm rounded-lg hover:bg-rose-700">
                ❌ Hapus Semua
              </button>
            </div>

            {{-- LIST SISWA --}}
            <div id="studentList"
              class="grid grid-cols-1 md:grid-cols-2 gap-2 max-h-72 overflow-y-auto border rounded-lg p-3 bg-gray-50">

              @foreach($students as $student)
              <label class="student-item flex items-center justify-between bg-white px-3 py-2 rounded-lg border hover:bg-indigo-50 transition">
                <div class="flex items-center gap-3">
                  <input type="checkbox" name="student_id[]" value="{{ $student->id }}"
                    class="student-checkbox h-4 w-4 text-green-600">

                  <div>
                    <div class="font-medium text-gray-800">{{ $student->name }}</div>
                    <div class="text-xs text-gray-500">NIS: {{ $student->nis }}</div>
                  </div>
                </div>
              </label>
              @endforeach
            </div>

            @error('student_id')
            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror

            {{-- COUNTER --}}
            <div class="mt-3 text-sm text-gray-600">
              Dipilih:
              <span id="selectedCount" class="font-semibold text-emerald-600">0</span> siswa
            </div>

            {{-- SUBMIT --}}
            <div class="mt-4">
              <button type="submit"
                class="px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 shadow">
                Simpan Peserta
              </button>
            </div>

          </form>
        </div>
      </div>
    </div>
  </div>

  {{-- SCRIPT --}}
  <script>
    document.addEventListener("DOMContentLoaded", function() {

      const searchInput = document.getElementById("searchStudent");
      const students = document.querySelectorAll("#studentList .student-item");
      const checkboxes = document.querySelectorAll(".student-checkbox");
      const selectedTxt = document.getElementById("selectedCount");
      const selectAll = document.getElementById("selectAll");
      const clearAll = document.getElementById("clearAll");
      const form = document.getElementById("studentForm");

      // SEARCH
      searchInput.addEventListener("keyup", function() {
        const keyword = this.value.toLowerCase();
        students.forEach(item => {
          const text = item.textContent.toLowerCase();
          item.style.display = text.includes(keyword) ? "flex" : "none";
        });
      });

      // COUNTER
      function updateCount() {
        const totalChecked = document.querySelectorAll(".student-checkbox:checked").length;
        selectedTxt.textContent = totalChecked;
      }

      checkboxes.forEach(cb => cb.addEventListener("change", updateCount));

      // PILIH SEMUA
      selectAll.addEventListener("click", () => {
        checkboxes.forEach(cb => cb.checked = true);
        updateCount();
      });

      // HAPUS SEMUA
      clearAll.addEventListener("click", () => {
        checkboxes.forEach(cb => cb.checked = false);
        updateCount();
      });

      // ⚡ AUTO SUBMIT (aktif kalau minimal 1 dipilih)
      checkboxes.forEach(cb => {
        cb.addEventListener("change", () => {
          if (document.querySelectorAll(".student-checkbox:checked").length > 0) {
            // Delay biar user bisa pilih banyak dulu
            clearTimeout(window.autoSubmitTimer);
            window.autoSubmitTimer = setTimeout(() => {
              // form.submit();  // ← AKTIFKAN kalau mau langsung submit otomatis
            }, 1500);
          }
        });
      });

      updateCount();
    });
  </script>

</x-app-layout>