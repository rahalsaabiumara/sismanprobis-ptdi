<div class="space-y-4">
    <h3 class="text-xl font-semibold">Documents</h3>

    @if (session('success'))
        <div class="bg-green-100 text-green-800 px-3 py-2 rounded">{{ session('success') }}</div>
    @endif

    <div class="space-y-2">
        <input type="text" class="w-full border rounded px-3 py-2" placeholder="Title" wire:model="title">
        <textarea class="w-full border rounded px-3 py-2" placeholder="Content" wire:model="content"></textarea>
        <select class="w-full border rounded px-3 py-2" wire:model="status">
            <option value="active">Active</option>
            <option value="inactive">Inactive</option>
        </select>

        <div class="flex gap-2">
        @if($editingId)
            <button wire:click="update" class="px-3 py-2 bg-blue-600 text-white rounded">Update</button>
            <button wire:click="resetInput" class="px-3 py-2 bg-gray-400 text-white rounded">Cancel</button>
        @else
            <button wire:click="store" class="px-3 py-2 bg-green-600 text-white rounded">Create</button>
        @endif
        </div>
    </div>

    <div class="overflow-x-auto">
      <table class="w-full bg-white text-black rounded overflow-hidden">
        <thead class="bg-gray-200">
          <tr>
            <th class="p-2 text-left">Title</th>
            <th class="p-2 text-left">Status</th>
            <th class="p-2 text-left">Created</th>
            <th class="p-2 text-left">Actions</th>
          </tr>
        </thead>
        <tbody>
          @foreach($documents as $doc)
            <tr class="border-t">
              <td class="p-2">{{ $doc->title }}</td>
              <td class="p-2">{{ $doc->status }}</td>
              <td class="p-2">{{ $doc->created_at->format('d/m/Y') }}</td>
              <td class="p-2 flex gap-2">
                <button wire:click="edit({{ $doc->id }})" class="px-2 py-1 bg-yellow-400 rounded">Edit</button>
                <button wire:click="delete({{ $doc->id }})" class="px-2 py-1 bg-red-600 text-white rounded">Delete</button>
              </td>
            </tr>
          @endforeach
        </tbody>
      </table>
    </div>

    <div>
      {{ $documents->links() }}
    </div>
</div>
