<?php

namespace App\Controllers;

use App\Models\ActivityLogModel;
use App\Models\EventModel;
use App\Models\TicketCategoryModel;

class TicketController extends BaseController
{
    public function index(): string
    {
        $isOrganizer = (session()->get('role_name') === 'organizer');
        $organizerId = $isOrganizer ? (int) session()->get('user_id') : null;
        $routeBase   = $isOrganizer ? 'organizer' : 'admin';

        $ticketModel = new TicketCategoryModel();
        $eventModel  = new EventModel();

        return view('admin/tickets/index', [
            'title'            => 'Manajemen Kategori Tiket & Kuota — TIKETIN',
            'ticketCategories' => $ticketModel->getAllWithEvent($organizerId),
            'events'           => $eventModel->getEventsForManagement($organizerId),
            'routeBase'        => $routeBase,
        ]);
    }

    public function store()
    {
        $isOrganizer = (session()->get('role_name') === 'organizer');
        $routeBase   = $isOrganizer ? 'organizer' : 'admin';

        $rules = [
            'event_id'      => 'required|is_natural_no_zero',
            'ticket_name'   => 'required|min_length[2]|max_length[100]',
            'price'         => 'required|numeric|greater_than_equal_to[0]',
            'quota'         => 'required|is_natural_no_zero',
            'max_per_order' => 'required|is_natural_no_zero',
            'sale_start'    => 'required',
            'sale_end'      => 'required',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $eventId = (int) $this->request->getPost('event_id');
        $event   = (new EventModel())->find($eventId);
        if (! $event || ($isOrganizer && (int) $event['organizer_id'] !== (int) session()->get('user_id'))) {
            return redirect()->back()->with('error', 'Acara tidak valid atau bukan kewenangan Anda.');
        }

        (new TicketCategoryModel())->insert([
            'event_id'      => $eventId,
            'ticket_name'   => trim((string) $this->request->getPost('ticket_name')),
            'price'         => (float) $this->request->getPost('price'),
            'quota'         => (int) $this->request->getPost('quota'),
            'reserved_qty'  => 0,
            'sold_qty'      => 0,
            'max_per_order' => (int) $this->request->getPost('max_per_order'),
            'sale_start'    => str_replace('T', ' ', (string) $this->request->getPost('sale_start')) . ':00',
            'sale_end'      => str_replace('T', ' ', (string) $this->request->getPost('sale_end')) . ':00',
            'status'        => 'active',
        ]);

        (new ActivityLogModel())->record((int) session()->get('user_id'), 'CREATE_TICKET_CAT', 'Menambah kategori tiket ' . $this->request->getPost('ticket_name'));

        return redirect()->to("/{$routeBase}/ticket-categories")->with('success', 'Kategori tiket berhasil ditambahkan.');
    }

    public function toggleStatus(int $id)
    {
        $model = new TicketCategoryModel();
        $row   = $model->find($id);
        if (! $row) {
            return redirect()->back()->with('error', 'Kategori tiket tidak ditemukan.');
        }

        $next = ($row['status'] === 'active') ? 'inactive' : 'active';
        $model->update($id, ['status' => $next]);

        return redirect()->back()->with('success', "Status kategori tiket {$row['ticket_name']} diubah menjadi {$next}.");
    }

    public function delete(int $id)
    {
        $model = new TicketCategoryModel();
        $row   = $model->find($id);
        if (! $row) {
            return redirect()->back()->with('error', 'Kategori tiket tidak ditemukan.');
        }

        if ((int) $row['sold_qty'] > 0 || (int) $row['reserved_qty'] > 0) {
            return redirect()->back()->with('error', 'Kategori tiket yang sudah memiliki transaksi tidak dapat dihapus, gunakan fitur Nonaktifkan.');
        }

        $model->delete($id);
        return redirect()->back()->with('success', 'Kategori tiket berhasil dihapus.');
    }
}
