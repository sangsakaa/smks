<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8" />
  <title>Surat Peringatan 2 - {{ $student->name }}</title>
  <style>
    @page {
      margin: 10mm 10mm;
    }

    body {
      font-family: DejaVu Sans, sans-serif;
      line-height: 1.35;
      font-size: 11pt;
      color: #000;
    }

    .kop {
      text-align: center;
      margin-bottom: 2px;
      border-bottom: 2px solid #000;
      padding-bottom: 2px;
    }

    .kop h1 {
      font-size: 15pt;
      margin: 0;
      font-weight: bold;
    }

    .kop h2 {
      font-size: 11pt;
      margin: 0;
      font-weight: normal;
    }

    .kop p {
      margin: 1px 0;
      font-size: 9pt;
    }

    .title {
      text-align: center;
      margin-top: 6px;
      margin-bottom: 10px;
    }

    .title h2 {
      text-decoration: underline;
      font-size: 12.5pt;
      margin-bottom: 0;
    }

    .title p {
      margin: 2px 0;
      font-size: 10pt;
    }

    .info p {
      margin: 2px 0;
    }

    .content {
      text-align: justify;
      margin-top: 10px;
    }

    .content p {
      margin: 6px 0;
      text-indent: 25px;
    }

    .signature {
      margin-top: 35px;
      width: 100%;
      text-align: right;
    }

    .signature p {
      margin: 3px 0;
    }
  </style>
</head>

<body>
  <div class="kop">
    <h1>SMK PGRI MUARA KOMAM</h1>
    <h2>Jl. Pendidikan No. 45, Muara Komam, Kabupaten Paser</h2>
    <p>Email: smkpgri.muara.komam@gmail.com | Telp: (0543) 123456</p>
  </div>

  <div class="title">
    <h2>SURAT PERINGATAN KEDUA (SP-2)</h2>
    <p>Nomor: 002/SP2/SMK-PGRI/{{ now()->year }}</p>
  </div>

  <div class="info">
    <p>Kepada Yth,</p>
    <p><strong>Orang Tua/Wali dari:</strong></p>
    <p><strong>{{ strtoupper($student->name) }}</strong><br>
      NIS: {{ $student->nis }}<br>
      Kelas: {{ $student->class->name ?? '-' }}<br>
      Jurusan: {{ $student->class->major->name ?? '-' }}
    </p>
  </div>

  <div class="content">
    <p>
      Berdasarkan hasil rekapitulasi pelanggaran tata tertib sekolah, siswa atas nama tersebut di atas telah mencapai total
      <strong>{{ $points }} ({{ $points }}) poin pelanggaran</strong>. Dengan demikian, sesuai dengan ketentuan tata tertib sekolah SMK PGRI Muara Komam, maka kepada siswa yang bersangkutan diberikan
      <strong>Surat Peringatan Kedua (SP-2)</strong>.
    </p>

    <p>
      Surat ini merupakan tindak lanjut dari <strong>Surat Peringatan Pertama (SP-1)</strong> yang telah disampaikan sebelumnya. Kami berharap agar siswa dapat memperbaiki sikap dan menaati seluruh peraturan sekolah dengan sungguh-sungguh, agar tidak sampai menerima <strong>Surat Peringatan Ketiga (SP-3)</strong> yang dapat berimplikasi pada sanksi lebih berat.
    </p>

    <p>
      Kami juga mengimbau kepada orang tua/wali untuk turut memberikan perhatian dan pembinaan kepada siswa agar dapat memperbaiki perilaku dan tidak mengulangi pelanggaran serupa di kemudian hari.
    </p>

    <p>
      Demikian surat peringatan ini disampaikan untuk dapat diperhatikan sebagaimana mestinya. Atas kerja sama dan perhatiannya, kami ucapkan terima kasih.
    </p>
  </div>

  <div class="signature">
    <p>Muara Komam, {{ now()->translatedFormat('d F Y') }}</p>
    <p>Kepala Sekolah,</p>
    <br><br>
    <p><strong>(...........................................)</strong></p>
  </div>
</body>

</html>