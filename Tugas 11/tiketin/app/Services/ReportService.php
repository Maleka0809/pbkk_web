<?php

namespace App\Services;

use Config\Database;

class ReportService
{
    /**
     * Mengumpulkan KPI & analitik visual Dashboard Admin / Organizer (PRD 4.8 FR-068 & 9.4)
     */
    public function getDashboardMetrics(?int $organizerId = null): array
    {
        $db = Database::connect();

        // Total Events
        $evBuilder = $db->table('events')->where('deleted_at IS NULL');
        if ($organizerId !== null) {
            $evBuilder->where('organizer_id', $organizerId);
        }
        $totalEvents = $evBuilder->countAllResults();

        // Tiket Terjual & Tersedia
        $tcBuilder = $db->table('ticket_categories tc')
            ->select('COALESCE(SUM(tc.sold_qty), 0) as sold, COALESCE(SUM(tc.quota - tc.reserved_qty - tc.sold_qty), 0) as available')
            ->join('events e', 'e.id = tc.event_id', 'inner')
            ->where('tc.deleted_at IS NULL')
            ->where('e.deleted_at IS NULL');
        if ($organizerId !== null) {
            $tcBuilder->where('e.organizer_id', $organizerId);
        }
        $tcStats = $tcBuilder->get()->getRowArray();

        // Transaksi & Pendapatan Paid
        $bkBuilder = $db->table('bookings b')
            ->select('COUNT(b.id) as total_bookings,
                      SUM(CASE WHEN b.status = "Paid" THEN 1 ELSE 0 END) as paid_bookings,
                      COALESCE(SUM(CASE WHEN b.status = "Paid" THEN b.total_amount ELSE 0 END), 0) as total_revenue')
            ->join('events e', 'e.id = b.event_id', 'inner');
        if ($organizerId !== null) {
            $bkBuilder->where('e.organizer_id', $organizerId);
        }
        $bkStats = $bkBuilder->get()->getRowArray();

        // Statistik Check-In Kehadiran
        $ciBuilder = $db->table('e_tickets et')
            ->select('COUNT(et.id) as total_issued, SUM(CASE WHEN et.status = "Used" THEN 1 ELSE 0 END) as checked_in')
            ->join('booking_items bi', 'bi.id = et.booking_item_id', 'inner')
            ->join('bookings b', 'b.id = bi.booking_id', 'inner')
            ->join('events e', 'e.id = b.event_id', 'inner');
        if ($organizerId !== null) {
            $ciBuilder->where('e.organizer_id', $organizerId);
        }
        $ciStats = $ciBuilder->get()->getRowArray();

        // Grafik Pendapatan & Tiket Terjual per Acara
        $chartBuilder = $db->table('events e')
            ->select('e.event_name,
                      COALESCE(SUM(tc.sold_qty), 0) as tickets_sold,
                      COALESCE(SUM(tc.sold_qty * tc.price), 0) as estimated_sales')
            ->join('ticket_categories tc', 'tc.event_id = e.id AND tc.deleted_at IS NULL', 'left')
            ->where('e.deleted_at IS NULL');
        if ($organizerId !== null) {
            $chartBuilder->where('e.organizer_id', $organizerId);
        }
        $salesByEvent = $chartBuilder->groupBy('e.id')->orderBy('tickets_sold', 'DESC')->limit(6)->get()->getResultArray();

        return [
            'total_events'      => (int) $totalEvents,
            'tickets_sold'      => (int) ($tcStats['sold'] ?? 0),
            'tickets_available' => (int) ($tcStats['available'] ?? 0),
            'total_bookings'    => (int) ($bkStats['total_bookings'] ?? 0),
            'paid_bookings'     => (int) ($bkStats['paid_bookings'] ?? 0),
            'total_revenue'     => (float) ($bkStats['total_revenue'] ?? 0),
            'tickets_issued'    => (int) ($ciStats['total_issued'] ?? 0),
            'checked_in_count'  => (int) ($ciStats['checked_in'] ?? 0),
            'sales_by_event'    => $salesByEvent,
        ];
    }

    /**
     * Menghasilkan dataset laporan terstruktur FR-061 s.d. FR-067 untuk Web, PDF, dan Excel/CSV
     */
    public function getReportData(string $type = 'revenue_by_event', ?int $organizerId = null): array
    {
        $db = Database::connect();

        switch ($type) {
            case 'events': // FR-061 Daftar Acara
                $b = $db->table('events e')
                    ->select('e.event_name, ec.category_name, e.event_date, e.venue, e.status, u.name as organizer_name')
                    ->join('event_categories ec', 'ec.id = e.category_id', 'left')
                    ->join('users u', 'u.id = e.organizer_id', 'left')
                    ->where('e.deleted_at IS NULL');
                if ($organizerId !== null) {
                    $b->where('e.organizer_id', $organizerId);
                }
                return [
                    'title'   => 'Laporan Daftar Acara (FR-061)',
                    'headers' => ['Nama Acara', 'Kategori', 'Tanggal', 'Lokasi Venue', 'Penyelenggara', 'Status'],
                    'rows'    => array_map(static fn($r) => [
                        $r['event_name'], $r['category_name'], $r['event_date'], $r['venue'], $r['organizer_name'], strtoupper($r['status'])
                    ], $b->orderBy('e.event_date', 'ASC')->get()->getResultArray()),
                ];

            case 'sales_by_category': // FR-062 & FR-065 Penjualan per Kategori Tiket
                $b = $db->table('ticket_categories tc')
                    ->select('e.event_name, tc.ticket_name, tc.price, tc.quota, tc.reserved_qty, tc.sold_qty, (tc.sold_qty * tc.price) as omset')
                    ->join('events e', 'e.id = tc.event_id', 'inner')
                    ->where('tc.deleted_at IS NULL')
                    ->where('e.deleted_at IS NULL');
                if ($organizerId !== null) {
                    $b->where('e.organizer_id', $organizerId);
                }
                return [
                    'title'   => 'Laporan Penjualan per Kategori Tiket (FR-062 / FR-065)',
                    'headers' => ['Acara', 'Kategori Tiket', 'Harga Satuan', 'Kuota', 'Terjual', 'Sisa', 'Subtotal Penjualan'],
                    'rows'    => array_map(static fn($r) => [
                        $r['event_name'],
                        $r['ticket_name'],
                        'Rp' . number_format((float) $r['price'], 0, ',', '.'),
                        $r['quota'],
                        $r['sold_qty'],
                        (int) $r['quota'] - (int) $r['reserved_qty'] - (int) $r['sold_qty'],
                        'Rp' . number_format((float) $r['omset'], 0, ',', '.'),
                    ], $b->orderBy('e.event_name', 'ASC')->get()->getResultArray()),
                ];

            case 'payments': // FR-063 Transaksi Pembayaran
                $b = $db->table('payments p')
                    ->select('p.payment_reference, b.booking_code, b.customer_name, e.event_name, p.payment_method, p.amount, p.payment_status, p.paid_at')
                    ->join('bookings b', 'b.id = p.booking_id', 'inner')
                    ->join('events e', 'e.id = b.event_id', 'inner');
                if ($organizerId !== null) {
                    $b->where('e.organizer_id', $organizerId);
                }
                return [
                    'title'   => 'Laporan Transaksi Pembayaran (FR-063)',
                    'headers' => ['Ref Pembayaran', 'Kode Booking', 'Pelanggan', 'Acara', 'Metode', 'Nominal', 'Status', 'Waktu Bayar'],
                    'rows'    => array_map(static fn($r) => [
                        $r['payment_reference'],
                        $r['booking_code'],
                        $r['customer_name'],
                        $r['event_name'],
                        $r['payment_method'],
                        'Rp' . number_format((float) $r['amount'], 0, ',', '.'),
                        $r['payment_status'],
                        $r['paid_at'] ?? '-',
                    ], $b->orderBy('p.id', 'DESC')->get()->getResultArray()),
                ];

            case 'attendance': // FR-066 & FR-067 Daftar Peserta & Kehadiran Check-In
                $b = $db->table('e_tickets et')
                    ->select('et.ticket_code, et.attendee_name, et.attendee_email, e.event_name, tc.ticket_name, et.status, ci.checkin_time, u.name as officer_name')
                    ->join('booking_items bi', 'bi.id = et.booking_item_id', 'inner')
                    ->join('ticket_categories tc', 'tc.id = bi.ticket_category_id', 'inner')
                    ->join('bookings b', 'b.id = bi.booking_id', 'inner')
                    ->join('events e', 'e.id = b.event_id', 'inner')
                    ->join('check_ins ci', 'ci.e_ticket_id = et.id AND ci.status = "success"', 'left')
                    ->join('users u', 'u.id = ci.officer_id', 'left');
                if ($organizerId !== null) {
                    $b->where('e.organizer_id', $organizerId);
                }
                return [
                    'title'   => 'Laporan Peserta & Kehadiran Check-In (FR-066 / FR-067)',
                    'headers' => ['Kode E-Ticket', 'Nama Peserta', 'Email', 'Acara', 'Kategori', 'Status Tiket', 'Waktu Check-In', 'Petugas'],
                    'rows'    => array_map(static fn($r) => [
                        $r['ticket_code'],
                        $r['attendee_name'],
                        $r['attendee_email'],
                        $r['event_name'],
                        $r['ticket_name'],
                        $r['status'],
                        $r['checkin_time'] ?? 'Belum Check-in',
                        $r['officer_name'] ?? '-',
                    ], $b->orderBy('et.id', 'DESC')->get()->getResultArray()),
                ];

            case 'revenue_by_event': // FR-064 Pendapatan per Acara (Default)
            default:
                $b = $db->table('events e')
                    ->select('e.event_name, e.event_date,
                              COUNT(DISTINCT CASE WHEN b.status = "Paid" THEN b.id END) as paid_tx,
                              COALESCE(SUM(CASE WHEN b.status = "Paid" THEN b.total_amount ELSE 0 END), 0) as paid_revenue')
                    ->join('bookings b', 'b.event_id = e.id', 'left')
                    ->where('e.deleted_at IS NULL');
                if ($organizerId !== null) {
                    $b->where('e.organizer_id', $organizerId);
                }
                return [
                    'title'   => 'Laporan Pendapatan Terverifikasi per Acara (FR-064)',
                    'headers' => ['Nama Acara', 'Tanggal Pelaksanaan', 'Transaksi Lunas (Paid)', 'Total Pendapatan Terverifikasi'],
                    'rows'    => array_map(static fn($r) => [
                        $r['event_name'],
                        $r['event_date'],
                        $r['paid_tx'] . ' Transaksi',
                        'Rp' . number_format((float) $r['paid_revenue'], 0, ',', '.'),
                    ], $b->groupBy('e.id')->orderBy('paid_revenue', 'DESC')->get()->getResultArray()),
                ];
        }
    }
}
