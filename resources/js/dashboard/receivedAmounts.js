import $ from "jquery";

$(function () {

    // ---------------- CSRF Setup ----------------
    window.csrfToken = $('meta[name="csrf-token"]').attr('content');
    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': window.csrfToken
        }
    });

    // ---------------- Open Add/Edit Modal ----------------
    const editReceivedAmount = (id) => {
        let url = window.baseUrl + "/receivedAmount";

        if (id && id !== 0) {
            // Edit mode
            url += "/" + id + "/edit";
        } else {
            // Add mode → call edit with id=0
            url += "/0/edit";
        }

        $.ajax({
            type: "GET",
            url: url,
            success: function (resp) {
                $("#updateReceivedAmountsModal .modal-content").html(resp);
                $("#updateReceivedAmountsModal").modal("show");
            },
            error: function (xhr) {
                console.error("Error loading form:", xhr);
                alert("Something went wrong while loading the form!");
            }
        });
    };

    // ---------------- Update/Add AJAX ----------------
    const updateReceivedAmount = (id) => {
        let form = $("#updateReceivedAmountsForm");
        let formData = new FormData(form[0]);

        let url = window.baseUrl + "/receivedAmount";
        url += (id && id !== 0) ? "/" + id + "/update" : "/store"; // update or store

        $.ajax({
            type: "POST",
            url: url,
            data: formData,
            processData: false,
            contentType: false,
            success: function (resp) {
                resp = JSON.parse(resp);
                displayMessages(resp.message);
                $("#updateReceivedAmountsModal").modal("hide");
                location.reload();
            },
            error: function (xhr) {
                console.error("Save Error:", xhr);
                alert("Something went wrong while saving!");
            }
        });
    };

    // ---------------- Delete ----------------
    const deleteReceivedAmount = (id) => {
        $("#confirmDeleteModal #confirmDeleteBtn").val(id);
        $("#confirmDeleteModal").modal("show");
    };

    const confirmDeleteReceivedAmount = (id) => {
        $.ajax({
            type: "DELETE",
            url: window.baseUrl + "/receivedAmount/" + id + "/destroy",
            dataType: "json",
            success: function (resp) {
                $("#confirmDeleteModal").modal("hide");
                displayMessages(resp.message);
                location.reload();
            },
            error: function (xhr) {
                console.error("Delete Error:", xhr);
                alert("Something went wrong while deleting!");
            }
        });
    };

    // ---------------- Event Listeners ----------------
    // Add New button
    $(document).on("click", "#add-new-received-amount-button", function () {
        editReceivedAmount(0); // Add mode
    });

    // Edit buttons
    $(document).on("click", ".edit-received-amount", function () {
        let id = $(this).data("id");
        editReceivedAmount(id); // Edit mode
    });

    // Form submit (Add or Update)
    $(document).on("submit", "#updateReceivedAmountsForm", function (e) {
        e.preventDefault();
        let id = $(this).find('input[name="id"]').val() || 0;
        updateReceivedAmount(id);
    });

    // Delete button
    $(document).on("click", ".delete-received-amount", function () {
        let id = $(this).data("id");
        deleteReceivedAmount(id);
    });

    // Confirm Delete button
    $(document).on("click", "#confirmDeleteBtn", function () {
        let id = $(this).val();
        confirmDeleteReceivedAmount(id);
    });

});
