<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <title>Kartu Akses Guru</title>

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
      padding: 6px;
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
      margin-bottom: 4px;
    }

    .subheader {
      text-align: center;
      font-size: 9px;
      margin-bottom: 6px;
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

    .logo {
      width: 35px;
      margin-bottom: 5px;
    }

    .photo {
      width: 60px;
      height: 70px;
      border: 1px solid #999;
      text-align: center;
      line-height: 70px;
      font-size: 9px;
      margin-bottom: 5px;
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
      @foreach ($teachers as $index => $teacher)

      <td>
        <div class="card">

          <div class="header">KARTU AKSES GURU</div>
          <div class="subheader">Kartu Identitas Resmi Guru</div>

          <div class="content">
            <div class="left">
             

              @if($teacher->barcode)
              <img src="{{ public_path('storage/teachers/qr/teacher_'.$teacher->barcode.'.png') }}" class="qr">
              @else
              <div>-</div>
              @endif
            </div>

            <div class="right">
              <strong>Nama</strong><br>
              {{ $teacher->name }}<br><br>

              <strong>NIP</strong><br>
              {{ $teacher->nip ?? '-' }}<br><br>

              <strong>ID Guru</strong><br>
              {{ $teacher->id }}
            </div>
          </div>

          <div class="footer">
            Scan QR untuk Verifikasi Identitas Guru
          </div>

        </div>
      </td>

      {{-- setiap 2 kartu pindah baris --}}
      @if(($index + 1) % 2 == 0)
    </tr>
    <tr>
      @endif

      @endforeach
    </tr>
  </table>

</body>

</html>