<div id="diseaseModal"
     x-data="{ open:false, form: {
        id: 0,
        category_id: '',
        disease_name: '',
        secondary_symptom: '',
        tertiary_symptom: '',
        duration: '',
        progression: '',
        intensity: '',
        alcohol_use: 'no',
        smoking: 'no',
        hypertens: 'no',
        diabetes: 'no',
        diet_type: '',
        probability: '',
        reason: ''
     }}"
     x-show="open"
     class="fixed inset-0 flex items-center justify-center z-50"
     style="display:none">

    <!-- Backdrop -->
    <div class="absolute inset-0 bg-black/40" @click="open=false"></div>

    <!-- Modal Box -->
    <div class="bg-white p-8 rounded-2xl shadow-2xl w-[700px] max-w-[95%] relative z-10 overflow-y-auto max-h-[90vh]">
        <h2 class="text-2xl font-bold mb-6 text-gray-800" id="disease_label">Add Disease</h2>

        <form id="diseaseForm" class="space-y-5">
            <input type="hidden" name="id" x-model="form.id" id="disease_id" />

            <!-- Category -->
            <div>
                <label class="block text-gray-700 font-medium mb-2">Symptoms</label>
               <select name="category_id" id="category_id" x-model="form.category_id"
               class="form-input select2 w-full border border-gray-300 rounded-lg p-2 focus:ring-2 focus:ring-[#373752]">

                    <option value="">Select Symptoms</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                    @endforeach
                </select>  
            </div>

            <!-- Disease Name -->
            <div>
                <label class="block text-gray-700 font-medium mb-2">Disease Name</label>
                <input type="text" name="disease_name" x-model="form.disease_name"
                       class="form-input w-full border border-gray-300 rounded-lg p-2"
                       placeholder="Enter disease name">
            </div>

            <!-- Symptoms -->
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-gray-700 font-medium mb-2">Secondary Symptom</label>
                    <input type="text" name="secondary_symptom" x-model="form.secondary_symptom"
                           class="form-input w-full border border-gray-300 rounded-lg p-2">
                </div>

                <div>
                    <label class="block text-gray-700 font-medium mb-2">Tertiary Symptom</label>
                    <input type="text" name="tertiary_symptom" x-model="form.tertiary_symptom"
                           class="form-input w-full border border-gray-300 rounded-lg p-2">
                </div>
            </div>

            <!-- Duration / Progression / Intensity -->
            <div class="grid grid-cols-3 gap-4">
                <div>
                    <label class="block text-gray-700 font-medium mb-2">Duration</label>
                    <input type="text" name="duration" x-model="form.duration"
                           class="form-input w-full border border-gray-300 rounded-lg p-2">
                </div>

                <div>
                    <label class="block text-gray-700 font-medium mb-2">Progression</label>
                    <input type="text" name="progression" x-model="form.progression"
                           class="form-input w-full border border-gray-300 rounded-lg p-2">
                </div>

                <div>
                    <label class="block text-gray-700 font-medium mb-2">Intensity</label>
                    <input type="text" name="intensity" x-model="form.intensity"
                           class="form-input w-full border border-gray-300 rounded-lg p-2">
                </div>
            </div>

            <!-- Lifestyle -->
            <div class="grid grid-cols-4 gap-4">
                <div>
                    <label class="block text-gray-700 font-medium mb-2">Alcohol Use</label>
                    <select name="alcohol_use" x-model="form.alcohol_use"
                            class="form-input w-full border border-gray-300 rounded-lg p-2">
                        <option value="yes">Yes</option>
                        <option value="no">No</option>
                    </select>
                </div>

                <div>
                    <label class="block text-gray-700 font-medium mb-2">Smoking</label>
                    <select name="smoking" x-model="form.smoking"
                            class="form-input w-full border border-gray-300 rounded-lg p-2">
                        <option value="yes">Yes</option>
                        <option value="no">No</option>
                    </select>
                </div>

                <div>
                    <label class="block text-gray-700 font-medium mb-2">Hypertension</label>
                    <select name="hypertens" x-model="form.hypertens"
                            class="form-input w-full border border-gray-300 rounded-lg p-2">
                        <option value="yes">Yes</option>
                        <option value="no">No</option>
                    </select>
                </div>

                <div>
                    <label class="block text-gray-700 font-medium mb-2">Diabetes</label>
                    <select name="diabetes" x-model="form.diabetes"
                            class="form-input w-full border border-gray-300 rounded-lg p-2">
                        <option value="yes">Yes</option>
                        <option value="no">No</option>
                    </select>
                </div>
            </div>

            <!-- Diet / Probability -->
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-gray-700 font-medium mb-2">Diet Type</label>
                    <input type="text" name="diet_type" x-model="form.diet_type"
                           class="form-input w-full border border-gray-300 rounded-lg p-2">
                </div>

                <div>
                    <label class="block text-gray-700 font-medium mb-2">Probability (%)</label>
                    <input type="number" step="0.01" name="probability" x-model="form.probability"
                           class="form-input w-full border border-gray-300 rounded-lg p-2">
                </div>
            </div>

            <!-- Reason -->
            <div>
                <label class="block text-gray-700 font-medium mb-2">Reason</label>
                <textarea name="reason" x-model="form.reason"
                          class="form-input w-full border border-gray-300 rounded-lg p-2"
                          rows="3"></textarea>
            </div>

            <!-- Buttons -->
            <div class="flex justify-end gap-3 pt-4">
                <button type="button" @click="open=false"
                        class="px-5 py-2 rounded-lg border border-gray-300 hover:bg-gray-100">
                    Cancel
                </button>
                <button type="submit"
                        class="bg-[#373752] text-white px-5 py-2 rounded-lg hover:bg-[#2a2a3f]"
                        id="save_disease">
                    Save
                </button>
            </div>
        </form>
    </div>
</div>


<!-- Delete Modal -->
<div id="deleteDiseaseModal"
     x-data="{ open: false, deleteId: null }"
     x-show="open"
     class="fixed inset-0 flex items-center justify-center z-50"
     style="display:none">

    <div class="absolute inset-0 bg-black/40" @click="open=false"></div>

    <div class="bg-white p-6 rounded-xl shadow-xl w-[400px] relative z-10">
        <h2 class="text-lg font-bold mb-4 text-gray-800">Confirm Delete</h2>
        <p class="text-gray-600 mb-6">Are you sure you want to delete this disease?</p>

        <div class="flex justify-end gap-3">
            <button @click="open=false"
                class="px-4 py-1 border rounded-lg hover:bg-gray-100">Cancel</button>
            <button @click="deleteDisease(deleteId)"
                class="px-4 py-1 bg-red-600 text-white rounded-lg hover:bg-red-700">Delete</button>
        </div>
    </div>
</div>
