import $ from "jquery";

window.displayMessages = (message) => {
    $("#toastMessage").text(message);
    let toast = new bootstrap.Toast(document.getElementById('liveToast'));
    toast.show();
}
//
// window.displayMessages = (message, type) => {
//     let backgroundColor;
//     let closeButtonColor;
//     switch (type) {
//         case "info":
//             backgroundColor  = "bg-info";
//             closeButtonColor = "btn-close-info";
//             break;
//         case "primary":
//             backgroundColor  = "bg-primary";
//             closeButtonColor = "btn-close-primary";
//             break;
//         case "warning":
//             backgroundColor  = "bg-warning";
//             closeButtonColor = "btn-close-warning";
//             break;
//         case "danger":
//             backgroundColor  = "bg-danger";
//             closeButtonColor = "btn-close-danger";
//             break;
//         default:
//             backgroundColor  = "bg-success";
//             closeButtonColor = "btn-close-success";
//             break;
//     }
//
//     // Create a new toast element
//     const toast = document.createElement("div");
//     toast.classList.add("toast", "align-items-center", "text-white", backgroundColor, "border-0");
//     toast.setAttribute("role", "alert");
//     toast.setAttribute("aria-live", "assertive");
//     toast.setAttribute("aria-atomic", "true");
//
//     // Construct the toast content
//     toast.innerHTML = `
//             <div class="d-flex">
//                 <div class="toast-body">${message}</div>
//                 <button type="button" class="btn-close ${closeButtonColor} me-2 m-auto text-white" data-bs-dismiss="toast" aria-label="Close" ></button>
//             </div>
//         `;
//
//     // Add the toast to the container
//     document.getElementById("toastContainer").appendChild(toast);
//
//     // Show the toast
//     const bootstrapToast = new bootstrap.Toast(toast);
//     bootstrapToast.show();
//
//     // // Remove the toast after it is hidden
//     toast.addEventListener("hidden.bs.toast", function () {
//         document.getElementById("toastContainer").removeChild(toast);
//     });
// };

$(document).ready(function () {
    $("#toggle_bars").on("click", function () {
        $("#sidebar_column").toggleClass("mini-sidebar");

        $("#main_column").toggleClass("max-main-section");
    });

    $(document).on("click", ".menu-link", function () {
        $(this).next(".submenu").toggle();
        $(".submenu").not($(this).next(".submenu")).hide();
    });

    $(".select2").select2({
        placeholder : "Select an option",
        allowClear  : true
    });
});
