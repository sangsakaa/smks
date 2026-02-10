<x-app-layout>
  <x-slot name="header">
    <div class="flex items-center justify-between">
      <div>
        <h2 class="text-2xl font-bold text-gray-800">
          Dashboard Presensi
        </h2>
        <p class="text-sm text-gray-500">
          Kelola activity dan status presensi sesi
        </p>
      </div>

      <a href="{{ route('activities.create') }}"
        class="inline-flex items-center gap-2 px-4 py-2 bg-blue-600 text-white text-sm font-semibold rounded-lg shadow hover:bg-blue-700 transition">
        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2">
          <path d="M12 5v14M5 12h14" />
        </svg>
        Tambah Activity
      </a>
    </div>
  </x-slot>

  <div class="py-8">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

      {{-- 🔹 INFO CARDS --}}
      <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <div class="bg-white p-5 rounded-xl shadow-sm border">
          <p class="text-sm text-gray-500">Total Activity</p>
          <p class="text-2xl font-bold text-gray-800">{{ $activities->count() }}</p>
        </div>
        <div class="bg-white p-5 rounded-xl shadow-sm border">
          <p class="text-sm text-gray-500">Activity Aktif</p>
          <p class="text-2xl font-bold text-green-600">
            {{ $activities->where('is_active', true)->count() }}
          </p>
        </div>
        <div class="bg-white p-5 rounded-xl shadow-sm border">
          <p class="text-sm text-gray-500">Total Session</p>
          <p class="text-2xl font-bold text-indigo-600">
            {{ $activities->sum('sessions_count') }}
          </p>
        </div>
      </div>

      {{-- 🔹 TABLE CARD --}}
      <div class="bg-white shadow-sm rounded-xl border overflow-hidden">
        <div class="px-6 py-4 border-b bg-gray-50">
          <h3 class="text-lg font-semibold text-gray-700">
            Daftar Activity
          </h3>
        </div>

        <div class="overflow-x-auto">
          <table class="min-w-full text-sm">
            <thead class="bg-gray-100 text-gray-600 uppercase text-xs">
              <tr>
                <th class="px-6 py-3 text-left">Nama Activity</th>
                <th class="px-6 py-3 text-center">Session</th>
                <th class="px-6 py-3 text-center">Status</th>
                <th class="px-6 py-3 text-center">Aksi</th>
              </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
              @forelse ($activities as $activity)
              <tr class="hover:bg-gray-50 transition">
                <td class="px-6 py-4 font-medium text-gray-800">
                  {{ $activity->name }}
                </td>

                <td class="px-6 py-4 text-center">
                  <span class="px-3 py-1 bg-indigo-100 text-indigo-700 rounded-full text-xs font-semibold">
                    {{ $activity->sessions_count }} Sesi
                  </span>
                </td>

                <td class="px-6 py-4 text-center">
                  @if($activity->is_active)
                  <span class="px-3 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-700">
                    ● Aktif
                  </span>
                  @else
                  <span class="px-3 py-1 text-xs font-semibold rounded-full bg-red-100 text-red-700">
                    ● Nonaktif
                  </span>
                  @endif
                </td>

                <td class="px-6 py-4">
                  <div class="flex justify-center gap-2">

                    <a href="{{ route('activities.show', $activity) }}"
                      class="px-3 py-1.5 text-xs font-semibold bg-indigo-500 text-white rounded-lg hover:bg-indigo-600 transition">
                      Detail
                    </a>

                    <form method="POST"
                      action="{{ route('activities.toggle', $activity) }}">
                      @csrf
                      @method('PATCH')

                      @if($activity->is_active)
                      <button type="submit"
                        class="px-3 py-1.5 text-xs font-semibold bg-red-500 text-white rounded-lg hover:bg-red-600 transition">
                        Nonaktifkan
                      </button>
                      @else
                      <button type="submit"
                        class="px-3 py-1.5 text-xs font-semibold bg-green-500 text-white rounded-lg hover:bg-green-600 transition">
                        Aktifkan
                      </button>
                      @endif
                    </form>

                  </div>
                </td>
              </tr>
              @empty
              <tr>
                <td colspan="4" class="px-6 py-10 text-center text-gray-400">
                  Belum ada activity. Klik <span class="font-semibold text-blue-600">Tambah Activity</span> untuk membuat baru.
                </td>
              </tr>
              @endforelse
            </tbody>
          </table>
        </div>
      </div>

    </div>
  </div>
</x-app-layout>