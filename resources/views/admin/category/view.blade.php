<x-layouts.app>
    <div class="p-4">
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-4">
            <h2 class="text-xl font-bold text-gray-800">Organs</h2>
            <div class="flex flex-wrap items-center gap-2 w-full sm:w-auto">
                <form method="GET" action="{{ route('view.category') }}" class="flex items-center gap-2 w-full sm:w-auto">
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Search by ID or Name" class="border border-gray-300 rounded px-3 py-1.5 text-sm focus:outline-none focus:ring-2 focus:ring-[#373752] w-full sm:w-60">
                    <button type="submit" class="bg-[#373752] text-white px-4 py-1.5 rounded text-sm hover:bg-[#2a2a3f] transition font-medium">Search</button>
                    @if(request('search'))
                        <a href="{{ route('view.category') }}" class="bg-gray-500 text-white px-4 py-1.5 rounded text-sm hover:bg-gray-600 transition font-medium flex items-center justify-center">Clear</a>
                    @endif
                </form>
                <button id="deleteSelectedCategoryBtn" class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded text-sm font-medium transition whitespace-nowrap shadow-md shadow-red-600/10 hidden">
                    Delete Selected (<span id="selectedCategoriesCount">0</span>)
                </button>
                <button id="createCategoryBtn" class="bg-[#373752] text-white px-4 py-2 rounded text-sm font-medium hover:bg-[#2a2a3f] transition whitespace-nowrap">
                    Create
                </button>
            </div>
        </div>

        <div class="overflow-x-auto bg-white rounded-xl shadow-md">
            <table class="w-full text-sm text-left text-gray-700 border-collapse">
                <thead>
                <tr class="bg-[#373752] text-white text-sm uppercase tracking-wider">
                    <th class="px-3 py-2 w-10 text-center">
                        <input type="checkbox" id="selectAllCategories" class="rounded border-gray-300 text-[#373752] focus:ring-[#373752]">
                    </th>
                    <th class="px-3 py-2">ID</th>
                    <th class="px-3 py-2">Name</th>
                    <th class="px-3 py-2">Created Date</th>
                    <th class="px-3 py-2 text-center">Actions</th>
                </tr>
                </thead>

                <tbody id="categoryTableBody" class="divide-y divide-gray-200">
                @foreach($categories as $category)
                    <tr class="hover:bg-gray-50 transition-colors">
                        <td class="px-4 py-3 text-center">
                            <input type="checkbox" value="{{ $category->id }}" class="category-checkbox rounded border-gray-300 text-[#373752] focus:ring-[#373752]">
                        </td>
                        <td class="px-4 py-3 font-medium text-gray-900">
                            {{ $category->id }}
                        </td>

                        <td class="px-4 py-3">
                            {{ $category->name }}
                        </td>

                        <td class="px-4 py-3">
                            {{ $category->created_at->format('d M Y, h:i A') }}
                        </td>

                        <td class="px-4 py-3 flex justify-center gap-4">
                            <!-- Edit -->
                            <button
                                class="text-blue-600 hover:text-blue-800 transition editCategoryBtn"
                                data-id="{{ $category->id }}"
                                data-name="{{ $category->name }}">
                                <i class="fa-solid fa-pen-to-square"></i>
                            </button>

                            <!-- Delete -->
                            <button
                                class="text-red-600 hover:text-red-800 transition btnDeleteCategory"
                                data-id="{{ $category->id }}">
                                <i class="fa-solid fa-delete-left"></i>
                            </button>
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>

        {{-- Pagination --}}
        <div class="p-4">
            {{ $categories->links() }}
        </div>

        {{-- Modal --}}
        @include('admin.category.modal')
    </div>
</x-layouts.app>

<script src="{{ asset('admin/js/category.js') }}"></script>
