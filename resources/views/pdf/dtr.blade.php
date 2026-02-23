<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>DTR - {{ $traineeName }} - {{ $monthName }} {{ $year }}</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: Arial, sans-serif;
            font-size: 11px;
            color: #1a1a1a;
            padding: 24px;
        }

        /* ── Header ── */
        .header {
            background-color: #b91c1c;
            color: white;
            padding: 14px 20px;
            border-radius: 6px 6px 0 0;
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 0;
        }
        .header .company-name { font-size: 15px; font-weight: 900; letter-spacing: 1px; }
        .header .subtitle     { font-size: 11px; color: #fca5a5; margin-top: 2px; }
        .header .period       { font-size: 13px; font-weight: 700; text-align: right; }

        /* ── Info bar ── */
        .info-bar {
            border: 1px solid #e5e7eb;
            border-top: none;
            padding: 10px 20px;
            display: flex;
            gap: 40px;
            background: #f9fafb;
        }
        .info-bar .info-item .label {
            font-size: 8px;
            font-weight: 700;
            text-transform: uppercase;
            color: #9ca3af;
            letter-spacing: 0.5px;
        }
        .info-bar .info-item .value {
            font-size: 12px;
            font-weight: 600;
            color: #111827;
            margin-top: 1px;
        }

        /* ── Table ── */
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 0;
        }
        th, td {
            border: 1px solid #d1d5db;
            padding: 6px 8px;
            text-align: center;
        }
        thead tr:first-child th { background-color: #f3f4f6; font-weight: 700; font-size: 10px; color: #374151; }
        thead tr:last-child  th { background-color: #f9fafb; font-weight: 600; font-size: 10px; color: #6b7280; }

        /* Day column */
        td.day { font-weight: 700; font-size: 12px; color: #374151; width: 40px; }
        td.day.today { color: #2563eb; background-color: #eff6ff; }

        /* Logged row */
        tr.logged  { background-color: #f0fdf4; }
        tr.striped { background-color: #f9fafb; }
        tr.today-row { background-color: #eff6ff; border-left: 3px solid #3b82f6; }

        td.time  { color: #374151; font-size: 10px; }
        td.hours { font-weight: 600; color: #15803d; font-size: 10px; }
        td.hours.empty { color: #9ca3af; }
        td.empty { color: #d1d5db; }

        /* Status badge */
        .badge {
            display: inline-block;
            padding: 2px 7px;
            border-radius: 999px;
            font-size: 9px;
            font-weight: 700;
            text-transform: uppercase;
        }
        .badge-complete { background: #dcfce7; color: #15803d; }
        .badge-pm-in    { background: #dbeafe; color: #1d4ed8; }
        .badge-lunch    { background: #fef9c3; color: #a16207; }
        .badge-am-in    { background: #e0e7ff; color: #4338ca; }
        .badge-absent   { background: #f3f4f6; color: #6b7280; }

        /* ── Footer ── */
        .footer {
            border: 1px solid #e5e7eb;
            border-top: none;
            padding: 8px 20px;
            display: flex;
            justify-content: space-between;
            background: #f9fafb;
            border-radius: 0 0 6px 6px;
        }
        .footer p { font-size: 10px; color: #6b7280; }
        .footer strong { color: #374151; }

        /* ── Signature area ── */
        .signature-area {
            margin-top: 30px;
            display: flex;
            justify-content: space-between;
        }
        .signature-box {
            width: 45%;
            text-align: center;
        }
        .signature-line {
            border-top: 1px solid #374151;
            margin-bottom: 4px;
            margin-top: 40px;
        }
        .signature-label { font-size: 10px; color: #6b7280; }
        .signature-title { font-size: 11px; font-weight: 700; color: #111827; }

        /* ── Stamp ── */
        .stamp {
            text-align: right;
            margin-top: 16px;
            font-size: 9px;
            color: #9ca3af;
        }
    </style>
</head>
<body>

    <!-- Header -->
    <div class="header">
        <div>
            <div class="company-name">WEB SOLUTIONS CORP</div>
            <div class="subtitle">Daily Time Record</div>
        </div>
        <div class="period">{{ $monthName }} {{ $year }}</div>
    </div>

    <!-- Info bar -->
    <div class="info-bar">
        <div class="info-item">
            <div class="label">Name</div>
            <div class="value">{{ $traineeName }}</div>
        </div>
        <div class="info-item">
            <div class="label">School</div>
            <div class="value">{{ $school ?? 'N/A' }}</div>
        </div>
    </div>

    <!-- DTR Table -->
    <table>
        <thead>
            <tr>
                <th rowspan="2" style="width:40px">Days</th>
                <th colspan="2">MORNING</th>
                <th colspan="2">AFTERNOON</th>
                <th rowspan="2" style="width:50px">Hours</th>
                <th rowspan="2" style="width:65px">Status</th>
            </tr>
            <tr>
                <th style="width:90px">IN</th>
                <th style="width:90px">OUT</th>
                <th style="width:90px">IN</th>
                <th style="width:90px">OUT</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($rows as $row)
            <tr class="{{ $row['is_today'] ? 'today-row' : ($row['logged'] ? 'logged' : ($row['day'] % 2 === 0 ? 'striped' : '')) }}">

                <td class="day {{ $row['is_today'] ? 'today' : '' }}">{{ $row['day'] }}</td>

                @if ($row['logged'])
                    <td class="time">{{ $row['morning_in'] }}</td>
                    <td class="time">{{ $row['morning_out'] }}</td>
                    <td class="time">{{ $row['afternoon_in'] }}</td>
                    <td class="time">{{ $row['afternoon_out'] }}</td>
                    <td class="{{ $row['hours'] ? 'hours' : 'hours empty' }}">
                        {{ $row['hours'] ? $row['hours'] . 'h' : '—' }}
                    </td>
                    <td>
                        <span class="badge {{ $row['badge_cls'] }}">{{ $row['status'] }}</span>
                    </td>
                @else
                    <td class="empty">—</td>
                    <td class="empty">—</td>
                    <td class="empty">—</td>
                    <td class="empty">—</td>
                    <td class="empty">—</td>
                    <td class="empty">—</td>
                @endif

            </tr>
            @endforeach
        </tbody>
    </table>

    <!-- Footer -->
    <div class="footer">
        <p><strong>{{ $logsCount }}</strong> / {{ $daysInMonth }} days logged in {{ $monthName }} {{ $year }}</p>
        <p>Total Hours: <strong>{{ $totalHours }}h</strong></p>
    </div>

    <!-- Signatures -->
    <div class="signature-area">
        <div class="signature-box">
            <div class="signature-line"></div>
            <div class="signature-title">{{ $traineeName }}</div>
            <div class="signature-label">Intern / Trainee</div>
        </div>
        <div class="signature-box">
            <div class="signature-line"></div>
            <div class="signature-title">Supervisor</div>
            <div class="signature-label">OJT Supervisor</div>
        </div>
    </div>

    <div class="stamp">
        Generated: {{ now()->format('F d, Y h:i A') }} &nbsp;|&nbsp; DTR Request #{{ $requestId }}
    </div>

</body>
</html>