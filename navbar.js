// =========================
// Navbar Effect
// =========================

window.addEventListener("scroll", function () {

    const navbar = document.querySelector(".navbar");

    if (window.scrollY > 80) {

        navbar.style.background = "#ffffff";
        navbar.style.boxShadow = "0 5px 15px rgba(0,0,0,.15)";

    } else {

        navbar.style.background = "#ffffff";
        navbar.style.boxShadow = "0 3px 15px rgba(0,0,0,.08)";

    }

});