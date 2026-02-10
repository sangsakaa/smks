<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            ✏️ {{ __('Edit Pelanggaran Siswa') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">

                    {{-- Notifikasi sukses (jika ada) --}}
                    @if(session('success'))
                    <div class="mb-4 p-4 bg-green-100 text-green-800 rounded-lg border border-green-200">
                        {{ session('success') }}
                    </div>
                    @endif

                    {{-- Form Edit Pelanggaran --}}
                    <form action="{{ route('violations.update', $violation->id) }}" method="POST" class="space-y-6">
                        @csrf
                        @method('PUT')

                        {{-- Nama Siswa --}}
                        <div>
                            <label for="student_id" class="block text-sm font-medium text-gray-700 mb-1">Nama Siswa</label>
                            <select name="student_id" id="student_id" class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-indigo-500 focus:border-indigo-500" required>
                                @foreach($students as $s)
                                <option value="{{ $s->id }}" {{ $violation->student_id == $s->id ? 'selected' : '' }}>
                                    {{ $s->name }}
                                </option>
                                @endforeach
                            </select>
                        </div>

                        {{-- Jenis Pelanggaran --}}
                        <div>
                            <label for="violation_type_id" class="block text-sm font-medium text-gray-700 mb-1">Jenis Pelanggaran</label>
                            <select name="violation_type_id" id="violation_type_id" class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-indigo-500 focus:border-indigo-500" required>
                                @foreach($violationTypes as $vt)
                                <option value="{{ $vt->id }}" {{ $violation->violation_type_id == $vt->id ? 'selected' : '' }}>
                                    {{ $vt->name }} (Bobot: {{ $vt->score_weight }})
                                </option>
                                @endforeach
                            </select>
                        </div>

                        {{-- Periode --}}
                        <div>
                            <label for="period_id" class="block text-sm font-medium text-gray-700 mb-1">Periode</label>
                            <select name="period_id" id="period_id" class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-indigo-500 focus:border-indigo-500" required>
                                @foreach($periods as $p)
                                <option value="{{ $p->id }}" {{ $violation->period_id == $p->id ? 'selected' : '' }}>
                                    {{ $p->semester }} - {{ $p->academic_year }}
                                </option>
                                @endforeach
                            </select>
                        </div>

                        {{-- Tanggal Pelanggaran --}}
                        <div>
                            <label for="violation_date" class="block text-sm font-medium text-gray-700 mb-1">Tanggal Pelanggaran</label>
                            <input type="date" name="violation_date" id="violation_date"
                                value="{{ $violation->violation_date }}"
                                class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-indigo-500 focus:border-indigo-500"
                                required>
                        </div>

                        {{-- Deskripsi --}}
                        <div>
                            <label for="description" class="block text-sm font-medium text-gray-700 mb-1">Deskripsi</label>
                            <textarea name="description" id="description" rows="3"
                                class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-indigo-500 focus:border-indigo-500"
                                placeholder="Keterangan tambahan...">{{ $violation->description }}</textarea>
                        </div>

                        {{-- Tombol Aksi --}}
                        <div class="flex items-center justify-end space-x-3">
                            <a href="{{ route('violations.index') }}"
                                class="px-4 py-2 bg-gray-500 hover:bg-gray-600 text-white rounded-lg transition">
                                Kembali
                            </a>
                            <button type="submit"
                                class="px-4 py-2 bg-green-600 hover:bg-green-700 text-white rounded-lg transition">
                                Update
                            </button>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>