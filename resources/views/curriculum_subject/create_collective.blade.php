<x-app-layout>
  <x-slot name="header">
    <h2 class="font-semibold text-xl text-gray-800">
      Tambah Kurikulum Subject (Kolektif)
    </h2>
  </x-slot>

  <div class="py-8">
    <div class="max-w-6xl mx-auto sm:px-6 lg:px-8">
      <div class="bg-white shadow rounded-lg">
        <div class="p-6 text-gray-800">

          <h2 class="text-lg font-semibold mb-6 border-b pb-2">
            Form Input Kolektif
          </h2>

          <form method="POST" action="{{ route('curriculum-subject.storeCollective') }}" class="space-y-6">
            @csrf

            {{-- Curriculum --}}
            <div class="max-w-md">
              <label class="block text-sm font-medium text-gray-700 mb-1">
                Kurikulum
              </label>
              <select name="curriculum_id"
                class="w-full border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500"
                required>
                @foreach($curriculums as $c)
                <option value="{{ $c->id }}">{{ $c->name }}</option>
                @endforeach
              </select>
            </div>

            {{-- ITEMS --}}
            <div class="space-y-4" id="items-wrapper">

              {{-- ROW --}}
              <div class="item-row grid grid-cols-1 sm:grid-cols-2 md:grid-cols-6 gap-4 p-4 bg-gray-50 border rounded-lg">

                {{-- Subject --}}
                <div class="md:col-span-2">
                  <label class="block text-sm font-medium mb-1">Subject</label>
                  <select name="items[0][subject_id]"
                    class="w-full border-gray-300 rounded-lg">
                    @foreach($subjects as $s)
                    <option value="{{ $s->id }}">{{ $s->name }}</option>
                    @endforeach
                  </select>
                </div>

                {{-- Kelas --}}
                <div>
                  <label class="block text-sm font-medium mb-1">Kelas</label>
                  <select name="items[0][grade_level]"
                    class="w-full border-gray-300 rounded-lg">
                    <option value="">-</option>
                    <option value="10">10</option>
                    <option value="11">11</option>
                    <option value="12">12</option>
                  </select>
                </div>

                {{-- Semester --}}
                <div>
                  <label class="block text-sm font-medium mb-1">Semester</label>
                  <select name="items[0][semester]"
                    class="w-full border-gray-300 rounded-lg">
                    <option value="">-</option>
                    <option value="1">1 (Ganjil)</option>
                    <option value="2">2 (Genap)</option>
                  </select>
                </div>

                {{-- JP/Minggu --}}
                <div>
                  <label class="block text-sm font-medium mb-1">JP/Minggu</label>
                  <input type="number" name="items[0][hours_per_week]"
                    class="w-full border-gray-300 rounded-lg" placeholder="4">
                </div>

                {{-- SKS --}}
                <div>
                  <label class="block text-sm font-medium mb-1">SKS</label>
                  <input type="number" name="items[0][semester_credit]"
                    class="w-full border-gray-300 rounded-lg" placeholder="2">
                </div>

                {{-- Hapus --}}
                <div class="flex items-end justify-end">
                  <button type="button"
                    class="remove-row text-sm px-3 py-2 bg-red-500 hover:bg-red-600 text-white rounded-lg">
                    Hapus
                  </button>
                </div>
              </div>
            </div>

            {{-- Action Buttons --}}
            <div class="flex flex-wrap gap-3 justify-between items-center pt-4 border-t">
              <button type="button" id="add-row"
                class="px-4 py-2 bg-green-600 hover:bg-green-700 text-white rounded-lg">
                + Tambah Baris
              </button>

              <button type="submit"
                class="px-6 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg shadow">
                Simpan Kolektif
              </button>
            </div>

          </form>
        </div>
      </div>
    </div>
  </div>

  {{-- Script --}}
  <script>
    let index = 1;

    document.getElementById('add-row').addEventListener('click', () => {
      const wrapper = document.getElementById('items-wrapper');
      const clone = wrapper.children[0].cloneNode(true);

      clone.querySelectorAll('select, input').forEach(el => {
        el.name = el.name.replace(/\d+/, index);
        el.value = '';
      });

      wrapper.appendChild(clone);
      index++;
    });

    document.addEventListener('click', e => {
      if (e.target.classList.contains('remove-row')) {
        const rows = document.querySelectorAll('.item-row');
        if (rows.length > 1) {
          e.target.closest('.item-row').remove();
        }
      }
    });
  </script>
</x-app-layout>