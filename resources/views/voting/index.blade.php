<x-app-layout>
  <x-slot name="header">
    <h2 class="font-semibold text-xl text-gray-800 leading-tight">
      🗳️ Dashboard Voting
    </h2>
  </x-slot>

  <div class="py-8 px-6 max-w-7xl mx-auto">

    <div class="bg-white rounded-3xl shadow-xl p-8">

      <div class="text-center mb-8">
        <h2 class="text-3xl font-bold text-gray-800">Pemilihan Kandidat</h2>
        <p class="text-gray-500 text-sm mt-1">Gunakan hak suara Anda dengan bijak</p>

        @if(session('student_name'))
        <p class="mt-3 text-sm">
          Halo, <span class="font-semibold text-blue-600">{{ session('student_name') }}</span> 👋
        </p>
        @endif
      </div>

      {{-- ALERT --}}
      @if(session('error'))
      <div class="mb-5 p-3 bg-red-50 text-red-600 rounded-xl text-center text-sm">
        {{ session('error') }}
      </div>
      @endif

      @if(session('success'))
      <div class="mb-5 p-3 bg-green-50 text-green-600 rounded-xl text-center text-sm">
        {{ session('success') }}
      </div>
      @endif

      {{-- ================= SUDAH VOTING ================= --}}
      @if(isset($voter) && $voter->has_voted)

      <div class="text-center mb-6">
        <p class="text-green-600 font-semibold text-lg">✅ Anda sudah melakukan voting</p>
      </div>

      @php $totalVotes = $candidates->sum('votes_count'); @endphp

      <h3 class="text-lg font-semibold mb-4 text-center text-gray-700">📊 Hasil Sementara</h3>

      <div class="space-y-3">
        @foreach($candidates as $candidate)
        @php
        $votes = $candidate->votes_count ?? 0;
        $percent = $totalVotes > 0 ? round(($votes / $totalVotes) * 100) : 0;
        @endphp

        <div class="p-4 bg-gray-50 rounded-xl">
          <div class="flex items-center justify-between text-sm mb-2">
            <div class="flex items-center gap-3">
              <img src="{{ asset('storage/'.$candidate->photo) }}"
                class="w-10 h-10 rounded-full object-cover">
              <span class="font-semibold text-gray-800">
                {{ $candidate->candidateable->name }}
              </span>
            </div>
            <span class="font-semibold text-gray-600">
              {{ $votes }} suara ({{ $percent }}%)
            </span>
          </div>

          <div class="w-full bg-gray-200 rounded-full h-2">
            <div class="bg-blue-600 h-2 rounded-full transition-all duration-500"
              style="width: {{ $percent }}%"></div>
          </div>
        </div>
        @endforeach
      </div>

      {{-- ================= BELUM VOTING ================= --}}
      @else

      <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4">

        @foreach($candidates as $candidate)
        <div class="bg-gray-50 rounded-2xl p-5 shadow-sm hover:shadow-md transition duration-200 flex flex-col">

          <div class="flex items-center gap-4">
            <img src="{{ asset('storage/'.$candidate->photo) }}"
              class="w-16 h-16 rounded-full object-cover border">
            <div>
              <h3 class="font-semibold text-gray-800 text-base">
                {{ $candidate->candidateable->name }}
              </h3>
              <span class="text-xs text-gray-500">Kandidat</span>
            </div>
          </div>

          <div class="mt-3 text-xs text-gray-600 space-y-1 flex-grow">
            <p><strong>Visi:</strong> {{ Str::limit($candidate->vision, 60) }}</p>
            <p><strong>Misi:</strong> {{ Str::limit($candidate->mission, 60) }}</p>
          </div>

          <form action="{{ route('vote.store') }}" method="POST" class="mt-4">
            @csrf
            <input type="hidden" name="candidate_id" value="{{ $candidate->id }}">
            <button type="submit"
              class="w-full bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold py-2 rounded-lg transition">
              🗳️ Vote
            </button>
          </form>

        </div>
        @endforeach

      </div>

      @endif

    </div>
  </div>
</x-app-layout>