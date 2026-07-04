<?php

namespace App\Http\Controllers;

use App\Models\Audit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class AuditController extends Controller
{
    public function index(Request $request)
    {
        $query = Audit::with(['creator']);
        
        // Filter by status if provided
        if ($request->has('status') && $request->status !== 'all') {
            $query->where('status', $request->status);
        }
        
        // Order by newest first (created_at DESC)
        $audits = $query->orderBy('created_at', 'desc')
            ->paginate(15)
            ->withQueryString();

        return view('audits.index', compact('audits'));
    }

    /**
     * AJAX search for audits
     */
    public function search(Request $request)
    {
        $searchTerm = $request->get('search', '');
        $status = $request->get('status', 'all');
        
        $query = Audit::with(['creator']);
        
        // Apply status filter
        if ($status !== 'all') {
            $query->where('status', $status);
        }
        
        // Apply search filter
        if (!empty($searchTerm)) {
            $query->where(function($q) use ($searchTerm) {
                $q->where('title', 'ILIKE', "%{$searchTerm}%")
                  ->orWhere('description', 'ILIKE', "%{$searchTerm}%")
                  ->orWhere('type', 'ILIKE', "%{$searchTerm}%")
                  ->orWhere('auditor', 'ILIKE', "%{$searchTerm}%")
                  ->orWhere('findings', 'ILIKE', "%{$searchTerm}%");
            });
        }
        
        $audits = $query->orderBy('created_at', 'desc')->get();
        
        return response()->json([
            'success' => true,
            'audits' => $audits->map(function($audit) {
                return [
                    'id' => $audit->id,
                    'title' => $audit->title,
                    'description' => $audit->description,
                    'status' => $audit->status,
                    'type' => $audit->type,
                    'audit_date' => $audit->audit_date->format('d F Y'),
                    'auditor' => $audit->auditor,
                    'show_url' => route('audits.show', $audit),
                    'edit_url' => route('audits.edit', $audit),
                    'delete_url' => route('audits.destroy', $audit),
                ];
            })
        ]);
    }

    /**
     * Show audit details
     */
    public function show(Audit $audit)
    {
        $audit->load(['creator']);
        return view('audits.show', compact('audit'));
    }

    public function create()
    {
        if (!Auth::user()->isAdmin()) {
            abort(403, 'Hanya Admin yang dapat membuat audit.');
        }

        return view('audits.create');
    }

    public function store(Request $request)
    {
        if (!Auth::user()->isAdmin()) {
            abort(403);
        }

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'type' => 'required|in:internal,external,surveillance',
            'status' => 'required|in:scheduled,in-progress,completed,missing',
            'audit_date' => 'required|date',
            'auditor' => 'nullable|string|max:255',
            'findings' => 'nullable|string',
            'file' => 'nullable|file|mimes:pdf,doc,docx,xls,xlsx,jpg,jpeg,png|max:10240', // 10MB max
        ]);

        $validated['created_by'] = Auth::id();

        // Handle file upload
        if ($request->hasFile('file')) {
            $file = $request->file('file');
            $filename = time() . '_' . $file->getClientOriginalName();
            $path = $file->storeAs('audit-findings', $filename, 'public');
            $validated['file_path'] = $path;
        }

        Audit::create($validated);

        return redirect()->route('audits.index')
            ->with('success', 'Audit berhasil ditambahkan.');
    }

    public function edit(Request $request, Audit $audit)
    {
        if (!Auth::user()->isAdmin()) {
            abort(403);
        }

        // Store previous URL for back button
        if ($request->headers->get('referer')) {
            session(['audit_previous_url' => $request->headers->get('referer')]);
        }

        return view('audits.edit', compact('audit'));
    }

    public function update(Request $request, Audit $audit)
    {
        if (!Auth::user()->isAdmin()) {
            abort(403);
        }

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'type' => 'required|in:internal,external,surveillance',
            'status' => 'required|in:scheduled,in-progress,completed,missing',
            'audit_date' => 'required|date',
            'auditor' => 'nullable|string|max:255',
            'findings' => 'nullable|string',
            'file' => 'nullable|file|mimes:pdf,doc,docx,xls,xlsx,jpg,jpeg,png|max:10240', // 10MB max
        ]);

        // Handle file removal (checkbox sends "1" as string)
        if ($request->has('remove_file') && $request->remove_file == '1') {
            $audit->deleteFile();
            $validated['file_path'] = null;
        }

        // Handle new file upload
        if ($request->hasFile('file')) {
            // Delete old file if exists
            $audit->deleteFile();
            
            $file = $request->file('file');
            $filename = time() . '_' . $file->getClientOriginalName();
            $path = $file->storeAs('audit-findings', $filename, 'public');
            $validated['file_path'] = $path;
        }

        $audit->update($validated);

        // Redirect back to where user came from
        $referer = session('audit_previous_url', route('audits.index'));
        if (str_contains($referer, 'proses-bisnis')) {
            return redirect()->route('proses.bisnis')
                ->with('success', 'Audit berhasil diperbarui.');
        }

        return redirect()->route('audits.index')
            ->with('success', 'Audit berhasil diperbarui.');
    }

    public function destroy(Audit $audit)
    {
        if (!Auth::user()->isAdmin()) {
            abort(403);
        }

        // Delete associated file
        $audit->deleteFile();
        
        $audit->delete();

        return redirect()->route('audits.index')
            ->with('success', 'Audit berhasil dihapus.');
    }

    /**
     * Download audit findings file
     */
    public function download(Audit $audit)
    {
        if (!$audit->hasFile()) {
            return redirect()->back()->with('error', 'File tidak ditemukan.');
        }

        return Storage::disk('public')->download($audit->file_path, $audit->getFileName());
    }

    /**
     * Display archived (completed) audits - admin only
     */
    public function archived(Request $request)
    {
        if (!Auth::user()->isAdmin()) {
            abort(403, 'Hanya Admin yang dapat melihat arsip audit.');
        }

        $audits = Audit::with(['creator'])
            ->where('status', 'completed')
            ->orderBy('audit_date', 'desc')
            ->paginate(15);

        return view('audits.archived', compact('audits'));
    }
}
