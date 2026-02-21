<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Employee;
use App\Models\BiometricLog;
use Carbon\Carbon;
use Barryvdh\DomPDF\Facade\Pdf;


class DtrController extends Controller
{
    public function index()
    {
        $employees = Employee::orderBy('last_name')->orderBy('first_name')->get();
        return view('dtr.generate', ['employees' => $employees]);
    }

    public function generate(Request $request)
    {
        $request->validate([
            'full_name' => 'required|string',
            'month'     => 'required|integer|min:1|max:12',
            'year'      => 'required|integer|min:2000|max:2100',
        ]);

        // Split first & last
        [$first, $last] = explode('|', $request->full_name);

        $employee = Employee::where('first_name', $first)
                            ->where('last_name', $last)
                            ->firstOrFail();

        // Get logs for that employee and month-year
        $logs = BiometricLog::where('employee_id', $employee->id)
                            ->where('log_month', $request->month)
                            ->where('log_year', $request->year)
                            ->orderBy('log_day_time')
                            ->get()
                            ->groupBy(function ($log) {
                                return Carbon::parse($log->log_day_time)->format('Y-m-d');
                            });

        // Prepare daily table
        $daysInMonth = Carbon::create($request->year, $request->month, 1)->daysInMonth;

        $dtr = [];

        for ($day = 1; $day <= $daysInMonth; $day++) {

            $date = Carbon::create($request->year, $request->month, $day)->format('Y-m-d');
            $entries = $logs->get($date, collect());

            // Remove duplicates: keep unique timestamps only
            $uniqueTimestamps = [];
            $uniqueEntries = collect();
            foreach ($entries as $log) {
                $timestamp = Carbon::parse($log->log_day_time)->format('Y-m-d H:i:s');
                if (!in_array($timestamp, $uniqueTimestamps)) {
                    $uniqueTimestamps[] = $timestamp;
                    $uniqueEntries->push($log);
                }
            }

            // Assign times based on time windows with proper sequencing:
            // AM Arrival: before 9:30 AM (first log)
            // AM Departure: 12:00 PM - 1:00 PM (first log after AM Arrival)
            // PM Arrival: 12:00 PM - 2:00 PM (first log after AM Departure)
            // PM Departure: after 5:00 PM (first log)
            $amArrival = null;
            $amDeparture = null;
            $pmArrival = null;
            $pmDeparture = null;
            $missingLogs = [];

            foreach ($uniqueEntries as $log) {
                $logTime = Carbon::parse($log->log_day_time);
                $formattedTime = $logTime->format('g:i A');
                $hour = $logTime->hour;
                $minute = $logTime->minute;

                // AM Arrival: before 9:30 AM (first log)
                if ($amArrival === null && ($hour < 9 || ($hour == 9 && $minute < 30))) {
                    $amArrival = $formattedTime;
                }
                // AM Departure: 12:00 PM - 1:00 PM (first log after AM Arrival is assigned)
                elseif ($amArrival !== null && $amDeparture === null && $hour == 12 && $minute < 60) {
                    $amDeparture = $formattedTime;
                }
                // PM Arrival: 12:00 PM - 2:00 PM (first log after AM Departure is assigned)
                elseif ($amDeparture !== null && $pmArrival === null && (($hour == 12) || ($hour == 13 && $minute < 60))) {
                    $pmArrival = $formattedTime;
                }
                // PM Departure: after 5:00 PM (first log)
                elseif ($pmDeparture === null && ($hour > 17 || ($hour == 17 && $minute >= 0))) {
                    $pmDeparture = $formattedTime;
                }
            }

            // Track missing logs for compliance reporting
            if ($amArrival === null) {
                $missingLogs[] = 'AM Arrival';
            }
            if ($amDeparture === null) {
                $missingLogs[] = 'AM Departure';
            }
            if ($pmArrival === null) {
                $missingLogs[] = 'PM Arrival';
            }
            if ($pmDeparture === null) {
                $missingLogs[] = 'PM Departure';
            }

            $dtr[$day] = [
                'am_in'       => $amArrival,
                'am_out'      => $amDeparture,
                'pm_in'       => $pmArrival,
                'pm_out'      => $pmDeparture,
                'missing'     => $missingLogs,
                'has_missing' => !empty($missingLogs),
                'day_of_week' => date('l', strtotime(Carbon::create($request->year, $request->month, $day)->format('Y-m-d'))),
            ];
        }

        return view('dtr.generate', [
            'employees' => Employee::orderBy('last_name')->get(),
            'employee'  => $employee,
            'month'     => $request->month,
            'year'      => $request->year,
            'dtr'       => $dtr,
        ]);
    }


    public function exportPdf(Request $request)
    {
        $request->validate([
            'full_name' => 'required|string',
            'month'     => 'required|integer|min:1|max:12',
            'year'      => 'required|integer|min:2000|max:2100',
        ]);

        [$first, $last] = explode('|', $request->full_name);

        $employee = Employee::where('first_name', $first)
                            ->where('last_name', $last)
                            ->firstOrFail();

        // regenerate DTR (same logic as generate method)
        $logs = BiometricLog::where('employee_id', $employee->id)
                            ->where('log_month', $request->month)
                            ->where('log_year', $request->year)
                            ->orderBy('log_day_time')
                            ->get()
                            ->groupBy(function ($log) {
                                return Carbon::parse($log->log_day_time)->format('Y-m-d');
                            });

        $daysInMonth = Carbon::create($request->year, $request->month, 1)->daysInMonth;
        $dtr = [];

        for ($day = 1; $day <= $daysInMonth; $day++) {

            $date = Carbon::create($request->year, $request->month, $day)->format('Y-m-d');
            $entries = $logs->get($date, collect());

            // Remove duplicates: keep unique timestamps only
            $uniqueTimestamps = [];
            $uniqueEntries = collect();
            foreach ($entries as $log) {
                $timestamp = Carbon::parse($log->log_day_time)->format('Y-m-d H:i:s');
                if (!in_array($timestamp, $uniqueTimestamps)) {
                    $uniqueTimestamps[] = $timestamp;
                    $uniqueEntries->push($log);
                }
            }

            // Assign times based on time windows with proper sequencing:
            // AM Arrival: before 9:30 AM (first log)
            // AM Departure: 12:00 PM - 1:00 PM (first log after AM Arrival)
            // PM Arrival: 12:00 PM - 2:00 PM (first log after AM Departure)
            // PM Departure: after 5:00 PM (first log)
            $amArrival = null; $amDeparture = null;
            $pmArrival = null; $pmDeparture = null;
            $missingLogs = [];

            foreach ($uniqueEntries as $log) {
                $logTime = Carbon::parse($log->log_day_time);
                $formattedTime = $logTime->format('g:i A');
                $hour = $logTime->hour;
                $minute = $logTime->minute;

                // AM Arrival: before 9:30 AM (first log)
                if ($amArrival === null && ($hour < 9 || ($hour == 9 && $minute < 30))) {
                    $amArrival = $formattedTime;
                }
                // AM Departure: 12:00 PM - 1:00 PM (first log after AM Arrival is assigned)
                elseif ($amArrival !== null && $amDeparture === null && $hour == 12 && $minute < 60) {
                    $amDeparture = $formattedTime;
                }
                // PM Arrival: 12:00 PM - 2:00 PM (first log after AM Departure is assigned)
                elseif ($amDeparture !== null && $pmArrival === null && (($hour == 12) || ($hour == 13 && $minute < 60))) {
                    $pmArrival = $formattedTime;
                }
                // PM Departure: after 5:00 PM (first log)
                elseif ($pmDeparture === null && ($hour > 17 || ($hour == 17 && $minute >= 0))) {
                    $pmDeparture = $formattedTime;
                }
            }

            // Track missing logs for compliance reporting
            if ($amArrival === null) {
                $missingLogs[] = 'AM Arrival';
            }
            if ($amDeparture === null) {
                $missingLogs[] = 'AM Departure';
            }
            if ($pmArrival === null) {
                $missingLogs[] = 'PM Arrival';
            }
            if ($pmDeparture === null) {
                $missingLogs[] = 'PM Departure';
            }

            $dtr[$day] = [
                'am_in'       => $amArrival,
                'am_out'      => $amDeparture,
                'pm_in'       => $pmArrival,
                'pm_out'      => $pmDeparture,
                'missing'     => $missingLogs,
                'has_missing' => !empty($missingLogs),
                'day_of_week' => date('l', strtotime(Carbon::create($request->year, $request->month, $day)->format('Y-m-d'))),
            ];
        }

        $monthName = date('F', mktime(0, 0, 0, $request->month, 1));

        $pdf = Pdf::loadView('dtr.pdf', [
            'employee' => $employee,
            'dtr'      => $dtr,
            'month'    => $monthName,
            'year'     => $request->year,
        ])->setPaper('A4', 'portrait');

        return $pdf->download("DTR_{$employee->first_name}_{$employee->last_name}_{$monthName}_{$request->year}.pdf");
    }

    
}
