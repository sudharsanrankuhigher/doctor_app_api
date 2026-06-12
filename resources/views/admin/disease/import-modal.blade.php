<div id="importDiseaseModal"
     x-data="{ open:false }"
     x-show="open"
     class="fixed inset-0 flex items-center justify-center z-50"
     style="display:none">

    <div class="absolute inset-0 bg-black/40" @click="open=false"></div>

    <div class="bg-white p-6 rounded-xl shadow-xl w-[400px] relative z-10">
        <h2 class="text-xl font-bold mb-4">Import Diseases</h2>

        <form id="importDiseaseForm" enctype="multipart/form-data">
            <input type="file" name="file" accept=".xlsx,.csv"
                   class="w-full border p-2 rounded mb-4" required>

            <div class="flex justify-end gap-2">
                <button type="button" @click="open=false"
                    class="px-4 py-2 border rounded">Cancel</button>

                <button type="submit"
                    class="bg-green-600 text-white px-4 py-2 rounded">
                    Upload
                </button>
            </div>
        </form>
    </div>
</div>
