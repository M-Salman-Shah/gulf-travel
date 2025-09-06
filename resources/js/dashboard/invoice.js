import $ from "jquery";

// ------------------------------
// Edit Invoice
// ------------------------------
const editInvoice = (id) => {
    $.ajax({
        type: "GET",
        url: `/invoice/${id}/edit`,
        success: function (resp) {
            $("#updateInvoiceModal .modal-content").html(resp);
            $("#updateInvoiceModal").modal("show");
        },
        error: function () {
            alert("Failed to fetch invoice details.");
        }
    });
};

// ------------------------------
// Delete Invoice (show modal)
// ------------------------------
const deleteInvoice = (id) => {
    $("#confirmDeleteBtn").val(id);
    $("#confirmDeleteModal").modal("show");
};

// ------------------------------
// Confirm Delete Invoice
// ------------------------------
const confirmDeleteInvoice = (id) => {
    $.ajax({
        type: "DELETE",
        url: `/invoice/${id}/delete`,
        data: {
            _token: $('meta[name="csrf-token"]').attr("content"),
        },
        dataType: "json",
        success: function (resp) {
            $("#confirmDeleteModal").modal("hide");
            displayMessages(resp.message);
            window.location.reload(); // refresh after delete
        },
        error: function (xhr) {
            alert(xhr.responseJSON?.message || "Something went wrong!");
        },
    });
};

// ------------------------------
// Event Delegation
// ------------------------------
$(document).on("click", ".edit-invoice", function () {
    const id = $(this).data("id");
    editInvoice(id);
});

$(document).on("click", ".delete-invoice", function () {
    const id = $(this).data("id");
    deleteInvoice(id);
});

$(document).on("click", "#confirmDeleteBtn", function () {
    const id = $(this).val();
    confirmDeleteInvoice(id);
});
