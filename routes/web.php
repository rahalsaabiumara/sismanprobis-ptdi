<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DocumentController;
use App\Http\Controllers\UserManagementController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\AuditController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\BusinessProcessController;
use App\Http\Controllers\BusinessProcessDocumentController;
use App\Http\Controllers\DocumentAccessLogController;

// =========================
// 🔹 PUBLIC ROUTES
// =========================
Route::get('/', function () {
    return view('landing');
})->name('welcome');

// =========================
// 🔹 AUTHENTICATION
// =========================
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.process');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// =========================
// 🔹 AUTHENTICATED ROUTES
// =========================
Route::middleware('auth')->group(function () {
    
    // Dashboard
    Route::get('/dashboard', function () {
        $user = auth()->user();
        
        // Get statistics for dashboard
        $stats = [
            'total_documents' => \App\Models\Document::count(),
            'upcoming_audits' => \App\Models\Audit::upcoming()->count(),
        ];
        
        // Get document stats by category
        $documentsByCategory = \App\Models\Document::selectRaw('category, count(*) as count')
            ->groupBy('category')
            ->get()
            ->pluck('count', 'category')
            ->toArray();
        
        // Get upcoming audits with dates
        $upcomingAudits = \App\Models\Audit::upcoming()
            ->orderBy('audit_date', 'asc')
            ->limit(5)
            ->get();
        
        // Get last document viewed by current user
        $lastDocumentView = \App\Models\DocumentView::with(['document'])
            ->where('user_id', $user->id)
            ->orderBy('viewed_at', 'desc')
            ->first();
        
        return view('dashboard', compact('user', 'stats', 'documentsByCategory', 'upcomingAudits', 'lastDocumentView'));
    })->name('dashboard');

    // Sistem Manajemen
    Route::get('/sistem-manajemen', function () {
        $user = auth()->user();
        return view('sistemmanajemen', compact('user'));
    })->name('sistemmanajemen');

    // Business Process
    Route::get('/proses-bisnis', [BusinessProcessController::class, 'index'])->name('proses.bisnis');
    Route::prefix('business-process')->name('business-process.')->group(function () {
        Route::get('/flowchart', [BusinessProcessController::class, 'flowchart'])->name('flowchart');
        Route::get('/management', [BusinessProcessController::class, 'management'])->name('management');
        Route::get('/turtle-list', [BusinessProcessController::class, 'turtleList'])->name('turtle-list');
        Route::post('/', [BusinessProcessController::class, 'store'])->name('store');
        Route::put('/{businessProcess}', [BusinessProcessController::class, 'update'])->name('update');
        Route::delete('/{businessProcess}', [BusinessProcessController::class, 'destroy'])->name('destroy');
        Route::post('/connection', [BusinessProcessController::class, 'createConnection'])->name('connection.create');
        Route::delete('/connection/{connection}', [BusinessProcessController::class, 'deleteConnection'])->name('connection.delete');
        Route::get('/processes', [BusinessProcessController::class, 'getProcesses'])->name('processes');
        
        // Process Document (Turtle Diagram)
        Route::get('/{businessProcess}/document/edit', [BusinessProcessDocumentController::class, 'edit'])->name('document.edit');
        Route::put('/{businessProcess}/document', [BusinessProcessDocumentController::class, 'update'])->name('document.update');
        Route::get('/{businessProcess}/document', [BusinessProcessDocumentController::class, 'show'])->name('document.show');
        Route::get('/document/{processDocument}/pdf', [BusinessProcessDocumentController::class, 'downloadPdf'])->name('document.pdf');
    });

    // Document Access Logs (Master Admin Only)
    Route::prefix('admin/document-logs')->name('admin.document-logs.')->group(function () {
        Route::get('/', [DocumentAccessLogController::class, 'index'])->name('index');
        Route::get('/export', [DocumentAccessLogController::class, 'export'])->name('export');
    });

    // User Management (Master Admin Only)
    Route::prefix('admin/users')->name('admin.users.')->group(function () {
        Route::get('/', [UserManagementController::class, 'index'])->name('index');
        Route::get('/create', [UserManagementController::class, 'create'])->name('create');
        Route::post('/', [UserManagementController::class, 'store'])->name('store');
        Route::get('/{user}/edit', [UserManagementController::class, 'edit'])->name('edit');
        Route::put('/{user}', [UserManagementController::class, 'update'])->name('update');
        Route::delete('/{user}', [UserManagementController::class, 'destroy'])->name('destroy');
    });

    // Profile Management (Self-Service)
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');

    // Project Management
    Route::resource('projects', ProjectController::class);

    // Audit Management
    Route::get('/audits/archived', [AuditController::class, 'archived'])->name('audits.archived');
    Route::get('/audits/search', [AuditController::class, 'search'])->name('audits.search');
    Route::get('/audits/{audit}/download', [AuditController::class, 'download'])->name('audits.download');
    Route::resource('audits', AuditController::class);

    // Document Management Routes
    Route::prefix('documents/{category}')->name('documents.')->group(function () {
        // View documents (read permission)
        Route::get('/', [DocumentController::class, 'index'])->name('index');
        
        // Create, Edit, Delete (manage permission) - MUST come before {document} routes
        Route::get('/create', [DocumentController::class, 'create'])->name('create');
        Route::post('/', [DocumentController::class, 'store'])->name('store');
        
        // Show and download - come after create to avoid conflicts
        Route::get('/{document}', [DocumentController::class, 'show'])->name('show');
        Route::get('/{document}/view', [DocumentController::class, 'view'])->name('view');
        Route::get('/{document}/download', [DocumentController::class, 'download'])->name('download');
        Route::get('/{document}/edit', [DocumentController::class, 'edit'])->name('edit');
        Route::put('/{document}', [DocumentController::class, 'update'])->name('update');
        Route::delete('/{document}', [DocumentController::class, 'destroy'])->name('destroy');
    });

    // Legacy routes for backward compatibility (redirect to new document routes)
    Route::get('/quality-management', function () {
        return redirect()->route('documents.index', 'qms');
    })->name('qualitymanajemen');

    Route::get('/kebijakan-perusahaan', function () {
        return redirect()->route('documents.index', 'kebijakan');
    })->name('kebijakanperusahaan');

    Route::get('/command-media-umum', function () {
        return redirect()->route('documents.index', 'cmu');
    })->name('cmu');
});


// Test route for Livewire
Route::get('/test-livewire', function () {
    return view('test-livewire');
})->name('test.livewire');
