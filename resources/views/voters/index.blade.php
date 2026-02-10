<x-app-layout>
  <x-slot name="header">
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
      <div>
        <h2 class="text-2xl font-bold text-gray-800">Manajemen Data Voter</h2>
        <p class="text-sm text-gray-500">Monitoring partisipasi pemilih periode aktif</p>
      </div>

      <div class="flex gap-2 text-sm">
        <span class="px-3 py-1 bg-gray-100 rounded-full">Total: <b>{{ $totalVoter }}</b></span>
        <span class="px-3 py-1 bg-yellow-100 text-yellow-700 rounded-full">Belum: <b>{{ $totalNotVoted }}</b></span>
        <span class="px-3 py-1 bg-green-100 text-green-700 rounded-full">Sudah: <b>{{ $totalVoted }}</b></span>
      </div>
    </div>
  </x-slot>

  <div class="py-8">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

      {{-- STAT CARDS --}}
      <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
        <div class="bg-gradient-to-r from-blue-500 to-blue-600 text-white rounded-xl shadow-lg p-5 flex justify-between">
          <div>
            <p class="text-sm opacity-80">Total Voter</p>
            <h3 class="text-3xl font-bold">{{ $totalVoter }}</h3>
          </div>
          <div class="bg-white/20 p-3 rounded-lg">👥</div>
        </div>

        <div class="bg-gradient-to-r from-yellow-400 to-yellow-500 text-white rounded-xl shadow-lg p-5 flex justify-between">
          <div>
            <p class="text-sm opacity-80">Belum Memilih</p>
            <h3 class="text-3xl font-bold">{{ $totalNotVoted }}</h3>
          </div>
          <div class="bg-white/20 p-3 rounded-lg">⏳</div>
        </div>

        <div class="bg-gradient-to-r from-green-500 to-green-600 text-white rounded-xl shadow-lg p-5 flex justify-between">
          <div>
            <p class="text-sm opacity-80">Sudah Memilih</p>
            <h3 class="text-3xl font-bold">{{ $totalVoted }}</h3>
          </div>
          <div class="bg-white/20 p-3 rounded-lg">✔</div>
        </div>
      </div>

      {{-- ACTIONS --}}
      <div class="flex flex-wrap gap-3">
        <form action="{{ route('voters.import-current-period') }}" method="POST">@csrf
          <button class="px-4 py-2 bg-blue-600 text-white rounded-lg shadow hover:bg-blue-700">+ Import Siswa</button>
        </form>

        <form action="{{ route('voters.sync.teachers') }}" method="POST">@csrf
          <button class="px-4 py-2 bg-purple-600 text-white rounded-lg shadow hover:bg-purple-700">👩‍🏫 Sync Guru</button>
        </form>

        <form action="{{ route('voters.clear-current-period') }}" method="POST" onsubmit="return confirm('Hapus semua voter?')">@csrf
          <button class="px-4 py-2 bg-red-600 text-white rounded-lg shadow hover:bg-red-700">Hapus Semua</button>
        </form>
        <div class="flex justify-between items-center mb-4">


          <a href="{{ route('voters.export.pdf') }}"
            class="px-4 py-2 bg-green-600 text-white rounded-lg shadow hover:bg-green-700">
            📄 Export PDF
          </a>








        </div>


      </div>

      {{-- ALERT --}}
      @foreach (['success'=>'green','error'=>'red','info'=>'blue'] as $msg => $color)
      @if(session($msg))
      <div class="p-4 rounded-lg bg-{{ $color }}-50 border-l-4 border-{{ $color }}-400 text-{{ $color }}-800 shadow">
        {{ session($msg) }}
      </div>
      @endif
      @endforeach

      {{-- TABLE --}}
      <div class="bg-white shadow-lg rounded-xl overflow-hidden border">
        <table class="min-w-full text-sm">
          <thead class="bg-gray-50 text-gray-600 uppercase text-xs">
            <tr>
              <th class="px-6 py-3 text-left">Nama</th>
              <th class="px-6 py-3 text-left">Identitas</th>
              <th class="px-6 py-3 text-left">Kelas / Tipe</th>
              <th class="px-6 py-3 text-center">Status</th>
              <th class="px-6 py-3 text-center">Aksi</th>
            </tr>
          </thead>

          <tbody class="divide-y divide-gray-100">
            @forelse($voters as $voter)
            <tr class="hover:bg-gray-50">

              <td class="px-6 py-4 font-semibold text-gray-800">
                {{ $voter->voterable->name ?? '-' }}
              </td>

              <td class="px-6 py-4 text-gray-600">
                @if($voter->voterable_type === \App\Models\Student::class)
                NIS: {{ $voter->voterable->nis ?? '-' }}
                @else
                NIP: {{ $voter->voterable->nip ?? '-' }}
                @endif
              </td>

              <td class="px-6 py-4">
                @if($voter->voterable_type === \App\Models\Student::class)
                @forelse($voter->voterable->classrooms as $classroom)
                <span class="inline-block bg-indigo-100 text-indigo-700 text-xs px-2 py-1 rounded-full mr-1 mb-1">
                  {{ $classroom->class->name ?? '' }} {{ $classroom->classroom }}
                </span>
                @empty
                <span class="text-gray-400">Tidak ada kelas</span>
                @endforelse
                @else
                <span class="px-2 py-1 bg-purple-100 text-purple-700 text-xs rounded-full font-semibold">Guru</span>
                @endif
              </td>

              <td class="px-6 py-4 text-center">
                @if($voter->has_voted)
                <span class="px-3 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-700">✔ Sudah</span>
                @else
                <span class="px-3 py-1 text-xs font-semibold rounded-full bg-yellow-100 text-yellow-700">⏳ Belum</span>
                @endif
              </td>

              <td class="px-6 py-4 text-center space-x-2">
                <a href="{{ route('voters.show',$voter) }}" class="text-blue-600">👁</a>
                <a href="{{ route('voters.edit',$voter) }}" class="text-yellow-600">✏</a>
                <form action="{{ route('voters.destroy',$voter) }}" method="POST" class="inline">
                  @csrf @method('DELETE')
                  <button class="text-red-600">🗑</button>
                </form>
              </td>

            </tr>
            @empty
            <tr>
              <td colspan="5" class="px-6 py-6 text-center text-gray-500">
                Belum ada data voter
              </td>
            </tr>
            @endforelse
          </tbody>
        </table>
      </div>

      <div class="flex justify-center">
        {{ $voters->links('pagination::tailwind') }}
      </div>

    </div>
  </div>
</x-app-layout>