<x-app-layout>
  <x-slot name="header">
    <h2>Tambah Voter</h2>
  </x-slot>

  <div class="p-6 bg-white shadow rounded-lg">
    <form method="POST" action="{{ route('voters.store') }}">
      @csrf

      <x-input-label value="Nama" />
      <x-text-input name="name" class="w-full mb-3" />

      <x-input-label value="NIS" />
      <x-text-input name="nis" class="w-full mb-3" />

      <x-input-label value="Kelas" />
      <x-text-input name="class" class="w-full mb-3" />

      <x-primary-button>Simpan</x-primary-button>
    </form>
  </div>
</x-app-layout>