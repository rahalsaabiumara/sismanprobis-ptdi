<?php

namespace App\Http\Controllers;

use App\Models\BusinessProcess;
use App\Models\BusinessProcessDocument;
use App\Models\Document;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Barryvdh\DomPDF\Facade\Pdf;

class BusinessProcessDocumentController extends Controller
{
    /**
     * Show the form for creating/editing process document
     */
    public function edit(BusinessProcess $businessProcess)
    {
        $user = Auth::user();
        
        // Check if user is admin
        if (!$user->isAdmin()) {
            abort(403, 'Anda tidak memiliki akses untuk mengedit dokumen proses ini.');
        }
        
        $processDocument = $businessProcess->processDocument ?? new BusinessProcessDocument();
        
        // Get all documents for selection
        $availableDocuments = Document::active()->orderBy('title')->get();
        
        // Get all business processes for reference selection (excluding current process)
        $availableProcesses = BusinessProcess::where('id', '!=', $businessProcess->id)
            ->orderBy('level')
            ->orderBy('name')
            ->get();
        
        // Get related document IDs (from JSON array field)
        $relatedDocumentIds = $processDocument->related_documents ?? [];
        
        // Get referenced process IDs (from JSON array field)
        $referencedProcessIds = $processDocument->referenced_processes ?? [];
        
        return view('business-process.document-edit', compact('businessProcess', 'processDocument', 'availableDocuments', 'relatedDocumentIds', 'availableProcesses', 'referencedProcessIds', 'user'));
    }

    /**
     * Store or update the process document
     */
    public function update(Request $request, BusinessProcess $businessProcess)
    {
        $user = Auth::user();
        
        // Check if user is admin
        if (!$user->isAdmin()) {
            return redirect()->back()->with('error', 'Anda tidak memiliki akses untuk mengedit dokumen proses ini.');
        }
        
        $validated = $request->validate([
            'process_name' => 'required|string|max:255',
            'process_owner' => 'required|string|max:255',
            'objectives' => 'required|string',
            'inputs' => 'required|array|min:1',
            'inputs.*' => 'required|string',
            'process_description' => 'required|string',
            'activities' => 'required|array|min:1',
            'activities.*' => 'required|string',
            'resources' => 'required|array|min:1',
            'resources.*' => 'required|string',
            'outputs' => 'required|array|min:1',
            'outputs.*' => 'required|string',
            'kpis' => 'required|array|min:1',
            'kpis.*' => 'required|string',
            'monitoring_methods' => 'required|array|min:1',
            'monitoring_methods.*' => 'required|string',
            'related_documents' => 'nullable|array',
            'related_documents.*' => 'nullable|integer|exists:documents,id',
            'referenced_processes' => 'nullable|array',
            'referenced_processes.*' => 'nullable|integer|exists:business_processes,id',
            'regulations' => 'nullable|array',
            'regulations.*' => 'nullable|string',
        ]);
        
        // Filter out empty values from arrays
        foreach (['inputs', 'activities', 'resources', 'outputs', 'kpis', 'monitoring_methods', 'related_documents', 'referenced_processes', 'regulations'] as $field) {
            if (isset($validated[$field])) {
                $validated[$field] = array_filter($validated[$field], function($value) {
                    return !empty($value);
                });
            }
        }
        
        $validated['business_process_id'] = $businessProcess->id;
        $validated['updated_by'] = $user->id;
        
        if ($businessProcess->processDocument) {
            $businessProcess->processDocument->update($validated);
            $processDocument = $businessProcess->processDocument;
        } else {
            $validated['created_by'] = $user->id;
            $processDocument = BusinessProcessDocument::create($validated);
        }
        
        // Generate PDF if requested
        if ($request->has('generate_pdf')) {
            $this->generatePdf($processDocument);
        }
        
        return redirect()->route('business-process.flowchart', [
                'level' => $businessProcess->level,
                'parent_id' => $businessProcess->parent_id
            ])
            ->with('success', 'Dokumen proses berhasil disimpan.');
    }

    /**
     * Generate turtle diagram PDF
     */
    public function generatePdf(BusinessProcessDocument $processDocument)
    {
        $user = Auth::user();
        
        // Load relationships
        $processDocument->load(['businessProcess', 'creator', 'updater']);
        
        // Get related documents
        $relatedDocuments = $processDocument->getRelatedDocumentModels();
        
        // Generate PDF using view
        $pdf = Pdf::loadView('business-process.turtle-pdf', compact('processDocument', 'relatedDocuments'));
        
        // Set paper size and orientation
        $pdf->setPaper('a4', 'landscape');
        
        // Generate filename
        $filename = 'turtle-diagram-' . $processDocument->businessProcess->id . '-' . time() . '.pdf';
        $path = 'business-process-documents/' . $filename;
        
        // Save PDF
        Storage::disk('public')->put($path, $pdf->output());
        
        // Update process document with PDF path
        $processDocument->update(['pdf_path' => $path]);
        
        return $pdf;
    }

    /**
     * Download the turtle diagram PDF
     */
    public function downloadPdf(BusinessProcessDocument $processDocument)
    {
        $user = Auth::user();
        
        if (!$processDocument->pdf_path || !Storage::disk('public')->exists($processDocument->pdf_path)) {
            // Generate PDF if it doesn't exist
            $pdf = $this->generatePdf($processDocument);
            return $pdf->download('turtle-diagram-' . $processDocument->businessProcess->name . '.pdf');
        }
        
        return Storage::disk('public')->download($processDocument->pdf_path);
    }

    /**
     * View the process document
     */
    public function show(BusinessProcess $businessProcess)
    {
        $user = Auth::user();
        
        $processDocument = $businessProcess->processDocument;
        
        if (!$processDocument) {
            abort(404, 'Dokumen proses tidak ditemukan.');
        }
        
        // Get related documents
        $relatedDocuments = $processDocument->getRelatedDocumentModels();
        
        // Get referenced processes
        $referencedProcesses = $processDocument->getReferencedProcessModels();
        
        return view('business-process.document-show', compact('businessProcess', 'processDocument', 'relatedDocuments', 'referencedProcesses', 'user'));
    }
}
