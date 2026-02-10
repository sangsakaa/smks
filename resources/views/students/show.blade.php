<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 flex items-center gap-2">
            🎓 Detail Siswa
        </h2>
    </x-slot>

    @php
    $totalPoints = $student->violations->sum(fn ($v) => $v->violationType->score_weight ?? 0);

    $status = match(true) {
    $totalPoints >= 100 => ['label' => 'SP3', 'color' => 'red'],
    $totalPoints >= 70 => ['label' => 'SP2', 'color' => 'yellow'],
    $totalPoints >= 50 => ['label' => 'SP1', 'color' => 'orange'],
    default => ['label' => 'Aman', 'color' => 'green'],
    };
    @endphp

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

            {{-- ================= CARD IDENTITAS ================= --}}
            <div class="bg-white shadow-xl rounded-2xl overflow-hidden">

                <div class="bg-gradient-to-r from-indigo-600 to-indigo-700 text-white px-6 py-4 flex justify-between items-center">
                    <h3 class="text-lg font-semibold">Profil Siswa</h3>
                    <span class="px-4 py-1 rounded-full bg-{{ $status['color'] }}-500 text-white text-sm font-semibold shadow">
                        Status: {{ $status['label'] }}
                    </span>
                </div>

                <div class="p-6 grid md:grid-cols-3 gap-6">

                    {{-- Tabel Data --}}
                    <div class="md:col-span-2 overflow-x-auto">
                        <table class="w-full text-sm">
                            <tbody class="divide-y">
                                <tr>
                                    <td class="py-2 font-semibold text-gray-600 w-40">Nama</td>
                                    <td class="py-2">{{ $student->name }}</td>
                                </tr>
                                <tr>
                                    <td class="py-2 font-semibold text-gray-600">NIS</td>
                                    <td class="py-2">{{ $student->nis }}</td>
                                </tr>
                                <tr>
                                    <td class="py-2 font-semibold text-gray-600">Kelas</td>
                                    <td class="py-2">{{ $student->class->name ?? '-' }}</td>
                                </tr>
                                <tr>
                                    <td class="py-2 font-semibold text-gray-600">Jurusan</td>
                                    <td class="py-2">{{ $student->class->major->name ?? '-' }}</td>
                                </tr>
                                <tr>
                                    <td class="py-2 font-semibold text-gray-600">Total Pelanggaran</td>
                                    <td class="py-2 font-semibold text-gray-800">
                                        {{ $student->violations->count() }} kasus
                                    </td>
                                </tr>
                                <tr>
                                    <td class="py-2 font-semibold text-gray-600">Total Poin</td>
                                    <td class="py-2">
                                        <span class="text-2xl font-bold text-red-600">
                                            {{ $totalPoints }}
                                        </span>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    {{-- QR --}}
                    <div class="flex flex-col items-center justify-center border rounded-xl p-4 bg-gray-50">
                        <span class="text-sm font-semibold text-gray-600 mb-2">QR Siswa</span>

                        @if ($student->barcode)
                        <img src="{{ asset('storage/students/qr/student_' . $student->barcode . '.png') }}"
                            class="w-28 shadow rounded mb-2">
                        <a href="{{ asset('storage/students/qr/student_' . $student->barcode . '.png') }}"
                            download
                            class="text-xs px-3 py-1 bg-indigo-600 text-white rounded hover:bg-indigo-700">
                            Download QR
                        </a>
                        @else
                        <span class="text-gray-400 italic text-sm">Belum ada QR</span>
                        @endif
                    </div>

                </div>
            </div>

            {{-- ================= ACTION BUTTON ================= --}}
            <div class="flex flex-wrap gap-3">
                <a href="{{ route('students.pdf', $student->id) }}" target="_blank"
                    class="px-4 py-2 bg-red-600 text-white rounded-lg shadow hover:bg-red-700 text-sm">
                    📄 Laporan PDF
                </a>

                @if($status['label'] !== 'Aman')
                <a href="{{ route('students.warning', [$student->id, strtolower($status['label'])]) }}"
                    target="_blank"
                    class="px-4 py-2 bg-yellow-600 text-white rounded-lg shadow hover:bg-yellow-700 text-sm">
                    ⚠️ Cetak Surat {{ $status['label'] }}
                </a>
                @endif
            </div>

            {{-- ================= TABEL PELANGGARAN ================= --}}
            <div class="bg-white shadow-xl rounded-2xl overflow-hidden">

                <div class="px-6 py-4 border-b flex justify-between items-center">
                    <h3 class="font-semibold text-gray-700">Riwayat Pelanggaran</h3>
                    <span class="text-sm text-gray-500">
                        Total: {{ $student->violations->count() }} kasus
                    </span>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-sm">
                        <thead class="bg-gray-100 text-gray-600 uppercase text-xs">
                            <tr>
                                <th class="p-3 text-center w-12">#</th>
                                <th class="p-3 text-left">Jenis Pelanggaran</th>
                                <th class="p-3 text-left">Deskripsi</th>
                                <th class="p-3 text-center">Tanggal</th>
                                <th class="p-3 text-center">Poin</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y">
                            @forelse ($student->violations as $i => $v)
                            <tr class="hover:bg-gray-50 transition">
                                <td class="p-3 text-center text-gray-400">{{ $i + 1 }}</td>
                                <td class="p-3 font-medium text-gray-800">{{ $v->violationType->name ?? '-' }}</td>
                                <td class="p-3 text-gray-600">{{ $v->description ?? '-' }}</td>
                                <td class="p-3 text-center text-gray-500">
                                    {{ optional($v->created_at)->format('d M Y') }}
                                </td>
                                <td class="p-3 text-center">
                                    <span class="px-3 py-1 bg-red-100 text-red-700 rounded-full text-xs font-semibold">
                                        {{ $v->violationType->score_weight ?? 0 }}
                                    </span>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="5" class="text-center py-8 text-gray-500">
                                    Tidak ada data pelanggaran
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            {{-- ================= BACK ================= --}}
            <div class="text-right">
                <a href="{{ route('students.index') }}"
                    class="px-5 py-2 bg-gray-200 hover:bg-gray-300 rounded-lg font-semibold">
                    ← Kembali
                </a>
            </div>

        </div>
    </div>
</x-app-layout>