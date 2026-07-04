<?php

namespace App\Http\Controllers;

use App\Models\Project;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProjectController extends Controller
{
    public function index(Request $request)
    {
        // Store previous URL for back button
        if ($request->headers->get('referer')) {
            session(['previous_url' => $request->headers->get('referer')]);
        }
        
        $query = Project::with(['creator', 'updater', 'owner']);
        
        // Filter by department (non-master users only see their department)
        $user = Auth::user();
        if (!$user->isMaster()) {
            // If user has no department, show nothing
            if (!$user->department) {
                $projects = collect()->paginate(15);
                return view('projects.index', compact('projects'));
            }
            $query->where('department', $user->department);
        }
        
        // Filter by status if provided
        if ($request->has('status') && $request->status !== 'all') {
            $query->where('status', $request->status);
        }
        
        $projects = $query->orderBy('deadline', 'asc')
            ->paginate(15)
            ->withQueryString();

        return view('projects.index', compact('projects'));
    }

    public function create()
    {
        // Allow all users with department to create projects
        if (!Auth::user()->department && !Auth::user()->isMaster()) {
            abort(403, 'Anda harus memiliki department untuk membuat project.');
        }

        return view('projects.create');
    }

    public function store(Request $request)
    {
        // Allow all users with department to create projects
        if (!Auth::user()->department && !Auth::user()->isMaster()) {
            abort(403);
        }

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'status' => 'required|in:planning,active,on-hold,completed,cancelled',
            'department' => 'required|in:GR400,GR3000,IT',
            'start_date' => 'nullable|date',
            'deadline' => 'nullable|date|after_or_equal:start_date',
        ]);

        $validated['created_by'] = Auth::id();
        $validated['updated_by'] = Auth::id();
        $validated['owner_id'] = Auth::id(); // Creator is automatically the owner

        Project::create($validated);

        return redirect()->route('projects.index')
            ->with('success', 'Project berhasil ditambahkan.');
    }

    public function edit(Request $request, Project $project)
    {
        if (!Auth::user()->isMaster()) {
            abort(403);
        }

        // Store previous URL for back button
        if ($request->headers->get('referer')) {
            session(['previous_url' => $request->headers->get('referer')]);
        }

        return view('projects.edit', compact('project'));
    }

    public function update(Request $request, Project $project)
    {
        if (!Auth::user()->isMaster()) {
            abort(403);
        }

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'status' => 'required|in:planning,active,on-hold,completed,cancelled',
            'department' => 'required|in:GR400,GR3000,IT',
            'start_date' => 'nullable|date',
            'deadline' => 'nullable|date|after_or_equal:start_date',
        ]);

        $validated['updated_by'] = Auth::id();

        $project->update($validated);

        // Redirect back to where user came from
        $referer = session('previous_url', route('projects.index'));
        if (str_contains($referer, 'proses-bisnis')) {
            return redirect()->route('proses.bisnis')
                ->with('success', 'Project berhasil diperbarui.');
        }

        return redirect()->route('projects.index')
            ->with('success', 'Project berhasil diperbarui.');
    }

    public function show(Project $project)
    {
        $user = Auth::user();
        
        // Check access permission
        if (!$project->userCanAccess($user) && !$project->userIsMember($user)) {
            abort(403, 'Anda tidak memiliki akses ke project ini.');
        }

        // Get documents in this project
        $documents = $project->documents()->with(['creator', 'updater'])->get();
        
        // Get project members
        $members = $project->members()->with('user')->get();
        
        return view('projects.show', compact('project', 'documents', 'members', 'user'));
    }

    public function destroy(Project $project)
    {
        if (!Auth::user()->isMaster()) {
            abort(403);
        }

        $project->delete();

        // Redirect back to where user came from
        $referer = request()->headers->get('referer');
        if ($referer && str_contains($referer, 'proses-bisnis')) {
            return redirect()->route('proses.bisnis')
                ->with('success', 'Project berhasil dihapus.');
        }

        return redirect()->route('projects.index')
            ->with('success', 'Project berhasil dihapus.');
    }
}
