$(document).ready(function () {


    $('.select2').select2({
    dropdownParent: $('#diseaseModal'),
    placeholder: "Select Symptoms",
    width: '100%'
});


    // ==== CREATE DISEASE ====
    $(document).on("click", "#createDiseaseBtn", function () {

        let modal = document.getElementById("diseaseModal");
        let alpine = Alpine.$data(modal);

        alpine.form = {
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
        };

        alpine.open = true;

            setTimeout(() => {
        $('#category_id').trigger('change');
    }, 100);

        $("#disease_label").text("Add Disease");
        $("#save_disease").text("Save");
    });


    // ==== EDIT DISEASE ====
    $(document).on("click", ".editDiseaseBtn", function () {

        let modal = document.getElementById("diseaseModal");
        let alpine = Alpine.$data(modal);

        alpine.form.id = $(this).data("id");
        alpine.form.category_id = $(this).data("category_id");
        alpine.form.disease_name = $(this).data("disease_name");
        alpine.form.secondary_symptom = $(this).data("secondary_symptom");
        alpine.form.tertiary_symptom = $(this).data("tertiary_symptom");
        alpine.form.duration = $(this).data("duration");
        alpine.form.progression = $(this).data("progression");
        alpine.form.intensity = $(this).data("intensity");
        alpine.form.alcohol_use = $(this).data("alcohol_use");
        alpine.form.smoking = $(this).data("smoking");
        alpine.form.hypertens = $(this).data("hypertens");
        alpine.form.diabetes = $(this).data("diabetes");
        alpine.form.diet_type = $(this).data("diet_type");
        alpine.form.probability = $(this).data("probability");
        alpine.form.reason = $(this).data("reason");

        alpine.open = true;
        setTimeout(() => {
     $('#category_id').val(alpine.form.category_id).trigger('change');
  }, 100);

        $("#disease_label").text("Edit Disease");
        $("#save_disease").text("Update");
    });


    // ==== SUBMIT FORM ====
    $(document).on("submit", "#diseaseForm", function (e) {
        e.preventDefault();

        if ($("#category_id").val() === "") {
            showToast("Category is required", "error", 2000);
            return;
        }

        if ($("input[name='disease_name']").val() === "") {
            showToast("Disease name is required", "error", 2000);
            return;
        }

        let formData = new FormData(this);

        sendRequest("/admin/disease/save", formData, "POST", function (res) {
            if (res.success) {

                showToast(res.message, "success", 2000);

                setTimeout(() => {
                    let modal = document.getElementById("diseaseModal");
                    let alpine = Alpine.$data(modal);

                    alpine.open = false;

                    alpine.form = {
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
                    };

                    document.getElementById("diseaseForm").reset();
                    reloadDiseaseList();

                }, 500);

            } else {
                showToast(res.message || "Something went wrong!", "error", 2000);
            }
        });
    });

    $(document).on("click", "#importDiseaseBtn", function () {
    let modal = document.getElementById("importDiseaseModal");
    let alpine = Alpine.$data(modal);
    alpine.open = true;
});

// SUBMIT IMPORT
$(document).on("submit", "#importDiseaseForm", function (e) {
    e.preventDefault();

    let formData = new FormData(this);

    sendRequest("/admin/disease/import", formData, "POST", function (res) {
        if (res.success) {
            showToast(res.message, "success", 2000);

            let modal = document.getElementById("importDiseaseModal");
            Alpine.$data(modal).open = false;

            reloadDiseaseList();
        } else {
            showToast(res.message || "Import failed", "error", 2000);
        }
    });
});

    // ==== OPEN DELETE MODAL ====
    $(document).on("click", ".btnDeleteDisease", function () {

        let modal = document.querySelector('#deleteDiseaseModal');
        let alpine = Alpine.$data(modal);

        alpine.deleteId = $(this).data("id");
        alpine.open = true;
    });


    // ==== DELETE ACTION ====
    window.deleteDisease = function (id) {

        let modal = document.querySelector('#deleteDiseaseModal');
        let alpine = Alpine.$data(modal);

        sendRequest(
            "/admin/disease/delete",
            { id: id },
            "POST",
            function (res) {
                if (res.success) {
                    showToast("Disease deleted successfully!", "success", 2000);
                    reloadDiseaseList();
                } else {
                    showToast(res.message, "error", 2000);
                }

                alpine.open = false;
            }
        );
    };


    // ==== RELOAD TABLE ====
    function reloadDiseaseList() {
        $.get("/admin/disease/list", function (html) {
            let $tbody = $(html).find("#diseaseTableBody").html();
            $("#diseaseTableBody").html($tbody);
        });
    }

});
