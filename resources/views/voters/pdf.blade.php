<!DOCTYPE html>
<html>

<head>
  <meta charset="utf-8">
  <title>Daftar Voter Periode {{ $period->name }}</title>
  <style>
    body {
      font-family: sans-serif;
      font-size: 12px;
      margin: 10px;
    }

    h2,
    h3 {
      margin: 0;
      padding: 5px 0;
    }

    .page-break {
      page-break-after: always;
    }

    table {
      width: 100%;
      border-collapse: collapse;
      margin-top: 10px;
      margin-bottom: 20px;
      page-break-inside: auto;
    }

    th,
    td {
      border: 1px solid #333;
      padding: 6px;
      text-align: left;
    }

    th {
      background-color: #f3f3f3;
    }

    .status-sudah {
      color: green;
      font-weight: bold;
    }

    .status-belum {
      color: orange;
      font-weight: bold;
    }
  </style>
</head>

<body>

  <h2>Daftar Voter Periode: {{ $period->name }}</h2>

  {{-- ================= Guru ================= --}}
  <h3>Guru</h3>
  <table>
    <thead>
      <tr>
        <th>No</th>
        <th>Nama</th>
        <th>NIP</th>
        <th>Status</th>
      </tr>
    </thead>
    <tbody>
      @foreach($voters['teachers'] as $index => $teacher)
      <tr>
        <td>{{ $index + 1 }}</td>
        <td>{{ $teacher->voterable->name ?? '-' }}</td>
        <td>{{ $teacher->voterable->nip ?? '-' }}</td>
        <td>
          @if($teacher->has_voted)
          <span class="status-sudah">Sudah</span>
          @else
          <span class="status-belum">Belum</span>
          @endif
        </td>
      </tr>
      @endforeach
      @if(count($voters['teachers']) == 0)
      <tr>
        <td colspan="4" style="text-align:center;">Tidak ada data guru</td>
      </tr>
      @endif
    </tbody>
  </table>

  <div class="page-break"></div>

  {{-- ================= Siswa ================= --}}
  @php
  $students = $voters['students'];
  $classes = [];

  // Kelompokkan siswa berdasarkan class dan classroom
  foreach ($students as $student) {
  foreach ($student->voterable->classrooms as $classroom) {
  $className = $classroom->class->name ?? 'Tidak ada kelas';
  $roomName = $classroom->classroom ?? 'Tidak ada classroom';
  $classes[$className][$roomName][] = $student;
  }
  }
  @endphp

  @foreach($classes as $className => $rooms)
  @foreach($rooms as $roomName => $studentsInRoom)
  <h3>{{ $className }} {{ $roomName }}</h3>
  <table>
    <thead>
      <tr>
        <th>No</th>
        <th>Nama</th>
        <th>NIS</th>
        <th>Status</th>
      </tr>
    </thead>
    <tbody>
      @foreach($studentsInRoom as $index => $student)
      <tr>
        <td>{{ $index + 1 }}</td>
        <td>{{ $student->voterable->name ?? '-' }}</td>
        <td>{{ $student->voterable->nis ?? '-' }}</td>
        <td>
          @if($student->has_voted)
          <span class="status-sudah">Sudah</span>
          @else
          <span class="status-belum">Belum</span>
          @endif
        </td>
      </tr>
      @endforeach
      @if(count($studentsInRoom) == 0)
      <tr>
        <td colspan="4" style="text-align:center;">Tidak ada siswa</td>
      </tr>
      @endif
    </tbody>
  </table>
  <div class="page-break"></div>
  @endforeach
  @endforeach

</body>

</html>