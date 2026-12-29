<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\Kategori;
use Illuminate\Support\Facades\Schema;

class BerandaController extends Controller
{
    public function index()
    {
        $kategoris = Kategori::all();

        $event = Event::with('kategori')
            ->when(Schema::hasColumn('event', 'status'), function ($query) {
                $query->where('status', 'disetujui');
            })
            ->latest()
            ->get();

        return view('beranda', compact('kategoris', 'event'));
    }
}