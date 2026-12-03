<?php

namespace App\Http\Controllers;

use App\Models\Participant;

class ParticipantController extends Controller
{
    /**
     * Menampilkan seluruh data peserta.
     */
    public function index()
    {
        $participants = Participant::orderBy('created_at', 'desc')
            ->get();

        return view('participants.index', compact('participants'));
    }
}
