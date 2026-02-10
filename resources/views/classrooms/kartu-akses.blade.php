<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <title>Kartu Akses {{ $classroom->name }}</title>

  <style>
    body {
      font-family: Arial, Helvetica, sans-serif;
      font-size: 10px;
    }

    table {
      width: 100%;
      border-collapse: collapse;
    }

    td {
      width: 50%;
      vertical-align: top;
      padding: 5px;
    }

    .card {
      height: 170px;
      border: 1px solid #000;
      border-radius: 6px;
      padding: 8px;
    }

    .header {
      text-align: center;
      font-weight: bold;
      font-size: 12px;
      margin-bottom: 5px;
    }

    .subheader {
      text-align: center;
      font-size: 9px;
      margin-bottom: 8px;
    }

    .content {
      display: table;
      width: 100%;
    }

    .left {
      display: table-cell;
      width: 40%;
      text-align: center;
      vertical-align: middle;
    }

    .right {
      display: table-cell;
      width: 60%;
      vertical-align: top;
      padding-left: 6px;
    }

    .qr {
      width: 80px;
      height: 80px;
    }

    .footer {
      text-align: center;
      font-size: 8px;
      margin-top: 5px;
      border-top: 1px solid #000;
      padding-top: 3px;
    }

    .page-break {
      page-break-after: always;
    }
  </style>
</head>

<body>

  <table>
    <tr>
      @foreach ($studentsInClass as $index => $student)

      <td>
        <div class="card">
          <div class="header">KARTU AKSES SISWA</div>

          <div class="subheader">{{ $classroom->name }}</div>

          <div class="content">
            <div class="left">
              @if ($student->barcode)
              <img
                src="{{ public_path('storage/students/qr/student_' . $student->barcode . '.png') }}"
                class="qr">
              @else
              <div>-</div>
              @endif
            </div>

            <div class="right">
              <strong>Nama</strong><br>
              {{ $student->name }}<br><br>

              <strong>NIS</strong><br>
              {{ $student->nis }}<br><br>

              <strong>Kelas</strong><br>
              {{ $classroom->class->name }}
            </div>
          </div>

          <div class="footer">
            Scan QR untuk Presensi
          </div>
        </div>
      </td>

      {{-- setiap 2 kartu, buat baris baru --}}
      @if (($index + 1) % 2 == 0)
    </tr>
    <tr>
      @endif

      @endforeach
    </tr>
  </table>

</body>

</html>