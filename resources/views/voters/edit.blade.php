<x-app-layout>
  <x-slot name="header">
    <h2>Edit Voter</h2>
  </x-slot>

  <div class="p-6 bg-white shadow rounded-lg">
    <form method="POST" action="{{ route('voters.update', $voter) }}">
      @csrf @method('PUT')

      <x-input-label value="Nama" />
      <x-text-input name="name" value="{{ $voter->name }}" class="w-full mb-3" />

      <x-input-label value="NIS" />
      <x-text-input name="nis" value="{{ $voter->nis }}" class="w-full mb-3" />

      <x-input-label value="Kelas" />
      <x-text-input name="class" value="{{ $voter->class }}" class="w-full mb-3" />

      <x-primary-button>Update</x-primary-button>
    </form>
  </div>
</x-app-layout>