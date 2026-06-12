<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        try {
            $totalDocuments = DB::table('documents')->count('id');
        } catch (\Exception $e) {
            $totalDocuments = 0;
        }

        return view('dashboard', [
            'totalDocuments' => $totalDocuments,
            'user' => Auth::user(),
        ]);
    }
}