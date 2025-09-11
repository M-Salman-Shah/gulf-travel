import $ from "jquery";
import { initDateRangePicker } from "../utils/daterange";

// ---------------- Listing ----------------
const getListing = () => {
    $.ajax({
        type    : "GET",
        url     : "/client/listing",
        data    : {},
        success : function (resp) {
            $("#listing").html(resp);
        },
        error   : function (xhr) {
            console.error("Error fetching listing:", xhr.responseText);
        }
    });
};

// ---------------- Search ----------------
const clientSearch = () => {
    $.ajax({
        type    : "GET",
        url     : "/client/search",
        data    : {
            client_name : $("#client_name").val(),
            father_name : $("#father_name").val()
        },
        success : function (resp) {
            $("#listing").html(resp);
        },
        error   : function (xhr) {
            console.error("Error searching client:", xhr.responseText);
        }
    });
};

// ---------------- Edit Client ----------------
const editClient = (id) => {
    $.ajax({
        type    : "GET",
        url     : "/client/" + id + "/edit",
        success : function (resp) {
            $("#updateClientModal .modal-content").html(resp);
            $("#updateClientModal").modal("show");
        },
        error   : function (xhr, status, error) {
            console.error("Error editing client:", xhr.responseText);
        }
    });
};

// ---------------- Update Client ----------------
const updateClient  = (id) => {
    let form     = $("#updateClientForm");
    let formData = new FormData(form[0]);

    $.ajax({
        type        : "POST",
        url         : "/client/" + id + "/update",
        data        : formData,
        processData : false,
        contentType : false,
        success     : function (resp) {
            try { resp = JSON.parse(resp); } catch {}
            displayMessages(resp.message);
            $("#updateClientModal").modal("hide");
            getListing(); // refresh listing
        },
        error       : function (xhr) {
            console.error("Error updating client:", xhr.responseText);
        }
    });
};
window.updateClient = updateClient;

// ---------------- Delete Client ----------------
const deleteClient  = (id) => {
    $("#confirmDeleteModal").data("id", id).modal("show"); // store ID and show modal
};
window.deleteClient = deleteClient;

// Confirm Delete
$(document).on("click", "#confirmDeleteBtn", function () {
    let id = $("#confirmDeleteModal").data("id");
    if (! id) {
        return;
    }

    $.ajax({
        type     : "DELETE",
        url      : "/client/" + id + "/delete",
        data     : {
            _token : $("meta[name=\"csrf-token\"]").attr("content")
        },
        dataType : "json",
        success  : function (resp) {
            $("#confirmDeleteModal").modal("hide");
            displayMessages(resp.message);
            getListing(); // refresh listing
        },
        error    : function (xhr) {
            console.error("Error deleting client:", xhr.responseText);
        }
    });
});

// ---------------- Update Client Form Submit ----------------
$(document).on("submit", "#updateClientForm", function (e) {
    e.preventDefault();

    let form     = $(this);
    let id       = form.find("#client_id").val();
    let formData = new FormData(this);

    $.ajax({
        type        : "POST",
        url         : "/client/" + id + "/update",
        data        : formData,
        processData : false,
        contentType : false,
        success     : function (resp) {
            try { resp = JSON.parse(resp); } catch {}
            displayMessages(resp.message);
            $("#updateClientModal").modal("hide");
            getListing();
        },
        error       : function (xhr) {
            console.error("Error updating client form:", xhr.responseText);
        }
    });
});

// ---------------- Button Click Handlers ----------------
$(document).on("click", "#add-new-client-button", function () {
    editClient(0); // 0 indicates new client
});
$(document).on("click", ".edit-client-btn", function () {
    const id = $(this).data("id");
    editClient(id);
});
$(document).on("click", ".delete-client-btn", function () {
    const id = $(this).data("id");
    deleteClient(id);
});

const uploadFile = (id) => {
    let form     = document.getElementById("uploadFileForm");
    let formData = new FormData(form);

    $.ajax({
        type        : "POST",
        url         : `/client/${id}/file-upload`,
        data        : formData,
        processData : false,
        contentType : false,
        success     : function (resp) {
            try { resp = JSON.parse(resp); } catch {}
            displayMessages(resp.message);
        },
        error       : function (xhr) {
            console.error("Error uploading file:", xhr.responseText);
        }
    });
};

document.querySelectorAll(".edit-btn").forEach(button => {
    button.addEventListener("click", function () {
        let id                   = this.getAttribute("data-id");
        let label                = this.getAttribute("data-label");
        let required_document_id = this.getAttribute("data-required_document_id");
        document.getElementById("document_id").setAttribute("value", id);
        document.getElementById("required_document_id").setAttribute("value", required_document_id);
        document.getElementById("file-label").innerText = label;
        $("#updateDocumentModal").modal("show");
    });
});

// ---------------- Document Ready ----------------
$(document).ready(function () {
    getListing();
    initDateRangePicker("#reportRange", "#dateRange");
});
