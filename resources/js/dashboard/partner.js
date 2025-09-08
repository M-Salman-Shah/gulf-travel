import $ from "jquery";
// const showModal = (selector) => {    // here  "selector" is a variable stores id of the Model.
//     $(selector).modal("show");
// }
window.showModal = (selector) => {
    $(selector).modal("show");
};
const getListing = () => {

    $.ajax({
        type: "GET",
        url: "/partner/listing",
        data: {},
        success: function (resp) {
            $("#listing").html(resp);
        },
        error: function (data) {
            alert("Ajax Fail request")
        }
    });
}



    window.deletePartner = (id) => {
    $("#confirmDeleteModal #confirmDeleteBtn").val(id);
    $("#confirmDeleteModal").modal("show");
}
window.confirmDeletePartner = (id) => {
    $.ajax({
        type: "DELETE",
        url: "/partner/" + id + "/delete",
        data: {
            _token: $('meta[name="csrf-token"]').attr('content')
        },
        dataType: 'json',
        success: function (resp) {
            $("#confirmDeleteModal").modal("hide");
            // resp = JSON.parse(resp);
            if (typeof displayMessages === 'function') {
                displayMessages(resp.message);
            } else {
                alert(resp.message);
            }
            getListing();
        },
    });
}

window.addPartner = () => {
    let form = $("#addPartnerForm");
    let formData = new FormData(form[0]);
    $.ajax({
        type: "post",
        url: "/partner/store",
        data: formData,
        processData: false,
        contentType: false,
        success: function (resp) {
            resp = JSON.parse(resp);
            $("#addPartnerModal").modal("hide");
            $("#addPartnerForm")[0].reset();
            if (typeof displayMessages === 'function') {
                displayMessages(resp.message);
            } else {
                alert(resp.message);
            }
            getListing();
        },
    });

}

window.editPartner = (id) => {
    $.ajax({
        type: "GET",
        url: "/partner/" + id + "/edit",
        data: {},
        success: function (resp) {
            $("#updatePartnerModal .modal-content").html(resp);
            $("#updatePartnerModal").modal("show");
        },
    });
}

window.updatePartner = (id) => {
    let form = $("#updatePartnerForm");
    let formData = new FormData(form[0]);
    $.ajax({
        type: "post",
        url: "/partner/" + id + "/update",
        data: formData,
        processData: false,
        contentType: false,
        success: function (resp) {
            resp = JSON.parse(resp);
            $("#updatePartnerModal").modal("hide");
            getListing();
            if (typeof displayMessages === 'function') {
                displayMessages(resp.message);
            } else {
                alert(resp.message);
            }
        },
    });
}

$(document).ready(function () {
    getListing();

    // Add click handler for the "Add Partner" button
    $(document).on("click", "#open-add-partner", function () {
        $("#addPartnerModal").modal("show");
    });

    // Reset form when modal is hidden
    $('#addPartnerModal').on('hidden.bs.modal', function () {
        $('#addPartnerForm')[0].reset();
        $('#email-error').hide();
        $('#add-new-partner-button').prop('disabled', true);
    });

    // Handle form submission
    $('#addPartnerForm').on('submit', function(e) {
        e.preventDefault();
        addPartner();
    });

    // Handle delete confirmation
    $('#confirmDeleteBtn').on('click', function() {
        confirmDeletePartner($(this).val());
    });
});

$(document).ready(function() {
    // Function to check if form is valid
    function checkFormValidity() {
        let name = $('#addPartnerForm input[name="name"]').val();
        let email = $('#addPartnerForm input[name="email"]').val();
        let address = $('#addPartnerForm input[name="address"]').val();
        let contact = $('#addPartnerForm input[name="contact"]').val();

        if (name && email && address && contact && !$('#email-error').is(':visible')) {
            $('#add-new-partner-button').prop('disabled', false);
        } else {
            $('#add-new-partner-button').prop('disabled', true);
        }
    }

    // Check form validity on input
    $('#addPartnerForm input').on('input', checkFormValidity);

    $('#email').focusout(function() {
        let email = $(this).val();

        if (email) {
            $.ajax({
                url: '/partner/check-email',
                method: 'POST',
                data: {
                    email: email,
                    _token: $('meta[name="csrf-token"]').attr('content')
                },
                success: function(response) {
                    if(response.exists) {
                        $('#email-error').show();  // Show error message
                        $('#add-new-partner-button').prop('disabled', true);  // Disable submit button
                    } else {
                        $('#email-error').hide();  // Hide error message
                        checkFormValidity(); // Check form validity
                    }
                }
            });
        } else {
            $('#email-error').hide();
            $('#add-new-partner-button').prop('disabled', true);
        }
    });
});
// $(document).on("click", "#add-partner-button",function () {
//     addPartner(0);
// });
$(document).on("click", "#add-new-partner-button", function () {
    addPartner();
});
$(document).on("submit", "#add-new-partner-button", function () {
    addPartner();
});


