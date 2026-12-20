// Small accessible mobile navigation. The website works without JavaScript on desktop.
document.addEventListener("DOMContentLoaded", () => {
    const header = document.querySelector(".site-header");
    const button = document.querySelector(".menu-toggle");
    const navigation = document.querySelector("#primary-nav");

    if (!header || !button || !navigation) {
        return;
    }

    const setOpen = (open) => {
        button.setAttribute("aria-expanded", String(open));
        navigation.classList.toggle("is-open", open);
    };

    button.addEventListener("click", () => {
        const expanded = button.getAttribute("aria-expanded") === "true";
        setOpen(!expanded);
    });

    // Close the menu after selecting a page section.
    navigation.querySelectorAll("a").forEach((link) => {
        link.addEventListener("click", () => setOpen(false));
    });

    // Also close on escape or when clicking outside the header.
    document.addEventListener("keydown", (event) => {
        if (event.key === "Escape") {
            setOpen(false);
        }
    });

    document.addEventListener("click", (event) => {
        if (!header.contains(event.target)) {
            setOpen(false);
        }
    });

    window.addEventListener("resize", () => {
        if (window.innerWidth > 900) {
            setOpen(false);
        }
    });
});


// All technology logos are local SVG files. Show text fallbacks if a file is missing.
document.addEventListener("DOMContentLoaded", () => {
    document.querySelectorAll(".technology-logo").forEach((logo) => {
        const showFallback = () => {
            logo.hidden = true;
            const fallback = logo.nextElementSibling;
            if (fallback) fallback.hidden = false;
        };
        logo.addEventListener("error", showFallback);
        if (logo.complete && logo.naturalWidth === 0) showFallback();
    });
});

// Project gallery/dialog. Real media is optional: projects can be documented
// without a URL, image or video. The project.php link remains usable without JS.
document.addEventListener("DOMContentLoaded", () => {
    const dialog = document.querySelector("#project-dialog");
    const projectDataNode = document.querySelector("#project-data");
    const projectStringsNode = document.querySelector("#project-strings");

    if (!dialog || !projectDataNode || typeof dialog.showModal !== "function") {
        return;
    }

    const projects = JSON.parse(projectDataNode.textContent);
    const strings = JSON.parse(projectStringsNode.textContent);
    const slide = dialog.querySelector("#project-dialog-slide");
    const caption = dialog.querySelector("#project-dialog-caption");
    const previous = dialog.querySelector("#project-previous");
    const next = dialog.querySelector("#project-next");
    const closeButton = dialog.querySelector(".project-dialog-close");
    const urlLink = dialog.querySelector("#project-dialog-url");
    let media = [];
    let currentIndex = 0;
    let lastTrigger = null;

    function putText(selector, value) {
        dialog.querySelector(selector).textContent = value || "";
    }

    function renderSlide() {
        slide.replaceChildren(); // Also releases video and iframe playback on changes.
        const item = media[currentIndex];
        if (!item) return;
        const isConcept = item.is_concept === true;

        if (!item.src && item.type !== "youtube") {
            const empty = document.createElement("p");
            empty.className = "media-placeholder-text";
            empty.textContent = strings.media_empty;
            slide.append(empty);
            caption.textContent = "";
            previous.hidden = true;
            next.hidden = true;
            return;
        }

        let element;
        if (item.type === "video") {
            element = document.createElement("video");
            element.controls = true;
            element.preload = "metadata";
            element.playsInline = true;
            element.src = item.src;
            if (item.poster) element.poster = item.poster;
        } else if (item.type === "youtube" && /^[A-Za-z0-9_-]{11}$/.test(item.youtube_id || "")) {
            element = document.createElement("iframe");
            element.src = `https://www.youtube-nocookie.com/embed/${item.youtube_id}`;
            element.title = strings.video_title;
            element.loading = "lazy";
            element.allow = "accelerometer; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share";
            element.referrerPolicy = "strict-origin-when-cross-origin";
            element.allowFullscreen = true;
        } else {
            element = document.createElement("img");
            element.src = item.src;
            element.alt = item.alt || "";
        }
        slide.append(element);
        caption.textContent = item[`caption_${strings.lang}`] || item.caption || (isConcept ? strings.illustration_note : "");
        previous.hidden = media.length < 2;
        next.hidden = media.length < 2;
    }

    function openProject(projectId, link) {
        const project = projects[projectId];
        if (!project) return;
        lastTrigger = link;
        putText("#project-dialog-title", project.title);
        putText("#project-dialog-type", project.type);
        putText("#project-dialog-description", project.text);
        putText("#project-dialog-overview", project.overview);

        const bullets = dialog.querySelector("#project-dialog-bullets");
        bullets.replaceChildren();
        (project.details || []).forEach((detail) => {
            const li = document.createElement("li");
            li.textContent = detail;
            bullets.append(li);
        });

        const tags = dialog.querySelector("#project-dialog-tags");
        tags.replaceChildren();
        (project.tags || []).forEach((tag) => {
            const span = document.createElement("span");
            span.textContent = tag;
            tags.append(span);
        });

        if (project.url && /^https?:\/\//i.test(project.url)) {
            urlLink.hidden = false;
            urlLink.href = project.url;
        } else {
            urlLink.hidden = true;
            urlLink.removeAttribute("href");
        }

        media = (project.media || []).slice();
        if (media.length === 0) {
            if (project.cover) {
                media = [{type: "image", src: project.cover, is_concept: project.cover_is_concept !== false}];
            } else {
                media = [{type: "image", src: "", caption: strings.media_empty}];
            }
        }
        currentIndex = 0;
        renderSlide();
        dialog.showModal();
        closeButton.focus();
    }

    document.querySelectorAll("[data-project-id]").forEach((link) => {
        link.addEventListener("click", (event) => {
            if (event.ctrlKey || event.metaKey || event.shiftKey || event.altKey || event.button !== 0) {
                return; // Preserve regular browser open-in-new-tab behavior.
            }
            if (!projects[link.dataset.projectId]) return;
            event.preventDefault();
            openProject(link.dataset.projectId, link);
        });
    });

    previous.addEventListener("click", () => {
        currentIndex = (currentIndex + media.length - 1) % media.length;
        renderSlide();
    });
    next.addEventListener("click", () => {
        currentIndex = (currentIndex + 1) % media.length;
        renderSlide();
    });
    closeButton.addEventListener("click", () => dialog.close());
    dialog.addEventListener("click", (event) => {
        if (event.target === dialog) dialog.close();
    });
    dialog.addEventListener("keydown", (event) => {
        if (event.key === "ArrowLeft" && media.length > 1) previous.click();
        if (event.key === "ArrowRight" && media.length > 1) next.click();
    });
    dialog.addEventListener("close", () => {
        slide.replaceChildren(); // Stop audio/video after closing.
        if (lastTrigger) lastTrigger.focus();
    });
});


// Global preset control: choose "Compact" (all closed) or "Detailed" (all open).
// Per-category Show/Hide changes only that card. The global pill reflects the
// current state only if *all* cards match; a mixed state has no active preset.
document.addEventListener("DOMContentLoaded", () => {
    const section = document.querySelector("#flight-hours");
    if (!section) return;

    const details = [...section.querySelectorAll(".flight-aircraft-toggle")];
    const links = [...section.querySelectorAll("[data-flight-switch] [data-flight-view]")];
    if (!details.length || links.length !== 2) return;

    function getViewState() {
        if (details.every((panel) => panel.open)) return "logbook";
        if (details.every((panel) => !panel.open)) return "compact";
        return null; // Some aircraft details are expanded, others are collapsed.
    }

    function updateGlobalSwitch() {
        const mode = getViewState();
        links.forEach((link) => {
            const selected = mode !== null && link.dataset.flightView === mode;
            link.classList.toggle("is-current", selected);
            if (selected) link.setAttribute("aria-current", "page");
            else link.removeAttribute("aria-current");
        });

        const url = new URL(window.location.href);
        if (mode === null) url.searchParams.delete("flight_design");
        else url.searchParams.set("flight_design", mode);
        window.history.replaceState(
            window.history.state, "",
            url.pathname + url.search + url.hash
        );

        // Keep language links consistent even when no preset is active.
        document.querySelectorAll(".language a").forEach((languageLink) => {
            const target = new URL(languageLink.href, window.location.href);
            if (mode === null) target.searchParams.delete("flight_design");
            else target.searchParams.set("flight_design", mode);
            languageLink.href = target.pathname + target.search + target.hash;
        });
    }

    links.forEach((link) => {
        link.addEventListener("click", (event) => {
            if (event.button !== 0 || event.ctrlKey || event.metaKey || event.shiftKey || event.altKey) return;
            event.preventDefault();
            const expandAll = link.dataset.flightView === "logbook";
            details.forEach((panel) => {
                panel.open = expandAll;
            });
            updateGlobalSwitch();
        });
    });

    // Never change another category in response to a single category toggle.
    details.forEach((panel) => {
        panel.addEventListener("toggle", updateGlobalSwitch);
    });
});
