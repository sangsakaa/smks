<x-app-layout>
  <x-slot name="header">
    <h2 class="font-semibold text-xl text-gray-800">Edit Guru</h2>
  </x-slot>

  <div class="py-6">
    <div class="max-w-3xl mx-auto bg-white p-6 shadow rounded-xl">
      <form method="POST" action="{{ route('teachers.update',$teacher) }}">
        @csrf @method('PUT')
        @include('teachers._form', ['teacher'=>$teacher])
        <div class="mt-4 text-right">
          <button class="px-4 py-2 bg-blue-600 text-white rounded-lg">Update</button>
        </div>
      </form>
    </div>
  </div>
</x-app-layout>