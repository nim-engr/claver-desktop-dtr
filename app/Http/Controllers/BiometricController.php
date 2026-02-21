<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Employee;
use App\Models\BiometricLog;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;
use Carbon\Exceptions\InvalidFormatException;

class BiometricController extends Controller
{
    public function index()
    {
    $logs = BiometricLog::with('employee')
        ->orderBy('log_day_time', 'desc')
        ->paginate(20);

    $employees = Employee::orderBy('last_name')
                    ->orderBy('first_name')
                    ->get();

    return view('biometric.upload', compact('logs', 'employees'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'log_month' => 'required|integer|min:1|max:12',
            'log_year'  => 'required|integer|min:2000|max:2100',
            'csv_file'  => 'required|mimes:csv,txt|max:4096',
        ]);

        $file = $request->file('csv_file');
        $rows = file($file->getRealPath(), FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);

        $imported    = 0;
        $skipped     = 0;
        $skippedRows = [];

        // Pre-load all employees keyed by normalized PIN for optional matching
        $employees = Employee::all()->keyBy(function ($emp) {
            return ltrim($emp->employee_pin, '0');
        });

        DB::transaction(function () use ($rows, $request, $employees, &$imported, &$skipped, &$skippedRows) {
            $insertData = [];

            foreach ($rows as $index => $line) {
                // Remove UTF-8 BOM and quotes
                $line = preg_replace('/^\xEF\xBB\xBF/', '', $line);
                $line = str_replace('"', '', $line);
                $line = trim($line);

                if (empty($line)) {
                    continue;
                }

                // Detect separator: tab or comma
                if (strpos($line, "\t") !== false) {
                    $parts = preg_split('/\t+/', $line);
                } else {
                    $parts = str_getcsv($line);
                }

                if (count($parts) < 2) {
                    $skipped++;
                    $skippedRows[] = "Row $index: $line";
                    continue;
                }

                $pin    = ltrim(trim($parts[0]), '0'); // Normalize PIN
                $rawTs  = trim($parts[1]);
                $verify = isset($parts[2]) ? trim($parts[2]) : null;
                $inout  = isset($parts[3]) ? trim($parts[3]) : null;
                $w1     = isset($parts[4]) ? trim($parts[4]) : null;
                $w2     = isset($parts[5]) ? trim($parts[5]) : null;

                // Try to find employee by PIN, but proceed even if not found
                $employeeId = null;
                if (isset($employees[$pin])) {
                    $employeeId = $employees[$pin]->id;
                }

                // Parse timestamp
                try {
                    $logTime = Carbon::createFromFormat('d/m/Y H:i', $rawTs);
                } catch (InvalidFormatException $e) {
                    // Fallback: try Carbon::parse for other formats
                    try {
                        $logTime = Carbon::parse($rawTs);
                    } catch (\Exception $e2) {
                        $skipped++;
                        $skippedRows[] = "Row $index (invalid timestamp: $rawTs): $line";
                        continue;
                    }
                }

                $insertData[] = [
                    'employee_id' => $employeeId, // Can be null if PIN not matched
                    'raw_pin'     => $pin,
                    'log_day_time'    => $logTime->format('Y-m-d H:i:s'),
                    'log_month'   => $request->log_month,
                    'log_year'    => $request->log_year,
                    'verify_mode' => $verify,
                    'in_out_mode' => $inout,
                    'work_code'   => $w1,
                    'reserved'    => $w2,
                    'created_at'  => now()->format('Y-m-d H:i:s'),
                    'updated_at'  => now()->format('Y-m-d H:i:s'),
                ];

                $imported++;
            }

            // --- FIX #6: Chunk bulk inserts to avoid max_allowed_packet ---
            foreach (array_chunk($insertData, 500) as $chunk) {
                // --- FIX #3: Use upsert or insertOrIgnore to prevent duplicates ---
                BiometricLog::insertOrIgnore($chunk);
            }

            if (!empty($skippedRows)) {
                Log::warning('Skipped biometric rows during import:', $skippedRows); // FIX #4
            }
        });

        return redirect()
            ->route('biometric.upload')
            ->with('success', "Biometric upload complete. Imported: $imported | Skipped: $skipped");
    }

    public function deleteByMonthYear(Request $request)
    {
        $request->validate([
            'delete_month' => 'required|integer|min:1|max:12',
            'delete_year'  => 'required|integer|min:2000|max:2100',
        ]);

        $month = $request->delete_month;
        $year  = $request->delete_year;

        $count = BiometricLog::where('log_month', $month)
                    ->where('log_year', $year)
                    ->count();

        if ($count === 0) {
            return back()->with('info', "No logs found for {$month}/{$year}.");
        }

        BiometricLog::where('log_month', $month)
            ->where('log_year', $year)
            ->delete();

        return back()->with('success', "Successfully deleted {$count} log(s) for {$month}/{$year}.");
    }

    public function selectForPdf()
    {
        $employees = Employee::orderBy('last_name')
                        ->orderBy('first_name')
                        ->get();

        return view('biometric.select', compact('employees'));
    }

    public function exportEmployeePdf(Request $request)
    {
    $request->validate([
        'employee_id' => 'required|integer|exists:employees,id',
        'month'       => 'required|integer|min:1|max:12',
        'year'        => 'required|integer|min:2000|max:2100',
    ]);

    $employee = Employee::findOrFail($request->employee_id);

    $logs = BiometricLog::where('employee_id', $employee->id)
        ->where('log_month', $request->month)
        ->where('log_year', $request->year)
        ->orderBy('log_day_time')
        ->get()
        ->groupBy(function ($log) {
            return \Carbon\Carbon::parse($log->log_day_time)->format('Y-m-d');
        });

    $monthName = \Carbon\Carbon::createFromFormat('m', $request->month)->format('F');

    $pdf = Pdf::loadView('biometric.employee_pdf', [
        'employee' => $employee,
        'logs'     => $logs,
        'month'    => $monthName,
        'year'     => $request->year,
    ])->setPaper('A4', 'landscape');

    $filename = "{$employee->first_name}_{$employee->last_name}_{$monthName}_{$request->year}_logs.pdf";

    return $pdf->download($filename);
    }
}