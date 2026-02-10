<x-app-layout>
  <x-slot name="header">
    <h2 class="font-semibold text-xl text-gray-800 leading-tight">
      {{ __('Daftar Peserta Pelanggaran Kolektif') }}
    </h2>
  </x-slot>

  <div class="py-10">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

      <div class="bg-white shadow-sm border sm:rounded-lg p-6">

        <div class="flex justify-between items-center mb-6">
          <h3 class="text-xl font-semibold text-gray-800">Daftar Peserta Pelanggaran Kolektif</h3>
        </div>

        <form action="{{ route('violations.storeKolektif') }}" method="POST" class="space-y-6">
          @csrf

          {{-- Tanggal Pelanggaran --}}
          <div>
            <label for="violation_date" class="block text-sm font-medium text-gray-700 mb-1">
              Tanggal Pelanggaran
            </label>
            <input
              type="date"
              name="violation_date"
              id="violation_date"
              class="w-full rounded-md border-gray-300 focus:border-indigo-500 focus:ring-indigo-500"
              value="{{ date('Y-m-d') }}"
              required>

          </div>

          {{-- Jenis Pelanggaran --}}
          <div>
            <label for="violation_type_id" class="block text-sm font-medium text-gray-700 mb-1">
              Jenis Pelanggaran
            </label>
            <select name="violation_type_id" id="violation_type_id"
              class="w-full rounded-md border-gray-300 focus:border-indigo-500 focus:ring-indigo-500"
              required>
              <option value="">-- Pilih Jenis Pelanggaran --</option>
              @foreach ($violationTypes as $type)
              <option value="{{ $type->id }}">{{ $type->name }}</option>
              @endforeach
            </select>
          </div>

          {{-- Periode --}}
          <div>
            <label for="period_id" class="block text-sm font-medium text-gray-700 mb-1">
              Periode
            </label>
            <select name="period_id" id="period_id"
              class="w-full rounded-md border-gray-300 focus:border-indigo-500 focus:ring-indigo-500"
              required>
              @foreach ($periods as $p)
              <option value="{{ $p->id }}">
                {{ $p->academic_year }}
                {{ $p->semester }}
              </option>
              @endforeach
            </select>
          </div>

          {{-- Checklist Siswa --}}
          <div class="mt-3 h-80 overflow-y-auto border rounded-lg">
            <table class="min-w-full text-sm">
              <thead class="bg-gray-100 sticky top-0">
                <tr>
                  <th class="px-3 py-2 text-left">Pilih</th>

                  <th class="px-3 py-2 text-left">Nama</th>
                  <th class="px-3 py-2 text-left">Kelas</th>
                </tr>
              </thead>
              <tbody>
                @foreach ($students as $s)
                <tr class="border-b">
                  <td class="px-3 py-2">
                    <input type="checkbox" name="students[]" value="{{ $s->id }}">
                  </td>

                  <td class="px-3 py-2">{{ $s->name }}</td>
                  <td class="px-3 py-2">
                    {{ $s->classrooms()->latest()->first()->class->name ?? '' }}
                    {{ $s->classrooms()->latest()->first()->classroom ?? '-' }}
                    {{ $s->classrooms()->latest()->first()->class->major->name ?? '' }}
                  </td>

                </tr>
                @endforeach
              </tbody>
            </table>
          </div>


          <p class="text-xs text-gray-500 mt-1">Centang siswa yang melakukan pelanggaran.</p>
      </div>

      {{-- Deskripsi --}}
      <div>
        <label for="description" class="block text-sm font-medium text-gray-700 mb-1">
          Deskripsi / Keterangan
        </label>
        <textarea name="description" id="description" rows="3"
          class="w-full rounded-md border-gray-300 focus:border-indigo-500 focus:ring-indigo-500"></textarea>
      </div>

      {{-- Tombol --}}
      <div>
        <button type="submit"
          class="px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white font-medium text-sm rounded-lg shadow transition">
          Simpan
        </button>
      </div>

      </form>

    </div>

  </div>
  </div>
</x-app-layout>