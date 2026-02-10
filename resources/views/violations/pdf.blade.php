<!DOCTYPE html>
<html>

<head>
  <meta charset="utf-8">
  <title>Surat Panggilan Orang Tua / Wali</title>
  <style>
    body {
      font-family: "Times New Roman", serif;
      font-size: 12px;
      margin: 40px;
      color: #000;
    }

    .kop {
      text-align: center;
      line-height: 1.3;
    }

    .kop h2 {
      margin: 0;
      font-size: 16px;
      font-weight: bold;
    }

    .kop h3 {
      margin: 0;
      font-size: 14px;
      font-weight: bold;
    }

    .kop p {
      margin: 2px 0;
      font-size: 12px;
    }

    .line {
      border-top: 2px solid #000;
      border-bottom: 1px solid #000;
      margin: 8px 0 15px 0;
      height: 3px;
    }

    .judul-surat {
      text-align: center;
      font-weight: bold;
      text-decoration: underline;
      margin-bottom: 5px;
    }

    .nomor {
      text-align: center;
      margin-bottom: 20px;
    }

    .isi {
      text-align: justify;
      line-height: 1.6;
    }

    table {
      width: 100%;
      border-collapse: collapse;
      margin-top: 15px;
      font-size: 11px;
    }

    th,
    td {
      border: 1px solid #000;
      padding: 6px;
    }

    th {
      text-align: center;
      background: #f2f2f2;
    }

    .ttd {
      width: 100%;
      margin-top: 50px;
    }

    .ttd-kanan {
      float: right;
      text-align: center;
      width: 250px;
    }

    .nama-ttd {
      margin-top: 60px;
      font-weight: bold;
      text-decoration: underline;
    }
  </style>
</head>

<body>

  <!-- KOP SURAT -->
  <div class="kop">
    <h2>SMK PGRI MUARA KOMAM</h2>
    <p>Jl. Pendidikan No. XX Muara Komam</p>
    <p>Email: smkpgri@example.sch.id | Telp: (0543) xxxx</p>
  </div>

  <div class="line"></div>

  <!-- JUDUL -->
  <div class="judul-surat">SURAT PANGGILAN ORANG TUA / WALI</div>
  <div class="nomor">Nomor: {{ $kode }}</div>

  <!-- ISI SURAT -->
  <div class="isi">
    <p>Kepada Yth.<br>
      <strong>Bapak/Ibu Orang Tua / Wali Siswa</strong><br>
      Di Tempat
    </p>

    <p>Dengan hormat,</p>

    <p>
      Sehubungan dengan pelanggaran tata tertib sekolah yang dilakukan oleh siswa,
      maka dengan ini kami mengundang Bapak/Ibu Orang Tua/Wali untuk hadir ke sekolah
      guna membicarakan dan menyelesaikan permasalahan tersebut.
    </p>

    <p>Adapun siswa yang dimaksud adalah sebagai berikut:</p>
  </div>

  <!-- TABEL DATA -->
  <table>
    <thead>
      <tr>
        <th>No</th>
        <th>Nama Siswa</th>
        <th>Kelas</th>
        <th>Jenis Pelanggaran</th>
        <th>Tanggal</th>
      </tr>
    </thead>
    <tbody>
      @foreach ($pelanggaran as $item)
      <tr>
        <td style="text-align:center">{{ $loop->iteration }}</td>
        <td>{{ $item->student->name }}</td>
        <td>{{ $item->student->classroom->name ?? '-' }}</td>
        <td>{{ $item->violationType->name }}</td>
        <td style="text-align:center">{{ \Carbon\Carbon::parse($item->violation_date)->format('d-m-Y') }}</td>
      </tr>
      @endforeach
    </tbody>
  </table>

  <!-- LANJUTAN -->
  <div class="isi">
    <p>
      Untuk itu, kami mengharapkan kehadiran Bapak/Ibu pada:
    </p>

    <p>
      Hari / Tanggal : ....................................................<br>
      Waktu : ....................................................<br>
      Tempat : Ruang Guru BK / Waka Kesiswaan SMK PGRI Muara Komam
    </p>

    <p>
      Demikian surat panggilan ini kami sampaikan. Atas perhatian dan kerja sama Bapak/Ibu,
      kami ucapkan terima kasih.
    </p>
  </div>

  <!-- TANDA TANGAN -->
  <div class="ttd">
    <div class="ttd-kanan">
      Muara Komam, {{ now()->format('d F Y') }}<br>
      Wali Kelas / Guru BK

      <div class="nama-ttd">(....................................)</div>
    </div>
  </div>

</body>

</html>