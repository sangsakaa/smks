<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <div class="container">
                        <div class="py-8">
                            <div class="">
                                    {{-- Alert jika ada error --}}
                                    @if ($errors->any())
                                    <div class="mb-4 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded">
                                        <ul class="list-disc pl-5">
                                            @foreach ($errors->all() as $error)
                                            <li>{{ $error }}</li>
                                            @endforeach
                                        </ul>
                                    </div>
                                    @endif

                                    {{-- Form Tambah Data Siswa --}}
                                    <form action="{{ route('students.store') }}" method="POST">
                                        @csrf

                                        <div class="mb-4">
                                            <label for="name" class="block text-sm font-medium text-gray-700">Nama Siswa</label>
                                            <input type="text" name="name" id="name" value="{{ old('name') }}"
                                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm"
                                                placeholder="Masukkan nama siswa" required>
                                        </div>

                                        <div class="mb-4">
                                            <label for="nis" class="block text-sm font-medium text-gray-700">NIS</label>
                                            <input type="text" name="nis" id="nis" value="{{ old('nis') }}"
                                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm"
                                                placeholder="Masukkan NIS" required>
                                        </div>

                                        <div class="mb-4">
                                            <label for="class_id" class="block text-sm font-medium text-gray-700">Kelas</label>
                                            <select name="class_id" id="class_id"
                                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm"
                                                required>
                                                <option value="">-- Pilih Kelas --</option>
                                                @foreach ($classes as $class)
                                                <option value="{{ $class->id }}" {{ old('class_id') == $class->id ? 'selected' : '' }}>
                                                    {{ $class->name }} - {{$class->major->name}}
                                                </option>
                                                @endforeach
                                            </select>
                                        </div>

                                        <div class="flex justify-end space-x-2 mt-6">
                                            <a href="{{ route('students.index') }}"
                                                class="bg-gray-200 hover:bg-gray-300 text-gray-700 font-semibold py-2 px-4 rounded-md">
                                                Batal
                                            </a>
                                            <button type="submit"
                                                class="bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2 px-4 rounded-md">
                                                Simpan
                                            </button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
</x-app-layout>