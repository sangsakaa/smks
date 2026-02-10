<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Edit Jadwal
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-md sm:rounded-lg p-6">

                <h3 class="text-lg font-semibold mb-6 border-b pb-2">
                    Form Edit Jadwal
                </h3>

                <form action="{{ route('schedules.update', $schedule->id) }}" method="POST" class="space-y-5">
                    @csrf
                    @method('PUT')

                    {{-- Kelas --}}
                    <div>
                        <label class="block font-medium text-sm text-gray-700 mb-1">Kelas</label>
                        <select name="class_id" class="w-full border-gray-300 rounded-lg shadow-sm">
                            @foreach ($classes as $class)
                            <option value="{{ $class->id }}" {{ $class->id == $schedule->class_id ? 'selected' : '' }}>
                                {{ $class->name }}
                            </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Mata Pelajaran --}}
                    <div>
                        <label class="block font-medium text-sm text-gray-700 mb-1">Mata Pelajaran</label>
                        <select name="subject_id" class="w-full border-gray-300 rounded-lg shadow-sm">
                            @foreach ($subjects as $subject)
                            <option value="{{ $subject->id }}" {{ $subject->id == $schedule->subject_id ? 'selected' : '' }}>
                                {{ $subject->name }}
                            </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Periode --}}
                    <div>
                        <label class="block font-medium text-sm text-gray-700 mb-1">Periode</label>
                        <select name="period_id" class="w-full border-gray-300 rounded-lg shadow-sm">
                            @foreach ($periods as $period)
                            <option value="{{ $period->id }}" {{ $period->id == $schedule->period_id ? 'selected' : '' }}>
                                {{ $period->name }}
                            </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Hari --}}
                    <div>
                        <label class="block font-medium text-sm text-gray-700 mb-1">Hari</label>
                        <input type="text" name="day" value="{{ $schedule->day }}"
                            class="w-full border-gray-300 rounded-lg shadow-sm">
                    </div>

                    {{-- Jam --}}
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block font-medium text-sm text-gray-700 mb-1">Jam Mulai</label>
                            <input type="time" name="start_time" value="{{ $schedule->start_time }}"
                                class="w-full border-gray-300 rounded-lg shadow-sm">
                        </div>

                        <div>
                            <label class="block font-medium text-sm text-gray-700 mb-1">Jam Selesai</label>
                            <input type="time" name="end_time" value="{{ $schedule->end_time }}"
                                class="w-full border-gray-300 rounded-lg shadow-sm">
                        </div>
                    </div>

                    {{-- Button --}}
                    <div class="pt-4">
                        <button type="submit"
                            class="px-6 py-2 bg-blue-600 text-white rounded-lg shadow hover:bg-blue-700 transition">
                            Update Jadwal
                        </button>
                    </div>
                </form>

            </div>
        </div>
    </div>
</x-app-layout>