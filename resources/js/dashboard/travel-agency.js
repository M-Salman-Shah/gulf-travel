import $ from "jquery";

// ------------------------------
// Show modal (Bootstrap handles aria-hidden automatically)
// ------------------------------
window.showModal = (selector) => {
    $(selector).modal("show");
    // Focus first input if exists
    $(selector).find("input, select, textarea, button").first().focus();
};

// ------------------------------
// Get listing
// ------------------------------
window.getListing = () => {
    $.ajax({
        type: "GET",
        url: "/travel-agency/listing",
        success: function (resp) {
            $("#listing").html(resp);
        },
        error: function () {
            alert("Ajax request failed");
        }


    });
};



// ------------------------------
// Delete Agency (open confirm modal)
// ------------------------------
window.deleteAgency = (id) => {
    $("#confirmDeleteBtn").data("id", id); // store agency ID
    const modal = $("#confirmDeleteModal");
    modal.modal("show");

    // Focus the delete button for accessibility
    modal.find("#confirmDeleteBtn").focus();
};

// ------------------------------
// Confirm Delete Agency
// ------------------------------
window.confirmDeleteAgency = (id) => {
    $.ajax({
        type: "DELETE",
        url: `/travel-agency/${id}/delete`,
        data: { _token: $('meta[name="csrf-token"]').attr("content") },
        dataType: "json",
        success: function (resp) {
            $("#confirmDeleteModal").modal("hide");
            displayMessages(resp.message);
            getListing();
        },

        error: function (xhr) {
            let msg = xhr.responseJSON?.message || "Something went wrong!";
            alert(msg);
        }
    });
};

// ------------------------------
// Add Travel Agency
// ------------------------------
window.addTravelAgency = () => {
    let form = $("#addTravelAgencyForm");
    let formData = new FormData(form[0]);

    $.ajax({
        type: "POST",
        url: "/travel-agency/store",
        data: formData,
        processData: false,
        contentType: false,
        success: function (resp) {
            resp = JSON.parse(resp);
            $("#addTravelAgencyModal").modal("hide");
            form[0].reset();
            displayMessages(resp.message);
            getListing();
        },
        error: function(xhr){
            let msg = xhr.responseJSON?.message || "Something went wrong!";
            alert(msg);
        }
    });
};

// ------------------------------
// Edit & Update Travel Agency
// ------------------------------
window.editAgency = (id) => {
    $.ajax({
        type: "GET",
        url: `/travel-agency/${id}/edit`,
        success: function (resp) {
            $("#updateAgencyModal .modal-content").html(resp);
            $("#updateAgencyModal").modal("show");

            // Focus first input inside modal
            $("#updateAgencyModal").find("input, select, textarea, button").first().focus();
        },
    });
};

window.updateAgency = (id) => {
    let form = $("#updateAgencyForm");
    let formData = new FormData(form[0]);

    $.ajax({
        type: "POST",
        url: `/travel-agency/${id}/update`,
        data: formData,
        processData: false,
        contentType: false,
        success: function (resp) {
            resp = JSON.parse(resp);
            $("#updateAgencyModal").modal("hide");
            displayMessages(resp.message);
            getListing();
        },
        error: function(xhr){
            let msg = xhr.responseJSON?.message || "Something went wrong!";
            alert(msg);
        }
    });
};

// ------------------------------
// Event Listeners
// ------------------------------


// Show Add Travel Agency modal
$(document).on("click", "#add-new-travel-agency-button", function () {
    showModal("#addTravelAgencyModal");
});

// Submit Add Travel Agency form
$(document).on("submit", "#addTravelAgencyForm", function (e) {
    e.preventDefault();
    addTravelAgency();
});

// Confirm Delete button click
$(document).on("click", "#confirmDeleteBtn", function () {
    const id = $(this).data("id");
    if (!id) return alert("No agency selected!");
    confirmDeleteAgency(id);
});

// Focus management is handled by Bootstrap, no need to manually set aria-hidden
$(document).ready(function () {
    getListing();
});
