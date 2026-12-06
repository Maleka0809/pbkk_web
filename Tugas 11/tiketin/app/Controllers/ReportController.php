<?php

namespace App\Controllers;

use App\Libraries\SimplePdfGenerator;
use App\Services\ReportService;

class ReportController extends BaseController
{
    public function index(): string
    {
        $isOrganizer = (session()->get('role_name') === 'organizer');
        $organizerId = $isOrganizer ? (int) session()->get('user_id') : null;
        $type        = (string) ($this->request->getGet('type') ?: 'revenue_by_event');

        $reportService = new ReportService();

        return view('admin/reports/index', [
            'title'       => 'Laporan Penjualan & Kehadiran — TIKETIN',
            'reportType'  => $type,
            'report'      => $reportService->getReportData($type, $organizerId),
            'metrics'     => $reportService->getDashboardMetrics($organizerId),
            'routeBase'   => $isOrganizer ? 'organizer' : 'admin',
        ]);
    }

    public function exportPdf()
    {
        $isOrganizer = (session()->get('role_name') === 'organizer');
        $organizerId = $isOrganizer ? (int) session()->get('user_id') : null;
        $type        = (string) ($this->request->getGet('type') ?: 'revenue_by_event');

        $report = (new ReportService())->getReportData($type, $organizerId);

        $lines = [
            '## ' . strtoupper($report['title']),
            'Kolom: ' . implode(' | ', $report['headers']),
            '',
        ];

        foreach ($report['rows'] as $idx => $row) {
            $lines[] = ($idx + 1) . '. ' . implode('  |  ', $row);
        }

        $pdf = SimplePdfGenerator::generateDocument(
            'TIKETIN - EXECUTIVE REPORT',
            $report['title'] . ' (' . count($report['rows']) . ' baris data)',
            $lines
        );

        return $this->response
            ->setHeader('Content-Type', 'application/pdf')
            ->setHeader('Content-Disposition', 'attachment; filename="Laporan_TIKETIN_' . $type . '.pdf"')
            ->setBody($pdf);
    }

    public function exportExcel()
    {
        $isOrganizer = (session()->get('role_name') === 'organizer');
        $organizerId = $isOrganizer ? (int) session()->get('user_id') : null;
        $type        = (string) ($this->request->getGet('type') ?: 'revenue_by_event');

        $report = (new ReportService())->getReportData($type, $organizerId);

        $fh = fopen('php://temp', 'r+');
        // UTF-8 BOM agar Microsoft Excel membaca kolom dengan rapi
        fwrite($fh, "\xEF\xBB\xBF");
        fputcsv($fh, $report['headers']);
        foreach ($report['rows'] as $row) {
            fputcsv($fh, $row);
        }
        rewind($fh);
        $csv = stream_get_contents($fh);
        fclose($fh);

        return $this->response
            ->setHeader('Content-Type', 'text/csv; charset=UTF-8')
            ->setHeader('Content-Disposition', 'attachment; filename="Laporan_TIKETIN_' . $type . '.csv"')
            ->setBody($csv);
    }
}
