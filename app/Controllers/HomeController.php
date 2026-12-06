<?php

namespace App\Controllers;

use App\Models\EventModel;

class HomeController extends BaseController
{
    public function index()
    {
        $eventModel = new EventModel();
        $data['events'] = $eventModel->getEventsWithDetails(true);
        return view('home', $data);
    }
}