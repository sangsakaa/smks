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
                    <div class="bg-white shadow-sm sm:rounded-lg">
                        <div class="bg-white shadow-md rounded-lg overflow-hidden">
                            <h2>Detail Jadwal</h2>

                            <p>Kelas: {{ $schedule->class->name }}</p>
                            <p>Mata Pelajaran: {{ $schedule->subject->name }}</p>
                            <p>Periode: {{ $schedule->period->name }}</p>
                            <p>Hari: {{ $schedule->day }}</p>
                            <p>Jam: {{ $schedule->start_time }} - {{ $schedule->end_time }}</p>

                            <a href="{{ route('schedules.index') }}">Kembali</a>

                        </div>
                    </div>
                </div>
            </div>
        </div>
</x-app-layout>