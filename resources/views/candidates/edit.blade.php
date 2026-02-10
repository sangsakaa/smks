<div class="container">
  <h2>Edit Kandidat</h2>

  <form method="POST" action="{{ route('candidates.update', $candidate->id) }}">
    @csrf
    @method('PUT')

    <div>
      <label>Pilih Siswa</label><br>
      <select name="student_id" required>
        @foreach($students as $student)
        <option value="{{ $student->id }}"
          {{ $candidate->candidateable_id == $student->id ? 'selected' : '' }}>
          {{ $student->name }}
        </option>
        @endforeach
      </select>
    </div>

    <div>
      <label>Visi</label><br>
      <textarea name="vision" required>{{ $candidate->vision }}</textarea>
    </div>

    <div>
      <label>Misi</label><br>
      <textarea name="mission" required>{{ $candidate->mission }}</textarea>
    </div>

    <button type="submit">Update Kandidat</button>
  </form>
</div>