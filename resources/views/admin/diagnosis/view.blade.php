<x-layouts.app>
    <div class="p-4">
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-4">
            <h2 class="text-xl font-bold text-gray-800">Diagnoses</h2>
            <div class="flex flex-wrap items-center gap-2 w-full sm:w-auto">
                <form method="GET" action="{{ route('view.diagnosis') }}" class="flex items-center gap-2 w-full sm:w-auto">
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Search by ID, Diagnosis or Symptom" class="border border-gray-300 rounded px-3 py-1.5 text-sm focus:outline-none focus:ring-2 focus:ring-[#373752] w-full sm:w-72">
                    <button type="submit" class="bg-[#373752] text-white px-4 py-1.5 rounded text-sm hover:bg-[#2a2a3f] transition font-medium">Search</button>
                    @if(request('search'))
                        <a href="{{ route('view.diagnosis') }}" class="bg-gray-500 text-white px-4 py-1.5 rounded text-sm hover:bg-gray-600 transition font-medium flex items-center justify-center">Clear</a>
                    @endif
                </form>
                <button id="deleteAllDiagnosisBtn" class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded text-sm font-medium transition whitespace-nowrap shadow-md shadow-red-600/10">
                    Delete All
                </button>
                <button id="createDiagnosisBtn" class="bg-[#373752] hover:bg-[#2a2a3f] text-white px-4 py-2 rounded text-sm font-medium transition whitespace-nowrap">
                    Create
                </button>
            </div>
        </div>
 
        <div class="overflow-x-auto bg-white rounded-xl shadow-md">
            <table class="w-full text-sm text-left text-gray-700 border-collapse">
                <thead>
                <tr class="bg-[#373752] text-white text-sm uppercase tracking-wider">
                    <th class="px-3 py-2">ID</th>
                    <th class="px-3 py-2">Primary Symptom</th>
                    <th class="px-3 py-2">Diagnosis</th>
                    <th class="px-3 py-2">Associated Symptoms</th>
                    <th class="px-3 py-2">Severity</th>
                    <th class="px-3 py-2">Progression</th>
                    <th class="px-3 py-2">Age</th>
                    <th class="px-3 py-2">Gender</th>
                    <th class="px-3 py-2">Created Date</th>
                    <th class="px-3 py-2 text-center">Actions</th>
                </tr>
                </thead>
 
                <tbody id="diagnosisTableBody" class="divide-y divide-gray-200">
                @foreach($diagnoses as $diagnosis)
                    <tr class="hover:bg-gray-50 transition-colors">
                        <td class="px-4 py-3 font-medium text-gray-900">
                            {{ $diagnosis->id }}
                        </td>
 
                        <td class="px-4 py-3">
                            <span class="text-xs text-gray-400 block">{{ $diagnosis->symptom->category->name ?? '-' }}</span>
                            {{ $diagnosis->symptom->name ?? '-' }}
                        </td>
 
                        <td class="px-4 py-3 font-semibold text-[#373752]">
                            {{ $diagnosis->diagnosis }}
                        </td>
 
                        <td class="px-4 py-3">
                            @if(is_array($diagnosis->associated_symptoms))
                                {{ implode(', ', App\Models\AssociatedSymptom::whereIn('id', $diagnosis->associated_symptoms)->pluck('associated_symptom')->toArray()) }}
                            @else
                                {{ $diagnosis->associated_symptoms }}
                            @endif
                        </td>
 
                        <td class="px-4 py-3">
                            {{ $diagnosis->severity ?? '-' }}
                        </td>
 
                        <td class="px-4 py-3">
                            {{ $diagnosis->progression ?? '-' }}
                        </td>
 
                        <td class="px-4 py-3">
                            {{ $diagnosis->age ?? '-' }}
                        </td>
 
                        <td class="px-4 py-3 uppercase">
                            {{ $diagnosis->gender ?? '-' }}
                        </td>
 
                        <td class="px-4 py-3">
                            {{ $diagnosis->created_at->format('d M Y, h:i A') }}
                        </td>
 
                        <td class="px-4 py-3 flex justify-center gap-4">
                            <!-- Edit -->
                            <button
                                class="text-blue-600 hover:text-blue-800 transition editDiagnosisBtn"
                                data-id="{{ $diagnosis->id }}"
                                data-symptom_id="{{ $diagnosis->symptom_id }}"
                                data-diagnosis="{{ $diagnosis->diagnosis }}"
                                data-associated_symptoms="{{ json_encode($diagnosis->associated_symptoms) }}"
                                data-progression="{{ $diagnosis->progression }}"
                                data-severity="{{ $diagnosis->severity }}"
                                data-age="{{ $diagnosis->age }}"
                                data-gender="{{ $diagnosis->gender }}"
                                data-risk_factors="{{ $diagnosis->risk_factors }}">
                                <i class="fa-solid fa-pen-to-square"></i>
                            </button>
 
                            <!-- Delete -->
                            <button
                                class="text-red-600 hover:text-red-800 transition btnDeleteDiagnosis"
                                data-id="{{ $diagnosis->id }}">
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
            {{ $diagnoses->links() }}
        </div>
 
        {{-- Modal --}}
        @include('admin.diagnosis.modal')
    </div>
</x-layouts.app>
 
<script src="{{ asset('admin/js/diagnosis.js') }}"></script>
