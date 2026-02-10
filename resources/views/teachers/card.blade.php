<!DOCTYPE html>
<html>

<head>
  <meta charset="utf-8">
  <style>
    * {
      box-sizing: border-box;
    }

    body {
      margin: 0;
      font-family: DejaVu Sans, sans-serif;
    }

    .card {
      width: 300px;
      height: 480px;
      border: 2px solid #222;
      border-radius: 14px;
      padding: 12px;
      position: relative;
      background: #fff;
    }

    /* HEADER */
    .header {
      text-align: center;
      font-size: 13px;
      font-weight: bold;
      letter-spacing: 1px;
      margin-bottom: 6px;
    }

    .logo {
      position: absolute;
      top: 10px;
      left: 12px;
      width: 38px;
    }

    /* PHOTO */
    .photo {
      width: 95px;
      height: 115px;
      border: 1px solid #bbb;
      border-radius: 6px;
      margin: 45px auto 8px auto;
      text-align: center;
      line-height: 115px;
      font-size: 11px;
      color: #777;
    }

    /* INFO */
    .info {
      text-align: center;
      font-size: 12px;
      margin-top: 6px;
    }

    .info strong {
      font-size: 14px;
      display: block;
      margin-bottom: 3px;
    }

    .label {
      color: #666;
      font-size: 11px;
    }

    /* QR */
    .qr-wrapper {
      text-align: center;
      margin-top: 14px;
    }

    .qr {
      width: 95px;
    }

    /* FOOTER */
    .footer {
      position: absolute;
      bottom: 10px;
      width: 100%;
      left: 0;
      text-align: center;
      font-size: 9px;
      color: #666;
    }

    /* DECORATIVE LINE */
    .divider {
      width: 70%;
      height: 1px;
      background: #ddd;
      margin: 10px auto;
    }
  </style>
</head>

<body>
  <div class="card">

    <img src="{{ public_path('logo.png') }}" class="logo">

    <div class="header">KARTU AKSES GURU</div>

    <div class="photo">
      FOTO
    </div>

    <div class="info">
      <strong>{{ $teacher->name }}</strong>
      <span class="label">NIP</span><br>
      {{ $teacher->nip }}
    </div>

    <div class="divider"></div>

    <div class="qr-wrapper">
      <img src="{{ public_path('storage/teachers/qr/teacher_'.$teacher->barcode.'.png') }}" class="qr">
    </div>

    <div class="footer">
      Scan QR untuk verifikasi identitas
    </div>

  </div>
</body>

</html>