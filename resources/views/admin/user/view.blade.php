<x-layouts.app>
    <div class="p-4">
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-4">
            <h2 class="text-xl font-bold text-gray-800">Users List</h2>
            <div class="flex items-center gap-2 w-full sm:w-auto">
                <form method="GET" action="{{ route('view.users') }}" class="flex items-center gap-2 w-full sm:w-auto">
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Search by ID, Name, Email, or Mobile" class="border border-gray-300 rounded px-3 py-1.5 text-sm focus:outline-none focus:ring-2 focus:ring-[#373752] w-full sm:w-72">
                    <button type="submit" class="bg-[#373752] text-white px-4 py-1.5 rounded text-sm hover:bg-[#2a2a3f] transition font-medium">Search</button>
                    @if(request('search'))
                        <a href="{{ route('view.users') }}" class="bg-gray-500 text-white px-4 py-1.5 rounded text-sm hover:bg-gray-600 transition font-medium flex items-center justify-center">Clear</a>
                    @endif
                </form>
            </div>
        </div>

        <div class="overflow-x-auto bg-white rounded-xl shadow-md">
            <table class="w-full text-sm text-left text-gray-700 border-collapse">
                <thead>
                <tr class="bg-[#373752] text-white text-sm uppercase tracking-wider">
                    <th class="px-3 py-2">ID</th>
                    <th class="px-3 py-2">Name</th>
                    <th class="px-3 py-2">Email</th>
                    <th class="px-3 py-2">Mobile</th>
                    <th class="px-3 py-2">Health Score</th>
                    <th class="px-3 py-2">Joined Date</th>
                </tr>
                </thead>

                <tbody id="userTableBody" class="divide-y divide-gray-200">
                @foreach($users as $user)
                    <tr class="hover:bg-gray-50 transition-colors">
                        <td class="px-4 py-3 font-medium text-gray-900">
                            {{ $user->id }}
                        </td>

                        <td class="px-4 py-3">
                        {{ trim(($user->first_name ?? '') . ' ' . ($user->last_name ?? '')) ?: '-' }}
                    </td>

                        <td class="px-4 py-3">
                            {{ $user->email ?? '-' }}
                        </td>

                        <td class="px-4 py-3">
                            {{ $user->mobile_no ?? '-' }}
                        </td>

                        <td class="px-4 py-3">
                            <span class="px-3 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-700">
                                {{ $user->score ?? 0 }}
                            </span>
                        </td>

                        <td class="px-4 py-3">
                            {{ $user->created_at->format('d M Y, h:i A') }}
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>

        <div class="p-4">
            {{ $users->links() }}
        </div>
    </div>
</x-layouts.app>
