import $ from "jquery";

// Read base URL + CSRF token from meta tags
const BASE_URL = document.querySelector('meta[name="base-url"]').getAttribute('content');
const CSRF_TOKEN = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

// ------------------------------
// Get user listing
// ------------------------------
const getListing = () => {
    $.ajax({
        type: "GET",
        url: BASE_URL + "/user/listing",
        success: function (resp) {
            $("#listing").html(resp);
        },
    });
};
window.getListing = getListing; // make it global if needed

// ------------------------------
// Open edit modal
// ------------------------------
const editUser = (id) => {
    $.ajax({
        type: "GET",
        url: BASE_URL + "/user/" + id + "/edit",
        success: function (resp) {
            $("#updateUsersModal .modal-content").html(resp);
            $("#updateUsersModal").modal("show");
        },
    });
};
window.editUser = editUser;

// ------------------------------
// Update user
// ------------------------------
const updateUser = (id) => {
    let form = $("#updateUserForm");
    let formData = new FormData(form[0]);

    $.ajax({
        type: "POST",
        url: BASE_URL + "/user/" + id + "/update",
        data: formData,
        processData: false,
        contentType: false,
        headers: { 'X-CSRF-TOKEN': CSRF_TOKEN },
        success: function (resp) {
            resp = JSON.parse(resp);
            displayMessages(resp.message);
            $("#updateUsersModal").modal("hide");
            getListing();
        },
    });
};
window.updateUser = updateUser;

// ------------------------------
// Delete user
// ------------------------------
const deleteUser = (id) => {
    $("#confirmDeleteModal #confirmDeleteBtn").val(id);
    $("#confirmDeleteModal").modal("show");
};
window.deleteUser = deleteUser;

const confirmDeleteUser = (id) => {
    $.ajax({
        type: "DELETE",
        url: BASE_URL + "/user/" + id + "/delete",
        headers: { 'X-CSRF-TOKEN': CSRF_TOKEN },
        success: function (resp) {
            $("#confirmDeleteModal").modal("hide");
            displayMessages(resp.message);
            getListing();
        },
        error: function (xhr) {
            console.error(xhr.responseText);
            alert("Failed to delete user. Check console for details.");
        }
    });
};
window.confirmDeleteUser = confirmDeleteUser;

// ------------------------------
// Document ready
// ------------------------------
$(document).ready(function () {
    getListing();
});

// ------------------------------
// Event delegation for buttons
// ------------------------------
$(document).on("click", "#add-new-users-button", function () {
    editUser(0); // 0 = new user
});

$(document).on("click", ".edit-user-btn", function () {
    let id = $(this).data("id");
    editUser(id);
});

$(document).on("click", ".delete-user-btn", function () {
    let id = $(this).data("id");
    deleteUser(id);
});

$(document).on("click", "#confirmDeleteBtn", function () {
    let id = $(this).val();
    confirmDeleteUser(id);
});
