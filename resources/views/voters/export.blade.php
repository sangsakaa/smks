<!DOCTYPE html>
<html>

<head>
  <title>Data Voter {{ $period->name }}</title>
  <style>
    body {
      font-family: sans-serif;
      font-size: 12px;
    }

    table {
      width: 100%;
      border-collapse: collapse;
      margin-bottom: 20px;
    }

    th,
    td {
      border: 1px solid #000;
      padding: 5px;
      text-align: left;
    }

    h2 {
      margin-top: 40px;
    }
  </style>
</head>

<body>
  <h1>Data Voter Periode: {{ $period->name }}</h1>

  <h2>Data Siswa</h2>
  <table>
    <thead>
      <tr>
        <th>No</th>
        <th>Nama</th>
        <th>Classroom</th>
        <th>Class</th>
        <th>Status Voting</th>
      </tr>
    </thead>
    <tbody>
      @foreach($students as $index => $voter)
      <tr>
        <td>{{ $index + 1 }}</td>
        <td>{{ $voter->voterable->name }}</td>
        <td>
          @foreach($voter->voterable->classrooms as $classroom)
          {{ $classroom->name }}
          @endforeach
        </td>
        <td>
          @foreach($voter->voterable->classrooms as $classroom)
          {{ $classroom->class->name ?? '-' }}
          @endforeach
        </td>
        <td>{{ $voter->has_voted ? 'Sudah' : 'Belum' }}</td>
      </tr>
      @endforeach
    </tbody>
  </table>

  <h2>Data Guru</h2>
  <table>
    <thead>
      <tr>
        <th>No</th>
        <th>Nama</th>
        <th>Status Voting</th>
      </tr>
    </thead>
    <tbody>
      @foreach($teachers as $index => $voter)
      <tr>
        <td>{{ $index + 1 }}</td>
        <td>{{ $voter->voterable->name }}</td>
        <td>{{ $voter->has_voted ? 'Sudah' : 'Belum' }}</td>
      </tr>
      @endforeach
    </tbody>
  </table>
</body>

</html>