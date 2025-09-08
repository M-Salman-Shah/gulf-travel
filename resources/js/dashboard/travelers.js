import $ from "jquery";
$(document).ready(function () {
    let formToSubmit = null;

    $(".delete-form").on("submit", function (e) {
        e.preventDefault();
        formToSubmit = this;
        $("#deleteConfirmModal").modal("show");
    });

    $("#confirmDeleteBtn").on("click", function () {
        if (formToSubmit) {
            $.ajax({
                url     : $(formToSubmit).attr("action"),
                type    : "POST",
                data    : $(formToSubmit).serialize(),
                success : function (response) {
                    $("#deleteConfirmModal").modal("hide");
                    $("#successMessage").text("Traveler deleted successfully.");
                    $("#successModal").modal("show");

                    // Reload the page after the success modal is closed
                    $("#successModal").on("hidden.bs.modal", function () {
                        location.reload();
                    });
                },
                error   : function (xhr) {
                    $("#deleteConfirmModal").modal("hide");
                    let errorMessage = "An error occurred while deleting the Traveler. Please try again.";

                    if (xhr.status === 409) {
                        errorMessage = xhr.responseJSON.message;
                    }

                    $("#errorMessage").text(errorMessage);
                    $("#errorModal").modal("show");
                }
            });
        }
    });
});
