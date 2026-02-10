<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-3">
            <div>
                <h2 class="text-2xl font-bold text-gray-900 tracking-tight">
                    Tambah Jadwal Pelajaran
                </h2>
                <p class="text-sm text-gray-500">
                    Atur jadwal per kelas & mata pelajaran secara terstruktur
                </p>
            </div>

            @if($periods)
            <div class="inline-flex items-center gap-3 px-4 py-2 bg-gradient-to-r from-blue-50 to-white text-blue-700 rounded-full text-sm font-medium shadow-sm">
                <span class="w-2 h-2 bg-blue-600 rounded-full animate-pulse"></span>
                <div class="text-left">
                    <div class="font-semibold text-blue-800">{{ $periods->academic_year }}</div>
                    <div class="text-xs text-blue-600">Semester {{ $periods->semester }}</div>
                </div>
            </div>
            @endif
        </div>
    </x-slot>

    <div class="py-10">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-white border border-gray-100 shadow-xl rounded-2xl p-8">
                @error('start_time')
                <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                @enderror
                <form action="{{ route('schedules.store') }}" method="POST" class="space-y-8" novalidate>
                    @csrf
                    <input type="hidden" name="period_id" value="{{ $periods->id }}">
                    <!-- Informasi Kelas & Mata Pelajaran -->
                    <section aria-labelledby="section-class-subject">
                        <div class="flex items-center justify-between mb-4">
                            <h3 id="section-class-subject" class="text-lg font-semibold text-gray-800">Informasi Kelas & Mata Pelajaran</h3>
                            <p class="text-sm text-gray-500">Lengkapi detail ini agar siswa menerima jadwal yang tepat</p>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                            <div>
                                <label for="classroom_id" class="block text-sm font-medium text-gray-700">Kelas</label>
                                <div class="mt-1 relative">
                                    <select id="classroom_id" name="classroom_id" class="form-input px-3 py-2" required>
                                        <option value="">Pilih Kelas</option>
                                        @foreach ($classrooms as $class)
                                        <option value="{{ $class->id }}">
                                            {{ $class->class->name }} {{ $class->classroom }} • {{ $class->class->class }} - {{ $class->class->major->name }}
                                        </option>
                                        @endforeach
                                    </select>
                                </div>
                                <p class="text-xs text-gray-400 mt-1">Kelas tempat jadwal ini diterapkan</p>
                            </div>

                            <div>
                                <label for="subject_id" class="block text-sm font-medium text-gray-700">Mata Pelajaran</label>
                                <div class="mt-1">
                                    <select id="subject_id" name="subject_id" class="form-input px-3 py-2" required>
                                        <option value="">Pilih Mata Pelajaran</option>
                                        @foreach ($subjects as $subject)
                                        <option value="{{ $subject->id }}">{{ $subject->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <p class="text-xs text-gray-400 mt-1">Pelajaran yang akan diajarkan</p>
                            </div>
                        </div>
                    </section>

                    <!-- Waktu Pembelajaran -->
                    <section aria-labelledby="section-time">
                        <div class="flex items-center justify-between mb-4">
                            <h3 id="section-time" class="text-lg font-semibold text-gray-800">Waktu Pembelajaran</h3>
                            <p class="text-sm text-gray-500">Atur hari dan durasi per pertemuan</p>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
                            <div>
                                <label for="day" class="block text-sm font-medium text-gray-700">Hari</label>
                                <select id="day" name="day" class="form-input px-3 py-2" required>
                                    <option value="">Pilih Hari</option>
                                    <option>Senin</option>
                                    <option>Selasa</option>
                                    <option>Rabu</option>
                                    <option>Kamis</option>
                                    <option>Jumat</option>
                                    <option>Sabtu</option>
                                    <option>Minggu</option>
                                </select>
                                <p class="text-xs text-gray-400 mt-1">Pilih hari belajar</p>
                            </div>

                            <div>
                                <label for="start_time" class="block text-sm font-medium text-gray-700">Jam Mulai</label>
                                <input type="time" id="start_time" name="start_time" required step="300" class="form-input px-3 py-2" aria-describedby="start-help">
                                <p id="start-help" class="text-xs text-gray-400 mt-1">Format 24 jam (HH:MM)</p>
                            </div>

                            <div>
                                <label for="end_time" class="block text-sm font-medium text-gray-700">Jam Selesai</label>
                                <input type="time" id="end_time" name="end_time" required step="300" class="form-input px-3 py-2" aria-describedby="end-help time-error" aria-invalid="false">
                                <p id="end-help" class="text-xs text-gray-400 mt-1">Minimal durasi pelajaran 15 menit</p>
                                <p id="time-error" class="text-xs text-red-600 mt-2 hidden" role="alert">
                                    Jam selesai harus lebih besar dari jam mulai (durasi minimal 15 menit)
                                </p>
                            </div>
                        </div>
                    </section>

                    <!-- Action -->
                    <div class="flex flex-col sm:flex-row items-center justify-between pt-6 border-t border-gray-100 gap-4">
                        <a href="{{ route('schedules.index') }}" class="text-sm text-gray-600 hover:text-gray-800 transition">← Kembali ke daftar jadwal</a>

                        <div class="flex items-center gap-3">
                            <button type="submit" id="saveBtn"
                                class="inline-flex items-center gap-2 bg-blue-600 hover:bg-blue-700 text-white px-5 py-2 rounded-lg shadow-sm text-sm font-semibold transition active:scale-95">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                                </svg>
                                Simpan Jadwal
                            </button>
                            <button type="button" id="previewBtn" class="text-sm text-gray-500 hover:text-gray-700">Preview</button>
                        </div>
                    </div>
                </form>
            </div>

            <!-- Preview Card (tersimpan sementara di frontend) -->
            <div id="previewCard" class="mt-6 max-w-2xl mx-auto hidden">
                <div class="bg-white border border-gray-100 rounded-xl p-4 shadow">
                    <div class="flex items-start gap-4">
                        <div class="w-12 h-12 rounded-lg bg-blue-50 flex items-center justify-center">
                            <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3M3 11h18M5 21h14a2 2 0 0 0 2-2V7H3v12a2 2 0 0 0 2 2z" />
                            </svg>
                        </div>
                        <div class="flex-1">
                            <div id="previewTitle" class="font-semibold text-gray-800"></div>
                            <div id="previewMeta" class="text-sm text-gray-500 mt-1"></div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>

    <style>
        .form-input {
            @apply w-full rounded-xl border border-gray-200 bg-white shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent text-sm transition;
        }
    </style>

    <script>
        (function() {
            const start = document.getElementById('start_time');
            const end = document.getElementById('end_time');
            const err = document.getElementById('time-error');
            const saveBtn = document.getElementById('saveBtn');
            const previewBtn = document.getElementById('previewBtn');
            const previewCard = document.getElementById('previewCard');
            const previewTitle = document.getElementById('previewTitle');
            const previewMeta = document.getElementById('previewMeta');
            const classroom = document.getElementById('classroom_id');
            const subject = document.getElementById('subject_id');
            const day = document.getElementById('day');

            function toMinutes(t) {
                if (!t) return null;
                const [h, m] = t.split(':').map(Number);
                return h * 60 + m;
            }

            function showError(message) {
                err.textContent = message;
                err.classList.remove('hidden');
                end.setAttribute('aria-invalid', 'true');
            }

            function hideError() {
                err.classList.add('hidden');
                end.setAttribute('aria-invalid', 'false');
            }

            function validateTime() {
                const s = toMinutes(start.value);
                const e = toMinutes(end.value);
                if (s == null || e == null) {
                    hideError();
                    return true;
                }
                const diff = e - s;
                if (diff <= 0) {
                    showError('Jam selesai harus lebih besar dari jam mulai');
                    return false;
                }
                if (diff < 15) {
                    showError('Durasi minimal adalah 15 menit');
                    return false;
                }
                hideError();
                return true;
            }

            // Auto-fill end time + default duration 45 minutes
            start.addEventListener('change', () => {
                if (start.value && !end.value) {
                    let [h, m] = start.value.split(':').map(Number);
                    m += 45;
                    h += Math.floor(m / 60);
                    m = m % 60;
                    if (h >= 24) h = 23, m = 59;
                    end.value = String(h).padStart(2, '0') + ':' + String(m).padStart(2, '0');
                }
                validateTime();
            });

            end.addEventListener('change', validateTime);

            // Preview
            previewBtn.addEventListener('click', () => {
                const classText = classroom.options[classroom.selectedIndex]?.text || '';
                const subjectText = subject.options[subject.selectedIndex]?.text || '';
                const dayText = day.value || '';
                const startText = start.value || '-';
                const endText = end.value || '-';

                previewTitle.textContent = subjectText || 'Belum memilih mata pelajaran';
                previewMeta.textContent = `${classText} • ${dayText} • ${startText} — ${endText}`;

                previewCard.classList.remove('hidden');
                previewCard.scrollIntoView({
                    behavior: 'smooth',
                    block: 'center'
                });
            });

            // Simple form submit guard
            document.querySelector('form').addEventListener('submit', (e) => {
                if (!validateTime()) {
                    e.preventDefault();
                    end.focus();
                } else {
                    // optional: show loading state
                    saveBtn.setAttribute('disabled', 'true');
                    saveBtn.classList.add('opacity-70', 'cursor-not-allowed');
                }
            });
        })();
    </script>
</x-app-layout>