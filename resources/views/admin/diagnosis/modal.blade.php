<div id="diagnosisModal"
     x-data="{ open:false, form: { diagnosis_id: 0, symptom_id: [], diagnosis: '', associated_symptoms: [], progression: '', severity: '', age: '', gender: '', risk_factors: '' } }"
     x-show="open"
     class="fixed inset-0 flex items-center justify-center z-50 overflow-y-auto"
     style="display:none">

    <!-- Backdrop with premium blur -->
    <div class="absolute inset-0 bg-slate-900/60 backdrop-blur-sm transition-opacity" @click="open=false"></div>

    <!-- Modal Box -->
    <div class="bg-white rounded-2xl shadow-2xl w-[650px] max-w-[95%] relative z-10 max-h-[90vh] overflow-y-auto my-8 border border-gray-100 transform transition-all duration-300">
        
        <!-- Header -->
        <div class="flex justify-between items-center px-8 py-5 border-b border-gray-100 bg-gray-50/55 rounded-t-2xl">
            <div>
                <h2 class="text-xl font-bold text-gray-800 tracking-tight" id="diagnosis_label">Add Diagnosis</h2>
                <p class="text-xs text-gray-500 mt-0.5">Map a primary symptom to its associated secondary indicators.</p>
            </div>
            <button type="button" @click="open=false" class="text-gray-400 hover:text-gray-600 hover:bg-gray-100 p-2 rounded-full transition-all duration-200">
                <i class="fa-solid fa-xmark text-lg"></i>
            </button>
        </div>

        <form id="diagnosisForm" class="p-8 space-y-5">
            <input type="hidden" name="diagnosis_id" x-model="form.diagnosis_id" />

            <!-- Primary Symptom Selection -->
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1.5 flex items-center gap-1">
                    <span>Primary Symptom(s)</span> 
                    <span class="text-red-500 font-bold">*</span>
                </label>
                <select name="symptom_id[]" id="symptom_id"
                        multiple="multiple"
                        class="form-input w-full">
                    @foreach($symptoms as $sym)
                        <option value="{{ $sym->id }}">{{ $sym->category->name ?? 'Unknown Organ' }} -> {{ $sym->name }}</option>
                    @endforeach
                </select>
            </div>

            <!-- Diagnosis Name -->
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1.5">
                    <span>Diagnosis Name</span>
                    <span class="text-red-500 font-bold">*</span>
                </label>
                <input type="text" name="diagnosis"
                       x-model="form.diagnosis"
                       placeholder="Enter diagnosis / disease name"
                       class="form-input w-full border border-gray-300 rounded-lg px-3 py-2.5 text-sm focus:outline-none focus:border-[#373752] focus:ring-4 focus:ring-[#373752]/10 transition-all duration-200">
            </div>

            <!-- Associated Symptoms -->
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1.5 flex items-center gap-1">
                    <span>Associated Symptoms (Optional)</span>
                </label>
                <select name="associated_symptoms[]" id="associated_symptoms" multiple="multiple"
                        class="form-input select2 w-full">
                </select>
            </div>

            <!-- Optional Parameters Section Title -->
            <div class="pt-2 pb-1 border-b border-gray-100">
                <span class="text-xs font-bold uppercase tracking-wider text-gray-400">Optional Parameters</span>
            </div>

            <!-- Flex grid for nullable parameters -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                <!-- Severity -->
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1.5">Severity</label>
                    <select name="severity"
                            x-model="form.severity"
                            class="form-input w-full border border-gray-300 rounded-lg px-3 py-2.5 text-sm focus:outline-none focus:border-[#373752] focus:ring-4 focus:ring-[#373752]/10 bg-white transition-all duration-200">
                        <option value="">Select Severity</option>
                        <option value="Mild">Mild</option>
                        <option value="Moderate">Moderate</option>
                        <option value="Severe">Severe</option>
                    </select>
                </div>

                <!-- Progression -->
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1.5">Progression</label>
                    <input type="text" name="progression"
                           x-model="form.progression"
                           placeholder="e.g. Acute, Chronic, Gradual"
                           class="form-input w-full border border-gray-300 rounded-lg px-3 py-2.5 text-sm focus:outline-none focus:border-[#373752] focus:ring-4 focus:ring-[#373752]/10 transition-all duration-200">
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                <!-- Age Group -->
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1.5">Age Group / Limit</label>
                    <input type="text" name="age"
                           x-model="form.age"
                           placeholder="e.g. All Ages, Adults, 18-65"
                           class="form-input w-full border border-gray-300 rounded-lg px-3 py-2.5 text-sm focus:outline-none focus:border-[#373752] focus:ring-4 focus:ring-[#373752]/10 transition-all duration-200">
                </div>

                <!-- Gender -->
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1.5">Gender</label>
                    <select name="gender"
                            x-model="form.gender"
                            class="form-input w-full border border-gray-300 rounded-lg px-3 py-2.5 text-sm focus:outline-none focus:border-[#373752] focus:ring-4 focus:ring-[#373752]/10 bg-white transition-all duration-200">
                        <option value="">Select Gender</option>
                        <option value="both">Both</option>
                        <option value="male">Male</option>
                        <option value="female">Female</option>
                    </select>
                </div>
            </div>

            <!-- Risk Factors -->
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1.5">Risk Factors</label>
                <textarea name="risk_factors"
                          x-model="form.risk_factors"
                          rows="3"
                          placeholder="Describe pre-existing risk factors (e.g. diabetes, hypertension)"
                          class="form-input w-full border border-gray-300 rounded-lg px-3 py-2.5 text-sm focus:outline-none focus:border-[#373752] focus:ring-4 focus:ring-[#373752]/10 transition-all duration-200"></textarea>
            </div>

            <!-- Buttons / Footer -->
            <div class="flex justify-end gap-3 pt-5 border-t border-gray-100 mt-2">
                <button type="button" @click="open=false"
                        class="px-5 py-2.5 rounded-lg border border-gray-300 text-gray-700 font-medium hover:bg-gray-50 active:scale-[0.98] transition-all duration-150">
                    Cancel
                </button>
                <button type="submit"
                        class="bg-[#373752] hover:bg-[#2a2a3f] text-white px-6 py-2.5 rounded-lg font-medium shadow-md shadow-[#373752]/10 hover:shadow-lg hover:scale-[1.02] active:scale-[0.98] transition-all duration-150"
                        id="save_diagnosis">
                    Save
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    window.associatedSymptomsMap = @json($associatedSymptomsGrouped ?? []);
</script>

<div id="deleteDiagnosisModal"
     x-data="{ open: false, deleteId: null, isAll: false }"
     x-show="open"
     class="fixed inset-0 flex items-center justify-center z-50"
     style="display:none">

    <div class="absolute inset-0 bg-slate-900/60 backdrop-blur-sm transition-opacity" @click="open=false"></div>

    <div class="bg-white p-6 rounded-xl shadow-xl w-[400px] relative z-10 border border-gray-100">
        <h2 class="text-lg font-bold mb-3 text-gray-800" x-text="isAll ? 'Confirm Delete All' : 'Confirm Delete'">Confirm Delete</h2>
        <p class="text-gray-600 mb-6 text-sm" x-text="isAll ? 'Are you sure you want to delete ALL diagnoses? This action cannot be undone.' : 'Are you sure you want to delete this diagnosis mapping? This action cannot be undone.'">Are you sure you want to delete this diagnosis mapping? This action cannot be undone.</p>

        <div class="flex justify-end gap-3 pt-3 border-t border-gray-50">
            <button @click="open=false"
                class="px-4 py-2 border border-gray-300 rounded-lg text-gray-700 font-medium hover:bg-gray-50 transition">Cancel</button>

            <button @click="isAll ? deleteAllDiagnosis() : deleteDiagnosis(deleteId)"
                class="px-4 py-2 bg-red-600 hover:bg-red-700 text-white rounded-lg font-medium transition shadow-md shadow-red-600/10">
                Delete
            </button>
        </div>
    </div>
</div>

<style>
    /* Custom premium Select2 Styling */
    .select2-container--default .select2-selection--single,
    .select2-container--default .select2-selection--multiple {
        border: 1px solid #d1d5db !important;
        border-radius: 0.5rem !important;
        padding: 0.25rem 0.5rem !important;
        min-height: 42px !important;
        font-size: 0.95rem !important;
        color: #374151 !important;
        background-color: #fff !important;
        transition: all 0.2s ease-in-out !important;
        box-shadow: 0 1px 2px 0 rgba(0, 0, 0, 0.05) !important;
    }

    .select2-container--default .select2-selection--single:focus-within,
    .select2-container--default .select2-selection--multiple:focus-within,
    .select2-container--default.select2-container--focus .select2-selection--single,
    .select2-container--default.select2-container--focus .select2-selection--multiple {
        border-color: #373752 !important;
        box-shadow: 0 0 0 3px rgba(55, 55, 82, 0.15) !important;
        outline: none !important;
    }

    .select2-container--default .select2-selection--single .select2-selection__rendered {
        line-height: 32px !important;
        color: #374151 !important;
    }

    .select2-container--default .select2-selection--single .select2-selection__arrow {
        height: 40px !important;
        right: 8px !important;
    }

    .select2-container--default .select2-selection--multiple .select2-selection__choice {
        background-color: #f3f4f6 !important;
        border: 1px solid #e5e7eb !important;
        border-radius: 0.375rem !important;
        padding: 0.2rem 0.5rem !important;
        font-size: 0.85rem !important;
        color: #373752 !important;
        margin-top: 4px !important;
    }

    .select2-container--default .select2-selection--multiple .select2-selection__choice__remove {
        border-right: 1px solid #e5e7eb !important;
        color: #ef4444 !important;
        padding-right: 4px !important;
        margin-right: 4px !important;
    }

    .select2-dropdown {
        border: 1px solid #e5e7eb !important;
        border-radius: 0.5rem !important;
        box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05) !important;
        z-index: 9999 !important;
        overflow: hidden !important;
    }

    .select2-container--default .select2-results__option--highlighted[aria-selected] {
        background-color: #373752 !important;
        color: #ffffff !important;
    }

    .select2-results__option {
        padding: 8px 12px !important;
        font-size: 0.9rem !important;
    }
</style>
