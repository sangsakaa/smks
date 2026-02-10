<x-app-layout>
  <x-slot name="header">
    <h2 class="font-semibold text-xl text-gray-800 leading-tight">
      Dashboard Presensi
    </h2>
  </x-slot>

  <div class="py-10">
    <div class="max-w-6xl mx-auto sm:px-6 lg:px-8 space-y-6">

      {{-- CARD ACTIVITY INFO --}}
      <div class="bg-white shadow-md rounded-xl p-6 border border-gray-100">
        <h3 class="text-2xl font-bold text-gray-800">{{ $activity->name }}</h3>
        <p class="text-gray-600 mt-2">{{ $activity->description }}</p>

        <div class="mt-4 flex gap-6 text-sm text-gray-500">
          <span>📅 Total Sesi: <b>{{ $activity->sessions->count() }}</b></span>
        </div>
      </div>
      <a href="/activity-sessions"
        class="inline-flex items-center gap-2 px-4 py-2 bg-emerald-600 text-white text-sm font-medium rounded-lg shadow hover:bg-emerald-700 transition">
        ➕ Tambah Session
      </a>
      {{-- CARD TAMBAH SESSION --}}
      <div class="bg-white shadow-md rounded-xl p-6 border border-gray-100">
        <h4 class="text-lg font-semibold text-gray-700 mb-4">Tambah Session Baru</h4>

        <form method="POST" action="{{ route('activity-sessions.store') }}" class="grid md:grid-cols-5 gap-4">
          @csrf

          {{-- activity id --}}
          <input type="hidden" name="activity_id" value="{{ $activity->id }}">

          {{-- session name --}}
          <div class="md:col-span-2">
            <label class="text-sm text-gray-600">Nama Session</label>
            <input type="text" name="session_name"
              class="w-full mt-1 rounded-lg border-gray-300 focus:ring-indigo-500 focus:border-indigo-500"
              placeholder="Contoh: Sesi Pagi" required>
          </div>

          {{-- date --}}
          <div>
            <label class="text-sm text-gray-600">Tanggal</label>
            <input type="date" name="date"
              class="w-full mt-1 rounded-lg border-gray-300 focus:ring-indigo-500 focus:border-indigo-500"
              required>
          </div>

          {{-- start time --}}
          <div>
            <label class="text-sm text-gray-600">Waktu Mulai</label>
            <input type="time" name="start_time"
              class="w-full mt-1 rounded-lg border-gray-300 focus:ring-green-500 focus:border-green-500"
              required>
          </div>

          {{-- end time --}}
          <div>
            <label class="text-sm text-gray-600">Waktu Selesai</label>
            <input type="time" name="end_time"
              class="w-full mt-1 rounded-lg border-gray-300 focus:ring-red-500 focus:border-red-500"
              required>
          </div>

          <div class="md:col-span-5 flex justify-end">
            <button class="bg-indigo-600 hover:bg-indigo-700 text-white font-semibold px-6 py-2 rounded-lg shadow">
              + Tambah Session
            </button>
          </div>
        </form>
      </div>

      {{-- CARD DAFTAR SESSION --}}
      {{-- CARD DAFTAR SESSION --}}
      <div class="bg-white shadow-md rounded-xl p-6 border border-gray-100">
        <h4 class="text-lg font-semibold text-gray-700 mb-4">Daftar Session</h4>

        @if($activity->sessions->count())
        <div class="overflow-x-auto">
          <table class="min-w-full text-sm text-left border border-gray-200 rounded-lg overflow-hidden">
            <thead class="bg-gray-100 text-gray-600 uppercase text-xs">
              <tr>
                <th class="px-4 py-3 w-12">No</th>
                <th class="px-4 py-3">Session</th>
                <th class="px-4 py-3">Tanggal</th>
                <th class="px-4 py-3">Mulai</th>
                <th class="px-4 py-3">Selesai</th>
                <th class="px-4 py-3 text-center w-40">Aksi</th>
              </tr>
            </thead>

            <tbody class="divide-y divide-gray-100 bg-white">
              @foreach($activity->sessions as $session)
              <tr class="hover:bg-gray-50 transition">
                <td class="px-4 py-3">{{ $loop->iteration }}</td>
                <td class="px-4 py-3 font-semibold text-gray-800">{{ $session->session_name }}</td>
                <td class="px-4 py-3">{{ \Carbon\Carbon::parse($session->date)->format('d M Y') }}</td>
                <td class="px-4 py-3 text-green-600 font-medium">{{ $session->start_time }}</td>
                <td class="px-4 py-3 text-red-500 font-medium">{{ $session->end_time }}</td>

                <td class="px-4 py-3">
                  <div class="flex items-center justify-center gap-2">
                    {{-- EDIT --}}
                    <button
                      class="bg-amber-400 hover:bg-amber-500 text-white px-3 py-1 rounded text-xs shadow"
                      data-id="{{ $session->id }}"
                      data-name="{{ $session->session_name }}"
                      data-date="{{ $session->date }}"
                      data-start="{{ $session->start_time }}"
                      data-end="{{ $session->end_time }}"
                      onclick="openEditModal(this)">
                      ✏ Edit
                    </button>



                    {{-- DELETE --}}
                    <form action="{{ route('activity-session.destroy', $session->id) }}" method="POST">
                      @csrf @method('DELETE')
                      <button onclick="return confirm('Hapus session ini?')"
                        class="bg-red-500 hover:bg-red-600 text-white px-3 py-1 rounded text-xs shadow">
                        🗑 Hapus
                      </button>
                    </form>
                  </div>
                </td>
              </tr>
              @endforeach
            </tbody>
          </table>
        </div>
        @else
        <div class="text-center py-10 text-gray-400">
          <p class="text-lg">Belum ada session</p>
          <p class="text-sm">Tambahkan session pertama untuk activity ini</p>
        </div>
        @endif
      </div>
      <div id="editModal" class="fixed inset-0 bg-black/50 hidden items-center justify-center z-50 p-4">
        <div class="bg-white w-full max-w-lg rounded-2xl shadow-2xl p-6 relative animate-fadeIn">

          <!-- Header -->
          <div class="flex justify-between items-center border-b pb-3 mb-4">
            <h3 class="text-lg font-semibold text-gray-700">Edit Session</h3>
            <button onclick="closeModal()" class="text-gray-400 hover:text-red-500 text-xl">✕</button>
          </div>

          <form id="editForm" method="POST" class="space-y-4">
            @csrf @method('PUT')
            <input type="hidden" name="activity_id" value="{{ $activity->id }}">

            <div>
              <label class="text-sm text-gray-600">Nama Session</label>
              <input type="text" name="session_name" id="edit_name"
                class="w-full mt-1 rounded-lg border-gray-300 focus:ring-indigo-500 focus:border-indigo-500">
            </div>

            <div>
              <label class="text-sm text-gray-600">Tanggal</label>
              <input type="date" name="date" id="edit_date"
                class="w-full mt-1 rounded-lg border-gray-300 focus:ring-indigo-500 focus:border-indigo-500">
            </div>

            <div class="grid grid-cols-2 gap-3">
              <div>
                <label class="text-sm text-gray-600">Mulai</label>
                <input type="time" name="start_time" id="edit_start"
                  class="w-full mt-1 rounded-lg border-gray-300 focus:ring-green-500 focus:border-green-500">
              </div>
              <div>
                <label class="text-sm text-gray-600">Selesai</label>
                <input type="time" name="end_time" id="edit_end"
                  class="w-full mt-1 rounded-lg border-gray-300 focus:ring-red-500 focus:border-red-500">
              </div>
            </div>

            <div class="flex justify-end gap-2 pt-3 border-t">
              <button type="button" onclick="closeModal()" class="px-4 py-2 bg-gray-200 rounded-lg">Batal</button>
              <button class="px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white rounded-lg shadow">
                Update Session
              </button>
            </div>
          </form>
        </div>
      </div>


    </div>
    <script>
      function openEditModal(button) {
        const modal = document.getElementById('editModal');

        document.getElementById('edit_name').value = button.dataset.name;
        document.getElementById('edit_date').value = button.dataset.date;
        document.getElementById('edit_start').value = button.dataset.start;
        document.getElementById('edit_end').value = button.dataset.end;

        document.getElementById('editForm').action = `/activity-session/${button.dataset.id}`;

        modal.classList.remove('hidden');
        modal.classList.add('flex');
      }

      function closeModal() {
        const modal = document.getElementById('editModal');
        modal.classList.add('hidden');
        modal.classList.remove('flex');
      }

      // Klik luar modal = tutup
      window.addEventListener('click', function(e) {
        const modal = document.getElementById('editModal');
        if (e.target === modal) closeModal();
      });
    </script>
    <style>
      @keyframes fadeIn {
        from {
          opacity: 0;
          transform: scale(0.95);
        }

        to {
          opacity: 1;
          transform: scale(1);
        }
      }

      .animate-fadeIn {
        animation: fadeIn 0.2s ease-out;
      }
    </style>





  </div>
  </div>
</x-app-layout>