if (window.location.pathname === "/") {
    // $(".vesure-light").addClass("d-none");
} else {
    $(".navbar")
        .removeClass("fixed-top mt-5")
        .addClass("sticky-top box-shadow bg-light");
    $(".vesure-dark").addClass("d-none");
}
document.addEventListener("DOMContentLoaded", function () {
    const nav = document.querySelector(".navbar");
    const whiteLogo = document.querySelector(".vesure-dark");
    const darkLogo = document.querySelector(".vesure-light");
    const isHomePage = window.location.pathname === "/";

    if (isHomePage) {
        nav.classList.add("is-home");

        window.addEventListener("scroll", function () {
            // Use 50px as the 'axis'
            if (window.scrollY > 50) {
                nav.classList.add("navbar-scrolled");
                if (whiteLogo) whiteLogo.classList.add("d-none");
                if (darkLogo) darkLogo.classList.remove("d-none");
            } else {
                nav.classList.remove("navbar-scrolled");
                if (whiteLogo) whiteLogo.classList.remove("d-none");
                if (darkLogo) darkLogo.classList.add("d-none");
            }
        });
    } else {
        // For non-home pages, always keep it white and sticky
        // nav.classList.add("navbar-scrolled", "sticky-top");
        // nav.classList.remove("fixed-top");
    }
});