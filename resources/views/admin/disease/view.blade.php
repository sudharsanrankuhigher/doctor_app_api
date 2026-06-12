<x-layouts.app>
    <div class="p-4">
        <div class="flex justify-between items-center mb-4">
    <h2 class="text-xl font-bold">Diseases</h2>

    <div class="flex gap-2">
        {{-- <button id="importDiseaseBtn"
            class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded">
            Import
        </button> --}}

        <button id="createDiseaseBtn"
            class="bg-[#373752] hover:bg-[#2a2a3f] text-white px-4 py-2 rounded">
            Create
        </button>
    </div>
</div>

        <div class="overflow-x-auto bg-white rounded-xl shadow-md">
            <table class="w-full text-sm text-left text-gray-700 border-collapse">
                <thead>
                <tr class="bg-[#373752] text-white text-sm uppercase tracking-wider">
                    <th class="px-3 py-2">ID</th>
                    <th class="px-3 py-2">Symptoms</th>
                    <th class="px-3 py-2">Disease Name</th>
                    <th class="px-3 py-2">Secondary Symptom</th>
                    <th class="px-3 py-2">Tertiary Symptom</th>
                    <th class="px-3 py-2">Duration</th>
                    <th class="px-3 py-2">Progression</th>
                    <th class="px-3 py-2">Intensity</th>
                    <th class="px-3 py-2">Created Date</th>
                    <th class="px-3 py-2 text-center">Actions</th>
                </tr>
                </thead>

                <tbody id="diseaseTableBody" class="divide-y divide-gray-200">
                @foreach($diseases as $disease)
                    <tr class="hover:bg-gray-50 transition-colors">
                        <td class="px-4 py-3 font-medium text-gray-900">
                            {{ $disease->id }}
                        </td>

                        <td class="px-4 py-3">
                            {{ $disease->category->name ?? '-' }}
                        </td>

                        <td class="px-4 py-3">
                            {{ $disease->disease_name }}
                        </td>

                        <td class="px-4 py-3">
                            {{ $disease->secondary_symptom }}
                        </td>

                        <td class="px-4 py-3">
                            {{ $disease->tertiary_symptom }}
                        </td>

                        <td class="px-4 py-3">
                            {{ $disease->duration }}
                        </td>

                        <td class="px-4 py-3">
                            {{ $disease->progression }}
                        </td>

                        <td class="px-4 py-3">
                            {{ $disease->intensity }}
                        </td>

                        <td class="px-4 py-3">
                            {{ $disease->created_at->format('d M Y, h:i A') }}
                        </td>

                        <td class="px-4 py-3 flex justify-center gap-4">
                            <!-- Edit -->
                            <button
                                class="text-blue-600 hover:text-blue-800 transition editDiseaseBtn"
                                data-id="{{ $disease->id }}"
                                data-category_id="{{ $disease->category_id }}"
                                data-disease_name="{{ $disease->disease_name }}"
                                data-secondary_symptom="{{ $disease->secondary_symptom }}"
                                data-tertiary_symptom="{{ $disease->tertiary_symptom }}"
                                data-duration="{{ $disease->duration }}"
                                data-progression="{{ $disease->progression }}"
                                data-intensity="{{ $disease->intensity }}"
                                data-alcohol_use="{{ $disease->alcohol_use }}"
                                data-smoking="{{ $disease->smoking }}"
                                data-hypertens="{{ $disease->hypertens }}"
                                data-diabetes="{{ $disease->diabetes }}"
                                data-diet_type="{{ $disease->diet_type }}"
                                data-probability="{{ $disease->probability }}"
                                data-reason="{{ $disease->reason }}">
                                <i class="fa-solid fa-pen-to-square"></i>
                            </button>

                            <!-- Delete -->
                            <button
                                class="text-red-600 hover:text-red-800 transition btnDeleteDisease"
                                data-id="{{ $disease->id }}">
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
            {{ $diseases->links() }}
        </div>

        {{-- Modal --}}
        @include('admin.disease.modal')
        @include('admin.disease.import-modal')
    </div>
</x-layouts.app>

<script src="{{ asset('admin/js/disease.js') }}"></script>
