<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Daftar Jadwal') }}
        </h2>
    </x-slot>

    <div class="py-10">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            <div class="bg-white shadow-xl rounded-2xl border border-gray-100 p-6">

                {{-- ================= HEADER ================= --}}
                <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-6">
                    <div>
                        <h3 class="text-2xl font-bold text-gray-800 flex items-center gap-2">
                            📚 Daftar Jadwal Pelajaran
                        </h3>
                        <p class="text-sm text-gray-500">Pengaturan jadwal pembelajaran tiap kelas</p>
                    </div>

                    <div class="flex flex-wrap gap-2">
                        <a href="{{ route('schedules.create') }}"
                            class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg shadow text-sm font-semibold">
                            + Tambah Jadwal
                        </a>

                        <a href="{{ route('major.schedule.pdf', $major->id) }}"
                            class="px-4 py-2 bg-red-600 text-white rounded-lg shadow hover:bg-red-700 text-sm font-semibold"
                            target="_blank">
                            🖨 Cetak Jadwal
                        </a>
                    </div>
                </div>

                {{-- ================= PERIODE BADGE ================= --}}
                @if ($activePeriod)
                <div class="mb-5">
                    <div class="inline-flex items-center gap-2 bg-blue-50 text-blue-700 px-4 py-2 rounded-xl text-sm font-semibold shadow-sm">
                        📅 Periode Aktif:
                        {{ $activePeriod->academic_year }}/{{ $activePeriod->academic_year + 1 }}
                        • Semester {{ $activePeriod->semester }}
                    </div>
                </div>
                @else
                <div class="mb-5">
                    <div class="inline-flex items-center gap-2 bg-red-50 text-red-600 px-4 py-2 rounded-xl text-sm font-semibold shadow-sm">
                        ⚠️ Tidak ada periode aktif
                    </div>
                </div>
                @endif

                {{-- ================= TABLE ================= --}}
                <div class="overflow-x-auto rounded-xl border border-gray-200">
                    <table class="min-w-full text-sm text-gray-700">
                        <thead class="bg-gray-50 text-xs uppercase text-gray-600 tracking-wider">
                            <tr>
                                <th class="px-4 py-3 text-left">No</th>
                                <th class="px-4 py-3 text-left">Kelas</th>
                                <th class="px-4 py-3 text-left">Mata Pelajaran</th>
                                <th class="px-4 py-3 text-left">Hari</th>
                                <th class="px-4 py-3 text-left">Jam</th>
                                <th class="px-4 py-3 text-left">Periode</th>
                                <th class="px-4 py-3 text-center">Aksi</th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-gray-100">
                            @forelse ($schedules as $index => $schedule)
                            <tr class="hover:bg-blue-50 transition">
                                <td class="px-4 py-3 font-semibold text-gray-500">
                                    {{ $index + $schedules->firstItem() }}
                                </td>

                                {{-- KELAS --}}
                                <td class="px-4 py-3">
                                    <div class="font-semibold text-gray-800">
                                        {{ $schedule->classroom->class->name ?? '-' }}
                                        {{ $schedule->classroom->classroom ?? '' }}
                                    </div>
                                    <div class="text-xs text-gray-500">
                                        {{ $schedule->classroom->class->major->name ?? '-' }}
                                    </div>
                                </td>

                                {{-- MAPEL --}}
                                <td class="px-4 py-3 font-medium text-gray-700">
                                    {{ $schedule->subject->name ?? '-' }}
                                </td>

                                {{-- HARI BADGE --}}
                                <td class="px-4 py-3">
                                    <span class="px-3 py-1 bg-indigo-100 text-indigo-700 rounded-full text-xs font-semibold">
                                        {{ $schedule->day }}
                                    </span>
                                </td>

                                {{-- JAM --}}
                                <td class="px-4 py-3 font-semibold text-gray-700">
                                    {{ \Carbon\Carbon::parse($schedule->start_time)->format('H:i') }}
                                    —
                                    {{ \Carbon\Carbon::parse($schedule->end_time)->format('H:i') }}
                                </td>

                                {{-- PERIODE --}}
                                <td class="px-4 py-3 text-xs text-gray-600">
                                    {{ $schedule->period->academic_year ?? '-' }}/{{ ($schedule->period->academic_year ?? 0) + 1 }}
                                    <br>
                                    <span class="text-gray-500">Semester {{ $schedule->period->semester ?? '-' }}</span>
                                </td>

                                {{-- AKSI --}}
                                <td class="px-4 py-3">
                                    <div class="flex justify-center gap-2">
                                        <a href="{{ route('schedules.edit', $schedule->id) }}"
                                            class="px-3 py-1 bg-yellow-500 hover:bg-yellow-600 text-white rounded-md text-xs shadow">
                                            Edit
                                        </a>

                                        <form action="{{ route('schedules.destroy', $schedule->id) }}"
                                            method="POST"
                                            class="form-delete">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                class="px-3 py-1 bg-red-600 hover:bg-red-700 text-white rounded-md text-xs shadow">
                                                Hapus
                                            </button>
                                        </form>
                                        <script>
                                            document.addEventListener('DOMContentLoaded', function() {
                                                const deleteForms = document.querySelectorAll('.form-delete');

                                                deleteForms.forEach(form => {
                                                    form.addEventListener('submit', function(e) {
                                                        e.preventDefault();

                                                        Swal.fire({
                                                            title: 'Hapus Jadwal?',
                                                            text: "Data yang dihapus tidak bisa dikembalikan!",
                                                            icon: 'warning',
                                                            showCancelButton: true,
                                                            confirmButtonColor: '#dc2626',
                                                            cancelButtonColor: '#6b7280',
                                                            confirmButtonText: 'Ya, hapus!',
                                                            cancelButtonText: 'Batal',
                                                            reverseButtons: true
                                                        }).then((result) => {
                                                            if (result.isConfirmed) {
                                                                form.submit();
                                                            }
                                                        });
                                                    });
                                                });
                                            });
                                        </script>
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="7" class="text-center py-6 text-gray-400 italic">
                                    Tidak ada data jadwal
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                {{-- ================= PAGINATION ================= --}}
                <div class="mt-6">
                    {{ $schedules->links() }}
                </div>

            </div>
        </div>
    </div>
</x-app-layout>