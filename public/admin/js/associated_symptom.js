$(document).ready(function () {
 
    $('.select2').select2({
        dropdownParent: $('#assocModal'),
        placeholder: "Select Symptom",
        width: '100%'
    });

    // ==== CREATE MAPPING ====
    $(document).on("click", "#createAssocSymptomBtn", function () {
        let modal = document.getElementById("assocModal");
        let alpine = Alpine.$data(modal);
 
        alpine.form = {
            associated_symptom_id: 0,
            symptom_id: '',
            associated_symptom: ''
        };
 
        alpine.open = true;
        setTimeout(() => {
            $('#symptom_id').val('').trigger('change');
        }, 100);
 
        $("#assoc_label").text("Add Associated Symptom");
        $("#save_assoc").text("Save");
    });
 
 
    // ==== EDIT MAPPING ====
    $(document).on("click", ".editAssocBtn", function () {
        let modal = document.getElementById("assocModal");
        let alpine = Alpine.$data(modal);
        alpine.form.associated_symptom_id = $(this).data("id");
        alpine.form.symptom_id = $(this).data("symptom_id");
        alpine.form.associated_symptom = $(this).data("associated_symptom");
 
        alpine.open = true;
        setTimeout(() => {
            $('#symptom_id').val(alpine.form.symptom_id).trigger('change');
        }, 100);
 
        $("#assoc_label").text("Edit Associated Symptom");
        $("#save_assoc").text("Update");
    });
 
 
    // ==== SUBMIT FORM ====
    $(document).on("submit", "#assocForm", function (e) {
        e.preventDefault();
 
        if ($("select[name='symptom_id']").val() === "") {
            showToast("Primary symptom is required", "error", 2000);
            return;
        }
 
        if ($("input[name='associated_symptom']").val() === "") {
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
                        symptom_id: '',
                        associated_symptom: ''
                    };
 
                    document.getElementById("assocForm").reset();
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
 
 
    // ==== RELOAD TABLE ====
    function reloadAssocList() {
        $.get("/admin/associated-symptom/list", function (html) {
            let $tbody = $(html).find("#assocTableBody").html();
            $("#assocTableBody").html($tbody);
        });
    }
 
});


