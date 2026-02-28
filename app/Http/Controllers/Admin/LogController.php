<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Log;
use Illuminate\Http\Request;

class LogController extends Controller
{
    public function index()
    {
        $logs = Log::latest()->paginate(20);
        return view('admin.logs.index', compact('logs'));
    }

    public function show(Log $log)
    {
        return view('admin.logs.show', compact('log'));
    }
}
