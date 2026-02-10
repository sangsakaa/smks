<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-3">
            <div>
                <h2 class="text-2xl font-bold text-gray-800">📊 Dashboard Classroom</h2>
                <p class="text-sm text-gray-500">Monitoring siswa, kelas, dan pelanggaran</p>
            </div>

            @if($activePeriod)
            <div class="px-4 py-2 bg-blue-50 border border-blue-200 text-blue-700 rounded-lg text-xs shadow-sm">
                <span class="font-semibold">Periode:</span>
                {{ $activePeriod->academic_year }}/{{ $activePeriod->academic_year + 1 }} — {{ $activePeriod->semester }}
            </div>
            @endif
        </div>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            {{-- ================= SUMMARY TOP ================= --}}
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                <div class="bg-white p-4 rounded-xl shadow border">
                    <p class="text-xs text-gray-500">Total Kelas</p>
                    <p class="text-2xl font-bold text-gray-800">{{ count($studentsByClass) }}</p>
                </div>
                <div class="bg-white p-4 rounded-xl shadow border">
                    <p class="text-xs text-gray-500">Total Siswa</p>
                    <p class="text-2xl font-bold text-blue-600">{{ $studentsByClass->sum() }}</p>
                </div>
                <div class="bg-white p-4 rounded-xl shadow border">
                    <p class="text-xs text-gray-500">Jenis Pelanggaran</p>
                    <p class="text-2xl font-bold text-red-600">{{ $violationPerType->count() }}</p>
                </div>
                <div class="bg-white p-4 rounded-xl shadow border">
                    <p class="text-xs text-gray-500">Total Kasus</p>
                    <p class="text-2xl font-bold text-orange-600">{{ $violationPerType->sum('total') }}</p>
                </div>
            </div>

            {{-- ================= REKAP SISWA PER KELAS ================= --}}
            <div class="bg-white rounded-xl shadow border p-5">
                <h3 class="text-sm font-semibold text-gray-600 mb-3 uppercase">Siswa Aktif per Kelas</h3>
                <div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-6 gap-3">
                    @foreach($studentsByClass as $className => $total)
                    <div class="flex items-center justify-between px-3 py-2 bg-gray-50 rounded-lg border text-sm">
                        <span class="font-medium text-gray-700">{{ $className }}</span>
                        <span class="font-bold text-blue-600">{{ $total }}</span>
                    </div>
                    @endforeach
                </div>
            </div>

            {{-- ================= KELAS & MAJOR ================= --}}
            <div class="bg-white rounded-xl shadow border p-5">
                <h3 class="text-sm font-semibold text-gray-600 mb-4 uppercase">Distribusi Jurusan per Kelas</h3>

                @php
                $grouped = [];
                foreach ($studentsByClassAndMajor as $classMajor => $count) {
                [$className, $majorName] = explode(' - ', $classMajor);
                $grouped[$className][$majorName] = $count;
                }
                @endphp

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                    @foreach ($grouped as $className => $majors)
                    <div class="border rounded-lg p-4 bg-gray-50">
                        <h4 class="font-semibold text-blue-700 text-sm mb-2">{{ $className }}</h4>
                        <div class="space-y-1 text-sm">
                            @foreach ($majors as $majorName => $count)
                            <div class="flex justify-between">
                                <span>{{ $majorName }}</span>
                                <span class="font-bold">{{ $count }}</span>
                            </div>
                            @endforeach
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>

            {{-- ================= PELANGGARAN ================= --}}
            <div class="bg-white rounded-xl shadow border p-5">
                <h3 class="text-sm font-semibold text-gray-600 mb-4 uppercase">Rekap Pelanggaran</h3>

                <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-5 gap-3">
                    @foreach ($violationPerType as $item)
                    @php
                    $score = $item->violationType->score_weight;
                    $totalScore = $score * $item->total;
                    @endphp
                    <div class="p-3 rounded-lg border bg-gray-50 text-sm">
                        <p class="font-semibold text-gray-700 truncate">{{ $item->violationType->name }}</p>
                        <p class="text-lg font-bold text-red-600">{{ $item->total }}</p>
                        <p class="text-xs text-gray-500">Score total: {{ $totalScore }}</p>
                    </div>
                    @endforeach
                </div>
            </div>

            {{-- ================= INFO POIN ================= --}}
            <div class="bg-white rounded-xl shadow border p-5 text-xs text-gray-600">
                <h3 class="font-semibold text-gray-700 mb-2">Kategori Status Siswa</h3>
                <div class="grid grid-cols-2 md:grid-cols-4 gap-2">
                    <div class="p-2 bg-green-50 border border-green-200 rounded">Baik (0)</div>
                    <div class="p-2 bg-yellow-50 border border-yellow-200 rounded">Pembinaan (≤50)</div>
                    <div class="p-2 bg-orange-50 border border-orange-200 rounded">Sedang (≤100)</div>
                    <div class="p-2 bg-red-50 border border-red-200 rounded">Berat (>100)</div>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>