<x-app-layout>
  <x-slot name="header">
    <h2 class="font-semibold text-xl text-gray-800 leading-tight">
      {{ __('Tambah Session Activity') }}
    </h2>
  </x-slot>

  <div class="py-12">
    <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
      <div class="bg-white shadow-sm sm:rounded-lg">
        <div class="p-6 text-gray-900">

          <h1 class="text-2xl font-bold mb-1">Buat Session Baru</h1>
          <p class="text-gray-500 text-sm mb-6">
            Isi data session kegiatan
          </p>

          @if ($errors->any())
          <div class="bg-red-100 text-red-700 p-3 rounded mb-4">
            <ul class="list-disc pl-5 text-sm">
              @foreach ($errors->all() as $error)
              <li>{{ $error }}</li>
              @endforeach
            </ul>
          </div>
          @endif

          <form action="{{ route('activity-sessions.store') }}" method="POST" class="space-y-4">
            @csrf

            {{-- Activity --}}
            <div>
              <label class="block text-sm font-medium mb-1">Activity</label>
              <select name="activity_id" class="w-full border-gray-300 rounded-lg shadow-sm">
                <option value="">-- Pilih Activity --</option>
                @foreach($activities as $activity)
                <option value="{{ $activity->id }}">{{ $activity->name }}</option>
                @endforeach
              </select>
            </div>

            {{-- Nama Session --}}
            <div>
              <label class="block text-sm font-medium mb-1">Nama Sesi</label>
              <input type="text" name="session_name"
                class="w-full border-gray-300 rounded-lg shadow-sm"
                placeholder="Contoh: Sesi Pagi">
            </div>

            {{-- Tanggal --}}
            <div>
              <label class="block text-sm font-medium mb-1">Tanggal</label>
              <input type="date" name="date"
                class="w-full border-gray-300 rounded-lg shadow-sm">
            </div>

            {{-- Jam --}}
            <div class="grid grid-cols-2 gap-4">
              <div>
                <label class="block text-sm font-medium mb-1">Jam Mulai</label>
                <input type="time" name="start_time"
                  class="w-full border-gray-300 rounded-lg shadow-sm">
              </div>

              <div>
                <label class="block text-sm font-medium mb-1">Jam Selesai</label>
                <input type="time" name="end_time"
                  class="w-full border-gray-300 rounded-lg shadow-sm">
              </div>
            </div>

            {{-- Tombol --}}
            <div class="flex justify-end gap-2 pt-4">
              <a href="{{ route('activity-sessions.index') }}"
                class="px-4 py-2 bg-gray-200 rounded-lg text-sm">Batal</a>

              <button type="submit"
                class="px-4 py-2 bg-blue-600 text-white rounded-lg text-sm shadow">
                Simpan Session
              </button>
            </div>

          </form>

        </div>
      </div>
    </div>
  </div>
</x-app-layout>