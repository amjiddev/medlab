<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use Illuminate\Http\Request;

class ActivityLogController extends Controller
{
    public function index(Request $request)
    {
        // Search and Filters
        $search = $request->input('search');
        $action = $request->input('action');
        $module = $request->input('module');
        $dateFrom = $request->input('date_from');
        $dateTo = $request->input('date_to');

        // Per Page Selection
        $perPage = (int) $request->input('per_page', 10);

        // Allow only 10, 25, 50, 100
        if (!in_array($perPage, [10, 25, 50, 100], true)) {
            $perPage = 10;
        }

        // Activity Logs Query
        $activities = ActivityLog::query()
            ->with('user')

            // Search
            ->when($search, function ($query, $search) {
                $query->where(function ($q) use ($search) {

                    $q->where('description', 'like', "%{$search}%")
                        ->orWhere('ip_address', 'like', "%{$search}%")

                        ->orWhereHas('user', function ($userQuery) use ($search) {
                            $userQuery->where('name', 'like', "%{$search}%")
                                ->orWhere('email', 'like', "%{$search}%");
                        });

                });
            })

            // Action Filter
            ->when($action, function ($query, $action) {
                $query->where('action', $action);
            })

            // Module Filter
            ->when($module, function ($query, $module) {
                $query->where('module', $module);
            })

            // From Date Filter
            ->when($dateFrom, function ($query, $dateFrom) {
                $query->whereDate('created_at', '>=', $dateFrom);
            })

            // To Date Filter
            ->when($dateTo, function ($query, $dateTo) {
                $query->whereDate('created_at', '<=', $dateTo);
            })

            // Latest Activities First
            ->latest()

            // Dynamic Pagination
            ->paginate($perPage)

            // Preserve Search and Filters in Pagination URLs
            ->withQueryString();

        // Available Actions
        $actions = ActivityLog::query()
            ->whereNotNull('action')
            ->distinct()
            ->orderBy('action')
            ->pluck('action');

        // Available Modules
        $modules = ActivityLog::query()
            ->whereNotNull('module')
            ->distinct()
            ->orderBy('module')
            ->pluck('module');

        // Return View
        return view('activity-logs.index', compact(
            'activities',
            'search',
            'action',
            'module',
            'dateFrom',
            'dateTo',
            'actions',
            'modules',
            'perPage'
        ));
    }
}
