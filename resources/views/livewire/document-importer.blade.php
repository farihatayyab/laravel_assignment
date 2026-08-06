<div class="max-w-4xl mx-auto p-6 bg-white shadow rounded-lg mt-10">
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-gray-800">📄 Import Form from Word or Excel</h1>
        <p class="text-sm text-gray-500">Upload a .docx or .xlsx file to automatically extract fields and preview them before saving.</p>
    </div>

    @if (session()->has('message'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4 text-sm">
            {{ session('message') }}
        </div>
    @endif

    <!-- Upload Form -->
    <form wire:submit.prevent="parseDocument" class="space-y-4 border p-4 rounded-lg bg-gray-50">
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Select Document (.docx, .xlsx)</label>
            <input type="file" wire:model="document" class="block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100">
            @error('document') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
        </div>

        <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded-md text-sm font-semibold hover:bg-blue-700">
            <span wire:loading.remove>Upload & Parse Document</span>
            <span wire:loading>Parsing file... Please wait</span>
        </button>
    </form>

    <!-- Preview & Mapping Screen -->
    @if($isParsed)
        <div class="mt-8">
            <h2 class="text-lg font-bold text-gray-800 mb-2">🔍 Preview & Field Mapping</h2>
            <p class="text-xs text-gray-500 mb-4">Review the detected fields below, adjust their types or labels if needed, and then commit.</p>

            <div class="overflow-x-auto border rounded-lg">
                <table class="min-w-full divide-y divide-gray-200 text-sm">
                    <thead class="bg-gray-100">
                        <tr>
                            <th class="px-4 py-3 text-left font-medium text-gray-600">Field Label</th>
                            <th class="px-4 py-3 text-left font-medium text-gray-600">Detected Type</th>
                            <th class="px-4 py-3 text-center font-medium text-gray-600">Required</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @foreach($extractedData as $index => $field)
                            <tr>
                                <td class="px-4 py-3">
                                    <input type="text" wire:model="extractedData.{{ $index }}.label" class="border-gray-300 rounded-md shadow-sm text-sm w-full p-1 border">
                                </td>
                                <td class="px-4 py-3">
                                    <select wire:model="extractedData.{{ $index }}.type" class="border-gray-300 rounded-md shadow-sm text-sm p-1 border">
                                        <option value="text">Text</option>
                                        <option value="textarea">Textarea</option>
                                        <option value="number">Number</option>
                                        <option value="select">Select / Dropdown</option>
                                        <option value="checkbox">Checkbox</option>
                                    </select>
                                </td>
                                <td class="px-4 py-3 text-center">
                                    <input type="checkbox" wire:model="extractedData.{{ $index }}.required" class="rounded border-gray-300 text-blue-600 shadow-sm">
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="mt-4 flex justify-end">
                <button type="button" wire:click="saveForm" class="bg-green-600 text-white px-5 py-2 rounded-md text-sm font-semibold hover:bg-green-700">
                    💾 Save & Create Form
                </button>
            </div>
        </div>
    @endif
</div>