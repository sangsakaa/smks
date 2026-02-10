@csrf
@if ($errors->any())
<div class="bg-red-100 text-red-700 p-3 rounded mb-4">
  <ul class="text-sm">
    @foreach ($errors->all() as $error)
    <li>• {{ $error }}</li>
    @endforeach
  </ul>
</div>
@endif
@csrf

{{-- kirim activity_id (WAJIB) --}}
<input type="hidden" name="activity_id" value="{{ $activity->id }}">

@if ($errors->any())
<div class="mb-4 rounded-lg bg-red-100 text-red-700 p-3 text-sm">
  <ul class="list-disc list-inside">
    @foreach ($errors->all() as $error)
    <li>{{ $error }}</li>
    @endforeach
  </ul>
</div>
@endif

<div class="grid grid-cols-1 md:grid-cols-2 gap-4">

  {{-- Nama Session --}}
  <div>
    <label class="text-sm font-medium">Nama Session</label>
    <input type="text" name="session_name" required
      value="{{ old('session_name') }}"
      class="w-full border rounded-lg p-2 mt-1 focus:ring focus:ring-blue-200">
  </div>

  {{-- Tanggal --}}
  <div>
    <label class="text-sm font-medium">Tanggal</label>
    <input type="date" name="date" required
      value="{{ old('date', now()->toDateString()) }}"
      class="w-full border rounded-lg p-2 mt-1 focus:ring focus:ring-blue-200">
  </div>

  {{-- Jam Mulai --}}
  <div>
    <label class="text-sm font-medium">Jam Mulai</label>
    <input type="time" name="start_time" required
      value="{{ old('start_time') }}"
      class="w-full border rounded-lg p-2 mt-1 focus:ring focus:ring-blue-200">
  </div>

  {{-- Jam Selesai --}}
  <div>
    <label class="text-sm font-medium">Jam Selesai</label>
    <input type="time" name="end_time" required
      value="{{ old('end_time') }}"
      class="w-full border rounded-lg p-2 mt-1 focus:ring focus:ring-blue-200">
  </div>

</div>

<button type="submit"
  class="mt-6 bg-blue-600 text-white px-4 py-2 rounded-lg shadow hover:bg-blue-700 transition">
  Simpan Session
</button>