<?php

namespace App\Controllers;

use App\Models\ActivityLogModel;
use App\Models\EventCategoryModel;
use App\Models\EventModel;
use App\Models\TicketCategoryModel;
use App\Models\UserModel;

class EventController extends BaseController
{
    public function index(): string
    {
        $categoryId = $this->request->getGet('category') ? (int) $this->request->getGet('category') : null;
        $keyword    = $this->request->getGet('q');
        $sort       = (string) ($this->request->getGet('sort') ?: 'upcoming');

        $eventModel    = new EventModel();
        $categoryModel = new EventCategoryModel();

        return view('frontend/events/index', [
            'title'          => 'Jelajahi Acara & Tiket — TIKETIN',
            'events'         => $eventModel->getPublishedEvents($categoryId, $keyword, $sort),
            'categories'     => $categoryModel->getCategoriesWithCount(),
            'selectedCat'    => $categoryId,
            'keyword'        => $keyword,
            'selectedSort'   => $sort,
        ]);
    }

    public function show(string $slug)
    {
        $eventModel  = new EventModel();
        $ticketModel = new TicketCategoryModel();

        $event = $eventModel->getEventDetailBySlug($slug);
        if (! $event || $event['status'] !== 'published') {
            return redirect()->to('/events')->with('error', 'Acara tidak ditemukan atau belum dipublikasikan.');
        }

        return view('frontend/events/show', [
            'title'            => $event['event_name'] . ' — TIKETIN',
            'event'            => $event,
            'ticketCategories' => $ticketModel->getByEvent((int) $event['id'], true),
            'adminFee'         => (float) env('tiketin.adminFee', 5000),
        ]);
    }

    public function adminIndex(): string
    {
        $isOrganizer = (session()->get('role_name') === 'organizer');
        $organizerId = $isOrganizer ? (int) session()->get('user_id') : null;
        $keyword     = $this->request->getGet('q');

        $eventModel = new EventModel();

        return view('admin/events/index', [
            'title'      => 'Manajemen Acara (Events) — TIKETIN',
            'events'     => $eventModel->getEventsForManagement($organizerId, $keyword),
            'keyword'    => $keyword,
            'routeBase'  => $isOrganizer ? 'organizer' : 'admin',
        ]);
    }

    public function create(): string
    {
        $isOrganizer   = (session()->get('role_name') === 'organizer');
        $categoryModel = new EventCategoryModel();
        $userModel     = new UserModel();

        return view('admin/events/form', [
            'title'      => 'Tambah Acara Baru — TIKETIN',
            'event'      => null,
            'categories' => $categoryModel->findAll(),
            'organizers' => $userModel->getUsersWithRole(null, 'organizer'),
            'routeBase'  => $isOrganizer ? 'organizer' : 'admin',
        ]);
    }

    public function store()
    {
        $isOrganizer = (session()->get('role_name') === 'organizer');
        $routeBase   = $isOrganizer ? 'organizer' : 'admin';

        $rules = [
            'event_name'  => 'required|min_length[5]|max_length[200]',
            'category_id' => 'required|is_natural_no_zero',
            'event_date'  => 'required|valid_date',
            'start_time'  => 'required',
            'end_time'    => 'required',
            'venue'       => 'required|min_length[3]|max_length[180]',
            'address'     => 'required|min_length[5]',
            'status'      => 'required|in_list[draft,published,archived]',
        ];

        $posterFile = $this->request->getFile('poster');
        if ($posterFile && $posterFile->isValid() && ! $posterFile->hasMoved()) {
            $rules['poster'] = 'uploaded[poster]|max_size[poster,3072]|mime_in[poster,image/jpeg,image/png,image/webp,image/svg+xml]';
        }

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $posterName = 'poster-default.svg';
        if ($posterFile && $posterFile->isValid() && ! $posterFile->hasMoved()) {
            $uploadDir = FCPATH . 'uploads/posters/';
            if (! is_dir($uploadDir)) {
                mkdir($uploadDir, 0775, true);
            }
            $posterName = $posterFile->getRandomName();
            $posterFile->move($uploadDir, $posterName);
        }

        $title       = trim((string) $this->request->getPost('event_name'));
        $slug        = url_title($title, '-', true) . '-' . substr(bin2hex(random_bytes(2)), 0, 4);
        $organizerId = $isOrganizer
            ? (int) session()->get('user_id')
            : (int) ($this->request->getPost('organizer_id') ?: session()->get('user_id'));

        $eventModel = new EventModel();
        $eventId = $eventModel->insert([
            'organizer_id' => $organizerId,
            'category_id'  => (int) $this->request->getPost('category_id'),
            'event_name'   => $title,
            'slug'         => $slug,
            'description'  => trim((string) $this->request->getPost('description')),
            'poster'       => $posterName,
            'event_date'   => $this->request->getPost('event_date'),
            'start_time'   => $this->request->getPost('start_time'),
            'end_time'     => $this->request->getPost('end_time'),
            'venue'        => trim((string) $this->request->getPost('venue')),
            'address'      => trim((string) $this->request->getPost('address')),
            'status'       => $this->request->getPost('status'),
        ]);

        // Opsional: buat kategori tiket awal jika diisi bersamaan pada form acara
        $initTicketName = trim((string) $this->request->getPost('init_ticket_name'));
        if ($initTicketName !== '' && $eventId) {
            (new TicketCategoryModel())->insert([
                'event_id'      => (int) $eventId,
                'ticket_name'   => $initTicketName,
                'price'         => (float) $this->request->getPost('init_ticket_price'),
                'quota'         => max(1, (int) $this->request->getPost('init_ticket_quota')),
                'reserved_qty'  => 0,
                'sold_qty'      => 0,
                'max_per_order' => 5,
                'sale_start'    => date('Y-m-d 00:00:00'),
                'sale_end'      => $this->request->getPost('event_date') . ' 23:59:59',
                'status'        => 'active',
            ]);
        }

        (new ActivityLogModel())->record((int) session()->get('user_id'), 'CREATE_EVENT', "Menambahkan acara baru: {$title}.");

        return redirect()->to("/{$routeBase}/events")->with('success', 'Acara baru berhasil disimpan.');
    }

    public function edit(int $id)
    {
        $isOrganizer = (session()->get('role_name') === 'organizer');
        $routeBase   = $isOrganizer ? 'organizer' : 'admin';

        $eventModel = new EventModel();
        $event      = $eventModel->find($id);

        if (! $event || ($isOrganizer && (int) $event['organizer_id'] !== (int) session()->get('user_id'))) {
            return redirect()->to("/{$routeBase}/events")->with('error', 'Acara tidak ditemukan atau bukan kewenangan Anda.');
        }

        return view('admin/events/form', [
            'title'      => 'Edit Informasi Acara — TIKETIN',
            'event'      => $event,
            'categories' => (new EventCategoryModel())->findAll(),
            'organizers' => (new UserModel())->getUsersWithRole(null, 'organizer'),
            'routeBase'  => $routeBase,
        ]);
    }

    public function update(int $id)
    {
        $isOrganizer = (session()->get('role_name') === 'organizer');
        $routeBase   = $isOrganizer ? 'organizer' : 'admin';

        $eventModel = new EventModel();
        $event      = $eventModel->find($id);

        if (! $event || ($isOrganizer && (int) $event['organizer_id'] !== (int) session()->get('user_id'))) {
            return redirect()->to("/{$routeBase}/events")->with('error', 'Akses ditolak.');
        }

        $data = [
            'category_id' => (int) $this->request->getPost('category_id'),
            'event_name'  => trim((string) $this->request->getPost('event_name')),
            'description' => trim((string) $this->request->getPost('description')),
            'event_date'  => $this->request->getPost('event_date'),
            'start_time'  => $this->request->getPost('start_time'),
            'end_time'    => $this->request->getPost('end_time'),
            'venue'       => trim((string) $this->request->getPost('venue')),
            'address'     => trim((string) $this->request->getPost('address')),
            'status'      => $this->request->getPost('status'),
        ];

        if (! $isOrganizer && $this->request->getPost('organizer_id')) {
            $data['organizer_id'] = (int) $this->request->getPost('organizer_id');
        }

        $posterFile = $this->request->getFile('poster');
        if ($posterFile && $posterFile->isValid() && ! $posterFile->hasMoved()) {
            $mime = $posterFile->getMimeType();
            if (in_array($mime, ['image/jpeg', 'image/png', 'image/webp', 'image/svg+xml'], true)) {
                $newName = $posterFile->getRandomName();
                $posterFile->move(FCPATH . 'uploads/posters/', $newName);
                $data['poster'] = $newName;
            }
        }

        $eventModel->update($id, $data);
        (new ActivityLogModel())->record((int) session()->get('user_id'), 'UPDATE_EVENT', "Memperbarui acara #{$id}: {$data['event_name']}.");

        return redirect()->to("/{$routeBase}/events")->with('success', 'Data acara berhasil diperbarui.');
    }

    public function delete(int $id)
    {
        $eventModel = new EventModel();
        $event      = $eventModel->find($id);
        if (! $event) {
            return redirect()->back()->with('error', 'Acara tidak ditemukan.');
        }

        // Soft delete sesuai PRD 8.3 agar histori transaksi tetap terjaga
        $eventModel->update($id, ['status' => 'archived']);
        $eventModel->delete($id);

        (new ActivityLogModel())->record((int) session()->get('user_id'), 'ARCHIVE_EVENT', "Mengarsipkan (soft delete) acara: {$event['event_name']}.");

        return redirect()->to('/admin/events')->with('success', 'Acara berhasil diarsipkan (soft delete) demi menjaga histori transaksi.');
    }

    public function categories(): string
    {
        return view('admin/categories/index', [
            'title'      => 'Kategori Acara — TIKETIN',
            'categories' => (new EventCategoryModel())->getCategoriesWithCount(),
        ]);
    }

    public function storeCategory()
    {
        $name = trim((string) $this->request->getPost('category_name'));
        if (strlen($name) < 3) {
            return redirect()->back()->with('error', 'Nama kategori minimal 3 karakter.');
        }

        (new EventCategoryModel())->insert([
            'category_name' => $name,
            'slug'          => url_title($name, '-', true) . '-' . substr(bin2hex(random_bytes(2)), 0, 3),
            'icon'          => trim((string) ($this->request->getPost('icon') ?: 'bi-calendar-event')),
            'description'   => trim((string) $this->request->getPost('description')),
        ]);

        return redirect()->to('/admin/categories')->with('success', 'Kategori acara baru berhasil ditambahkan.');
    }

    public function deleteCategory(int $id)
    {
        $eventCount = (new EventModel())->where('category_id', $id)->countAllResults();
        if ($eventCount > 0) {
            return redirect()->back()->with('error', "Kategori tidak dapat dihapus karena masih digunakan oleh {$eventCount} acara.");
        }

        (new EventCategoryModel())->delete($id);
        return redirect()->to('/admin/categories')->with('success', 'Kategori acara berhasil dihapus.');
    }
}
