<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\BusinessProcess;
use App\Models\BusinessProcessConnection;
use Illuminate\Support\Facades\Auth;

class BusinessProcessFlowchart extends Component
{
    public $level = 0;
    public $currentLevel = 'all';
    public $parentId = null; // This is for the current VIEW context
    public $newProcessParentId = null; // This is for the NEW process being created
    public $processes = [];
    public $allProcesses = [];
    public $connections = [];
    public $selectedProcess = null;
    public $showEditModal = false;
    public $showCreateModal = false;
    public $showConnectionModal = false;
    public $connectionMode = false;
    public $connectionFromId = null;
    public $connectionToId = null;
    public $connectionLabel = '';
    public $connectionLineType = 'solid';
    
    // Form fields
    public $name;
    public $description;
    public $department;
    public $positionX;
    public $positionY;
    public $shape = 'rectangle';
    public $color = '#3B82F6';

    protected $listeners = [
        'processUpdated' => 'loadProcesses',
        'processCreated' => 'loadProcesses',
        'processDeleted' => 'loadProcesses',
    ];

    public function mount($level = 0, $parentId = null)
    {
        // Check if we should restore from route parameters or use defaults
        if ($level !== 0 || $parentId !== null) {
            $this->level = $level;
            $this->parentId = $parentId;
            
            // Set currentLevel based on level and parentId
            if ($level !== null && $parentId !== null) {
                // Find the process to set currentLevel correctly
                $process = BusinessProcess::find($parentId);
                if ($process) {
                    $this->currentLevel = $level . '-' . $parentId;
                } else {
                    $this->currentLevel = 'all';
                }
            } else {
                $this->currentLevel = 'all';
            }
        } else {
            // Default to showing all
            $this->level = $level;
            $this->currentLevel = 'all';
            $this->parentId = $parentId;
        }
        
        $this->loadAllProcesses();
        $this->loadProcesses();
    }

    public function changeLevel()
    {
        if ($this->currentLevel === 'all') {
            $this->level = null;
            $this->parentId = null;
        } else {
            // Parse the format "level-processId"
            $parts = explode('-', $this->currentLevel);
            if (count($parts) === 2) {
                $this->level = (int)$parts[0];
                $selectedProcessId = (int)$parts[1];
                
                // Find the process and navigate to it
                $process = BusinessProcess::find($selectedProcessId);
                if ($process) {
                    $this->parentId = $process->parent_id;
                }
            }
        }
        
        $this->loadProcesses();
        
        // Dispatch event to save state in localStorage
        $this->dispatch('saveFlowchartState', [
            'level' => $this->currentLevel,
            'parentId' => $this->parentId
        ]);
    }

    public function expandToChildren($processId)
    {
        $process = BusinessProcess::find($processId);
        if ($process && $process->level < 4) {
            // Redirect to flowchart with new level and parent parameters
            // This ensures the entire page reloads with the correct parent process
            return redirect()->route('business-process.flowchart', [
                'level' => $process->level + 1,
                'parent_id' => $processId
            ]);
        }
    }

    public function loadAllProcesses()
    {
        // Load all processes for the dropdown
        $this->allProcesses = BusinessProcess::orderBy('level')->orderBy('order')->get();
    }

    public function loadProcesses()
    {
        $user = Auth::user();
        
        if ($this->currentLevel === 'all') {
            // Show all top-level processes (parent_id is null)
            // PLUS any orphaned processes that have incorrect level/parent combinations
            $query = BusinessProcess::with(['children', 'outgoingConnections.toProcess', 'incomingConnections.fromProcess', 'processDocument'])
                ->where(function($q) {
                    // Either no parent (top level)
                    $q->whereNull('parent_id')
                      // Or has parent but parent doesn't exist (orphaned)
                      ->orWhereNotExists(function($subQ) {
                          $subQ->selectRaw(1)
                               ->from('business_processes as parent')
                               ->whereColumn('parent.id', 'business_processes.parent_id');
                      });
                });
        } else {
            // Show specific level
            $query = BusinessProcess::with(['children', 'outgoingConnections.toProcess', 'incomingConnections.fromProcess', 'processDocument'])
                ->byLevel($this->level);
                
            if ($this->parentId) {
                $query->where('parent_id', $this->parentId);
            } else {
                $query->whereNull('parent_id');
            }
        }
        
        // ALL USERS SEE THE SAME PROCESSES - No department filtering
        // Only editing capabilities are restricted by role
        
        $this->processes = $query->orderBy('order')->get()->toArray();
        
        // Load connections - BOTH from and to must be in current process set
        $processIds = collect($this->processes)->pluck('id')->toArray();
        
        $this->connections = BusinessProcessConnection::whereIn('from_process_id', $processIds)
            ->whereIn('to_process_id', $processIds)
            ->with(['fromProcess', 'toProcess'])
            ->get()
            ->toArray();
    }

    public function openCreateModal()
    {
        // "Add Process" button should add to the CURRENT level
        // Use the current view's parentId (what we're currently viewing)
        $this->newProcessParentId = $this->parentId;
        
        $this->showCreateModal = true;
        $this->resetForm();
    }

    public function openCreateChildModal($parentId)
    {
        // "Add" button on a process should add as a CHILD of that process
        $this->newProcessParentId = $parentId;
        $this->showCreateModal = true;
        $this->resetForm();
    }

    public function openEditModal($processId)
    {
        $process = BusinessProcess::find($processId);
        if ($process) {
            $this->selectedProcess = $processId;
            $this->name = $process->name;
            $this->description = $process->description;
            $this->department = $process->department;
            $this->positionX = $process->position_x;
            $this->positionY = $process->position_y;
            $this->shape = $process->shape;
            $this->color = $process->color;
            $this->showEditModal = true;
        }
    }

    public function closeModals()
    {
        $this->showEditModal = false;
        $this->showCreateModal = false;
        $this->showConnectionModal = false;
        $this->connectionMode = false;
        $this->resetForm();
    }

    public function resetForm()
    {
        $this->selectedProcess = null;
        $this->name = '';
        $this->description = '';
        $this->department = Auth::user()->department;
        $this->positionX = 100;
        $this->positionY = 100;
        $this->shape = 'rectangle';
        $this->color = '#3B82F6';
        $this->connectionFromId = null;
        $this->connectionToId = null;
        $this->connectionLabel = '';
        $this->connectionLineType = 'solid';
    }

    public function toggleConnectionMode()
    {
        $this->connectionMode = !$this->connectionMode;
        $this->connectionFromId = null;
        $this->connectionToId = null;
        
        if ($this->connectionMode) {
            session()->flash('info', 'Mode koneksi aktif: Klik proses pertama sebagai awal, lalu proses kedua sebagai tujuan.');
        } else {
            session()->flash('info', 'Mode koneksi dinonaktifkan.');
        }
    }

    public function selectForConnection($processId)
    {
        if (!$this->connectionMode) {
            return;
        }

        if (!$this->connectionFromId) {
            // First click - select source
            $this->connectionFromId = $processId;
            session()->flash('info', 'Proses awal dipilih. Klik proses tujuan.');
        } elseif ($this->connectionFromId === $processId) {
            // Clicking same process - deselect
            $this->connectionFromId = null;
            session()->flash('info', 'Pilihan dibatalkan. Klik proses awal kembali.');
        } else {
            // Second click - select target and open modal
            $this->connectionToId = $processId;
            $this->showConnectionModal = true;
        }
    }

    public function createConnection()
    {
        $user = Auth::user();
        
        if (!$user->isAdmin()) {
            session()->flash('error', 'Anda tidak memiliki akses untuk membuat koneksi.');
            return;
        }

        if (!$this->connectionFromId || !$this->connectionToId) {
            session()->flash('error', 'Pilih proses awal dan tujuan.');
            return;
        }

        // Check if connection already exists
        $exists = BusinessProcessConnection::where('from_process_id', $this->connectionFromId)
            ->where('to_process_id', $this->connectionToId)
            ->exists();

        if ($exists) {
            session()->flash('error', 'Koneksi sudah ada antara proses ini.');
            return;
        }

        BusinessProcessConnection::create([
            'from_process_id' => $this->connectionFromId,
            'to_process_id' => $this->connectionToId,
            'label' => $this->connectionLabel,
            'line_type' => $this->connectionLineType,
            'created_by' => $user->id,
        ]);

        $this->closeModals();
        $this->connectionMode = false;
        $this->loadProcesses();
        session()->flash('success', 'Koneksi berhasil dibuat.');
    }

    public function deleteConnection($fromId, $toId)
    {
        $user = Auth::user();
        
        if (!$user->isAdmin()) {
            session()->flash('error', 'Anda tidak memiliki akses untuk menghapus koneksi.');
            return;
        }

        BusinessProcessConnection::where('from_process_id', $fromId)
            ->where('to_process_id', $toId)
            ->delete();

        $this->loadProcesses();
        session()->flash('success', 'Koneksi berhasil dihapus.');
    }

    public function createProcess()
    {
        $user = Auth::user();
        
        if (!$user->isAdmin()) {
            session()->flash('error', 'Anda tidak memiliki akses untuk membuat proses.');
            return;
        }
        
        $this->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'department' => 'nullable|string',
            'positionX' => 'required|integer',
            'positionY' => 'required|integer',
            'shape' => 'required|string',
            'color' => 'required|string',
        ]);
        
        // Determine the correct level and parent_id for the new process
        // Use newProcessParentId which is set by openCreateModal or openCreateChildModal
        $newLevel = ($this->currentLevel === 'all') ? 0 : $this->level;
        $newParentId = $this->newProcessParentId;
        
        // Validate: if parent exists, level should be parent's level + 1
        if ($newParentId) {
            $parent = BusinessProcess::find($newParentId);
            if ($parent) {
                $newLevel = $parent->level + 1;
            }
        }
        
        $order = BusinessProcess::where('level', $newLevel)
            ->where('parent_id', $newParentId)
            ->max('order') + 1;
        
        BusinessProcess::create([
            'name' => $this->name,
            'description' => $this->description,
            'department' => $this->department,
            'level' => $newLevel,
            'parent_id' => $newParentId,
            'position_x' => $this->positionX,
            'position_y' => $this->positionY,
            'order' => $order,
            'shape' => $this->shape,
            'color' => $this->color,
            'created_by' => $user->id,
            'updated_by' => $user->id,
        ]);
        
        $this->closeModals();
        $this->loadAllProcesses();
        $this->loadProcesses();
        session()->flash('success', 'Proses berhasil dibuat.');
    }

    public function updateProcess()
    {
        $user = Auth::user();
        
        if (!$user->isAdmin()) {
            session()->flash('error', 'Anda tidak memiliki akses untuk mengupdate proses.');
            return;
        }
        
        $this->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'department' => 'nullable|string',
            'positionX' => 'required|integer',
            'positionY' => 'required|integer',
            'shape' => 'required|string',
            'color' => 'required|string',
        ]);
        
        $process = BusinessProcess::find($this->selectedProcess);
        if ($process) {
            $process->update([
                'name' => $this->name,
                'description' => $this->description,
                'department' => $this->department,
                'position_x' => $this->positionX,
                'position_y' => $this->positionY,
                'shape' => $this->shape,
                'color' => $this->color,
                'updated_by' => $user->id,
            ]);
            
            $this->closeModals();
            $this->loadProcesses();
            session()->flash('success', 'Proses berhasil diupdate.');
        }
    }

    public function deleteProcess($processId)
    {
        $user = Auth::user();
        
        if (!$user->isAdmin()) {
            session()->flash('error', 'Anda tidak memiliki akses untuk menghapus proses.');
            return;
        }
        
        $process = BusinessProcess::find($processId);
        if (!$process) {
            session()->flash('error', 'Proses tidak ditemukan.');
            return;
        }
        
        try {
            // Count children for messaging
            $childrenCount = $process->children()->count();
            $processName = $process->name;
            
            // Use forceDelete to bypass soft deletes if any, or just delete()
            $deleted = $process->delete();
            
            if ($deleted) {
                // Reload all processes and current view
                $this->loadAllProcesses();
                $this->loadProcesses();
                
                // Success message
                if ($childrenCount > 0) {
                    session()->flash('success', "Proses '{$processName}' dan {$childrenCount} sub-proses berhasil dihapus.");
                } else {
                    session()->flash('success', "Proses '{$processName}' berhasil dihapus.");
                }
            } else {
                session()->flash('error', 'Gagal menghapus proses.');
            }
        } catch (\Illuminate\Database\QueryException $e) {
            \Log::error('Database error deleting process: ' . $e->getMessage());
            session()->flash('error', 'Gagal menghapus proses karena constraint database: ' . $e->getMessage());
        } catch (\Exception $e) {
            \Log::error('Error deleting process: ' . $e->getMessage());
            session()->flash('error', 'Gagal menghapus proses: ' . $e->getMessage());
        }
    }

    public function deleteExpand($processId)
    {
        $user = Auth::user();
        
        if (!$user->isAdmin()) {
            session()->flash('error', 'Anda tidak memiliki akses untuk menghapus expand.');
            return;
        }
        
        $process = BusinessProcess::find($processId);
        if (!$process) {
            session()->flash('error', 'Proses tidak ditemukan.');
            return;
        }
        
        try {
            // Get all children
            $children = $process->children;
            $childrenCount = $children->count();
            
            if ($childrenCount === 0) {
                session()->flash('error', 'Tidak ada sub-proses untuk dihapus.');
                return;
            }
            
            $processName = $process->name;
            
            // Delete all children (cascade will handle their descendants)
            foreach ($children as $child) {
                $child->delete();
            }
            
            // Reload all processes and current view
            $this->loadAllProcesses();
            $this->loadProcesses();
            
            session()->flash('success', "Berhasil menghapus {$childrenCount} sub-proses dari '{$processName}'.");
            
        } catch (\Illuminate\Database\QueryException $e) {
            \Log::error('Database error deleting expand: ' . $e->getMessage());
            session()->flash('error', 'Gagal menghapus expand karena constraint database: ' . $e->getMessage());
        } catch (\Exception $e) {
            \Log::error('Error deleting expand: ' . $e->getMessage());
            session()->flash('error', 'Gagal menghapus expand: ' . $e->getMessage());
        }
    }

    public function autoLayout()
    {
        $user = Auth::user();
        
        if (!$user->isAdmin()) {
            session()->flash('error', 'Anda tidak memiliki akses untuk mengatur layout.');
            return;
        }
        
        // Get current processes
        $processes = BusinessProcess::where('level', $this->level);
        
        if ($this->parentId) {
            $processes->where('parent_id', $this->parentId);
        } else {
            $processes->whereNull('parent_id');
        }
        
        $processes = $processes->orderBy('order')->get();
        
        if ($processes->isEmpty()) {
            return;
        }
        
        // Improved auto-layout configuration with better spacing
        $startX = 150;
        $startY = 120;
        $horizontalSpacing = 320;  // Increased from 250 to prevent overlap
        $verticalSpacing = 200;     // Increased from 150 to prevent overlap
        $itemsPerRow = 4;
        
        // Calculate grid positions
        foreach ($processes as $index => $process) {
            $row = floor($index / $itemsPerRow);
            $col = $index % $itemsPerRow;
            
            $x = $startX + ($col * $horizontalSpacing);
            $y = $startY + ($row * $verticalSpacing);
            
            $process->update([
                'position_x' => $x,
                'position_y' => $y,
                'updated_by' => $user->id,
            ]);
        }
        
        $this->loadProcesses();
        session()->flash('success', 'Layout berhasil diatur otomatis dengan spacing optimal.');
    }

    public function updatePosition($processId, $x, $y)
    {
        $user = Auth::user();
        
        if (!$user->isAdmin()) {
            return;
        }
        
        $process = BusinessProcess::find($processId);
        if ($process) {
            $process->update([
                'position_x' => $x,
                'position_y' => $y,
                'updated_by' => $user->id,
            ]);
            
            // Update the local processes array to avoid re-render
            foreach ($this->processes as $key => $proc) {
                if ($proc['id'] === $processId) {
                    $this->processes[$key]['position_x'] = $x;
                    $this->processes[$key]['position_y'] = $y;
                    break;
                }
            }
        }
        
        // Skip re-render to keep UI state
        $this->skipRender();
    }

    public function render()
    {
        $user = Auth::user();
        $parentProcess = $this->parentId ? BusinessProcess::find($this->parentId) : null;
        
        return view('livewire.business-process-flowchart', [
            'user' => $user,
            'parentProcess' => $parentProcess,
        ]);
    }
}
