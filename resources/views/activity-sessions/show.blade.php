<x-app-layout>
  <x-slot name="header">
    <h2 class="font-semibold text-xl text-gray-800 leading-tight">
      {{ __('Detail Sesi Presensi') }}
    </h2>
  </x-slot>

  <div class="py-12">
    <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
      <div class="bg-white shadow-sm sm:rounded-lg">
        <div class="p-6 space-y-3">

          <div>
            <span class="text-gray-500">Nama Sesi</span>
            <p class="font-semibold">{{ $session->session_name }}</p>
          </div>

          <div>
            <span class="text-gray-500">Tanggal</span>
            <p>{{ \Carbon\Carbon::parse($session->date)->translatedFormat('d F Y') }}</p>
          </div>

          <div>
            <span class="text-gray-500">Waktu</span>
            <p>{{ $session->start_time }} - {{ $session->end_time }}</p>
          </div>

          <div class="pt-4">
            <a href="{{ route('activity-sessions.index') }}"
              class="text-indigo-600 hover:underline">
              ← Kembali
            </a>
          </div>

        </div>
      </div>
    </div>
  </div>
</x-app-layout>