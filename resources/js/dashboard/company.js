import $ from "jquery";


const getListing = () => {
    $.ajax({
        type    : "GET",
        url     : $("#listing").attr('url'),
        data    : {},
        success : function (resp) {
            $("#listing").html(resp);
        }
    });
};

const editCompany      = (id) => {
    $.ajax({
        type    : "GET",
        url     : window.baseUrl + "/company/" + id + "/edit",
        success : function (resp) {
            $("#updateCompanyModal .modal-content").html(resp);
            $("#updateCompanyModal").modal("show");
            $(".select2").select2();
        }
    });
};
const companyDocuments = (id) => {
    $.ajax({
        type    : "GET",
        url     : window.baseUrl + "/company/" + id + "/documents",
        success : function (resp) {
            $("#updateCompanyModal .modal-content").html(resp);
            $("#updateCompanyModal").modal("show");
        }
    });
};

const updateCompany = (id) => {
    let form     = $("#updateCompanyForm");
    let formData = new FormData(form[0]);
    $.ajax({
        type        : "post",
        url         : window.baseUrl + "/company/" + id + "/update",
        data        : formData,
        processData : false,
        contentType : false,
        success     : function (resp) {
            resp = JSON.parse(resp);
            displayMessages(resp.message);
            $("#updateCompanyModal").modal("hide");
            getListing();
        }
    });
};

const deleteCompany = (id) => {
    $("#confirmDeleteBtn").val(id);
    $("#confirmDeleteModal").modal("show");
};

const confirmDeletePartner = (id) => {
    $.ajax({
        type     : "DELETE",
        url      : window.baseUrl + "/company/" + id + "/delete",
        headers  : { "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr("content") },
        dataType : "json",
        success  : function (resp) {
            $("#confirmDeleteModal").modal("hide");
            displayMessages(resp.message);
            getListing();
        }
    });
};

// trigger
$(document).on("click", "#confirmDeleteBtn", function () {
    const id = $(this).val();
    confirmDeletePartner(id);
});


$(document).ready(function () {
    getListing();
});

// details
function showForm(column, label) {
    // column-name
    document.getElementById("column-name").setAttribute("value", column);
    // label
    document.getElementById("file-label").innerText = label;
    // Show the modal
    $("#updateDocumentModal").modal("show");
}

const uploadFile = (id) => {
    let form     = document.getElementById("uploadFileForm");
    // let form = $("#uploadFileForm");
    let formData = new FormData(form);
    $.ajax({
        type        : "post",
        url         : window.baseUrl + "/client/" + id + "/file-upload",
        data        : formData,
        processData : false,
        contentType : false,
        success     : function (resp) {
            resp = JSON.parse(resp);
            displayMessages(resp.message);
        }
    });
};
$(document).on("click", ".company-documents-btn", function () {
    const id = $(this).data("id");
    companyDocuments(id);
});

$(document).on("click", ".edit-company-btn", function () {
    const id = $(this).data("id");
    editCompany(id);
});

$(document).on("click", ".delete-company-btn", function () {
    const id = $(this).data("id");
    deleteCompany(id);
});
$(document).on("click", "#add-new-company-button", function () {
    editCompany(0)
});
// handle form submit for add/update
$(document).on("submit", "#updateCompanyForm", function (e) {
    e.preventDefault(); // form کو reload سے روکنے کے لیے

    let id = $("#updateCompanyForm").find("input[name='id']").val() || 0;
    updateCompany(id);
});
 $('#updateCompanyModal').on('hidden.bs.modal', function () {
    // Force blur anything inside modal
    $(this).find(':focus').blur();
});
// Delete کو call کریں
window.deleteAgency = (id) => {
    $("#confirmDeleteBtn").data("id", id); // Agency ID store کریں
    $("#confirmDeleteModal").modal("show");
};

// Confirm Delete

// $(document).on("click", ".delete-company-btn", function () {
//     const id = $(this).data("id");
//     deleteCompany(id);
// });
$(document).on("click","#confirmDeleteBtn",function () {
    confirmDeletePartner(0);
});




// ---------------- Document Ready ----------------




