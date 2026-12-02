document.addEventListener("DOMContentLoaded", () => {
    // 1. Toggle menu navigasi di layar kecil / mobile
    const navToggle = document.getElementById("navToggle");
    const navCollapse = document.getElementById("navCollapse");

    if (navToggle && navCollapse) {
        navToggle.addEventListener("click", () => {
            const isOpen = navCollapse.classList.toggle("open");
            navToggle.setAttribute("aria-expanded", String(isOpen));
        });
    }

    // 2. Slider / carousel multi-media di tiap kartu barang
    document.querySelectorAll("[data-slider]").forEach((slider) => {
        const track = slider.querySelector(".slider-track");
        const slides = slider.querySelectorAll(".slide");
        const prevBtn = slider.querySelector("[data-prev]");
        const nextBtn = slider.querySelector("[data-next]");

        if (!track || slides.length <= 1) return;

        let index = 0;

        const updateSlide = () => {
            track.style.transform = `translateX(-${index * 100}%)`;
        };

        prevBtn?.addEventListener("click", () => {
            index = index > 0 ? index - 1 : slides.length - 1;
            updateSlide();
        });

        nextBtn?.addEventListener("click", () => {
            index = index < slides.length - 1 ? index + 1 : 0;
            updateSlide();
        });
    });

    // 3. Konfirmasi sebelum aksi penting (Logout / Hapus laporan)
    document.querySelectorAll("[data-confirm]").forEach((el) => {
        el.addEventListener("click", (e) => {
            const pesan = el.getAttribute("data-confirm") || "Yakin melanjutkan?";
            if (!window.confirm(pesan)) {
                e.preventDefault();
            }
        });
    });
});