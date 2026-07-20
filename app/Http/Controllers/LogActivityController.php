<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog; // Menggunakan model ActivityLog Anda
use Illuminate\Http\Request;

class LogActivityController extends Controller
{
    public function index()
    {
        // Mengambil data log terbaru dan melakukan paginate
        $logs = ActivityLog::latest()->paginate(15);

        return view('admin.log_activity', compact('logs'));
    }
}
