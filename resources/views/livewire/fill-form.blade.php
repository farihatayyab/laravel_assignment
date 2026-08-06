<div class="max-w-3xl mx-auto p-6 bg-white shadow rounded-lg mt-10">
    <h1 class="text-2xl font-bold mb-2">{{ $form->title }}</h1>
    <p class="text-gray-600 mb-6">{{ $form->description }}</p>

    @if (session()->has('success'))
        <div class="bg-green-100 text-green-700 p-4 rounded mb-4">
            {{ session('success') }}
        </div>
    @endif

    @if (session()->has('error'))
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4 text-sm">
            {{ session('error') }}
        </div>
    @endif
    <form wire:submit.prevent="submit">
        <!-- Honeypot Spam Trap (Hidden from real users, bots will fill it) -->
    <div style="display:none;" aria-hidden="true">
        <input type="text" wire:model="hp_website" tabindex="-1" autocomplete="off">
    </div>
        @foreach($form->schema['fields'] as $field)
            <div class="mb-4">
                <label class="block font-medium text-sm text-gray-700 mb-1">
                    {{ $field['label'] }} @if(!empty($field['required'])) <span class="text-red-500">*</span> @endif
                </label>

                @if($field['type'] == 'text' || $field['type'] == 'email' || $field['type'] == 'number' || $field['type'] == 'phone')
                    <input type="{{ $field['type'] == 'phone' ? 'text' : $field['type'] }}" 
                           wire:model="responses.{{ $field['id'] }}" 
                           placeholder="{{ $field['placeholder'] ?? '' }}" 
                           class="w-full border-gray-300 rounded-md shadow-sm p-2 border"
                           @if(!empty($field['required'])) required @endif>

                @elseif($field['type'] == 'textarea')
                    <textarea wire:model="responses.{{ $field['id'] }}" 
                              placeholder="{{ $field['placeholder'] ?? '' }}" 
                              class="w-full border-gray-300 rounded-md shadow-sm p-2 border"
                              @if(!empty($field['required'])) required @endif></textarea>

                @elseif($field['type'] == 'dropdown' || $field['type'] == 'select')
                    <select wire:model="responses.{{ $field['id'] }}" class="w-full border-gray-300 rounded-md shadow-sm p-2 border" @if(!empty($field['required'])) required @endif>
                        <option value="">Select an option</option>
                        @foreach($field['options'] ?? ['Option 1', 'Option 2'] as $option)
                            <option value="{{ $option }}">{{ $option }}</option>
                        @endforeach
                    </select>

                @elseif($field['type'] == 'checkbox')
                    <div class="flex items-center mt-2">
                        <input type="checkbox" 
                               wire:model="responses.{{ $field['id'] }}" 
                               id="checkbox_{{ $field['id'] }}"
                               class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500 h-4 w-4">
                        <label for="checkbox_{{ $field['id'] }}" class="ml-2 text-sm text-gray-600">
                            {{ $field['checkbox_label'] ?? 'Yes / Agree' }}
                        </label>
                    </div>

                @elseif($field['type'] == 'date')
                    <input type="date" wire:model="responses.{{ $field['id'] }}" class="w-full border-gray-300 rounded-md shadow-sm p-2 border" @if(!empty($field['required'])) required @endif>
                @endif
            </div>
        @endforeach

        <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded-md font-semibold hover:bg-blue-700">Submit Form</button>
    </form>
</div>