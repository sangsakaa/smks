<x-app-layout>
  <x-slot name="header">
    <h2 class="font-semibold text-xl text-gray-800 leading-tight">
      {{ __('Edit Sesi Kegiatan') }}
    </h2>
  </x-slot>

  <div class="py-12">
    <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
      <div class="bg-white shadow-sm sm:rounded-lg">
        <div class="p-6">

          <form method="POST"
            action="{{ route('activity-sessions.update', $session) }}"
            class="space-y-4">
            @csrf
            @method('PUT')

            <div>
              <label class="block text-sm font-medium">Nama Sesi</label>
              <input type="text" name="session_name"
                value="{{ $session->session_name }}"
                class="mt-1 w-full rounded-md border-gray-300" required>
            </div>

            <div>
              <label class="block text-sm font-medium">Tanggal</label>
              <input type="date" name="date"
                value="{{ $session->date }}"
                class="mt-1 w-full rounded-md border-gray-300" required>
            </div>

            <div class="grid grid-cols-2 gap-4">
              <div>
                <label class="block text-sm font-medium">Jam Mulai</label>
                <input type="time" name="start_time"
                  value="{{ $session->start_time }}"
                  class="mt-1 w-full rounded-md border-gray-300" required>
              </div>
              <div>
                <label class="block text-sm font-medium">Jam Selesai</label>
                <input type="time" name="end_time"
                  value="{{ $session->end_time }}"
                  class="mt-1 w-full rounded-md border-gray-300" required>
              </div>
            </div>

            <div class="flex justify-end space-x-2">
              <a href="{{ route('activity-sessions.index') }}"
                class="px-4 py-2 border rounded-md">Batal</a>
              <button class="px-4 py-2 bg-indigo-600 text-white rounded-md">
                Update
              </button>
            </div>
          </form>

        </div>
      </div>
    </div>
  </div>
</x-app-layout>