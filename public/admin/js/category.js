$(document).ready(function () {

    // ==== CREATE CATEGORY ====
    $(document).on("click", "#createCategoryBtn", function () {

        let modal = document.getElementById("categoryModal");
        let alpine = Alpine.$data(modal);

        alpine.form = { category_id: 0, name: '' };

        alpine.open = true;

        $("#category_label").text("Add Organ");
        $("#save_category").text("Save");
    });


    // ==== EDIT CATEGORY ====
    $(document).on("click", ".editCategoryBtn", function () {

        let modal = document.getElementById("categoryModal");
        let alpine = Alpine.$data(modal);

        alpine.form.category_id = $(this).data("id");
        alpine.form.name = $(this).data("name");

        alpine.open = true;

        $("#category_label").text("Edit Organ");
        $("#save_category").text("Update");
    });


    // ==== SUBMIT FORM ====
    $(document).on("submit", "#categoryForm", function (e) {
        e.preventDefault();

        if ($("#category_name").val() === "") {
            showToast("Organ name is required", "error", 2000);
            return;
        }

        let formData = new FormData(this);

        sendRequest("/admin/category/save", formData, "POST", function (res) {
            if (res.success) {

                showToast(res.message, "success", 2000);

                setTimeout(() => {
                    let modal = document.getElementById("categoryModal");
                    let alpine = Alpine.$data(modal);

                    alpine.open = false;
                    alpine.form = { category_id: 0, name: '' };

                    document.getElementById("categoryForm").reset();
                    reloadCategoryList();

                }, 500);

            } else {
                showToast(res.message || "Something went wrong!", "error", 2000);
            }
        });
    });


    // ==== OPEN DELETE MODAL ====
    $(document).on("click", ".btnDeleteCategory", function () {
 
        let modal = document.querySelector('#deleteCategoryModal');
        let alpine = Alpine.$data(modal);
 
        alpine.deleteId = $(this).data("id");
        alpine.isBulk = false;
        alpine.bulkCount = 0;
        alpine.open = true;
    });

    // ==== OPEN BULK DELETE MODAL ====
    $(document).on("click", "#deleteSelectedCategoryBtn", function () {
        let modal = document.querySelector('#deleteCategoryModal');
        let alpine = Alpine.$data(modal);
 
        let count = $(".category-checkbox:checked").length;
        alpine.deleteId = null;
        alpine.isBulk = true;
        alpine.bulkCount = count;
        alpine.open = true;
    });
 
 
    // ==== DELETE ACTION ====
    window.deleteCategory = function (id) {
 
        let modal = document.querySelector('#deleteCategoryModal');
        let alpine = Alpine.$data(modal);
 
        sendRequest(
            "/admin/category/delete",
            { id: id },
            "POST",
            function (res) {
                if (res.success) {
                    showToast("Organ deleted successfully!", "success", 2000);
                    reloadCategoryList();
                } else {
                    showToast(res.message, "error", 2000);
                }
 
                alpine.open = false;
            }
        );
    };

    // ==== BULK DELETE ACTION ====
    window.deleteSelectedCategories = function () {
        let modal = document.querySelector('#deleteCategoryModal');
        let alpine = Alpine.$data(modal);
 
        let selectedIds = [];
        $(".category-checkbox:checked").each(function () {
            selectedIds.push($(this).val());
        });

        sendRequest(
            "/admin/category/delete-bulk",
            { ids: selectedIds },
            "POST",
            function (res) {
                if (res.success) {
                    showToast("Selected Organs deleted successfully!", "success", 2000);
                    reloadCategoryList();
                } else {
                    showToast(res.message, "error", 2000);
                }
                alpine.open = false;
            }
        );
    };

    // ==== CHECKBOX SELECT ALL / INDIVIDUAL ====
    $(document).on("change", "#selectAllCategories", function () {
        let isChecked = $(this).is(":checked");
        $(".category-checkbox").prop("checked", isChecked);
        updateSelectedCount();
    });

    $(document).on("change", ".category-checkbox", function () {
        let allChecked = $(".category-checkbox").length === $(".category-checkbox:checked").length;
        $("#selectAllCategories").prop("checked", allChecked);
        updateSelectedCount();
    });

    function updateSelectedCount() {
        let count = $(".category-checkbox:checked").length;
        $("#selectedCategoriesCount").text(count);
        if (count > 0) {
            $("#deleteSelectedCategoryBtn").removeClass("hidden");
        } else {
            $("#deleteSelectedCategoryBtn").addClass("hidden");
        }
    }
 
 
    // ==== RELOAD TABLE ====
    function reloadCategoryList() {
        $.get("/admin/category/list", function (html) {
            let $tbody = $(html).find("#categoryTableBody").html();
            $("#categoryTableBody").html($tbody);
            $("#selectAllCategories").prop("checked", false);
            updateSelectedCount();
        });
    }

});
