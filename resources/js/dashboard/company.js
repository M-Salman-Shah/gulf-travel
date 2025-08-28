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

const deleteCompany        = (id) => {
    $("#confirmDeleteModal #confirmDeleteBtn").val(id);
    $("#confirmDeleteModal").modal("show");
};
const confirmDeletePartner = (id) => {
    $.ajax({
        type     : "DELETE",
        url      : "{{ url('/') }}/company/" + id + "/delete",
        data     : {
            _token : "{{ csrf_token() }}"
        },
        dataType : "json",
        success  : function (resp) {
            $("#confirmDeleteModal").modal("hide");
            displayMessages(resp.message);
            getListing();
        }
    });
};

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
