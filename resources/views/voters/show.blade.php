<x-app-layout>
  <x-slot name="header">
    <h2>Detail Voter</h2>
  </x-slot>

  <div class="p-6 bg-white shadow rounded-lg">
    <p><strong>Nama:</strong> {{ $voter->name }}</p>
    <p><strong>NIS:</strong> {{ $voter->nis }}</p>
    <p><strong>Kelas:</strong> {{ $voter->class }}</p>

    <a href="{{ route('voters.index') }}" class="text-blue-600">← Kembali</a>
  </div>
</x-app-layout>