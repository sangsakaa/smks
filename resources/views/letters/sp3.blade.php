<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <title>Surat Peringatan 3 - {{ $student->name }}</title>
  <style>
    @page {
      margin: 25px 45px;
    }

    body {
      font-family: DejaVu Sans, sans-serif;
      line-height: 1.35;
      font-size: 10.5pt;
      color: #000;
    }

    .kop {
      text-align: center;
      margin-bottom: 6px;
      border-bottom: 1.5px solid #000;
      padding-bottom: 4px;
    }

    .kop h1 {
      font-size: 13pt;
      margin: 0;
    }

    .kop h2 {
      font-size: 11pt;
      margin: 0;
      font-weight: normal;
    }

    .kop p {
      font-size: 9pt;
      margin: 1px 0;
    }

    .title {
      text-align: center;
      margin-top: 3px;
      margin-bottom: 3px;
    }

    .title h2 {
      text-decoration: underline;
      font-size: 12pt;
      margin: 0;
    }

    .title p {
      font-size: 9.5pt;
      margin: 0;
    }

    .info {
      margin-top: 8px;
      margin-bottom: 10px;
      line-height: 1.4;
    }

    .info p {
      margin: 1px 0;
      font-size: 10.5pt;
    }

    .content {
      text-align: justify;
      text-indent: 25px;
      font-size: 10.5pt;
    }

    .content p {
      margin: 4px 0;
    }

    .signature {
      margin-top: 10px;
      text-align: right;
      font-size: 10.5pt;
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
    <h2>SURAT PERINGATAN KETIGA (SP-3)</h2>
    <p>Nomor:_______/SP3/SMK-PGRI/{{ now()->year }}</p>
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
      Berdasarkan hasil evaluasi dan rekapitulasi pelanggaran tata tertib sekolah, siswa atas nama tersebut di atas telah mencapai total <strong>{{ $points }} poin pelanggaran</strong>. Dengan demikian, sesuai ketentuan tata tertib SMK PGRI Muara Komam, kepada siswa yang bersangkutan diberikan <strong>Surat Peringatan Ketiga (SP-3)</strong>.
    </p>

    <p>
      Surat ini merupakan <strong>peringatan terakhir</strong> dari pihak sekolah setelah sebelumnya diberikan <strong>Surat Peringatan Pertama (SP-1)</strong> dan <strong>Surat Peringatan Kedua (SP-2)</strong>. Dengan diterbitkannya surat ini, maka siswa yang bersangkutan telah berada pada tahap akhir pembinaan.
    </p>

    <p>
      Kami menegaskan bahwa apabila di kemudian hari siswa yang bersangkutan masih melakukan pelanggaran tata tertib, maka pihak sekolah akan mengambil tindakan disiplin sesuai peraturan yang berlaku, termasuk kemungkinan pengembalian siswa kepada orang tua atau sanksi administratif lainnya.
    </p>

    <p>
      Kami berharap orang tua/wali dapat bekerja sama dengan pihak sekolah untuk memberikan pembinaan dan pengawasan lebih intensif agar siswa dapat memperbaiki perilaku, mematuhi peraturan, dan menjaga nama baik sekolah.
    </p>

    <p>
      Demikian surat peringatan ini kami sampaikan untuk diperhatikan dan ditindaklanjuti sebagaimana mestinya. Atas perhatian dan kerja sama yang baik, kami ucapkan terima kasih.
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