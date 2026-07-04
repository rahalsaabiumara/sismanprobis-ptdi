<?php

namespace App\Http\Controllers;

use App\Models\Document;
use App\Models\DocumentView;
use App\Models\DocumentAccessLog;
use App\Services\PdfWatermarkService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class DocumentController extends Controller
{
    /**
     * Display documents by category
     */
    public function index(Request $request, string $category)
    {
        $user = Auth::user();

        // Check if user can read this category
        if (!$user->canRead($category)) {
            abort(403, 'Anda tidak memiliki akses untuk membaca dokumen ini.');
        }

        // Get documents with optional search and document_type filter
        $query = Document::byCategory($category)
            ->active()
            ->with(['creator', 'updater']);

        // Apply document type filter
        if ($request->has('document_type') && $request->document_type != '') {
            $query->byDocumentType($request->document_type);
        }

        // Apply search filter if present
        if ($request->has('search') && $request->search != '') {
            $searchTerm = $request->search;
            $query->where(function($q) use ($searchTerm) {
                $q->where('title', 'ILIKE', '%' . $searchTerm . '%')
                  ->orWhere('document_number', 'ILIKE', '%' . $searchTerm . '%')
                  ->orWhere('content', 'ILIKE', '%' . $searchTerm . '%');
            });
        }

        $documents = $query->orderBy('created_at', 'desc')->paginate(15);

        // Get category info
        $categoryInfo = $this->getCategoryInfo($category);
        
        // Get available document types for this category
        $documentTypes = Document::getDocumentTypesForCategory($category);
        $documentTypeNames = Document::getDocumentTypeDisplayNames();

        return view('documents.index', compact('documents', 'category', 'categoryInfo', 'user', 'documentTypes', 'documentTypeNames'));
    }

    /**
     * Show a specific document and track view
     */
    public function show(string $category, Document $document)
    {
        $user = Auth::user();

        if (!$user->canRead($category) || $document->category !== $category) {
            abort(403, 'Anda tidak memiliki akses untuk membaca dokumen ini.');
        }

        // Record document view (legacy)
        DocumentView::recordView($document->id, $user->id);
        
        // Log document access (new system)
        DocumentAccessLog::logAccess($document->id, $user->id, 'view');

        $categoryInfo = $this->getCategoryInfo($category);

        return view('documents.show', compact('document', 'category', 'categoryInfo', 'user'));
    }

    /**
     * Show the form for creating a new document
     */
    public function create(string $category)
    {
        $user = Auth::user();

        if (!$user->canManage($category)) {
            abort(403, 'Anda tidak memiliki akses untuk membuat dokumen ini.');
        }

        $categoryInfo = $this->getCategoryInfo($category);
        
        // Get available document types for this category
        $documentTypes = Document::getDocumentTypesForCategory($category);
        $documentTypeNames = Document::getDocumentTypeDisplayNames();

        return view('documents.create', compact('category', 'categoryInfo', 'documentTypes', 'documentTypeNames'));
    }

    /**
     * Store a newly created document
     */
    public function store(Request $request, string $category)
    {
        $user = Auth::user();

        if (!$user->canManage($category)) {
            abort(403, 'Anda tidak memiliki akses untuk membuat dokumen ini.');
        }

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'document_type' => 'required|string|max:100',
            'document_number' => 'required|string|max:100',
            'version' => 'required|string|max:50',
            'content' => 'required|string',
            'effective_date' => 'required|date',
            'file' => 'required|file|mimes:pdf,doc,docx,xls,xlsx|max:10240',
            'status' => 'required|in:active,inactive',
            'organisasi' => 'nullable|string|max:255',
            'divisi' => 'nullable|string|max:255',
            'subject' => 'nullable|string|max:255',
            'sub_subject' => 'nullable|string|max:255',
            'remark' => 'nullable|string',
        ]);

        // Handle file upload
        $filePath = null;
        if ($request->hasFile('file')) {
            $filePath = $request->file('file')->store('documents/' . $category, 'public');
        }

        $categoryInfo = $this->getCategoryInfo($category);

        Document::create([
            'title' => $validated['title'],
            'category' => $category,
            'section' => $categoryInfo['section'],
            'document_type' => $validated['document_type'] ?? null,
            'document_number' => $validated['document_number'] ?? null,
            'version' => $validated['version'],
            'content' => $validated['content'] ?? null,
            'file_path' => $filePath,
            'status' => $validated['status'],
            'effective_date' => $validated['effective_date'] ?? null,
            'organisasi' => $validated['organisasi'] ?? null,
            'divisi' => $validated['divisi'] ?? null,
            'subject' => $validated['subject'] ?? null,
            'sub_subject' => $validated['sub_subject'] ?? null,
            'remark' => $validated['remark'] ?? null,
            'created_by' => $user->id,
            'updated_by' => $user->id,
        ]);

        return redirect()->route('documents.index', $category)
            ->with('success', 'Dokumen berhasil dibuat.');
    }

    /**
     * Show the form for editing a document
     */
    public function edit(string $category, Document $document)
    {
        $user = Auth::user();

        if (!$user->canManage($category) || $document->category !== $category) {
            abort(403, 'Anda tidak memiliki akses untuk mengedit dokumen ini.');
        }

        $categoryInfo = $this->getCategoryInfo($category);
        
        // Get available document types for this category
        $documentTypes = Document::getDocumentTypesForCategory($category);
        $documentTypeNames = Document::getDocumentTypeDisplayNames();

        return view('documents.edit', compact('document', 'category', 'categoryInfo', 'documentTypes', 'documentTypeNames'));
    }

    /**
     * Update the specified document
     */
    public function update(Request $request, string $category, Document $document)
    {
        $user = Auth::user();

        if (!$user->canManage($category) || $document->category !== $category) {
            abort(403, 'Anda tidak memiliki akses untuk mengedit dokumen ini.');
        }

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'document_type' => 'required|string|max:100',
            'document_number' => 'required|string|max:100',
            'version' => 'required|string|max:50',
            'content' => 'required|string',
            'effective_date' => 'required|date',
            'file' => 'nullable|file|mimes:pdf,doc,docx,xls,xlsx|max:10240',
            'status' => 'required|in:active,inactive',
            'organisasi' => 'nullable|string|max:255',
            'divisi' => 'nullable|string|max:255',
            'subject' => 'nullable|string|max:255',
            'sub_subject' => 'nullable|string|max:255',
            'remark' => 'nullable|string',
        ]);

        // Handle file upload
        if ($request->hasFile('file')) {
            // Delete old file
            if ($document->file_path) {
                Storage::disk('public')->delete($document->file_path);
            }
            $validated['file_path'] = $request->file('file')->store('documents/' . $category, 'public');
        }

        $validated['updated_by'] = $user->id;

        $document->update($validated);

        return redirect()->route('documents.index', $category)
            ->with('success', 'Dokumen berhasil diperbarui.');
    }

    /**
     * Remove the specified document
     */
    public function destroy(string $category, Document $document)
    {
        $user = Auth::user();

        if (!$user->canManage($category) || $document->category !== $category) {
            abort(403, 'Anda tidak memiliki akses untuk menghapus dokumen ini.');
        }

        // Delete file if exists
        if ($document->file_path) {
            Storage::disk('public')->delete($document->file_path);
        }

        $document->delete();

        return redirect()->route('documents.index', $category)
            ->with('success', 'Dokumen berhasil dihapus.');
    }

    /**
     * View document file in browser
     */
    public function view(string $category, Document $document)
    {
        $user = Auth::user();

        if (!$user->canRead($category) || $document->category !== $category) {
            abort(403, 'Anda tidak memiliki akses untuk melihat dokumen ini.');
        }

        if (!$document->file_path || !Storage::disk('public')->exists($document->file_path)) {
            abort(404, 'File tidak ditemukan.');
        }

        // Get file path
        $filePath = Storage::disk('public')->path($document->file_path);
        
        // Get file extension
        $extension = strtolower(pathinfo($document->file_path, PATHINFO_EXTENSION));
        
        // If it's a PDF, add watermark and display inline
        if ($extension === 'pdf') {
            try {
                $watermarkService = new PdfWatermarkService();
                $watermarkedPath = $watermarkService->addWatermark($document->file_path, $user->name);
                
                // Return file for inline viewing
                return response()->file($watermarkedPath, [
                    'Content-Type' => 'application/pdf',
                    'Content-Disposition' => 'inline; filename="' . basename($document->file_path) . '"'
                ])->deleteFileAfterSend(true);
                
            } catch (\Exception $e) {
                // If watermarking fails, log error and show original
                \Log::error('PDF watermarking failed: ' . $e->getMessage());
                return response()->file($filePath, [
                    'Content-Type' => 'application/pdf',
                    'Content-Disposition' => 'inline; filename="' . basename($document->file_path) . '"'
                ]);
            }
        }
        
        // For non-PDF files, show inline if possible
        $mimeType = Storage::disk('public')->mimeType($document->file_path);
        return response()->file($filePath, [
            'Content-Type' => $mimeType,
            'Content-Disposition' => 'inline; filename="' . basename($document->file_path) . '"'
        ]);
    }

    /**
     * Download document file
     */
    public function download(string $category, Document $document)
    {
        $user = Auth::user();

        if (!$user->canRead($category) || $document->category !== $category) {
            abort(403, 'Anda tidak memiliki akses untuk mengunduh dokumen ini.');
        }

        if (!$document->file_path || !Storage::disk('public')->exists($document->file_path)) {
            abort(404, 'File tidak ditemukan.');
        }

        // Log download action
        DocumentAccessLog::logAccess($document->id, $user->id, 'download');

        // Get file extension
        $extension = strtolower(pathinfo($document->file_path, PATHINFO_EXTENSION));
        
        // If it's a PDF, add watermark
        if ($extension === 'pdf') {
            try {
                $watermarkService = new PdfWatermarkService();
                $watermarkedPath = $watermarkService->addWatermark($document->file_path, $user->name);
                
                // Generate download filename
                $filename = $document->document_number 
                    ? $document->document_number . '.pdf' 
                    : $document->title . '.pdf';
                
                // Download and delete temporary file
                return response()->download($watermarkedPath, $filename)->deleteFileAfterSend(true);
                
            } catch (\Exception $e) {
                // If watermarking fails, log error and download original
                \Log::error('PDF watermarking failed: ' . $e->getMessage());
                return Storage::disk('public')->download($document->file_path);
            }
        }
        
        // For non-PDF files, download normally
        return Storage::disk('public')->download($document->file_path);
    }

    /**
     * Get category information
     */
    private function getCategoryInfo(string $category): array
    {
        $categoryMap = [
            'kebijakan' => ['name' => 'KEBIJAKAN', 'section' => 'UMUM'],
            'cmu' => ['name' => 'COMMAND MEDIA UMUM', 'section' => 'UMUM'],
            'manual' => ['name' => 'BOARD OF MANUAL', 'section' => 'MANUAL'],
            'qms' => ['name' => 'QMS', 'section' => 'MUTU'],
            'acs' => ['name' => 'ACS', 'section' => 'MUTU'],
            'doa' => ['name' => 'DOA', 'section' => 'MUTU'],
            'non-aircraft' => ['name' => 'NON-AIRCRAFT', 'section' => 'MUTU'],
        ];

        return $categoryMap[$category] ?? ['name' => strtoupper($category), 'section' => 'UMUM'];
    }
}
