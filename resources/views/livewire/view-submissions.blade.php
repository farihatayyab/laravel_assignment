<div class="max-w-6xl mx-auto p-6 bg-white shadow rounded-lg mt-10">
    <div class="flex justify-between items-center mb-6">
        <div>
            <h1 class="text-2xl font-bold">Submissions for: {{ $form->title }}</h1>
            <p class="text-sm text-gray-500">Manage and export responses</p>
        </div>
        <button wire:click="exportCSV" class="bg-green-600 text-white px-4 py-2 rounded-md font-semibold hover:bg-green-700 text-sm">
            📥 Export CSV
        </button>
    </div>

    <!-- Search Box -->
    <div class="mb-4">
        <input type="text" wire:model.live="search" placeholder="Search submissions..." class="w-full border-gray-300 rounded-md shadow-sm p-2 border text-sm">
    </div>

    <!-- Table -->
    <div class="overflow-x-auto border rounded-lg">
        <table class="min-w-full divide-y divide-gray-200 text-sm">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-4 py-3 text-left font-medium text-gray-500">ID</th>
                    @foreach($fields as $field)
                        <th class="px-4 py-3 text-left font-medium text-gray-500">{{ $field['label'] }}</th>
                    @endforeach
                    <th class="px-4 py-3 text-left font-medium text-gray-500">Submitted At</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @forelse($submissions as $sub)
                    <tr>
                        <td class="px-4 py-3 text-gray-700">{{ $sub->id }}</td>
                        @foreach($fields as $field)
                            <td class="px-4 py-3 text-gray-700">
                                {{ is_array($sub->data[$field['id']] ?? '') ? implode(', ', $sub->data[$field['id']]) : ($sub->data[$field['id']] ?? '-') }}
                            </td>
                        @endforeach
                        <td class="px-4 py-3 text-gray-500 text-xs">{{ $sub->created_at->format('Y-m-d H:i') }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="{{ count($fields) + 2 }}" class="px-4 py-4 text-center text-gray-500">No submissions found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">
        {{ $submissions->links() }}
    </div>
</div>