const menuButton =
    document.querySelector(".mobile-menu-button");

const mobileNav =
    document.querySelector(".mobile-nav");


if (menuButton && mobileNav) {

    menuButton.addEventListener("click", () => {

        mobileNav.classList.toggle("open");

    });

}


const newsletterForm =
    document.querySelector(".newsletter-form");


if (newsletterForm) {

    newsletterForm.addEventListener("submit", (event) => {

        event.preventDefault();

        alert(
            "Thank you! Newsletter functionality will be connected when we build the backend."
        );

    });

}