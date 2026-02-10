<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Tambah Pelanggaran Siswa') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class=" sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    {{-- Notifikasi sukses --}}
                    @if(session('success'))
                    <div class="mb-4 p-4 bg-green-100 text-green-800 rounded-lg">
                        {{ session('success') }}
                    </div>
                    @endif

                    <form action="{{ route('violations.store') }}" method="POST" class="space-y-6">
                        @csrf

                        {{-- Nama Siswa --}}
                        <div>
                            <label for="student_id" class="block text-sm font-medium text-gray-700 mb-1">
                                Nama Siswa
                            </label>

                            <select name="student_id" id="student_id"
                                class="select2 w-full border-gray-300 rounded-lg shadow-sm focus:ring-indigo-500 focus:border-indigo-500 px-3 "
                                required>
                                <option value="">-- Pilih Siswa --</option>
                                @foreach($students as $s)
                                <option value="{{ $s->id }}">{{ $s->name }}</option>
                                @endforeach
                            </select>

                            {{-- Tambahkan library Select2 (gunakan CDN) --}}
                            <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
                            <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
                            <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

                            {{-- Aktifkan Select2 --}}
                            <script>
                                $(document).ready(function() {
                                    $('#student_id').select2({
                                        placeholder: "-- Pilih atau cari siswa --",
                                        allowClear: true,
                                        width: '100%' // biar lebar penuh sesuai input
                                    });
                                });
                            </script>

                        </div>

                        {{-- Jenis Pelanggaran --}}
                        <div>
                            <label for="violation_type_id" class="block text-sm font-medium text-gray-700 mb-1">
                                Jenis Pelanggaran
                            </label>

                            <select name="violation_type_id" id="violation_type_id"
                                class="select2 w-full border-gray-300 rounded-lg shadow-sm"
                                required>
                                <option value="">-- Pilih Jenis Pelanggaran --</option>
                                @foreach($violationTypes as $vt)
                                <option value="{{ $vt->id }}">{{ $vt->name }} (Bobot: {{ $vt->score_weight }})</option>
                                @endforeach
                            </select>
                        </div>
                        <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
                        <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

                        <script>
                            $(document).ready(function() {
                                $('#violation_type_id').select2({
                                    placeholder: "-- Pilih Jenis Pelanggaran --",
                                    allowClear: true,
                                    width: '100%'
                                });
                            });
                        </script>



                        {{-- Periode --}}
                        <div class=" grid grid-cols-2 gap-2">
                            <div>
                                <label for="period_id" class="block text-sm font-medium text-gray-700 mb-1">Periode</label>
                                <select name="period_id" id="period_id" class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-indigo-500 focus:border-indigo-500" required>
                                    @foreach($periods as $p)
                                    <option value="{{ $p->id }}">{{ $p->semester }} - {{ $p->academic_year }}</option>
                                    @endforeach
                                </select>
                            </div>

                            {{-- Tanggal Pelanggaran --}}
                            <div>
                                <label for="violation_date" class="block text-sm font-medium text-gray-700 mb-1">Tanggal Pelanggaran</label>
                                <input type="date" name="violation_date" id="violation_date" class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-indigo-500 focus:border-indigo-500" required>
                            </div>

                        </div>

                        {{-- Deskripsi --}}
                        <div>
                            <label for="description" class="block text-sm font-medium text-gray-700 mb-1">Deskripsi</label>
                            <textarea name="description" id="description" rows="3" class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-indigo-500 focus:border-indigo-500" placeholder="Keterangan tambahan..."></textarea>
                        </div>

                        {{-- Tombol Aksi --}}
                        <div class="flex items-center justify-end space-x-3">
                            <a href="{{ route('violations.index') }}" class="px-4 py-2 bg-gray-500 text-white rounded-lg hover:bg-gray-600 transition">Kembali</a>
                            <button type="submit" class="px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 transition">Simpan</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>