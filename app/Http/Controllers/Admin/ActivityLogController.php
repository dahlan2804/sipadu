<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ActivityLogController extends Controller
{
    public function index(Request $request): View
    {
        $logs = ActivityLog::with('user')
            ->when($request->filled('search'), function ($q) use ($request) {
                $search = (string) $request->string('search');
                $q->where(fn ($inner) => $inner->where('aksi', 'like', "%{$search}%")
                    ->orWhere('deskripsi', 'like', "%{$search}%")
                    ->orWhereHas('user', fn ($u) => $u->where('name', 'like', "%{$search}%")));
            })
            ->when($request->filled('dari'), fn ($q) => $q->whereDate('created_at', '>=', $request->input('dari')))
            ->when($request->filled('sampai'), fn ($q) => $q->whereDate('created_at', '<=', $request->input('sampai')))
            ->latest()
            ->paginate(20)
            ->withQueryString();

        return view('admin.activity.index', [
            'logs' => $logs,
            'filters' => $request->only(['search', 'dari', 'sampai']),
        ]);
    }
}
