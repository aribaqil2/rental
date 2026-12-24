<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\ReportService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\View\View;

class ReportController extends Controller
{
    public function __construct(private ReportService $reports) {}

    public function index(Request $request): View
    {
        [$from, $to] = $this->period($request);

        return view('admin.reports.index', [
            'summary' => $this->reports->summary($from, $to),
            'from' => $from->format('Y-m-d'),
            'to' => $to->format('Y-m-d'),
        ]);
    }

    public function export(Request $request): Response
    {
        [$from, $to] = $this->period($request);
        $summary = $this->reports->summary($from, $to);

        $handle = fopen('php://temp', 'r+');
        foreach ($this->reports->csvRows($summary) as $row) {
            fputcsv($handle, $row, ';');
        }
        rewind($handle);
        $csv = stream_get_contents($handle);
        fclose($handle);

        return response($csv, 200, [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="laporan-rental-'
                .$from->format('Ymd').'-'.$to->format('Ymd').'.csv"',
        ]);
    }

    /** Periode dari query from/to, bawaan bulan berjalan. */
    private function period(Request $request): array
    {
        $data = $request->validate([
            'from' => ['nullable', 'date'],
            'to' => ['nullable', 'date', 'after_or_equal:from'],
        ]);

        $from = isset($data['from']) ? Carbon::parse($data['from']) : now()->startOfMonth();
        $to = isset($data['to']) ? Carbon::parse($data['to']) : now()->endOfMonth();

        return [$from, $to];
    }
}
