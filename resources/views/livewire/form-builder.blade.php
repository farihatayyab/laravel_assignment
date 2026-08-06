<div class="max-w-7xl mx-auto p-6 grid grid-cols-1 md:grid-cols-3 gap-6">
    <!-- Left 2 Columns: Form Canvas & Settings -->
    <div class="md:col-span-2 bg-white p-6 rounded-lg shadow">
        <h2 class="text-xl font-bold mb-4">Create Form & Builder</h2>

        @if (session()->has('message'))
            <div class="bg-green-100 text-green-700 p-3 rounded mb-4">
                {{ session('message') }}
            </div>
        @endif
        @if (session()->has('error'))
            <div class="bg-red-100 text-red-700 p-3 rounded mb-4">
                {{ session('error') }}
            </div>
        @endif

        <div class="mb-4">
            <label class="block font-medium text-sm text-gray-700">Form Title</label>
            <input type="text" wire:model="title" class="w-full border-gray-300 rounded-md shadow-sm p-2 border" placeholder="e.g. Job Application">
            @error('title') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
        </div>

        <div class="mb-4">
            <label class="block font-medium text-sm text-gray-700">Description</label>
            <textarea wire:model="description" class="w-full border-gray-300 rounded-md shadow-sm p-2 border" placeholder="Form description..."></textarea>
        </div>

        <!-- Mode Selector Tabs (Visual Canvas vs Raw JSON Editor) -->
        <div class="flex border-b mb-6">
            <button wire:click="$set('activeTab', 'builder')" type="button" class="py-2 px-4 font-semibold border-b-2 {{ $activeTab === 'builder' ? 'border-blue-600 text-blue-600' : 'border-transparent text-gray-500' }}">
                🎨 Visual Canvas
            </button>
            <button wire:click="$set('activeTab', 'json')" type="button" class="py-2 px-4 font-semibold border-b-2 {{ $activeTab === 'json' ? 'border-blue-600 text-blue-600' : 'border-transparent text-gray-500' }}">
                💻 Raw JSON Editor (Two-Way Sync)
            </button>
        </div>

        <!-- TAB 1: Visual Canvas -->
        @if($activeTab === 'builder')
            <h3 class="text-lg font-semibold mb-3">Form Fields</h3>

            @forelse($fields as $index => $field)
                <div class="border p-4 rounded-md mb-4 bg-gray-50 relative space-y-3">
                    <div class="flex justify-between items-center">
                        <span class="font-bold text-sm text-indigo-600 uppercase">Type: {{ $field['type'] }}</span>
                        <div class="space-x-1">
                            <button wire:click="moveUp({{ $index }})" type="button" class="text-gray-600 text-xs bg-white border px-2 py-1 rounded">⬆️ Up</button>
                            <button wire:click="moveDown({{ $index }})" type="button" class="text-gray-600 text-xs bg-white border px-2 py-1 rounded">⬇️ Down</button>
                            <button wire:click="duplicateField({{ $index }})" type="button" class="text-blue-600 text-xs bg-white border px-2 py-1 rounded">📋 Duplicate</button>
                            <button wire:click="removeField({{ $index }})" type="button" class="text-red-600 text-xs bg-white border px-2 py-1 rounded">🗑️ Delete</button>
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs text-gray-600">Label</label>
                            <input type="text" wire:model.live="fields.{{ $index }}.label" wire:blur="updateRawJson" class="w-full border p-1 text-sm rounded bg-white">
                        </div>
                        <div>
                            <label class="block text-xs text-gray-600">Placeholder</label>
                            <input type="text" wire:model.live="fields.{{ $index }}.placeholder" wire:blur="updateRawJson" class="w-full border p-1 text-sm rounded bg-white">
                        </div>
                    </div>

                    <!-- Options management for Dropdown, Radio, Checkbox -->
                    @if(in_array($field['type'], ['dropdown', 'radio', 'checkbox']))
                        <div class="mt-3 bg-white p-3 border rounded">
                            <label class="block text-xs font-bold text-gray-700 mb-1">Options</label>
                            @foreach($field['options'] as $optIndex => $option)
                                <div class="flex items-center gap-2 mb-1">
                                    <input type="text" wire:model.live="fields.{{ $index }}.options.{{ $optIndex }}" wire:blur="updateRawJson" class="w-full border p-1 text-xs rounded">
                                    <button wire:click="removeOption({{ $index }}, {{ $optIndex }})" type="button" class="text-red-500 text-xs font-bold px-1">✕</button>
                                </div>
                            @endforeach
                            <button wire:click="addOption({{ $index }})" type="button" class="mt-1 text-xs text-blue-600 font-semibold hover:underline">+ Add Option</button>
                        </div>
                    @endif

                    <div class="mt-2 flex items-center">
                        <input type="checkbox" wire:model.live="fields.{{ $index }}.required" wire:change="updateRawJson" class="mr-2">
                        <label class="text-xs text-gray-700 font-medium">Required Field</label>
                    </div>
                </div>
            @empty
                <p class="text-gray-500 text-sm">No fields added yet. Click a field type from the right panel to add.</p>
            @endforelse
        @endif

        <!-- TAB 2: Raw JSON Editor (Two-Way Sync) -->
        @if($activeTab === 'json')
            <div>
                <p class="text-sm text-gray-600 mb-2">You can edit the JSON directly. Changes will sync back to the visual canvas automatically.</p>
                <textarea wire:model.live.debounce.500ms="rawJson" rows="15" class="w-full font-mono text-xs bg-gray-900 text-green-400 p-4 rounded-lg shadow-inner"></textarea>
            </div>
        @endif

        @if(count($fields) > 0)
            <div class="mt-6 border-t pt-4">
                <button wire:click="saveForm" type="button" class="bg-blue-600 text-white px-6 py-2 rounded-md font-semibold hover:bg-blue-700 text-sm">Save Form & Schema</button>
            </div>
        @endif
    </div>

    <!-- Right Column: Add Fields Toolbox (10+ Types) -->
    <div class="bg-white p-6 rounded-lg shadow h-fit">
        <h3 class="text-lg font-semibold mb-4">Add Fields</h3>
        <div class="grid grid-cols-2 gap-2">
            @foreach(['text', 'textarea', 'number', 'email', 'phone', 'date', 'dropdown', 'radio', 'checkbox', 'file', 'heading', 'rating'] as $type)
                <button wire:click="addField('{{ $type }}')" type="button" class="p-2 border rounded text-sm bg-gray-50 hover:bg-gray-100 capitalize text-left">
                    ➕ {{ ucfirst($type) }}
                </button>
            @endforeach
        </div>
    </div>
</div>