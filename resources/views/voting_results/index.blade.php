<x-app-layout>
  <x-slot name="header">
    <h2 class="font-bold text-2xl text-gray-800">
      📊 Hasil Voting Periode {{ $period->name ?? '' }}
    </h2>
  </x-slot>

  <div class="py-8">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

      {{-- STAT CARDS --}}
      <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div class="bg-white p-6 rounded-2xl shadow">
          <p class="text-gray-500">Total Vote Masuk</p>
          <p class="text-3xl font-bold text-indigo-600">{{ $totalVotes }}</p>
        </div>

        <div class="bg-white p-6 rounded-2xl shadow">
          <p class="text-gray-500">Jumlah Kandidat</p>
          <p class="text-3xl font-bold text-green-600">{{ $candidates->count() }}</p>
        </div>

        <div class="bg-white p-6 rounded-2xl shadow">
          <p class="text-gray-500">Periode Aktif</p>
          <p class="text-lg font-semibold text-gray-700">{{ $period->name }}</p>
        </div>
      </div>

      {{-- CHART SECTION --}}
      <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <div class="bg-white p-6 rounded-2xl shadow">
          <h3 class="font-semibold mb-4">📊 Grafik Batang</h3>
          <canvas id="barChart"></canvas>
        </div>

        <div class="bg-white p-6 rounded-2xl shadow">
          <h3 class="font-semibold mb-4">🥧 Diagram Pie</h3>
          <canvas id="pieChart"></canvas>
        </div>
      </div>

      {{-- TABEL DETAIL --}}
      <div class="bg-white shadow rounded-2xl p-6">
        <h3 class="font-semibold mb-4">🗳 Detail Voting</h3>

        <div class="overflow-x-auto">
          <table class="min-w-full text-sm border">
            <thead class="bg-gray-100">
              <tr>
                <th class="px-3 py-2 border">No</th>
                <th class="px-3 py-2 border">Pemilih</th>
                <th class="px-3 py-2 border">Memilih</th>
                <th class="px-3 py-2 border">Waktu</th>
                <th class="px-3 py-2 border text-center">Aksi</th>
              </tr>
            </thead>
            <tbody>
              @forelse($votes as $key => $vote)
              <tr class="hover:bg-gray-50">
                <td class="px-3 py-2 border">{{ $key+1 }}</td>
                <td class="px-3 py-2 border">{{ $vote->voter->voterable->name ?? '-' }}</td>
                <td class="px-3 py-2 border font-semibold text-indigo-600">
                  @php
                  $name = '-';

                  if (isset($vote->candidate) &&
                  isset($vote->candidate->candidateable) &&
                  isset($vote->candidate->candidateable->name)) {

                  $originalName = $vote->candidate->candidateable->name;

                  $masked = collect(explode(' ', $originalName))->map(function ($part) {
                  return strlen($part) > 1
                  ? substr($part, 0, 0) . str_repeat('*', strlen($part) - 0)
                  : $part;
                  })->implode(' ');

                  $name = $masked;
                  }
                  @endphp

                  {{ $name }}

                </td>
                <td class="px-3 py-2 border">{{ $vote->created_at->format('d M Y H:i') }}</td>
                <td class="px-3 py-2 border text-center">
                  <form action="{{ route('voting_results.destroy', $vote->id) }}" method="POST"
                    onsubmit="return confirm('Batalkan vote ini?')">
                    @csrf @method('DELETE')
                    <button class="bg-red-500 hover:bg-red-600 text-white px-3 py-1 rounded text-xs">
                      Batal
                    </button>
                  </form>
                </td>
              </tr>
              @empty
              <tr>
                <td colspan="5" class="text-center py-4 text-gray-400">
                  Belum ada data vote
                </td>
              </tr>
              @endforelse
            </tbody>
          </table>
        </div>
      </div>
      <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
      <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
      <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
      <script>
        const candidates = @json($candidates -> pluck('candidateable.name'));
        const votes = @json($candidates-> pluck('votes_count'));

        new Chart(document.getElementById('barChart'), {
          type: 'bar',
          data: {
            labels: candidates,
            datasets: [{
              label: 'Jumlah Suara',
              data: votes,
              backgroundColor: '#6366f1'
            }]
          }
        });

        new Chart(document.getElementById('pieChart'), {
          type: 'pie',
          data: {
            labels: candidates,
            datasets: [{
              data: votes,
              backgroundColor: ['#6366f1', '#22c55e', '#f59e0b', '#ef4444', '#14b8a6']
            }]
          }
        });
      </script>




    </div>
  </div>
</x-app-layout>