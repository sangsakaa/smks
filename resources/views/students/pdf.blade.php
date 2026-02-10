<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <title>Laporan Pelanggaran - {{ $student->name }}</title>
  <style>
    @page {
      margin: 40px 40px;
    }

    body {
      font-family: DejaVu Sans, sans-serif;
      font-size: 12px;
      color: #000;
    }

    .kop {
      display: flex;
      align-items: center;
      text-align: center;
      margin-bottom: 10px;
    }

    .kop img {
      width: 70px;
      height: 70px;
      margin-right: 10px;
    }

    .kop .text {
      flex: 1;
    }

    .kop h1 {
      font-size: 16px;
      margin: 0;
      text-transform: uppercase;
    }

    .kop h2 {
      font-size: 14px;
      margin: 2px 0;
    }

    .kop p {
      font-size: 11px;
      margin: 0;
    }

    hr.double {
      border: none;
      border-top: 3px double #000;
      margin: 10px 0 25px 0;
    }

    h3.title {
      text-align: center;
      font-size: 16px;
      text-transform: uppercase;
      margin-bottom: 5px;
    }

    h4.subtitle {
      text-align: center;
      font-size: 14px;
      margin-top: 0;
      margin-bottom: 20px;
    }

    .info {
      margin-bottom: 15px;
      line-height: 1.6;
    }

    .info p {
      margin: 3px 0;
    }

    table {
      width: 100%;
      border-collapse: collapse;
      margin-top: 10px;
    }

    th,
    td {
      border: 1px solid #333;
      padding: 7px;
      font-size: 11.5px;
    }

    th {
      background-color: #f0f0f0;
      text-align: center;
      font-weight: bold;
    }

    tr:nth-child(even) {
      background-color: #fafafa;
    }

    td:nth-child(1),
    td:nth-child(4),
    td:nth-child(5) {
      text-align: center;
    }

    .total {
      margin-top: 15px;
      font-weight: bold;
      font-size: 13px;
      text-align: right;
    }

    .signature-section {
      margin-top: 50px;
      display: flex;
      justify-content: space-between;
      font-size: 12px;
    }

    .signature {
      width: 45%;
      text-align: center;
    }

    .signature p {
      margin: 3px 0;
    }

    .signature .space {
      margin-top: 60px;
    }

    .footer {
      margin-top: 40px;
      text-align: right;
      font-size: 11px;
      color: #555;
    }
  </style>
</head>

<body>
  <!-- Kop Surat -->
  <div class="kop">
    <img src="{{ public_path('logo-sekolah.png') }}" alt="Logo Sekolah">
    <div class="text">
      <h1>SMK PGRI MUARA KOMAM</h1>
      <h2>Jl. Pendidikan No. 12 Muara Komam, Kab. Paser</h2>
      <p>Telp. (0543) 123456 | Email: smkpgri.mk@gmail.com</p>
    </div>
  </div>
  <hr class="double">

  <!-- Judul Laporan -->
  <h3 class="title">Rekapitulasi Pelanggaran Siswa</h3>
  <h4 class="subtitle">{{ strtoupper($student->name) }} ({{ $student->nis }})</h4>

  <!-- Informasi Siswa -->
  <div class="info">
    <p><strong>Kelas:</strong> {{ $student->class->name ?? '-' }}</p>
    <p><strong>Jurusan:</strong> {{ $student->class->major->name ?? '-' }}</p>
  </div>

  <!-- Tabel Pelanggaran -->
  <table>
    <thead>
      <tr>
        <th>No</th>
        <th>Jenis Pelanggaran</th>
        <th>Deskripsi</th>
        <th>Tanggal</th>
        <th>Poin</th>
      </tr>
    </thead>
    <tbody>
      @forelse ($student->violations as $index => $violation)
      <tr>
        <td>{{ $index + 1 }}</td>
        <td>{{ $violation->violationType->name ?? '-' }}</td>
        <td>{{ $violation->description ?? '-' }}</td>
        <td>{{ $violation->created_at?->format('d M Y') ?? '-' }}</td>
        <td>{{ $violation->violationType->score_weight ?? '-' }}</td>
      </tr>
      @empty
      <tr>
        <td colspan="5" style="text-align:center; padding:12px;">Tidak ada data pelanggaran</td>
      </tr>
      @endforelse
    </tbody>
  </table>

  <p class="total">
    Total Poin Pelanggaran:
    {{ $student->violations->sum(fn($v) => $v->violationType->score_weight ?? 0) }}
  </p>

  <!-- Tanda Tangan -->
  <div class="signature-section">
    <div class="signature">
      <p><strong>Wali Kelas</strong></p>
      <div class="space"></div>
      <p><u>__________________________</u></p>
    </div>

    <div class="signature">
      <p>Muara Komam, {{ now()->translatedFormat('d F Y') }}</p>
      <p><strong>Kepala Sekolah</strong></p>
      <div class="space"></div>
      <p><u>__________________________</u></p>
    </div>
  </div>

  <!-- Footer -->
  <div class="footer">
    <p>Dicetak pada: {{ now()->format('d M Y, H:i') }}</p>
  </div>
</body>

</html>