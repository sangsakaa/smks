<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-3">
            <h2 class="font-semibold text-xl text-gray-800 flex items-center gap-2">
                📋 Daftar Pelanggaran Siswa
            </h2>

            @if($activePeriod)
            <div class="px-4 py-2 bg-indigo-50 border border-indigo-200 text-indigo-700 rounded-lg text-sm shadow-sm">
                <span class="font-semibold">Periode Aktif:</span>
                {{ $activePeriod->academic_year }}/{{ $activePeriod->academic_year + 1 }} {{ $activePeriod->semester }}
            </div>
            @endif
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

            {{-- 🔹 ACTION BAR --}}
            <div class="bg-white p-4 rounded-xl shadow flex flex-col lg:flex-row gap-4 justify-between items-center">

                <form action="{{ route('students.index') }}" method="GET" class="flex gap-2 w-full lg:w-auto">
                    <input type="text" name="search" value="{{ request('search') }}"
                        placeholder="🔍 Cari siswa..."
                        class="border-gray-300 rounded-lg shadow-sm text-sm w-full lg:w-64">
                    <button class="bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded-lg text-sm shadow">
                        Cari
                    </button>
                </form>

                <div class="flex flex-wrap gap-2">
                    <a href="{{ route('students.create') }}"
                        class="px-4 py-2 bg-blue-600 text-white rounded-lg shadow hover:bg-blue-700 text-sm">
                        ➕ Siswa
                    </a>

                    <a href="{{ route('violations.create') }}"
                        class="px-4 py-2 bg-rose-600 text-white rounded-lg shadow hover:bg-rose-700 text-sm">
                        ⚠️ Pelanggaran
                    </a>

                    <form action="{{ route('students.generateQrAll') }}" method="POST"
                        onsubmit="return confirm('Generate QR Code semua siswa?')">
                        @csrf
                        <button class="px-4 py-2 bg-emerald-600 text-white rounded-lg shadow hover:bg-emerald-700 text-sm">
                            🧩 Generate QR
                        </button>
                    </form>
                </div>
            </div>

            {{-- 🔹 TABLE CARD --}}
            <div class="bg-white rounded-2xl shadow-xl overflow-hidden">

                <div class="px-6 py-4 border-b flex justify-between items-center">
                    <h3 class="font-semibold text-gray-700">Monitoring Siswa</h3>
                    <span class="text-sm text-gray-500">Total: {{ $students->total() }} siswa</span>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-sm">
                        <thead class="bg-gray-100 text-gray-600 uppercase text-xs tracking-wider">
                            <tr>
                                <th class="p-3 text-center">#</th>
                                <th class="p-3">Siswa</th>
                                <th class="p-3">QR</th>
                                <th class="p-3">Kelas</th>
                                <th class="p-3 text-center">Pelanggaran</th>
                                <th class="p-3 text-center">Poin</th>
                                <th class="p-3 text-center">Status</th>
                                <th class="p-3 text-center">Aksi</th>
                            </tr>
                        </thead>

                        <tbody class="divide-y">
                            @forelse ($students as $index => $student)
                            <tr class="hover:bg-gray-50 transition">

                                <td class="p-3 text-center text-gray-400">
                                    {{ $students->firstItem() + $index }}
                                </td>

                                {{-- Siswa --}}
                                <td class="p-3">
                                    <div class="font-semibold text-gray-800">{{ $student->name }}</div>
                                    <div class="text-xs text-gray-500">Kode: {{ $student->barcode }}</div>
                                </td>

                                {{-- QR --}}
                                <td class="p-3">
                                    <img src="{{ asset('storage/students/qr/student_' . $student->barcode . '.png') }}"
                                        width="35" class="rounded shadow">
                                </td>

                                {{-- Kelas --}}
                                <td class="p-3 text-gray-700">
                                    @php $latest = $student->classrooms()->latest()->first(); @endphp
                                    {{ $latest->class->name ?? '' }} {{ $latest->classroom ?? '' }}
                                </td>

                                {{-- Pelanggaran --}}
                                <td class="p-3 text-center font-semibold text-gray-700">
                                    {{ $student->violations->count() }}
                                </td>

                                {{-- Poin --}}
                                <td class="p-3 text-center font-bold text-red-600 text-lg">
                                    {{ $student->total_points }}
                                </td>

                                {{-- Status --}}
                                <td class="p-3 text-center">
                                    @php
                                    $color = match($student->status) {
                                    'Baik' => 'green',
                                    'Perlu Pembinaan' => 'yellow',
                                    'Melanggar Sedang' => 'orange',
                                    default => 'red'
                                    };
                                    @endphp
                                    <span class="px-3 py-1 bg-{{ $color }}-100 text-{{ $color }}-700 text-xs rounded-full font-semibold">
                                        {{ $student->status }}
                                    </span>
                                </td>

                                {{-- Aksi --}}
                                <td class="p-3 text-center">
                                    <div class="flex justify-center gap-2 flex-wrap">
                                        <a href="{{ route('students.show', $student->id) }}"
                                            class="px-3 py-1.5 bg-indigo-600 text-white rounded-md text-xs shadow hover:bg-indigo-700">
                                            Detail
                                        </a>

                                        @if(!$student->qr_code)
                                        <form action="{{ route('students.generate-qr', $student->id) }}" method="POST">@csrf
                                            <button class="px-3 py-1.5 bg-emerald-600 text-white rounded-md text-xs shadow hover:bg-emerald-700">
                                                Generate QR
                                            </button>
                                        </form>
                                        @else
                                        <form action="{{ route('students.regenerate-qr', $student->id) }}" method="POST"
                                            onsubmit="return confirm('QR akan dibuat ulang')">@csrf
                                            <button class="px-3 py-1.5 bg-yellow-500 text-white rounded-md text-xs shadow hover:bg-yellow-600">
                                                Regenerate
                                            </button>
                                        </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="8" class="text-center py-10 text-gray-500">
                                    Tidak ada data siswa
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="p-4 border-t">
                    {{ $students->links() }}
                </div>
            </div>
        </div>
    </div>
</x-app-layout>