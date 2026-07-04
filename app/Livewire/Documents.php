<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Document;
use Livewire\WithPagination;

class Documents extends Component
{
    use WithPagination;

    public $title;
    public $content;
    public $status = 'active';
    public $editingId = null;

    protected $rules = [
        'title' => 'required|string|max:255',
        'content' => 'nullable|string',
        'status' => 'required|in:active,inactive',
    ];

    public function render()
    {
        $documents = Document::orderBy('created_at', 'desc')->paginate(10);
        return view('livewire.documents', compact('documents'));
    }

    public function resetInput()
    {
        $this->title = null;
        $this->content = null;
        $this->status = 'active';
        $this->editingId = null;
    }

    public function store()
    {
        $this->validate();
        Document::create([
            'title' => $this->title,
            'content' => $this->content,
            'status' => $this->status,
        ]);
        $this->resetInput();
        session()->flash('success', 'Document created');
    }

    public function edit($id)
    {
        $doc = Document::findOrFail($id);
        $this->editingId = $doc->id;
        $this->title = $doc->title;
        $this->content = $doc->content;
        $this->status = $doc->status;
    }

    public function update()
    {
        $this->validate();
        $doc = Document::findOrFail($this->editingId);
        $doc->update([
            'title' => $this->title,
            'content' => $this->content,
            'status' => $this->status,
        ]);
        $this->resetInput();
        session()->flash('success', 'Document updated');
    }

    public function delete($id)
    {
        Document::findOrFail($id)->delete();
        session()->flash('success', 'Document deleted');
    }
}
