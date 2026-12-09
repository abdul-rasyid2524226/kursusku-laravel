<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use Illuminate\Support\Facades\Auth;

class AuditLogController extends Controller
{
    public function index()
    {
        abort_unless(Auth::user()->role === 'admin', 403);

        $logs = AuditLog::latest()->paginate(20);

        return view('audit-logs.index', compact('logs'));
    }
}
