console.log("Landing Page Loaded Successfully");

/* ================= BUTTON INTERACTION ================= */

const heroButton = document.querySelector(".hero-content button");

heroButton.addEventListener("click", () => {

    alert("Welcome to TechNova!");

});

/* ================= SMOOTH CARD ANIMATION ================= */

const cards = document.querySelectorAll(".card");

cards.forEach((card) => {

    card.addEventListener("mouseenter", () => {

        card.style.transition = "0.3s ease";

    });

});
