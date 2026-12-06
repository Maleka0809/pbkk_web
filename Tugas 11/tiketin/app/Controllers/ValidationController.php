<?php

namespace App\Controllers;

use App\Models\CheckInModel;
use App\Models\ETicketModel;
use App\Models\EventModel;
use App\Models\EventOfficerModel;
use App\Services\QRCodeService;

class ValidationController extends BaseController
{
    public function index(): string
    {
        $role    = (string) session()->get('role_name');
        $userId  = (int) session()->get('user_id');
        $eventId = $this->request->getGet('event_id') ? (int) $this->request->getGet('event_id') : null;

        if ($role === 'officer') {
            $events = (new EventOfficerModel())->getAssignedEvents($userId);
        } elseif ($role === 'organizer') {
            $events = (new EventModel())->getEventsForManagement($userId);
        } else {
            $events = (new EventModel())->getEventsForManagement(null);
        }

        $organizerFilter = ($role === 'organizer') ? $userId : null;
        $sampleTickets   = array_slice((new ETicketModel())->getAllTicketsForManagement($organizerFilter, $eventId), 0, 8);

        return view('officer/scanner', [
            'title'         => 'QR Code Scanner & Validasi Check-In — TIKETIN',
            'portalRole'    => $role,
            'events'        => $events,
            'selectedEvent' => $eventId,
            'sampleTickets' => $sampleTickets,
            'recentScans'   => (new CheckInModel())->getRecentCheckIns($eventId, $organizerFilter, 15),
            'scanResult'    => session()->getFlashdata('scan_result'),
        ]);
    }

    public function scan()
    {
        $tokenOrCode = (string) $this->request->getPost('qr_input');
        $eventId     = $this->request->getPost('event_id') ? (int) $this->request->getPost('event_id') : null;
        $role        = (string) session()->get('role_name');
        $userId      = (int) session()->get('user_id');

        $result = (new QRCodeService())->validateAndCheckIn($tokenOrCode, $userId, $role, $eventId);

        if ($this->request->isAJAX()) {
            return $this->response->setJSON($result);
        }

        return redirect()->back()
            ->with('scan_result', $result)
            ->with($result['valid'] ? 'success' : 'error', $result['message']);
    }
}
