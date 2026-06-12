$(document).ready(function () {

    $('.select2').select2({
        dropdownParent: $('#subcategoryModal'),
        placeholder: "Select Organ",
        width: '100%'
    });

    // ==== CREATE SUBCATEGORY ====
    $(document).on("click", "#createSubCategoryBtn", function () {

        let modal = document.getElementById("subcategoryModal");
        let alpine = Alpine.$data(modal);

        alpine.form = { subcategory_id: 0, name: '', category_id: '' };

        alpine.open = true;
        setTimeout(() => {
            $('#category_id').val('').trigger('change');
        }, 100);

        $("#subcategory_label").text("Add Symptom");
        $("#save_subcategory").text("Save");
    });


    // ==== EDIT SUBCATEGORY ====
    $(document).on("click", ".editSubCategoryBtn", function () {

        let modal = document.getElementById("subcategoryModal");
        let alpine = Alpine.$data(modal);

        alpine.form.subcategory_id = $(this).data("id");
        alpine.form.name = $(this).data("name");
        alpine.form.category_id = $(this).data("category");

        alpine.open = true;
        setTimeout(() => {
            $('#category_id').val(alpine.form.category_id).trigger('change');
        }, 100);

        $("#subcategory_label").text("Edit Symptom");
        $("#save_subcategory").text("Update");
    });


    // ==== SUBMIT FORM ====
    $(document).on("submit", "#subcategoryForm", function (e) {
        e.preventDefault();

        if ($("select[name='category_id']").val() === "") {
            showToast("Category is required", "error", 2000);
            return;
        }

        if ($("input[name='name']").val() === "") {
            showToast("Symptom name is required", "error", 2000);
            return;
        }

        let formData = new FormData(this);

        sendRequest("/admin/subcategory/save", formData, "POST", function (res) {
            if (res.success) {

                showToast(res.message, "success", 2000);

                setTimeout(() => {
                    let modal = document.getElementById("subcategoryModal");
                    let alpine = Alpine.$data(modal);

                    alpine.open = false;
                    alpine.form = { subcategory_id: 0, name: '', category_id: '' };

                    document.getElementById("subcategoryForm").reset();
                    reloadSubCategoryList();

                }, 500);

            } else {
                showToast(res.message || "Something went wrong!", "error", 2000);
            }
        });
    });


    // ==== OPEN DELETE MODAL ====
    $(document).on("click", ".btnDeleteSubCategory", function () {

        let modal = document.querySelector('#deleteSubCategoryModal');
        let alpine = Alpine.$data(modal);

        alpine.deleteId = $(this).data("id");
        alpine.open = true;
    });


    // ==== DELETE ACTION ====
    window.deleteSubCategory = function (id) {

        let modal = document.querySelector('#deleteSubCategoryModal');
        let alpine = Alpine.$data(modal);

        sendRequest(
            "/admin/subcategory/delete",
            { id: id },
            "POST",
            function (res) {
                if (res.success) {
                    showToast("SubCategory deleted successfully!", "success", 2000);
                    reloadSubCategoryList();
                } else {
                    showToast(res.message, "error", 2000);
                }

                alpine.open = false;
            }
        );
    };


    // ==== RELOAD TABLE ====
    function reloadSubCategoryList() {
        $.get("/admin/subcategory/list", function (html) {
            let $tbody = $(html).find("#subcategoryTableBody").html();
            $("#subcategoryTableBody").html($tbody);
        });
    }

});
