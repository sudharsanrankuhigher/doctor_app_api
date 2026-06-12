<x-layouts.app>
    <div class="p-4">
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-4">
            <h2 class="text-xl font-bold text-gray-800">Symptoms</h2>
            <div class="flex flex-wrap items-center gap-2 w-full sm:w-auto">
                <form method="GET" action="{{ route('view.subcategory') }}" class="flex items-center gap-2 w-full sm:w-auto">
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Search by ID or Name" class="border border-gray-300 rounded px-3 py-1.5 text-sm focus:outline-none focus:ring-2 focus:ring-[#373752] w-full sm:w-60">
                    <button type="submit" class="bg-[#373752] text-white px-4 py-1.5 rounded text-sm hover:bg-[#2a2a3f] transition font-medium">Search</button>
                    @if(request('search'))
                        <a href="{{ route('view.subcategory') }}" class="bg-gray-500 text-white px-4 py-1.5 rounded text-sm hover:bg-gray-600 transition font-medium flex items-center justify-center">Clear</a>
                    @endif
                </form>
                <button id="createSubCategoryBtn" class="bg-[#373752] text-white px-4 py-2 rounded text-sm font-medium hover:bg-[#2a2a3f] transition whitespace-nowrap">
                    Create
                </button>
            </div>
        </div>

        <div class="overflow-x-auto bg-white rounded-xl shadow-md">
            <table class="w-full text-sm text-left text-gray-700 border-collapse">
                <thead>
                <tr class="bg-[#373752] text-white text-sm uppercase tracking-wider">
                    <th class="px-3 py-2">ID</th>
                    <th class="px-3 py-2">Organs</th>
                    <th class="px-3 py-2">Symptoms</th>
                    <th class="px-3 py-2">Created Date</th>
                    <th class="px-3 py-2 text-center">Actions</th>
                </tr>
                </thead>

                <tbody id="subcategoryTableBody" class="divide-y divide-gray-200">
                @foreach($subcategories as $sub)
                    <tr class="hover:bg-gray-50 transition-colors">
                        <td class="px-4 py-3 font-medium text-gray-900">
                            {{ $sub->id }}
                        </td>

                        <td class="px-4 py-3">
                            {{ $sub->category->name ?? '-' }}
                        </td>

                        <td class="px-4 py-3">
                            {{ $sub->name }}
                        </td>

                        <td class="px-4 py-3">
                            {{ $sub->created_at->format('d M Y, h:i A') }}
                        </td>

                        <td class="px-4 py-3 flex justify-center gap-4">
                            <!-- Edit -->
                            <button
                                class="text-blue-600 hover:text-blue-800 transition editSubCategoryBtn"
                                data-id="{{ $sub->id }}"
                                data-name="{{ $sub->name }}"
                                data-category="{{ $sub->category_id }}">
                                <i class="fa-solid fa-pen-to-square"></i>
                            </button>

                            <!-- Delete -->
                            <button
                                class="text-red-600 hover:text-red-800 transition btnDeleteSubCategory"
                                data-id="{{ $sub->id }}">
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
            {{ $subcategories->links() }}
        </div>

        {{-- Modal --}}
        @include('admin.subcategory.modal')
    </div>
</x-layouts.app>

<script src="{{ asset('admin/js/subcategory.js') }}"></script>
