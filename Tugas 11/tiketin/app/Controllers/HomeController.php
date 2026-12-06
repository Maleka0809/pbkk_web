<?php

namespace App\Controllers;

use App\Models\EventCategoryModel;
use App\Models\EventModel;
use App\Services\BookingService;

class HomeController extends BaseController
{
    public function index(): string
    {
        (new BookingService())->expireOverdueBookings();

        $eventModel    = new EventModel();
        $categoryModel = new EventCategoryModel();

        return view('frontend/home', [
            'title'          => 'TIKETIN — Platform Pemesanan Tiket Acara Online',
            'categories'     => $categoryModel->getCategoriesWithCount(),
            'popularEvents'  => $eventModel->getPublishedEvents(null, null, 'popular', 3),
            'upcomingEvents' => $eventModel->getPublishedEvents(null, null, 'upcoming', 6),
        ]);
    }
}
