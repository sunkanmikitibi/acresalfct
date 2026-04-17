// --- Component A/C Lightbox Modal ---
window.openModal = function (imgSrc, title, desc) {
    const modal = document.getElementById("lightbox-modal");
    const modalImg = document.getElementById("lightbox-image");
    if (modal && modalImg) {
        modalImg.src = imgSrc;
        modal.classList.add("is-open");
        document.body.style.overflow = "hidden";
    }
};

window.closeModal = function () {
    const modal = document.getElementById("lightbox-modal");
    if (modal) {
        modal.classList.remove("is-open");
        document.body.style.overflow = "auto";
    }
};

// Close modal when clicking outside the image or pressing Escape
document.addEventListener("DOMContentLoaded", () => {
    const modal = document.getElementById("lightbox-modal");
    if (modal) {
        const overlay = modal.querySelector(".lightbox-overlay");
        const closeBtn = modal.querySelector(".lightbox-close");

        if (overlay) {
            overlay.addEventListener("click", window.closeModal);
        }

        if (closeBtn) {
            closeBtn.addEventListener("click", window.closeModal);
        }
    }

    // Close on escape key
    document.addEventListener("keydown", (e) => {
        if (e.key === "Escape") {
            const modal = document.getElementById("lightbox-modal");
            if (modal && modal.classList.contains("is-open")) {
                window.closeModal();
            }
        }
    });
});
