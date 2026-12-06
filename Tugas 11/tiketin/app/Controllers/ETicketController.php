<?php

namespace App\Controllers;

use App\Libraries\SimplePdfGenerator;
use App\Models\ETicketModel;
use App\Services\QRCodeService;

class ETicketController extends BaseController
{
    public function index(): string
    {
        $userId  = (int) session()->get('user_id');
        $tickets = (new ETicketModel())->getTicketsByUser($userId);
        $qr      = new QRCodeService();

        foreach ($tickets as &$t) {
            $t['qr_svg'] = $qr->renderSvgMatrix($t['qr_token'], 148);
        }

        return view('customer/tickets/index', [
            'title'   => 'E-Ticket Saya & QR Code — TIKETIN',
            'tickets' => $tickets,
        ]);
    }

    public function viewTicket(string $ticketCode)
    {
        $ticket = (new ETicketModel())->getTicketFullDetail($ticketCode);
        if (! $ticket) {
            return redirect()->to('/customer/tickets')->with('error', 'E-Ticket tidak ditemukan.');
        }

        $role = session()->get('role_name');
        if ($role === 'customer' && (int) $ticket['user_id'] !== (int) session()->get('user_id')) {
            return redirect()->to('/customer/tickets')->with('error', 'Anda tidak memiliki izin membuka tiket ini.');
        }

        $ticket['qr_svg'] = (new QRCodeService())->renderSvgMatrix($ticket['qr_token'], 210);

        return view('customer/tickets/print', [
            'title'  => 'E-Ticket ' . $ticket['ticket_code'] . ' — TIKETIN',
            'ticket' => $ticket,
        ]);
    }

    public function downloadPdf(string $ticketCode)
    {
        $ticket = (new ETicketModel())->getTicketFullDetail($ticketCode);
        if (! $ticket) {
            return redirect()->to('/customer/tickets')->with('error', 'E-Ticket tidak ditemukan.');
        }

        $role = session()->get('role_name');
        if ($role === 'customer' && (int) $ticket['user_id'] !== (int) session()->get('user_id')) {
            return redirect()->to('/customer/tickets')->with('error', 'Akses ditolak.');
        }

        $lines = [
            '## INFORMASI ACARA (EVENT DETAILS)',
            'Nama Acara       : ' . $ticket['event_name'],
            'Tanggal & Waktu  : ' . $ticket['event_date'] . ' (' . substr($ticket['start_time'], 0, 5) . ' - ' . substr($ticket['end_time'], 0, 5) . ' WIB)',
            'Lokasi / Venue   : ' . $ticket['venue'],
            'Alamat Lengkap   : ' . $ticket['address'],
            '',
            '## DATA PEMEGANG E-TICKET (ATTENDEE)',
            'Nomor E-Ticket   : ' . $ticket['ticket_code'],
            'Kode Booking     : ' . $ticket['booking_code'],
            'Nama Peserta     : ' . $ticket['attendee_name'],
            'Email Peserta    : ' . $ticket['attendee_email'],
            'Kategori Tiket   : ' . $ticket['ticket_name'],
            'Harga Satuan     : Rp' . number_format((float) $ticket['unit_price'], 0, ',', '.'),
            'Status Validasi  : ' . $ticket['status'] . ($ticket['checkin_time'] ? ' (Check-In: ' . $ticket['checkin_time'] . ')' : ' (Siap Check-In)'),
            'Tanggal Terbit   : ' . $ticket['issued_at'],
            '',
            '## TOKEN KEAMANAN QR CODE (VERIFIKASI GATE OFFICER)',
            'QR Security Token:',
            $ticket['qr_token'],
            '',
            'Ketentuan Penggunaan Tiket:',
            '1. Satu E-Ticket hanya berlaku untuk 1 (satu) peserta dan 1 (satu) kali pemindaian QR Check-In.',
            '2. Tunjukkan QR Code pada halaman My Tickets atau cetakan PDF ini kepada Ticket Officer di pintu masuk.',
            '3. Dilarang membagikan QR Token unik kepada pihak lain untuk mencegah penyalahgunaan tiket.',
        ];

        $pdfBinary = SimplePdfGenerator::generateDocument(
            'TIKETIN - OFFICIAL ELECTRONIC TICKET',
            'Kode Tiket: ' . $ticket['ticket_code'] . ' | Status: ' . strtoupper($ticket['status']),
            $lines
        );

        return $this->response
            ->setHeader('Content-Type', 'application/pdf')
            ->setHeader('Content-Disposition', 'attachment; filename="ETicket_' . $ticket['ticket_code'] . '.pdf"')
            ->setBody($pdfBinary);
    }

    public function adminIndex(): string
    {
        return view('admin/tickets/etickets', [
            'title'   => 'Daftar E-Ticket Diterbitkan — TIKETIN',
            'tickets' => (new ETicketModel())->getAllTicketsForManagement(),
        ]);
    }
}
