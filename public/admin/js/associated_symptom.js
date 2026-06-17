$(document).ready(function () {

    $('#symptom_id').select2({
        dropdownParent: $('#assocModal'),
        placeholder: "Select Primary Symptom(s)",
        width: '100%'
    });

    $('#associated_symptom').select2({
        dropdownParent: $('#assocModal'),
        placeholder: "Select or type Associated Symptoms",
        tags: true,
        tokenSeparators: [','],
        width: '100%'
    });

    // ==== CREATE MAPPING ====
    $(document).on("click", "#createAssocSymptomBtn", function () {
        let modal = document.getElementById("assocModal");
        let alpine = Alpine.$data(modal);

        alpine.form = {
            associated_symptom_id: 0,
            symptom_id: [],
            associated_symptom: []
        };

        alpine.open = true;
        setTimeout(() => {
            $('#symptom_id').val([]).trigger('change');
            $('#associated_symptom').val([]).trigger('change');
        }, 100);

        $("#assoc_label").text("Add Associated Symptom");
        $("#save_assoc").text("Save");
    });


    // ==== EDIT MAPPING ====
    $(document).on("click", ".editAssocBtn", function () {
        let modal = document.getElementById("assocModal");
        let alpine = Alpine.$data(modal);
        let currentSymptomName = $(this).data("associated_symptom");

        alpine.form.associated_symptom_id = $(this).data("id");
        alpine.form.symptom_id = [$(this).data("symptom_id")];
        alpine.form.associated_symptom = [currentSymptomName];

        alpine.open = true;
        setTimeout(() => {
            $('#symptom_id').val(alpine.form.symptom_id).trigger('change');

            if ($('#associated_symptom').find("option[value='" + currentSymptomName + "']").length === 0) {
                let newOption = new Option(currentSymptomName, currentSymptomName, true, true);
                $('#associated_symptom').append(newOption);
            }
            $('#associated_symptom').val([currentSymptomName]).trigger('change');
        }, 100);

        $("#assoc_label").text("Edit Associated Symptom");
        $("#save_assoc").text("Update");
    });


    // ==== SUBMIT FORM ====
    $(document).on("submit", "#assocForm", function (e) {
        e.preventDefault();

        let symptomIds = $("#symptom_id").val();
        if (!symptomIds || symptomIds.length === 0) {
            showToast("Primary symptom is required", "error", 2000);
            return;
        }

        let assocVals = $("#associated_symptom").val();
        if (!assocVals || assocVals.length === 0) {
            showToast("Associated symptom name is required", "error", 2000);
            return;
        }

        let formData = new FormData(this);

        sendRequest("/admin/associated-symptom/save", formData, "POST", function (res) {
            if (res.success) {
                showToast(res.message, "success", 2000);

                setTimeout(() => {
                    let modal = document.getElementById("assocModal");
                    let alpine = Alpine.$data(modal);

                    alpine.open = false;
                    alpine.form = {
                        associated_symptom_id: 0,
                        symptom_id: [],
                        associated_symptom: []
                    };

                    document.getElementById("assocForm").reset();
                    $('#symptom_id').val([]).trigger('change');
                    $('#associated_symptom').val([]).trigger('change');
                    reloadAssocList();
                }, 500);
            } else {
                showToast(res.message || "Something went wrong!", "error", 2000);
            }
        });
    });


    // ==== OPEN DELETE MODAL ====
    $(document).on("click", ".btnDeleteAssoc", function () {
        let modal = document.querySelector('#deleteAssocModal');
        let alpine = Alpine.$data(modal);

        alpine.deleteId = $(this).data("id");
        alpine.isAll = false;
        alpine.open = true;
    });

    // ==== OPEN DELETE ALL MODAL ====
    $(document).on("click", "#deleteAllAssocBtn", function () {
        let modal = document.querySelector('#deleteAssocModal');
        let alpine = Alpine.$data(modal);

        alpine.deleteId = null;
        alpine.isAll = true;
        alpine.open = true;
    });


    // ==== DELETE ACTION ====
    window.deleteAssoc = function (id) {
        let modal = document.querySelector('#deleteAssocModal');
        let alpine = Alpine.$data(modal);

        sendRequest(
            "/admin/associated-symptom/delete",
            { id: id },
            "POST",
            function (res) {
                if (res.success) {
                    showToast("Associated Symptom deleted successfully!", "success", 2000);
                    reloadAssocList();
                } else {
                    showToast(res.message, "error", 2000);
                }
                alpine.open = false;
            }
        );
    };

    // ==== DELETE ALL ACTION ====
    window.deleteAllAssoc = function () {
        let modal = document.querySelector('#deleteAssocModal');
        let alpine = Alpine.$data(modal);

        sendRequest(
            "/admin/associated-symptom/delete-all",
            {},
            "POST",
            function (res) {
                if (res.success) {
                    showToast("All Associated Symptoms deleted successfully!", "success", 2000);
                    reloadAssocList();
                } else {
                    showToast(res.message, "error", 2000);
                }
                alpine.open = false;
            }
        );
    };


    // ==== RELOAD TABLE ====
    function reloadAssocList() {
        $.get("/admin/associated-symptom/list", function (html) {
            let $tbody = $(html).find("#assocTableBody").html();
            $("#assocTableBody").html($tbody);
        });
    }

});


