<x-app-layout>
  <x-slot name="header">
    <h2 class="font-semibold text-xl text-gray-800 leading-tight">
      Dashboard Kandidat
    </h2>
  </x-slot>

  <div class="py-10 px-6">
    <div class="max-w-3xl mx-auto">

      <div class="mb-8">
        <h2 class="text-3xl font-bold text-gray-800">Tambah Kandidat OSIS</h2>
        <p class="text-gray-500 text-sm mt-1">Masukkan data kandidat untuk pemilihan</p>
      </div>

      {{-- Alert --}}
      @if(session('error'))
      <div class="mb-5 p-3 bg-red-50 text-red-600 rounded-xl text-sm">
        {{ session('error') }}
      </div>
      @endif

      {{-- Info Periode Aktif --}}
      <div class="mb-6 p-4 bg-blue-50 border border-blue-100 rounded-xl text-sm text-blue-700">
        Periode Aktif: <span class="font-semibold">{{ $period->name }}</span>
        ({{ $period->year_start }} / {{ $period->year_end }})
      </div>

      <div class="bg-white rounded-2xl shadow-xl border border-gray-100 p-8">

        <form method="POST" action="{{ route('candidates.store') }}" class="space-y-6">
          @csrf

          {{-- Pilih Siswa --}}
          <div>
            <label class="block text-sm font-medium text-gray-600 mb-2">Pilih Siswa</label>
            <select name="student_id" required
              class="w-full rounded-xl border-gray-300 focus:border-blue-500 focus:ring-2 focus:ring-blue-100 shadow-sm">
              <option value="">-- Pilih Siswa --</option>
              @foreach($students as $student)
              <option value="{{ $student->id }}" @selected(old('student_id')==$student->id)>
                {{ $student->name }}
              </option>
              @endforeach
            </select>
            @error('student_id')
            <p class="text-red-500 text-xs mt-2">{{ $message }}</p>
            @enderror
          </div>

          {{-- Visi --}}
          <div>
            <label class="block text-sm font-medium text-gray-600 mb-2">Visi Kandidat</label>
            <textarea name="vision" rows="3" required
              class="w-full rounded-xl border-gray-300 focus:border-blue-500 focus:ring-2 focus:ring-blue-100 shadow-sm"
              placeholder="Tulis visi kandidat...">{{ old('vision') }}</textarea>
          </div>

          {{-- Misi --}}
          <div>
            <label class="block text-sm font-medium text-gray-600 mb-2">Misi Kandidat</label>
            <textarea name="mission" rows="4" required
              class="w-full rounded-xl border-gray-300 focus:border-blue-500 focus:ring-2 focus:ring-blue-100 shadow-sm"
              placeholder="Tulis misi kandidat...">{{ old('mission') }}</textarea>
          </div>

          {{-- Buttons --}}
          <div class="flex justify-between items-center pt-6 border-t">
            <a href="{{ route('candidates.index') }}" class="text-sm text-gray-500 hover:text-gray-700">
              ← Kembali
            </a>

            <button type="submit"
              class="px-6 py-2.5 bg-blue-600 text-white rounded-xl shadow hover:bg-blue-700 transition font-semibold">
              Simpan Kandidat
            </button>
          </div>

        </form>

      </div>
    </div>
  </div>
</x-app-layout>