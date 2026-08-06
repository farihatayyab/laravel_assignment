<div>
    <div class="max-w-6xl mx-auto p-6 bg-white shadow rounded-lg mt-10">
        <div class="flex justify-between items-center mb-6">
            <div>
                <h1 class="text-2xl font-bold">All Created Forms</h1>
                <p class="text-sm text-gray-500">Manage your forms, fill links, and view responses easily.</p>
            </div>
            <div class="space-x-2">
                <!-- Import Word / Excel Button -->
                <a href="{{ url('/forms/import') }}" class="bg-green-600 text-white px-4 py-2 rounded-md font-semibold hover:bg-green-700 text-sm">
                    📁 Import Word/Excel
                </a>
                
                <!-- AI Generate Button -->
                <a href="/ai/generate" class="bg-purple-600 text-white px-4 py-2 rounded-md font-semibold hover:bg-purple-700 text-sm">
                    ✨ Generate with AI
                </a>
                
                <!-- Create New Form Button -->
                <a href="/forms/create" class="bg-blue-600 text-white px-4 py-2 rounded-md font-semibold hover:bg-blue-700 text-sm">
                    ➕ Create New Form
                </a>
            </div>
        </div>

        @if (session()->has('message'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4 text-sm">
                {{ session('message') }}
            </div>
        @endif

        <div class="overflow-x-auto border rounded-lg">
            <table class="min-w-full divide-y divide-gray-200 text-sm">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-4 py-3 text-left font-medium text-gray-500">Title</th>
                        <th class="px-4 py-3 text-left font-medium text-gray-500">Public Fill URL</th>
                        <th class="px-4 py-3 text-left font-medium text-gray-500">Submissions</th>
                        <th class="px-4 py-3 text-right font-medium text-gray-500">Actions</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @forelse($forms as $form)
                        <tr>
                            <td class="px-4 py-3 font-semibold text-gray-800">{{ $form->title }}</td>
                            <td class="px-4 py-3">
                                <a href="{{ url('/form/' . $form->slug) }}" target="_blank" class="text-blue-600 underline text-xs truncate block max-w-xs">
                                    {{ url('/form/' . $form->slug) }}
                                </a>
                            </td>
                            <td class="px-4 py-3">
                                <a href="{{ url('/forms/' . $form->id . '/submissions') }}" class="bg-indigo-50 text-indigo-700 border border-indigo-200 px-3 py-1 rounded-md text-xs font-semibold hover:bg-indigo-100">
                                    📊 View Submissions
                                </a>
                            </td>
                            <td class="px-4 py-3 text-right space-x-2">
                                <!-- Optional: AI Edit Link per form -->
                                <a href="{{ url('/forms/' . $form->id . '/ai-edit') }}" class="text-purple-600 text-xs font-semibold hover:underline">AI Edit</a>
                                <button wire:click="deleteForm({{ $form->id }})" class="text-red-600 text-xs font-semibold hover:underline">Delete</button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-4 py-6 text-center text-gray-500">No forms created yet. Click 'Create New Form' to get started.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>