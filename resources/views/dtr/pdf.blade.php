<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>DTR - {{ $employee->first_name }} {{ $employee->last_name }}</title>

    <style>
        @page { size: A4 portrait; margin: 15px 20px; }

        body {
            font-family: "Times New Roman", serif;
            font-size: 11px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th, td {
            border: 1px solid black;
            text-align: center;
            padding: 2px;
            font-size: 10px;
        }

        .center { text-align: center; }
        .bold { font-weight: bold; }
        .small { font-size: 10px; }
        .line { border-bottom: 1px solid #000; display: inline-block; width: 150px; }
        .sig-line { margin-top: 25px; width: 220px; border-top: 1px solid #000; margin-left: auto; margin-right: auto; height: 2px; }
    </style>
</head>

<body>

<table style="width:100%; border:none;">
<tr>

{{-- LEFT SIDE --}}
<td style="width:50%; vertical-align:top; padding-right:10px;">

@php $sideEmployee = $employee; @endphp

<div>
    <div style="font-size:11px; font-weight:bold;">Civil Service Form No. 48</div>
    <div style="font-size:20px; font-weight:bold; text-align:center; margin-top:3px;">DAILY TIME RECORD</div>

    <div class="center" style="font-size:12px; font-weight:bold; margin-top:8px;">
        <span class="line">
            {{ strtoupper(
                $sideEmployee->first_name . ' ' .
                ($sideEmployee->middle_initial ? rtrim($sideEmployee->middle_initial, '.') . '. ' : '') .
                $sideEmployee->last_name
            ) }}
        </span>
    </div>

    <div class="center" style="margin-top:10px;">
        For the month of <span class="line">{{ strtoupper($month) }} {{ $year }}</span>
    </div>

    <table style="margin-top:6px;">
        <thead>
            <tr>
                <th rowspan="2" style="width:10%;">Day</th>
                <th colspan="2">A.M.</th>
                <th colspan="2">P.M.</th>
                <th colspan="2">Undertime</th>
            </tr>
            <tr>
                <th>Arrival</th>
                <th>Departure</th>
                <th>Arrival</th>
                <th>Departure</th>
                <th>Hours</th>
                <th>Minutes</th>
            </tr>
        </thead>
        <tbody>
            @for($d=1; $d<=31; $d++)
            <tr>
                <td>{{ $d }}</td>
                <td>{{ $dtr[$d]['am_in'] ?? '' }}</td>
                <td>{{ $dtr[$d]['am_out'] ?? '' }}</td>
                <td>{{ $dtr[$d]['pm_in'] ?? '' }}</td>
                <td>{{ $dtr[$d]['pm_out'] ?? '' }}</td>
                <td></td>
                <td></td>
            </tr>
            @endfor
            <tr>
                <td colspan="5" class="bold">Total</td>
                <td></td>
                <td></td>
            </tr>
        </tbody>
    </table>

    <p class="small" style="margin-top:8px;">
        I certify on my honor that the above is a true and correct report of<br>
        the hours of work performed, record of which was made daily at the<br>
        time of arrival and departure from office.
    </p>

    <div class="sig-line"></div>

    <p class="small" style="margin-top:15px;">VERIFIED as to the prescribed office hours:</p>

    <div class="center small">
        <span class="line">
            {{ strtoupper(
                $sideEmployee->sup_first_name . ' ' .
                ($sideEmployee->sup_middle_initial ? $sideEmployee->sup_middle_initial . ' ' : '') .
                $sideEmployee->sup_last_name
            ) }}
            {{ $sideEmployee->sup_name_extension ? ' ' . $sideEmployee->sup_name_extension : '' }}
        </span>
        <br><i>In Charge</i>
    </div>

</div>

</td>

{{-- RIGHT SIDE --}}
<td style="width:50%; vertical-align:top; padding-left:10px;">

@php $sideEmployee = $employee; @endphp

<div>
    <div style="font-size:11px; font-weight:bold;">Civil Service Form No. 48</div>
    <div style="font-size:20px; font-weight:bold; text-align:center; margin-top:3px;">DAILY TIME RECORD</div>

    <div class="center" style="font-size:12px; font-weight:bold; margin-top:8px;">
        <span class="line">
            {{ strtoupper(
                $sideEmployee->first_name . ' ' .
                ($sideEmployee->middle_initial ? rtrim($sideEmployee->middle_initial, '.') . '. ' : '') .
                $sideEmployee->last_name
            ) }}
        </span>
    </div>

    <div class="center" style="margin-top:10px;">
        For the month of <span class="line">{{ strtoupper($month) }} {{ $year }}</span>
    </div>

    <table style="margin-top:6px;">
        <thead>
            <tr>
                <th rowspan="2" style="width:10%;">Day</th>
                <th colspan="2">A.M.</th>
                <th colspan="2">P.M.</th>
                <th colspan="2">Undertime</th>
            </tr>
            <tr>
                <th>Arrival</th>
                <th>Departure</th>
                <th>Arrival</th>
                <th>Departure</th>
                <th>Hours</th>
                <th>Minutes</th>
            </tr>
        </thead>
        <tbody>
            @for($d=1; $d<=31; $d++)
            <tr>
                <td>{{ $d }}</td>
                <td>{{ $dtr[$d]['am_in'] ?? '' }}</td>
                <td>{{ $dtr[$d]['am_out'] ?? '' }}</td>
                <td>{{ $dtr[$d]['pm_in'] ?? '' }}</td>
                <td>{{ $dtr[$d]['pm_out'] ?? '' }}</td>
                <td></td>
                <td></td>
            </tr>
            @endfor
            <tr>
                <td colspan="5" class="bold">Total</td>
                <td></td>
                <td></td>
            </tr>
        </tbody>
    </table>

    <p class="small" style="margin-top:8px;">
        I certify on my honor that the above is a true and correct report of<br>
        the hours of work performed, record of which was made daily at the<br>
        time of arrival and departure from office.
    </p>

    <div class="sig-line"></div>

    <p class="small" style="margin-top:15px;">VERIFIED as to the prescribed office hours:</p>

    <div class="center small">
        <span class="line">
            {{ strtoupper(
                $sideEmployee->sup_first_name . ' ' .
                ($sideEmployee->sup_middle_initial ? $sideEmployee->sup_middle_initial . ' ' : '') .
                $sideEmployee->sup_last_name
            ) }}
            {{ $sideEmployee->sup_name_extension ? ' ' . $sideEmployee->sup_name_extension : '' }}
        </span>
        <br><i>In Charge</i>
    </div>

</div>

</td>

</tr>
</table>

</body>
</html>