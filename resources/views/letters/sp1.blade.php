<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <title>Surat Peringatan 1 - {{ $student->name }}</title>
  <style>
    @page {
      margin: 30px 50px;
    }

    body {
      font-family: DejaVu Sans, sans-serif;
      line-height: 1.5;
      font-size: 11pt;
      color: #000;
    }

    .kop {
      text-align: center;
      margin-bottom: 8px;
      border-bottom: 2px solid #000;
      padding-bottom: 5px;
    }

    .kop h1 {
      font-size: 14pt;
      margin: 0;
    }

    .kop h2 {
      font-size: 12pt;
      margin: 0;
      font-weight: normal;
    }

    .kop p {
      font-size: 10pt;
      margin: 2px 0;
    }

    .title {
      text-align: center;
      margin-top: 0px;
      margin-bottom: 0px;
    }

    .title h2 {
      text-decoration: underline;
      font-size: 13pt;
      margin-bottom: 3px;
    }

    .title p {
      font-size: 10pt;
      margin: 0;
    }

    .info {
      margin-top: 10px;
      margin-bottom: 15px;
      line-height: 1.5;
    }

    .info p {
      margin: 1px 0;
      font-size: 11pt;
    }

    .content {
      text-align: justify;
      text-indent: 30px;
      font-size: 11pt;
    }

    .content p {
      margin: 6px 0;
    }

    .signature {
      margin-top: 40px;
      text-align: right;
      font-size: 11pt;
    }

    .signature p {
      margin: 2px 0;
    }
  </style>
</head>

<body>
  {{-- Kop Surat --}}
  <div class="kop">
    <h1>SMK PGRI MUARA KOMAM</h1>
    <h2>Jl. Pendidikan No. 45, Muara Komam, Kabupaten Paser</h2>
    <p>Email: smkpgri.muara.komam@gmail.com | Telp: (0543) 123456</p>
  </div>

  {{-- Judul Surat --}}
  <div class="title">
    <h2>SURAT PERINGATAN PERTAMA (SP-1)</h2>
    <p>Nomor: ____/SP1/SMK-PGRI/{{ now()->year }}</p>
  </div>

  {{-- Tujuan Surat --}}
  <div class="info">
    <p>Kepada Yth,</p>
    <p><strong>Orang Tua/Wali dari:</strong></p>
    <p><strong>{{ strtoupper($student->name) }}</strong><br>
      NIS: {{ $student->nis }}<br>
      Kelas: {{ $student->class->name ?? '-' }}<br>
      Jurusan: {{ $student->class->major->name ?? '-' }}
    </p>
  </div>

  {{-- Isi Surat --}}
  <div class="content">
    <p>
      Berdasarkan hasil pengamatan dan catatan tata tertib sekolah, siswa atas nama tersebut di atas telah
      melakukan beberapa pelanggaran yang mengakibatkan akumulasi <strong>{{ $points }} poin pelanggaran</strong>.
      Sebagai bentuk pembinaan dan peringatan dini, pihak sekolah dengan ini memberikan
      <strong>Surat Peringatan Pertama (SP-1)</strong>.
    </p>

    <p>
      Surat peringatan ini dimaksudkan sebagai upaya awal agar siswa yang bersangkutan dapat memperbaiki
      sikap dan perilakunya, serta mematuhi seluruh peraturan sekolah yang berlaku. Kami berharap dengan adanya
      surat ini, siswa dapat lebih disiplin, bertanggung jawab, dan menjaga nama baik sekolah.
    </p>

    <p>
      Kepada orang tua/wali, kami mohon kerja sama untuk turut memberikan pembinaan dan perhatian lebih
      kepada putra/putrinya agar tidak mengulangi pelanggaran serupa di masa mendatang.
    </p>

    <p>
      Demikian surat peringatan ini disampaikan untuk menjadi perhatian dan tindak lanjut bersama.
      Atas perhatian dan kerja sama yang baik, kami ucapkan terima kasih.
    </p>
  </div>

  {{-- Tanda Tangan --}}
  <div class="signature">
    <p>Muara Komam, {{ now()->translatedFormat('d F Y') }}</p>
    <p>Kepala Sekolah,</p>
    <br><br><br>
    <p><strong>(...........................................)</strong></p>
  </div>
</body>

</html>