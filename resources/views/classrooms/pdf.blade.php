<!DOCTYPE html>
<html>

<head>
  <meta charset="utf-8">
  <title>Classroom PDF</title>

  <style>
    body {
      font-family: DejaVu Sans, sans-serif;
      font-size: 11px;
      color: #333;
      margin: 15px;
    }

    .header {
      text-align: center;
      margin-bottom: 15px;
    }

    .header h2 {
      margin: 0;
      font-size: 18px;
      font-weight: bold;
    }

    .header p {
      margin: 2px 0 0 0;
      font-size: 12px;
      font-weight: bold;
    }

    .section-title {
      font-size: 12px;
      font-weight: bold;
      margin: 15px 0 5px 0;
      border-left: 3px solid #333;
      padding-left: 5px;
    }

    table {
      width: 100%;
      border-collapse: collapse;
    }

    .info-table td {
      padding: 2px 2px;
      vertical-align: top;
    }

    .info-table td:first-child {
      width: 120px;
      font-weight: bold;
    }

    .student-table th,
    .student-table td {
      border: 1px solid #333;
      padding: 4px;
      font-size: 11px;
    }

    .student-table th {
      background: #f2f2f2;
      text-align: center;
      font-weight: bold;
    }

    .no-data {
      text-align: center;
      font-style: italic;
      color: #777;
    }
  </style>
</head>

<body>

  <div class="header">
    <h2>DATA SISWA </h2>
    <p  style="text-transform: uppercase;">KELAS {{ $classroom->class->name ?? '-' }} {{ $classroom->classroom }} {{ $classroom->class->major->name ?? '-' }}</p>
  </div>

  <!-- INFORMASI CLASSROOM -->
  <div>
    <div class="section-title">Informasi Classroom</div>

    <table class="info-table">
      <tr>
        <td>Classroom</td>
        <td>: {{ $classroom->classroom }}</td>
      </tr>
      <tr>
        <td>Kelas</td>
        <td>: {{ $classroom->class->name ?? '-' }}</td>
      </tr>
      <tr>
        <td>Jurusan</td>
        <td>: {{ $classroom->class->major->name ?? '-' }}</td>
      </tr>
      <tr>
        <td>Periode</td>
        <td>:
          {{ $classroom->period->academic_year ?? '-' }}
          - Semester {{ $classroom->period->semester ?? '-' }}
        </td>
      </tr>
    </table>
  </div>

  <!-- TABEL SISWA -->
  <div>
    <div class="section-title">Daftar Siswa</div>

    <table class="student-table">
      <thead>
        <tr>
          <th width="35">No</th>
          <th>Nama Siswa</th>
          <th width="85">NIS</th>
        </tr>
      </thead>

      <tbody>
        @forelse ($studentsInClass as $student)
        <tr>
          <td align="center">{{ $loop->iteration }}</td>
          <td>{{ $student->name }}</td>
          <td align="center">{{ $student->nis }}</td>
        </tr>
        @empty
        <tr>
          <td colspan="3" class="no-data">Tidak ada siswa.</td>
        </tr>
        @endforelse
      </tbody>
    </table>
  </div>

</body>

</html>