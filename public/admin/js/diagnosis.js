$(document).ready(function () {
 
    $('#symptom_id').select2({
        dropdownParent: $('#diagnosisModal'),
        placeholder: "Select Primary Symptom(s)",
        width: '100%'
    });

    $('#associated_symptoms').select2({
        dropdownParent: $('#diagnosisModal'),
        placeholder: "Select Associated Symptoms",
        width: '100%',
        allowClear: true
    });

    $('#associated_symptoms').on('change', function () {
        let modal = document.getElementById("diagnosisModal");
        let alpine = Alpine.$data(modal);
        let rawValues = $(this).val() || [];
        alpine.form.associated_symptoms = rawValues.map(v => parseInt(v));
    });

    function populateAssociatedSymptoms(symptomIds, selectedValues = []) {
        if (!Array.isArray(symptomIds)) {
            symptomIds = symptomIds ? [symptomIds] : [];
        }

        let options = '';
        let map = window.associatedSymptomsMap || {};
        let normalizedSelected = selectedValues.map(v => v.toString());
        let addedIds = new Set();

        symptomIds.forEach(function (symptomId) {
            let list = map[symptomId] || [];
            list.forEach(function (item) {
                if (!addedIds.has(item.id)) {
                    addedIds.add(item.id);
                    let isSelected = normalizedSelected.includes(item.id.toString()) ? ' selected' : '';
                    options += '<option value="' + item.id + '"' + isSelected + '>' + item.associated_symptom + '</option>';
                }
            });
        });

        $('#associated_symptoms').html(options).trigger('change');
    }

    $('#symptom_id').on('change', function () {
        let symptomIds = $(this).val() || [];
        let modal = document.getElementById("diagnosisModal");
        if (modal) {
            let alpine = Alpine.$data(modal);
            alpine.form.symptom_id = symptomIds;
            populateAssociatedSymptoms(symptomIds, alpine.form.associated_symptoms || []);
        }
    });

    // ==== CREATE DIAGNOSIS ====
    $(document).on("click", "#createDiagnosisBtn", function () {
        let modal = document.getElementById("diagnosisModal");
        let alpine = Alpine.$data(modal);
 
        alpine.form = {
            diagnosis_id: 0,
            symptom_id: [],
            diagnosis: '',
            associated_symptoms: [],
            progression: '',
            severity: '',
            age: '',
            gender: '',
            risk_factors: ''
        };
 
        alpine.open = true;
        setTimeout(() => {
            $('#symptom_id').val([]).trigger('change');
            $('#associated_symptoms').val([]).trigger('change');
        }, 100);
 
        $("#diagnosis_label").text("Add Diagnosis");
        $("#save_diagnosis").text("Save");
    });
 
 
    // ==== EDIT DIAGNOSIS ====
    $(document).on("click", ".editDiagnosisBtn", function () {
        let modal = document.getElementById("diagnosisModal");
        let alpine = Alpine.$data(modal);
 
        alpine.form.diagnosis_id = $(this).data("id");
        alpine.form.symptom_id = [$(this).data("symptom_id")];
        alpine.form.diagnosis = $(this).data("diagnosis");
        
        let assoc = $(this).data("associated_symptoms");
        if (typeof assoc === 'string') {
            try {
                assoc = JSON.parse(assoc);
            } catch (e) {
                assoc = [];
            }
        }
        alpine.form.associated_symptoms = Array.isArray(assoc) ? assoc : [];
        
        alpine.form.progression = $(this).data("progression") || '';
        alpine.form.severity = $(this).data("severity") || '';
        alpine.form.age = $(this).data("age") || '';
        alpine.form.gender = $(this).data("gender") || '';
        alpine.form.risk_factors = $(this).data("risk_factors") || '';
 
        alpine.open = true;
        setTimeout(() => {
            $('#symptom_id').val(alpine.form.symptom_id).trigger('change');
            $('#associated_symptoms').val(alpine.form.associated_symptoms).trigger('change');
        }, 100);
 
        $("#diagnosis_label").text("Edit Diagnosis");
        $("#save_diagnosis").text("Update");
    });
 
 
    // ==== SUBMIT FORM ====
    $(document).on("submit", "#diagnosisForm", function (e) {
        e.preventDefault();
 
        let symptomIds = $("#symptom_id").val();
        if (!symptomIds || symptomIds.length === 0) {
            showToast("Primary symptom is required", "error", 2000);
            return;
        }
 
        if ($("input[name='diagnosis']").val() === "") {
            showToast("Diagnosis name is required", "error", 2000);
            return;
        }
 
        let formData = new FormData(this);
 
        sendRequest("/admin/diagnosis/save", formData, "POST", function (res) {
            if (res.success) {
                showToast(res.message, "success", 2000);
 
                setTimeout(() => {
                    let modal = document.getElementById("diagnosisModal");
                    let alpine = Alpine.$data(modal);
 
                    alpine.open = false;
                    alpine.form = {
                        diagnosis_id: 0,
                        symptom_id: [],
                        diagnosis: '',
                        associated_symptoms: [],
                        progression: '',
                        severity: '',
                        age: '',
                        gender: '',
                        risk_factors: ''
                    };
 
                    document.getElementById("diagnosisForm").reset();
                    $('#symptom_id').val([]).trigger('change');
                    $('#associated_symptoms').val([]).trigger('change');
                    reloadDiagnosisList();
                }, 500);
            } else {
                showToast(res.message || "Something went wrong!", "error", 2000);
            }
        });
    });
 
 
    // ==== OPEN DELETE MODAL ====
    $(document).on("click", ".btnDeleteDiagnosis", function () {
        let modal = document.querySelector('#deleteDiagnosisModal');
        let alpine = Alpine.$data(modal);
 
        alpine.deleteId = $(this).data("id");
        alpine.isAll = false;
        alpine.open = true;
    });

    // ==== OPEN DELETE ALL MODAL ====
    $(document).on("click", "#deleteAllDiagnosisBtn", function () {
        let modal = document.querySelector('#deleteDiagnosisModal');
        let alpine = Alpine.$data(modal);
 
        alpine.deleteId = null;
        alpine.isAll = true;
        alpine.open = true;
    });
 
 
    // ==== DELETE ACTION ====
    window.deleteDiagnosis = function (id) {
        let modal = document.querySelector('#deleteDiagnosisModal');
        let alpine = Alpine.$data(modal);
 
        sendRequest(
            "/admin/diagnosis/delete",
            { id: id },
            "POST",
            function (res) {
                if (res.success) {
                    showToast("Diagnosis deleted successfully!", "success", 2000);
                    reloadDiagnosisList();
                } else {
                    showToast(res.message, "error", 2000);
                }
                alpine.open = false;
            }
        );
    };

    // ==== DELETE ALL ACTION ====
    window.deleteAllDiagnosis = function () {
        let modal = document.querySelector('#deleteDiagnosisModal');
        let alpine = Alpine.$data(modal);
 
        sendRequest(
            "/admin/diagnosis/delete-all",
            {},
            "POST",
            function (res) {
                if (res.success) {
                    showToast("All Diagnoses deleted successfully!", "success", 2000);
                    reloadDiagnosisList();
                } else {
                    showToast(res.message, "error", 2000);
                }
                alpine.open = false;
            }
        );
    };
 
 
    // ==== RELOAD TABLE ====
    function reloadDiagnosisList() {
        $.get("/admin/diagnosis/list", function (html) {
            let $tbody = $(html).find("#diagnosisTableBody").html();
            $("#diagnosisTableBody").html($tbody);
        });
    }
 
});
