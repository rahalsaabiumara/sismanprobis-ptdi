<?php

namespace App\Http\Controllers;

use App\Models\BusinessProcess;
use App\Models\BusinessProcessConnection;
use App\Models\BusinessProcessDocument;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class BusinessProcessController extends Controller
{
    /**
     * Display the proses bisnis landing page
     */
    public function index()
    {
        return view('proses-bisnis');
    }

    /**
     * Display the business process flowchart
     */
    public function flowchart(Request $request)
    {
        $user = Auth::user();
        
        // Get the level and parent from request
        $level = $request->get('level', 0);
        $parentId = $request->get('parent_id', null);
        
        // Get processes for current level
        $query = BusinessProcess::with(['children', 'outgoingConnections.toProcess', 'processDocument'])
            ->byLevel($level);
            
        if ($parentId) {
            $query->where('parent_id', $parentId);
        } else {
            $query->whereNull('parent_id');
        }
        
        // Filter by department ONLY for non-admin users
        // Admins and masters can see all processes
        if (!$user->isAdmin() && !$user->isMaster()) {
            if ($user->department) {
                $query->byDepartment($user->department);
            } else {
                // No department, show nothing
                $processes = collect();
                $parentProcess = null;
                return view('business-process.flowchart', compact('processes', 'level', 'parentProcess', 'user'));
            }
        }
        
        $processes = $query->orderBy('order')->get();
        
        // Get parent process if viewing child level
        $parentProcess = $parentId ? BusinessProcess::find($parentId) : null;
        
        return view('business-process.flowchart', compact('processes', 'level', 'parentProcess', 'user'));
    }

    /**
     * Store a new process node
     */
    public function store(Request $request)
    {
        $user = Auth::user();
        
        // Check if user is admin
        if (!$user->isAdmin()) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }
        
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'department' => 'nullable|string',
            'level' => 'required|integer|min:0|max:5',
            'parent_id' => 'nullable|exists:business_processes,id',
            'position_x' => 'required|integer',
            'position_y' => 'required|integer',
            'shape' => 'required|string',
            'color' => 'required|string',
        ]);
        
        $validated['created_by'] = $user->id;
        $validated['updated_by'] = $user->id;
        $validated['order'] = BusinessProcess::where('level', $validated['level'])
            ->where('parent_id', $validated['parent_id'])
            ->max('order') + 1;
        
        $process = BusinessProcess::create($validated);
        
        return response()->json($process->load(['children', 'processDocument']));
    }

    /**
     * Update a process node
     */
    public function update(Request $request, BusinessProcess $businessProcess)
    {
        $user = Auth::user();
        
        // Check if user is admin
        if (!$user->isAdmin()) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }
        
        $validated = $request->validate([
            'name' => 'sometimes|required|string|max:255',
            'description' => 'nullable|string',
            'department' => 'nullable|string',
            'position_x' => 'sometimes|required|integer',
            'position_y' => 'sometimes|required|integer',
            'shape' => 'sometimes|required|string',
            'color' => 'sometimes|required|string',
            'order' => 'sometimes|integer',
        ]);
        
        $validated['updated_by'] = $user->id;
        
        $businessProcess->update($validated);
        
        return response()->json($businessProcess->load(['children', 'processDocument']));
    }

    /**
     * Delete a process node
     */
    public function destroy(BusinessProcess $businessProcess)
    {
        $user = Auth::user();
        
        // Check if user is admin
        if (!$user->isAdmin()) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }
        
        // Delete will cascade to children and connections
        $businessProcess->delete();
        
        return response()->json(['success' => true]);
    }

    /**
     * Create a connection between two processes
     */
    public function createConnection(Request $request)
    {
        $user = Auth::user();
        
        // Check if user is admin
        if (!$user->isAdmin()) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }
        
        $validated = $request->validate([
            'from_process_id' => 'required|exists:business_processes,id',
            'to_process_id' => 'required|exists:business_processes,id',
            'label' => 'nullable|string|max:100',
            'line_type' => 'required|in:solid,dashed',
        ]);
        
        $connection = BusinessProcessConnection::create($validated);
        
        return response()->json($connection->load(['fromProcess', 'toProcess']));
    }

    /**
     * Delete a connection
     */
    public function deleteConnection(BusinessProcessConnection $connection)
    {
        $user = Auth::user();
        
        // Check if user is admin
        if (!$user->isAdmin()) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }
        
        $connection->delete();
        
        return response()->json(['success' => true]);
    }

    /**
     * Get processes for a specific level and parent
     */
    /**
     * Display the turtle list page
     */
    public function turtleList()
    {
        return view('business-process.turtle-list');
    }

    /**
     * Display the process management page
     */
    public function management()
    {
        return view('business-process.management');
    }

    public function getProcesses(Request $request)
    {
        $searchTerm = $request->get('search', '');
        $level = $request->get('level', null);
        $parentId = $request->get('parent_id', null);
        $user = Auth::user();
        
        $query = BusinessProcess::with(['children', 'outgoingConnections.toProcess', 'incomingConnections.fromProcess', 'processDocument']);
        
        // Apply search filter if provided
        if (!empty($searchTerm)) {
            $query->where(function($q) use ($searchTerm) {
                $q->where('name', 'ILIKE', '%' . $searchTerm . '%')
                  ->orWhere('description', 'ILIKE', '%' . $searchTerm . '%')
                  ->orWhere('category', 'ILIKE', '%' . $searchTerm . '%');
            });
        }
        
        // Apply level filter if provided
        if ($level !== null) {
            $query->byLevel($level);
        }
            
        if ($parentId) {
            $query->where('parent_id', $parentId);
        } elseif ($level !== null) {
            $query->whereNull('parent_id');
        }
        
        // ALL USERS SEE ALL PROCESSES - No department filtering
        // Only editing capabilities are restricted by role
        
        $processes = $query->orderBy('level')->orderBy('order')->get();
        
        // Transform processes to include has_document flag
        $processesData = $processes->map(function($process) {
            return [
                'id' => $process->id,
                'name' => $process->name,
                'description' => $process->description,
                'department' => $process->department,
                'level' => $process->level,
                'parent_id' => $process->parent_id,
                'position_x' => $process->position_x,
                'position_y' => $process->position_y,
                'shape' => $process->shape,
                'color' => $process->color,
                'category' => $process->category,
                'has_document' => $process->processDocument()->exists(),
            ];
        });
        
        // Get all connections if level specified
        if ($level !== null) {
            $processIds = $processes->pluck('id');
            $connections = BusinessProcessConnection::whereIn('from_process_id', $processIds)
                ->orWhereIn('to_process_id', $processIds)
                ->with(['fromProcess', 'toProcess'])
                ->get();
                
            return response()->json([
                'processes' => $processesData,
                'connections' => $connections,
            ]);
        }
        
        return response()->json([
            'processes' => $processesData,
        ]);
    }
}
