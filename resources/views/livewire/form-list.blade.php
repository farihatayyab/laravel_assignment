<div>
    <div class="max-w-6xl mx-auto p-4 sm:p-6 bg-white shadow rounded-lg mt-6 sm:mt-10">
        <!-- Header Section -->
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-6">
            <div>
                <h1 class="text-xl sm:text-2xl font-bold">All Created Forms</h1>
                <p class="text-xs sm:text-sm text-gray-500">Manage your forms, fill links, and view responses easily.</p>
            </div>
            
            <!-- Action Buttons (Responsive Grid/Flex) -->
            <div class="flex flex-wrap items-center gap-2 w-full sm:w-auto">
                <!-- Import Word / Excel Button -->
                <a href="{{ url('/forms/import') }}" class="flex-1 sm:flex-none text-center bg-green-600 text-white px-3 sm:px-4 py-2 rounded-md font-semibold hover:bg-green-700 text-xs sm:text-sm">
                    📁 Import Word/Excel
                </a>
                
                <!-- AI Generate Button -->
                <a href="/ai/generate" class="flex-1 sm:flex-none text-center bg-purple-600 text-white px-3 sm:px-4 py-2 rounded-md font-semibold hover:bg-purple-700 text-xs sm:text-sm">
                    ✨ Generate with AI
                </a>
                
                <!-- Create New Form Button -->
                <a href="/forms/create" class="flex-1 sm:flex-none text-center bg-blue-600 text-white px-3 sm:px-4 py-2 rounded-md font-semibold hover:bg-blue-700 text-xs sm:text-sm">
                    ➕ Create New Form
                </a>
            </div>
        </div>

        @if (session()->has('message'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4 text-xs sm:text-sm">
                {{ session('message') }}
            </div>
        @endif

        <!-- Responsive Table Container -->
        <div class="overflow-x-auto border rounded-lg shadow-sm">
            <table class="min-w-full divide-y divide-gray-200 text-xs sm:text-sm">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-3 sm:px-4 py-3 text-left font-medium text-gray-500 uppercase tracking-wider">Title</th>
                        <th class="px-3 sm:px-4 py-3 text-left font-medium text-gray-500 uppercase tracking-wider">Public Fill URL</th>
                        <th class="px-3 sm:px-4 py-3 text-left font-medium text-gray-500 uppercase tracking-wider">Submissions</th>
                        <th class="px-3 sm:px-4 py-3 text-right font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @forelse($forms as $form)
                        <tr class="hover:bg-gray-50 transition-colors">
                            <td class="px-3 sm:px-4 py-3 font-semibold text-gray-800 whitespace-nowrap">
                                {{ $form->title }}
                            </td>
                            <td class="px-3 sm:px-4 py-3">
                                <a href="{{ url('/form/' . $form->slug) }}" target="_blank" class="text-blue-600 underline text-xs truncate block max-w-[150px] sm:max-w-xs">
                                    {{ url('/form/' . $form->slug) }}
                                </a>
                            </td>
                            <td class="px-3 sm:px-4 py-3 whitespace-nowrap">
                                <a href="{{ url('/forms/' . $form->id . '/submissions') }}" class="inline-flex items-center bg-indigo-50 text-indigo-700 border border-indigo-200 px-2.5 py-1 rounded-md text-xs font-semibold hover:bg-indigo-100">
                                    📊 View Submissions
                                </a>
                            </td>
                            <td class="px-3 sm:px-4 py-3 text-right whitespace-nowrap space-x-2">
                                <a href="{{ url('/forms/' . $form->id . '/ai-edit') }}" class="text-purple-600 text-xs font-semibold hover:underline">AI Edit</a>
                                <button wire:click="deleteForm({{ $form->id }})" class="text-red-600 text-xs font-semibold hover:underline">Delete</button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-4 py-8 text-center text-gray-500 text-sm">
                                No forms created yet. Click 'Create New Form' to get started.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>