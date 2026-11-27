document.addEventListener("DOMContentLoaded", function () {
    /* =====================================================
       AOS INITIALIZATION
    ===================================================== */
    if (typeof AOS !== "undefined") {
        AOS.init({
            duration: 850,
            once: true,
            offset: 70,
            easing: "ease-out-cubic"
        });
    }
    const header =
        document.getElementById("avenirMainHeader");
    const menuToggle =
        document.getElementById("avenirMobileMenuBtn");
    const navigation =
        document.getElementById("avenirNav");
    const dropdownItems =
        document.querySelectorAll(".avenir-has-dropdown");
    /* =====================================================
       MOBILE MENU
    ===================================================== */
    if (menuToggle && navigation) {
        menuToggle.addEventListener("click", function () {
            const isOpen =
                navigation.classList.toggle("active");
            menuToggle.classList.toggle(
                "active",
                isOpen
            );
            menuToggle.setAttribute(
                "aria-expanded",
                isOpen ? "true" : "false"
            );
            document.body.classList.toggle(
                "menu-open",
                isOpen
            );
        });
    }
    /* =====================================================
       MOBILE DROPDOWNS
    ===================================================== */
    dropdownItems.forEach(function (item) {
        const trigger =
            item.querySelector(
                ".avenir-dropdown-toggle"
            );
        if (!trigger) return;
        trigger.addEventListener(
            "click",
            function (event) {
                /*
                 Desktop par normal hover dropdown
                 Mobile par click dropdown
                */
                if (window.innerWidth > 1199) {
                    return;
                }
                event.preventDefault();
                const alreadyOpen =
                    item.classList.contains(
                        "mobile-open"
                    );
                /* Close other dropdowns */
                dropdownItems.forEach(
                    function (otherItem) {
                        if (otherItem !== item) {
                            otherItem.classList.remove(
                                "mobile-open"
                            );
                        }
                    }
                );
                /* Toggle current */
                item.classList.toggle(
                    "mobile-open",
                    !alreadyOpen
                );
            }
        );
    });
    /* =====================================================
       CLOSE MOBILE MENU ON NORMAL LINK
       Career + Contact Us
    ===================================================== */
    const normalMenuLinks =
        document.querySelectorAll(
            ".avenir-nav-item:not(.avenir-has-dropdown) .avenir-nav-link"
        );
    normalMenuLinks.forEach(function (link) {
        link.addEventListener("click", function () {
            if (window.innerWidth > 1199) {
                return;
            }
            navigation.classList.remove(
                "active"
            );
            menuToggle.classList.remove(
                "active"
            );
            menuToggle.setAttribute(
                "aria-expanded",
                "false"
            );
            document.body.classList.remove(
                "menu-open"
            );
        });
    });
    /* =====================================================
       CLOSE MOBILE MENU WHEN DROPDOWN LINK CLICKED
    ===================================================== */
    const dropdownLinks =
        document.querySelectorAll(
            ".avenir-dropdown-links a"
        );
    dropdownLinks.forEach(function (link) {
        link.addEventListener("click", function () {
            if (window.innerWidth > 1199) {
                return;
            }
            navigation.classList.remove(
                "active"
            );
            menuToggle.classList.remove(
                "active"
            );
            menuToggle.setAttribute(
                "aria-expanded",
                "false"
            );
            document.body.classList.remove(
                "menu-open"
            );
            dropdownItems.forEach(function (item) {
                item.classList.remove(
                    "mobile-open"
                );
            });
        });
    });
    /* =====================================================
   STICKY HEADER
===================================================== */
    let headerPlaceholderHeight = 0;
    function handleStickyHeader() {
        if (!header) return;
        const topbar =
            document.querySelector(".avenir-topbar");
        const topbarHeight =
            topbar ? topbar.offsetHeight : 0;
        if (window.scrollY > topbarHeight + 50) {
            if (
                !header.classList.contains(
                    "avenir-header-sticky"
                )
            ) {
                /*
                 * Store original header height
                 * before making it fixed
                 */
                headerPlaceholderHeight =
                    header.offsetHeight;
                document.body.style.paddingTop =
                    headerPlaceholderHeight + "px";
                header.classList.add(
                    "avenir-header-sticky"
                );
            }
        } else {
            if (
                header.classList.contains(
                    "avenir-header-sticky"
                )
            ) {
                header.classList.remove(
                    "avenir-header-sticky"
                );
                document.body.style.paddingTop =
                    "0px";
            }
        }
    }
    window.addEventListener(
        "scroll",
        handleStickyHeader
    );
    handleStickyHeader();
    /* =====================================================
       WINDOW RESIZE
    ===================================================== */
    window.addEventListener(
        "resize",
        function () {
            if (window.innerWidth > 1199) {
                if (navigation) {
                    navigation.classList.remove(
                        "active"
                    );
                }
                if (menuToggle) {
                    menuToggle.classList.remove(
                        "active"
                    );
                    menuToggle.setAttribute(
                        "aria-expanded",
                        "false"
                    );
                }
                document.body.classList.remove(
                    "menu-open"
                );
                dropdownItems.forEach(
                    function (item) {
                        item.classList.remove(
                            "mobile-open"
                        );
                    }
                );
            }
        }
    );
    /* =====================================================
   BLOG PAGINATION
===================================================== */
    const blogGrid =
        document.getElementById(
            "avenirBlogGrid"
        );
    const blogPagination =
        document.getElementById(
            "avenirBlogPagination"
        );
    if (blogGrid && blogPagination) {
        const blogCards =
            Array.from(
                blogGrid.querySelectorAll(
                    ".avenir-blog-card"
                )
            );
        /* Blogs per page */
        const blogsPerPage = 6;
        /* Current page */
        let currentPage = 1;
        /* Calculate total pages */
        const totalPages =
            Math.ceil(
                blogCards.length /
                blogsPerPage
            );
        /* =================================================
           SHOW BLOGS
        ================================================= */
        function showBlogPage(page) {
            currentPage = page;
            const startIndex =
                (page - 1) *
                blogsPerPage;
            const endIndex =
                startIndex +
                blogsPerPage;
            blogCards.forEach(
                function (card, index) {
                    if (
                        index >= startIndex &&
                        index < endIndex
                    ) {
                        card.style.display = "";
                    } else {
                        card.style.display = "none";
                    }
                }
            );
            renderBlogPagination();
        }
        /* =================================================
           CREATE PAGINATION BUTTON
        ================================================= */
        function createPageButton(
            text,
            className,
            clickHandler
        ) {
            const button =
                document.createElement(
                    "button"
                );
            button.type =
                "button";
            button.className =
                className;
            button.innerHTML =
                text;
            button.addEventListener(
                "click",
                clickHandler
            );
            return button;
        }
        /* =================================================
           RENDER PAGINATION
        ================================================= */
        function renderBlogPagination() {
            blogPagination.innerHTML = "";
            /*
             * IMPORTANT:
             * If blogs are 6 or less,
             * pagination will not display.
             */
            if (totalPages <= 1) {
                blogPagination.style.display =
                    "none";
                return;
            }
            blogPagination.style.display =
                "flex";
            /* =================================================
               PREVIOUS
            ================================================= */
            const previousButton =
                createPageButton(
                    '<i class="fa-solid fa-arrow-left"></i>',
                    "avenir-blog-page-btn avenir-blog-page-prev",
                    function () {
                        if (currentPage > 1) {
                            showBlogPage(
                                currentPage - 1
                            );
                            scrollToBlogSection();
                        }
                    }
                );
            if (currentPage === 1) {
                previousButton.disabled =
                    true;
                previousButton.classList.add(
                    "disabled"
                );
            }
            blogPagination.appendChild(
                previousButton
            );
            /* =================================================
               PAGE NUMBERS
            ================================================= */
            for (
                let page = 1;
                page <= totalPages;
                page++
            ) {
                const pageButton =
                    createPageButton(
                        page
                            .toString()
                            .padStart(2, "0"),
                        "avenir-blog-page-number",
                        function () {
                            if (
                                page === currentPage
                            ) {
                                return;
                            }
                            showBlogPage(page);
                            scrollToBlogSection();
                        }
                    );
                if (
                    page === currentPage
                ) {
                    pageButton.classList.add(
                        "active"
                    );
                    pageButton.setAttribute(
                        "aria-current",
                        "page"
                    );
                }
                blogPagination.appendChild(
                    pageButton
                );
            }
            /* =================================================
               NEXT
            ================================================= */
            const nextButton =
                createPageButton(
                    '<i class="fa-solid fa-arrow-right"></i>',
                    "avenir-blog-page-btn avenir-blog-page-next",
                    function () {
                        if (
                            currentPage <
                            totalPages
                        ) {
                            showBlogPage(
                                currentPage + 1
                            );
                            scrollToBlogSection();
                        }
                    }
                );
            if (
                currentPage === totalPages
            ) {
                nextButton.disabled =
                    true;
                nextButton.classList.add(
                    "disabled"
                );
            }
            blogPagination.appendChild(
                nextButton
            );
        }
        /* =================================================
           SCROLL BACK TO BLOG
        ================================================= */
        function scrollToBlogSection() {
            const blogSection =
                document.querySelector(
                    ".avenir-blog-listing"
                );
            if (!blogSection) {
                return;
            }
            const header =
                document.getElementById(
                    "avenirMainHeader"
                );
            const headerHeight =
                header
                    ? header.offsetHeight
                    : 0;
            const position =
                blogSection.getBoundingClientRect().top +
                window.pageYOffset -
                headerHeight -
                20;
            window.scrollTo({
                top: position,
                behavior: "smooth"
            });
        }
        /* =================================================
           INITIALIZE
        ================================================= */
        showBlogPage(1);
    }
    /* =====================================================
   PHOTO GALLERY
===================================================== */
    const galleryGrid =
        document.getElementById(
            "avenirGalleryGrid"
        );
    const galleryPagination =
        document.getElementById(
            "avenirGalleryPagination"
        );
    /* =====================================================
       LIGHTBOX ELEMENTS
    ===================================================== */
    const galleryLightbox =
        document.getElementById(
            "avenirGalleryLightbox"
        );
    const galleryLightboxTitle =
        document.getElementById(
            "avenirGalleryLightboxTitle"
        );
    const galleryMainImage =
        document.getElementById(
            "avenirGalleryMainImage"
        );
    const galleryCounter =
        document.getElementById(
            "avenirGalleryCounter"
        );
    const galleryThumbs =
        document.getElementById(
            "avenirGalleryThumbs"
        );
    const galleryClose =
        document.getElementById(
            "avenirGalleryLightboxClose"
        );
    const galleryPrev =
        document.getElementById(
            "avenirGalleryPrev"
        );
    const galleryNext =
        document.getElementById(
            "avenirGalleryNext"
        );
    if (
        galleryGrid &&
        galleryPagination
    ) {
        /* =================================================
           ALBUM PAGINATION
        ================================================= */
        const galleryAlbums =
            Array.from(
                galleryGrid.querySelectorAll(
                    ".avenir-gallery-album"
                )
            );
        const albumsPerPage =
            12;
        let galleryCurrentPage =
            1;
        const galleryTotalPages =
            Math.ceil(
                galleryAlbums.length /
                albumsPerPage
            );
        /* =================================================
           SHOW PAGE
        ================================================= */
        function showGalleryPage(page) {
            galleryCurrentPage =
                page;
            const start =
                (page - 1) *
                albumsPerPage;
            const end =
                start +
                albumsPerPage;
            galleryAlbums.forEach(
                function (album, index) {
                    album.style.display =
                        index >= start &&
                            index < end
                            ? ""
                            : "none";
                }
            );
            renderGalleryPagination();
        }
        /* =================================================
           CREATE PAGINATION BUTTON
        ================================================= */
        function createGalleryPaginationButton(
            html,
            className,
            callback
        ) {
            const button =
                document.createElement(
                    "button"
                );
            button.type =
                "button";
            button.className =
                className;
            button.innerHTML =
                html;
            button.addEventListener(
                "click",
                callback
            );
            return button;
        }
        /* =================================================
           PAGINATION
        ================================================= */
        function renderGalleryPagination() {
            galleryPagination.innerHTML =
                "";
            /*
             * 12 albums or less:
             * DON'T SHOW PAGINATION
             */
            if (
                galleryTotalPages <= 1
            ) {
                galleryPagination.style.display =
                    "none";
                return;
            }
            galleryPagination.style.display =
                "flex";
            /* PREVIOUS */
            const previous =
                createGalleryPaginationButton(
                    '<i class="fa-solid fa-arrow-left"></i>',
                    "avenir-gallery-page-arrow",
                    function () {
                        if (
                            galleryCurrentPage > 1
                        ) {
                            showGalleryPage(
                                galleryCurrentPage - 1
                            );
                            scrollToGallery();
                        }
                    }
                );
            previous.disabled =
                galleryCurrentPage === 1;
            galleryPagination.appendChild(
                previous
            );
            /* PAGE NUMBERS */
            for (
                let page = 1;
                page <= galleryTotalPages;
                page++
            ) {
                const pageButton =
                    createGalleryPaginationButton(
                        page
                            .toString()
                            .padStart(2, "0"),
                        "avenir-gallery-page-number",
                        function () {
                            if (
                                page ===
                                galleryCurrentPage
                            ) {
                                return;
                            }
                            showGalleryPage(
                                page
                            );
                            scrollToGallery();
                        }
                    );
                if (
                    page ===
                    galleryCurrentPage
                ) {
                    pageButton.classList.add(
                        "active"
                    );
                }
                galleryPagination.appendChild(
                    pageButton
                );
            }
            /* NEXT */
            const next =
                createGalleryPaginationButton(
                    '<i class="fa-solid fa-arrow-right"></i>',
                    "avenir-gallery-page-arrow",
                    function () {
                        if (
                            galleryCurrentPage <
                            galleryTotalPages
                        ) {
                            showGalleryPage(
                                galleryCurrentPage + 1
                            );
                            scrollToGallery();
                        }
                    }
                );
            next.disabled =
                galleryCurrentPage ===
                galleryTotalPages;
            galleryPagination.appendChild(
                next
            );
        }
        /* =================================================
           SCROLL BACK TO GALLERY
        ================================================= */
        function scrollToGallery() {
            const section =
                document.querySelector(
                    ".avenir-gallery-section"
                );
            if (!section) return;
            const header =
                document.getElementById(
                    "avenirMainHeader"
                );
            const headerHeight =
                header
                    ? header.offsetHeight
                    : 0;
            const position =
                section
                    .getBoundingClientRect()
                    .top +
                window.pageYOffset -
                headerHeight -
                20;
            window.scrollTo({
                top:
                    position,
                behavior:
                    "smooth"
            });
        }
        showGalleryPage(1);
    }
    /* =====================================================
       LIGHTBOX
    ===================================================== */
    if (
        galleryGrid &&
        galleryLightbox
    ) {
        let activeGalleryImages =
            [];
        let activeGalleryIndex =
            0;
        /* =================================================
           OPEN ALBUM
        ================================================= */
        const albumTriggers =
            galleryGrid.querySelectorAll(
                ".avenir-gallery-album-trigger"
            );
        albumTriggers.forEach(
            function (trigger) {
                trigger.addEventListener(
                    "click",
                    function () {
                        const album =
                            trigger.closest(
                                ".avenir-gallery-album"
                            );
                        if (!album) return;
                        const title =
                            album.querySelector(
                                ".avenir-gallery-album-content h2"
                            );
                        const hiddenImages =
                            album.querySelectorAll(
                                ".avenir-gallery-album-images [data-src]"
                            );
                        /* RESET */
                        activeGalleryImages =
                            [];
                        hiddenImages.forEach(
                            function (item) {
                                activeGalleryImages.push({
                                    src:
                                        item.dataset.src,
                                    alt:
                                        item.dataset.alt ||
                                        title?.textContent.trim() ||
                                        ""
                                });
                            }
                        );
                        if (
                            activeGalleryImages.length === 0
                        ) {
                            return;
                        }
                        activeGalleryIndex =
                            0;
                        galleryLightboxTitle.textContent =
                            title
                                ? title.textContent.trim()
                                : "";
                        createGalleryThumbnails();
                        updateGalleryImage();
                        galleryLightbox.classList.add(
                            "is-open"
                        );
                        galleryLightbox.setAttribute(
                            "aria-hidden",
                            "false"
                        );
                        document.body.classList.add(
                            "avenir-gallery-open"
                        );
                    }
                );
            }
        );
        /* =================================================
           UPDATE LARGE IMAGE
        ================================================= */
        function updateGalleryImage() {
            const current =
                activeGalleryImages[
                activeGalleryIndex
                ];
            if (!current) return;
            galleryMainImage.style.opacity =
                "0";
            galleryMainImage.style.transform =
                "scale(0.98)";
            setTimeout(
                function () {
                    galleryMainImage.src =
                        current.src;
                    galleryMainImage.alt =
                        current.alt;
                    galleryMainImage.style.opacity =
                        "1";
                    galleryMainImage.style.transform =
                        "scale(1)";
                },
                130
            );
            galleryCounter.textContent =
                (activeGalleryIndex + 1) +
                " / " +
                activeGalleryImages.length;
            /* thumbnail active state */
            const thumbnails =
                galleryThumbs.querySelectorAll(
                    ".avenir-gallery-thumb"
                );
            thumbnails.forEach(
                function (thumb, index) {
                    thumb.classList.toggle(
                        "active",
                        index ===
                        activeGalleryIndex
                    );
                }
            );
            /*
             * Scroll active thumbnail
             * into view
             */
            const activeThumb =
                thumbnails[
                activeGalleryIndex
                ];
            if (activeThumb) {
                activeThumb.scrollIntoView({
                    behavior:
                        "smooth",
                    block:
                        "nearest",
                    inline:
                        "center"
                });
            }
        }
        /* =================================================
           CREATE THUMBNAILS
        ================================================= */
        function createGalleryThumbnails() {
            galleryThumbs.innerHTML =
                "";
            activeGalleryImages.forEach(
                function (image, index) {
                    const button =
                        document.createElement(
                            "button"
                        );
                    button.type =
                        "button";
                    button.className =
                        "avenir-gallery-thumb";
                    if (index === 0) {
                        button.classList.add(
                            "active"
                        );
                    }
                    const img =
                        document.createElement(
                            "img"
                        );
                    img.src =
                        image.src;
                    img.alt =
                        image.alt;
                    button.appendChild(
                        img
                    );
                    button.addEventListener(
                        "click",
                        function () {
                            activeGalleryIndex =
                                index;
                            updateGalleryImage();
                        }
                    );
                    galleryThumbs.appendChild(
                        button
                    );
                }
            );
        }
        /* =================================================
           PREVIOUS IMAGE
        ================================================= */
        galleryPrev.addEventListener(
            "click",
            function () {
                activeGalleryIndex =
                    activeGalleryIndex - 1;
                if (
                    activeGalleryIndex < 0
                ) {
                    activeGalleryIndex =
                        activeGalleryImages.length - 1;
                }
                updateGalleryImage();
            }
        );
        /* =================================================
           NEXT IMAGE
        ================================================= */
        galleryNext.addEventListener(
            "click",
            function () {
                activeGalleryIndex =
                    activeGalleryIndex + 1;
                if (
                    activeGalleryIndex >=
                    activeGalleryImages.length
                ) {
                    activeGalleryIndex =
                        0;
                }
                updateGalleryImage();
            }
        );
        /* =================================================
           CLOSE LIGHTBOX
        ================================================= */
        function closeGalleryLightbox() {
            galleryLightbox.classList.remove(
                "is-open"
            );
            galleryLightbox.setAttribute(
                "aria-hidden",
                "true"
            );
            document.body.classList.remove(
                "avenir-gallery-open"
            );
        }
        galleryClose.addEventListener(
            "click",
            closeGalleryLightbox
        );
        /* CLICK BACKDROP */
        const galleryBackdrop =
            galleryLightbox.querySelector(
                ".avenir-gallery-lightbox-backdrop"
            );
        galleryBackdrop.addEventListener(
            "click",
            closeGalleryLightbox
        );
        /* =================================================
           KEYBOARD
        ================================================= */
        document.addEventListener(
            "keydown",
            function (event) {
                if (
                    !galleryLightbox.classList.contains(
                        "is-open"
                    )
                ) {
                    return;
                }
                /* ESC */
                if (
                    event.key === "Escape"
                ) {
                    closeGalleryLightbox();
                }
                /* RIGHT */
                if (
                    event.key === "ArrowRight"
                ) {
                    galleryNext.click();
                }
                /* LEFT */
                if (
                    event.key === "ArrowLeft"
                ) {
                    galleryPrev.click();
                }
            }
        );
    }
    
    /* =====================================================
       FAQ ACCORDION
    ===================================================== */
    const faqList =
        document.getElementById(
            "avenirFaqList"
        );
    if (faqList) {
        const faqItems =
            faqList.querySelectorAll(
                ".avenir-faq-item"
            );
        faqItems.forEach(function (item) {
            const question =
                item.querySelector(
                    ".avenir-faq-question"
                );
            const icon =
                item.querySelector(
                    ".avenir-faq-toggle i"
                );
            if (!question) return;
            question.addEventListener(
                "click",
                function () {
                    const alreadyActive =
                        item.classList.contains(
                            "active"
                        );
                    /* CLOSE ALL */
                    faqItems.forEach(
                        function (otherItem) {
                            otherItem.classList.remove(
                                "active"
                            );
                            const otherQuestion =
                                otherItem.querySelector(
                                    ".avenir-faq-question"
                                );
                            const otherIcon =
                                otherItem.querySelector(
                                    ".avenir-faq-toggle i"
                                );
                            if (otherQuestion) {
                                otherQuestion.setAttribute(
                                    "aria-expanded",
                                    "false"
                                );
                            }
                            if (otherIcon) {
                                otherIcon.classList.remove(
                                    "fa-minus"
                                );
                                otherIcon.classList.add(
                                    "fa-plus"
                                );
                            }
                        }
                    );
                    /* OPEN CURRENT */
                    if (!alreadyActive) {
                        item.classList.add(
                            "active"
                        );
                        question.setAttribute(
                            "aria-expanded",
                            "true"
                        );
                        if (icon) {
                            icon.classList.remove(
                                "fa-plus"
                            );
                            icon.classList.add(
                                "fa-minus"
                            );
                        }
                    }
                }
            );
        });
    }


});


/* =========================================================
   CURRICULUM TABS
========================================================= */

const curriculumTabs =
    document.querySelectorAll(
        "[data-curriculum-tab]"
    );

const curriculumPanels =
    document.querySelectorAll(
        "[data-curriculum-panel]"
    );


if (
    curriculumTabs.length &&
    curriculumPanels.length
) {

    curriculumTabs.forEach(
        function (tab) {

            tab.addEventListener(
                "click",
                function () {

                    const target =
                        tab.getAttribute(
                            "data-curriculum-tab"
                        );


                    /* ===============================
                       REMOVE ACTIVE FROM ALL TABS
                    =============================== */

                    curriculumTabs.forEach(
                        function (otherTab) {

                            otherTab.classList.remove(
                                "active"
                            );

                            otherTab.setAttribute(
                                "aria-selected",
                                "false"
                            );

                        }
                    );


                    /* ===============================
                       HIDE ALL PANELS
                    =============================== */

                    curriculumPanels.forEach(
                        function (panel) {

                            panel.classList.remove(
                                "active"
                            );

                            panel.hidden =
                                true;

                        }
                    );


                    /* ===============================
                       ACTIVATE CURRENT TAB
                    =============================== */

                    tab.classList.add(
                        "active"
                    );

                    tab.setAttribute(
                        "aria-selected",
                        "true"
                    );


                    /* ===============================
                       SHOW TARGET PANEL
                    =============================== */

                    const targetPanel =
                        document.querySelector(
                            '[data-curriculum-panel="' +
                            target +
                            '"]'
                        );


                    if (targetPanel) {

                        targetPanel.hidden =
                            false;

                        targetPanel.classList.add(
                            "active"
                        );

                    }

                }
            );

        }
    );

}