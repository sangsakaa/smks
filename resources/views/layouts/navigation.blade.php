<nav x-data="{ open: false }" class="bg-white border-b border-gray-100">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">

            {{-- ================= LEFT SIDE ================= --}}
            <div class="flex">

                {{-- Logo --}}
                <div class="shrink-0 flex items-center">
                    <a href="{{ route('dashboard') }}">
                        <x-application-logo class="block h-9 w-auto fill-current text-gray-800" />
                    </a>
                </div>

                {{-- Menu Utama --}}
                <div class="hidden space-x-8 sm:-my-px sm:ms-10 sm:flex">
                    <x-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')">
                        Dashboard
                    </x-nav-link>
                    <x-nav-link :href="route('teachers.index')" :active="request()->routeIs('teachers.*')">
                        👨‍🏫 Guru
                    </x-nav-link>

                </div>

                {{-- AKADEMIK --}}
                <div class="hidden sm:flex sm:items-center sm:ms-6">
                    <x-dropdown align="left" width="56">
                        <x-slot name="trigger">
                            <button class="nav-btn">Akademik</button>
                        </x-slot>
                        <x-slot name="content">
                            <x-dropdown-link :href="route('students.index')">Students</x-dropdown-link>
                            <x-dropdown-link :href="route('classrooms.index')">Classroom</x-dropdown-link>
                            <x-dropdown-link :href="route('curriculums.index')">Curriculum</x-dropdown-link>
                            <x-dropdown-link :href="route('curriculum-subject.index')">Subjects</x-dropdown-link>
                            <x-dropdown-link :href="route('schedules.index')">Schedule</x-dropdown-link>
                            <x-dropdown-link :href="route('periods.index')">Period</x-dropdown-link>
                        </x-slot>
                    </x-dropdown>
                </div>

                {{-- KESISWAAN --}}
                <div class="hidden sm:flex sm:items-center sm:ms-6">
                    <x-dropdown align="left" width="56">
                        <x-slot name="trigger">
                            <button class="nav-btn">Kesiswaan</button>
                        </x-slot>
                        <x-slot name="content">
                            <x-dropdown-link :href="route('violations.index')">Pelanggaran</x-dropdown-link>
                            <x-dropdown-link :href="route('attendance.index')">Presensi</x-dropdown-link>
                            <x-dropdown-link :href="route('permission.index')">Perizinan</x-dropdown-link>
                        </x-slot>
                    </x-dropdown>
                </div>

                {{-- KEGIATAN --}}
                <div class="hidden sm:flex sm:items-center sm:ms-6">
                    <x-dropdown align="left" width="56">
                        <x-slot name="trigger">
                            <button class="nav-btn">Kegiatan</button>
                        </x-slot>
                        <x-slot name="content">
                            <x-dropdown-link :href="route('activities.index')">Activities</x-dropdown-link>
                            <x-dropdown-link :href="route('activity-sessions.index')">Sessions</x-dropdown-link>
                        </x-slot>
                    </x-dropdown>
                </div>

                {{-- SISTEM --}}
                <div class="hidden sm:flex sm:items-center sm:ms-6">
                    <x-dropdown align="left" width="56">
                        <x-slot name="trigger">
                            <button class="nav-btn">Sistem</button>
                        </x-slot>
                        <x-slot name="content">
                            <x-dropdown-link :href="route('voters.index')">Voters</x-dropdown-link>
                            <x-dropdown-link :href="route('voting.index')">Voting</x-dropdown-link>
                            <x-dropdown-link :href="route('candidates.index')">Candidates</x-dropdown-link>
                            <x-dropdown-link :href="route('voting_results.index')">Hasil</x-dropdown-link>
                            
                        </x-slot>
                    </x-dropdown>
                </div>

            </div>


            {{-- ================= RIGHT SIDE ================= --}}
            <div class="hidden sm:flex sm:items-center sm:space-x-4">

                {{-- SWITCH PERIODE --}}
                @if($activePeriod)
                <x-dropdown align="right" width="60">
                    <x-slot name="trigger">
                        <button class="nav-btn">
                            📅 {{ $activePeriod->academic_year }}/{{ $activePeriod->academic_year + 1 }}
                            — {{ $activePeriod->semester }}
                        </button>
                    </x-slot>

                    <x-slot name="content">
                        @foreach($allPeriods as $period)
                        <form method="POST" action="{{ route('period.set') }}">
                            @csrf
                            <input type="hidden" name="period_id" value="{{ $period->id }}">
                            <x-dropdown-link href="#"
                                onclick="event.preventDefault(); this.closest('form').submit();">
                                {{ $period->academic_year }}/{{ $period->academic_year + 1 }}
                                {{ $period->semester }}
                                @if($period->is_active) ✅ @endif
                            </x-dropdown-link>
                        </form>
                        @endforeach
                    </x-slot>
                </x-dropdown>
                @endif

                {{-- USER MENU --}}
                <x-dropdown align="right" width="48">
                    <x-slot name="trigger">
                        <button class="nav-btn">
                            {{ Auth::user()->name }}
                        </button>
                    </x-slot>
                    <x-slot name="content">
                        <x-dropdown-link :href="route('profile.edit')">Profile</x-dropdown-link>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <x-dropdown-link :href="route('logout')" onclick="event.preventDefault(); this.closest('form').submit();">
                                Log Out
                            </x-dropdown-link>
                        </form>
                    </x-slot>
                </x-dropdown>

            </div>

            {{-- Hamburger --}}
            <div class="-me-2 flex items-center sm:hidden">
                <button @click="open = ! open" class="p-2 rounded-md text-gray-400 hover:text-gray-500 hover:bg-gray-100">
                    ☰
                </button>
            </div>

        </div>
    </div>
</nav>