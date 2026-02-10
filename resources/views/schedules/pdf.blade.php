<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <title>Jadwal Pelajaran</title>

  <style>
    /* ===== PAGE ===== */
    @page {
      size: A4 landscape;
      margin: 8mm;
    }

    body {
      font-family: DejaVu Sans, sans-serif;
      font-size: 8.5px;
      color: #000;
    }

    /* ===== HEADER ===== */
    .header {
      text-align: center;
      margin-bottom: 10px;
      border-bottom: 1px solid #000;
      padding-bottom: 5px;
    }

    .header h2 {
      margin: 0;
      font-size: 15px;
      letter-spacing: 1px;
    }

    .header p {
      margin: 3px 0 0;
      font-size: 9px;
    }

    /* ===== TABLE ===== */
    table {
      width: 100%;
      border-collapse: collapse;
      margin-bottom: 14px;
      page-break-inside: avoid;
    }

    th,
    td {
      border: 1px solid #000;
      padding: 4px 3px;
      vertical-align: middle;
    }

    th {
      background: #e6e6e6;
      text-align: center;
      font-weight: bold;
      font-size: 8.5px;
      white-space: nowrap;
    }

    /* ===== CLASS TITLE ===== */
    .class-title {
      background: #d0d0d0;
      font-size: 9.5px;
      text-align: center;
      letter-spacing: 0.8px;
      padding: 5px 0;
    }

    /* ===== TIME ===== */
    .time {
      text-align: center;
      font-size: 8px;
      white-space: nowrap;
      background: #f5f5f5;
      font-weight: bold;
    }

    /* ===== CELL ===== */
    .cell {
      text-align: center;
      line-height: 1.2;
    }

    .subject {
      font-weight: bold;
      font-size: 8.5px;
    }

    .teacher {
      font-size: 7.5px;
    }

    .empty {
      color: #aaa;
      font-size: 8px;
    }

    /* ===== FOOTER ===== */
    .footer {
      font-size: 8px;
      text-align: right;
      border-top: 1px solid #000;
      padding-top: 4px;
      margin-top: 6px;
    }
  </style>
</head>

<body>

  <!-- HEADER -->
  <div class="header">
    <h2>JADWAL PELAJARAN</h2>
    <p>
      Periode Aktif :
      <strong>{{ $activePeriod->academic_year }}</strong>
      —
      <strong>{{ strtoupper($activePeriod->semester) }}</strong>
    </p>
  </div>

  <!-- LOOP KELAS -->
  @foreach ($classes as $cls)

  @php
  $times = collect();
  foreach ($days as $day) {
  if (isset($grouped[$day][$cls['id']])) {
  $grouped[$day][$cls['id']]->each(function ($s) use ($times) {
  $times->push($s->start_time.' - '.$s->end_time);
  });
  }
  }
  $times = $times->unique()->sort()->values();
  @endphp

  <table>
    <thead>
      <tr>
        <th colspan="{{ count($days) + 1 }}" class="class-title">
          KELAS : {{ strtoupper($cls['label']) }}
        </th>
      </tr>
      <tr>
        <th width="10%">JAM</th>
        @foreach ($days as $day)
        <th>{{ strtoupper($day) }}</th>
        @endforeach
      </tr>
    </thead>

    <tbody>
      @php $rendered = []; @endphp

      @foreach ($times as $time)
      <tr>
        <td class="time">{{ $time }}</td>

        @foreach ($days as $day)
        @php
        $key = $cls['id'].'-'.$day.'-'.$time;

        if (isset($rendered[$key])) continue;

        $current = ($grouped[$day][$cls['id']] ?? collect())
        ->first(fn($s) => ($s->start_time.' - '.$s->end_time) === $time);

        $rowspan = 1;

        if ($current) {
        $nextTimes = $times->values();
        $index = $nextTimes->search($time);

        for ($i = $index + 1; $i < $nextTimes->count(); $i++) {
          $next = ($grouped[$day][$cls['id']] ?? collect())
          ->first(fn($s) =>
          ($s->start_time.' - '.$s->end_time) === $nextTimes[$i] &&
          $s->subject_id === $current->subject_id &&
          $s->teacher_id === $current->teacher_id
          );

          if ($next) {
          $rowspan++;
          $rendered[$cls['id'].'-'.$day.'-'.$nextTimes[$i]] = true;
          } else break;
          }
          }
          @endphp

          @if ($current)
          <td class="cell" rowspan="{{ $rowspan }}">
            <div class="subject">
              {{ $current->subject->code ?? '-' }}
            </div>
            <div class="teacher">
              {{ $current->teacher->name ?? '-' }}
            </div>
          </td>
          @else
          <td class="cell"><span class="empty">—</span></td>
          @endif

          @endforeach
      </tr>
      @endforeach
    </tbody>
  </table>

  @endforeach

  <!-- FOOTER -->
  <div class="footer">
    Dicetak pada : {{ now()->format('d-m-Y H:i') }}
  </div>

</body>

</html>