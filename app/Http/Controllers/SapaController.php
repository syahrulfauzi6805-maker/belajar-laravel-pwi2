<?php

namespace App\Http\Controllers;

class SapaController extends Controller
{
    public function index()
    {
        $nama = 'Syahrul Fauzi';

        return view('pages.sapa', [
            'nama' => $nama,
        ]);
    }
}
