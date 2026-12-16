<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;

class ParticipantRecapController extends Controller
{
    public function index()
    {

        return view('view_data.participant_recap.index');
    }
}
