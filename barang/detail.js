document.addEventListener("DOMContentLoaded", function () {
    var carousel = document.getElementById("carouselDetailMedia");
    if (carousel) {
        var slides = carousel.querySelectorAll(".detail-carousel-slide");
        var btnPrev = document.getElementById("btnPrevMedia");
        var btnNext = document.getElementById("btnNextMedia");
        var currentIndex = 0;

        function tampilkanSlide(index) {
            if (!slides || slides.length === 0) {
                return;
            }
            if (index < 0) {
                currentIndex = slides.length - 1;
            } else if (index >= slides.length) {
                currentIndex = 0;
            } else {
                currentIndex = index;
            }

            for (var i = 0; i < slides.length; i++) {
                if (i === currentIndex) {
                    slides[i].classList.add("is-active");
                } else {
                    slides[i].classList.remove("is-active");
                    var vid = slides[i].querySelector("video");
                    if (vid && typeof vid.pause === "function") {
                        vid.pause();
                    }
                }
            }
        }

        if (btnPrev) {
            btnPrev.addEventListener("click", function () {
                tampilkanSlide(currentIndex - 1);
            });
        }

        if (btnNext) {
            btnNext.addEventListener("click", function () {
                tampilkanSlide(currentIndex + 1);
            });
        }
    }

    var btnHapus = document.getElementById("btnHapusDetail");
    if (btnHapus) {
        btnHapus.addEventListener("click", function (e) {
            var yakin = confirm("Yakin ingin menghapus laporan ini?");
            if (!yakin) {
                e.preventDefault();
            }
        });
    }
});