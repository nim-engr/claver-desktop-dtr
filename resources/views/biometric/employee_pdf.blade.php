<!DOCTYPE html>
<html>
<head>
    <style>
        @page {
            margin: 20px 25px;
        }
        body { 
            font-family: Arial, sans-serif; 
            font-size: 11px; 
            margin: 0;
        }
        h2 {
            margin: 0 0 5px 0;
            font-size: 14px;
            font-weight: bold;
        }
        .info {
            margin-bottom: 10px;
            line-height: 1.4;
            font-size: 10px;
        }
        table { 
            width: 100%; 
            border-collapse: collapse; 
        }
        th, td { 
            border: 1px solid #000; 
            padding: 4px 6px;
            font-size: 10px;
            text-align: center;
        }
        th { 
            background: #a0a0a0;
            color: #fff;
        }
        tbody tr:nth-child(odd) {
            background-color: #e6e6e6;
        }
        tbody tr:nth-child(even) {
            background-color: #ffffff;
        }
        td.date-col {
            text-align: left;
            font-weight: bold;
            white-space: nowrap;
            width: 100px;
        }
        td.time-col {
            white-space: nowrap;
        }
    </style>
</head>
<body>
<h2>Biometric Logs Report</h2>
<div class="info">
    <strong>Employee:</strong>
    {{ strtoupper($employee->first_name) }}
    {{ $employee->middle_initial ? strtoupper($employee->middle_initial) . '. ' : '' }}
    {{ strtoupper($employee->last_name) }}
    {{ strtoupper($employee->name_extension) }}
    <br>
    <strong>Position:</strong> {{ strtoupper($employee->position ?? 'N/A') }} <br>
    <strong>Biometric Number:</strong> {{ $employee->employee_pin ?? 'N/A' }} <br>
    <strong>Month:</strong> {{ $month }} <br>
    <strong>Year:</strong> {{ $year }}
</div>

@php
    $dates = $logs->keys()->sort()->values();
    $maxEntries = $logs->map(fn($dayLogs) => count($dayLogs))->max();
@endphp

<table>
    <thead>
        <tr>
            <th>Date</th>
            @for($i = 1; $i <= $maxEntries; $i++)
                <th>Log {{ $i }}</th>
            @endfor
        </tr>
    </thead>
    <tbody>
        @foreach($dates as $date)
        @php
            $dayLogs = $logs[$date];
        @endphp
        <tr>
            <td class="date-col">{{ \Carbon\Carbon::parse($date)->format('F d, Y') }}</td>
            @foreach($dayLogs as $log)
            <td class="time-col">{{ \Carbon\Carbon::parse($log->log_day_time)->format('g:i a') }}</td>
            @endforeach
            @for($i = count($dayLogs); $i < $maxEntries; $i++)
            <td></td>
            @endfor
        </tr>
        @endforeach
    </tbody>
</table>
</body>
</html>