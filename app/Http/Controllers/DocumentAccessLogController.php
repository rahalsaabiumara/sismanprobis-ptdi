<?php

namespace App\Http\Controllers;

use App\Models\DocumentAccessLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DocumentAccessLogController extends Controller
{
    /**
     * Display document access logs (master admin only)
     */
    public function index(Request $request)
    {
        $user = Auth::user();
        
        // Only master admin can view logs
        if (!$user->isMaster()) {
            abort(403, 'Anda tidak memiliki akses untuk melihat log dokumen.');
        }
        
        $query = DocumentAccessLog::with(['document', 'user'])
            ->orderBy('created_at', 'desc');
        
        // Filter by user
        if ($request->has('user_id') && $request->user_id != '') {
            $query->where('user_id', $request->user_id);
        }
        
        // Filter by document
        if ($request->has('document_id') && $request->document_id != '') {
            $query->where('document_id', $request->document_id);
        }
        
        // Filter by action
        if ($request->has('action') && $request->action != '') {
            $query->where('action', $request->action);
        }
        
        // Filter by date range
        if ($request->has('date_from') && $request->date_from != '') {
            $query->whereDate('created_at', '>=', $request->date_from);
        }
        
        if ($request->has('date_to') && $request->date_to != '') {
            $query->whereDate('created_at', '<=', $request->date_to);
        }
        
        $logs = $query->paginate(50);
        
        // Get all users for filter
        $users = \App\Models\User::orderBy('name')->get();
        
        return view('document-access-logs.index', compact('logs', 'users', 'user'));
    }

    /**
     * Export logs to CSV
     */
    public function export(Request $request)
    {
        $user = Auth::user();
        
        // Only master admin can export logs
        if (!$user->isMaster()) {
            abort(403, 'Anda tidak memiliki akses untuk export log dokumen.');
        }
        
        $query = DocumentAccessLog::with(['document', 'user'])
            ->orderBy('created_at', 'desc');
        
        // Apply same filters as index
        if ($request->has('user_id') && $request->user_id != '') {
            $query->where('user_id', $request->user_id);
        }
        
        if ($request->has('document_id') && $request->document_id != '') {
            $query->where('document_id', $request->document_id);
        }
        
        if ($request->has('action') && $request->action != '') {
            $query->where('action', $request->action);
        }
        
        if ($request->has('date_from') && $request->date_from != '') {
            $query->whereDate('created_at', '>=', $request->date_from);
        }
        
        if ($request->has('date_to') && $request->date_to != '') {
            $query->whereDate('created_at', '<=', $request->date_to);
        }
        
        $logs = $query->get();
        
        $filename = 'document-access-logs-' . date('Y-m-d-His') . '.csv';
        
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ];
        
        $callback = function() use ($logs) {
            $file = fopen('php://output', 'w');
            
            // Header row
            fputcsv($file, ['Tanggal', 'Waktu', 'User', 'Email', 'Dokumen', 'Kategori', 'Aksi', 'IP Address']);
            
            // Data rows
            foreach ($logs as $log) {
                fputcsv($file, [
                    $log->created_at->format('Y-m-d'),
                    $log->created_at->format('H:i:s'),
                    $log->user->name ?? '-',
                    $log->user->email ?? '-',
                    $log->document->title ?? '-',
                    $log->document->category_name ?? '-',
                    ucfirst($log->action),
                    $log->ip_address ?? '-',
                ]);
            }
            
            fclose($file);
        };
        
        return response()->stream($callback, 200, $headers);
    }
}
