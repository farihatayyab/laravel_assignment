<div class="max-w-4xl mx-auto p-6 bg-white shadow rounded-lg mt-10 mb-10">
    <h1 class="text-2xl font-bold mb-2">🤖 AI Form Generator</h1>
    <p class="text-sm text-gray-500 mb-6">Describe the form you want in natural language, and AI will build it for you.</p>

    @if (session()->has('message'))
        <div class="bg-green-100 text-green-700 p-3 rounded mb-4 text-sm font-medium">{{ session('message') }}</div>
    @endif

    @if (session()->has('error'))
        <div class="bg-red-100 text-red-700 p-3 rounded mb-4 text-sm font-medium">{{ session('error') }}</div>
    @endif

    <div class="space-y-4">
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Your Prompt</label>
            <textarea wire:model="prompt" rows="3" class="w-full border rounded-md p-3 text-sm focus:ring-2 focus:ring-indigo-500 focus:outline-none" placeholder="e.g. internship application with education history, skills and resume upload"></textarea>
            @error('prompt') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
        </div>

        <button wire:click="generateForm" wire:loading.attr="disabled" class="bg-indigo-600 text-white px-6 py-2 rounded-md font-semibold hover:bg-indigo-700 text-sm flex items-center gap-2">
            <span wire:loading.remove>✨ Generate Form with AI</span>
            <span wire:loading>Generating schema... Please wait...</span>
        </button>
    </div>

    @if($generatedSchema)
        <div class="mt-8 border-t pt-6">
            <h2 class="text-lg font-semibold mb-3">Preview Generated Form Fields</h2>
            
            <!-- AI Form Editing Section -->
            <div class="mb-4 p-4 bg-purple-50 border border-purple-200 rounded-lg">
                <label class="block text-sm font-semibold text-purple-900 mb-1">✨ Edit this form using AI</label>
                <p class="text-xs text-purple-700 mb-2">e.g. "add an emergency contact section", "make phone required", or "translate labels"</p>
                <div class="flex gap-2">
                    <input type="text" wire:model="editPrompt" placeholder="Type changes you want..." class="w-full border rounded-md p-2 text-sm bg-white focus:ring-2 focus:ring-purple-500 focus:outline-none">
                    <button wireclick="editForm" wire:loading.attr="disabled" class="bg-purple-600 text-white px-4 py-2 rounded-md font-semibold hover:bg-purple-700 text-sm whitespace-nowrap">
                        <span wire:loading.remove>Update with AI</span>
                        <span wire:loading>Updating...</span>
                    </button>
                </div>
                @error('editPrompt') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
            </div>

            <!-- Fields List -->
            <div class="space-y-3 bg-gray-50 p-4 rounded-lg border">
                @foreach($generatedSchema['fields'] ?? [] as $field)
                    <div class="p-3 bg-white border rounded shadow-sm flex justify-between items-center">
                        <div>
                            <span class="font-bold text-sm text-gray-800">{{ $field['label'] }}</span>
                            <span class="ml-2 text-xs bg-blue-100 text-blue-800 px-2 py-0.5 rounded uppercase">{{ $field['type'] }}</span>
                        </div>
                        @if(!empty($field['required']))
                            <span class="text-xs text-red-500 font-semibold">Required</span>
                        @endif
                    </div>
                @endforeach
            </div>

            <!-- Save Button -->
            <div class="mt-4">
                @if(!$savedForm)
                    <button wire:click="saveAiForm" class="bg-green-600 text-white px-6 py-2 rounded-md font-semibold hover:bg-green-700 text-sm">
                        💾 Save Form to Database
                    </button>
                @else
                    <span class="text-xs bg-green-100 text-green-800 px-3 py-1.5 rounded font-semibold">Form Saved & Versioned Successfully!</span>
                @endif
            </div>
        </div>
    @endif

    <!-- Version History & Rollback Section -->
    @if($savedForm && $savedForm->versions && $savedForm->versions->count() > 0)
        <div class="mt-8 border-t pt-6">
            <h3 class="text-lg font-semibold mb-3">📦 Form Version History & Rollback</h3>
            <div class="bg-gray-50 p-4 rounded-lg border shadow-sm">
                <ul class="divide-y divide-gray-200">
                    @foreach($savedForm->versions as $version)
                        <li class="py-3 flex items-center justify-between text-sm">
                            <div>
                                <span class="font-bold text-gray-800">Version #{{ $version->version_number }}</span>
                                <span class="text-xs text-gray-500 block">{{ $version->created_at->format('M d, Y - h:i A') }}</span>
                            </div>

                            @if($loop->first)
                                <span class="px-3 py-1 bg-green-100 text-green-700 text-xs font-bold rounded-full">Current Active</span>
                            @else
                                <button wire:click="rollbackToVersion({{ $version->id }})" 
                                        wire:confirm="Are you sure you want to rollback to Version #{{ $version->version_number }}?"
                                        class="px-3 py-1 bg-amber-500 hover:bg-amber-600 text-white text-xs font-semibold rounded transition">
                                    Restore / Rollback
                                </button>
                            @endif
                        </li>
                    @endforeach
                </ul>
            </div>
        </div>
    @endif
</div>