<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class RelasiController extends Controller
{
    public function oneToMany()
    {
        $data = User::with('pesanan')->get();
        // dd($data);
        return view('relasi.one_to_many', compact('data'));
    }

    public function manyToMany()
    {
        $data = User::with('komunitas_user')->get();
        #dd($data);
        return view('relasi.many_to_many', compact('data'));
    }
}
