// Reveal on Scroll Logic
const observerOptions = {
    threshold: 0.1,
    rootMargin: "0px 0px -50px 0px",
};

const observer = new IntersectionObserver((entries) => {
    entries.forEach((entry) => {
        if (entry.isIntersecting) {
            entry.target.classList.add("active");
        }
    });
}, observerOptions);

document.querySelectorAll(".reveal").forEach((el) => observer.observe(el));

// Lightbox Logic
function openModal(imgSrc, title, desc) {
    const modal = document.getElementById("lightboxModal");
    const modalImg = document.getElementById("lightboxImage");
    const modalTitle = document.getElementById("modalTitle");
    const modalDesc = document.getElementById("modalDesc");

    modal.style.display = "block";
    modalImg.src = imgSrc;
    modalTitle.innerText = title;
    modalDesc.innerText = desc;
    document.body.style.overflow = "hidden"; // Prevent scroll
}

function closeModal() {
    const modal = document.getElementById("lightboxModal");
    modal.style.display = "none";
    document.body.style.overflow = "auto";
}

// Close modal on escape key
document.addEventListener("keydown", (e) => {
    if (e.key === "Escape") closeModal();
});

// Close modal on backdrop click
const lightboxModal = document.getElementById("lightboxModal");
if (lightboxModal) {
    lightboxModal.addEventListener("click", (e) => {
        if (
            e.target.id === "lightboxModal" ||
            e.target.className === "modal-content-wrapper"
        ) {
            closeModal();
        }
    });
}
