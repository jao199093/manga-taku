const posters = document.querySelectorAll(".poster");

posters.forEach(poster => {
    poster.addEventListener("mouseenter", () => {
        poster.style.transform = "scale(1.1)";
    });

    poster.addEventListener("mouseleave", () => {
        poster.style.transform = "scale(1)";
    });
});