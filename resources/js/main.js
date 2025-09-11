import $ from "jquery";

window.displayMessages = (message) => {
    $("#toastMessage").text(message);
    let toast = new bootstrap.Toast(document.getElementById("liveToast"));
    toast.show();
};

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
