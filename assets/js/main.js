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


// Hidden shortcut: five quick clicks/taps on the header name or hero name.
// Keep the old ?dev_colors=1 shortcut; assets are otherwise loaded only on demand.
document.addEventListener("DOMContentLoaded", () => {
    const targets = document.querySelectorAll(".site-header .brand, .hero-name");
    if (!targets.length) return;

    let clicks = 0;
    let firstClickAt = 0;
    let loading = false;
    const maximumDuration = 3000;

    function openColorLab() {
        if (window.DangColorLab) {
            window.DangColorLab.open();
            return;
        }
        if (loading) return;
        loading = true;

        const cssUrl = document.body.dataset.devLabCss;
        const jsUrl = document.body.dataset.devLabJs;
        if (!cssUrl || !jsUrl) {
            loading = false;
            return;
        }
        if (!document.querySelector('link[data-dev-color-lab]')) {
            const link = document.createElement("link");
            link.rel = "stylesheet";
            link.href = cssUrl;
            link.dataset.devColorLab = "true";
            document.head.append(link);
        }
        // Defer loading the large color controls until someone actually requests them.
        const script = document.createElement("script");
        script.src = jsUrl;
        script.dataset.devColorLab = "true";
        script.addEventListener("load", () => {
            loading = false;
            window.DangColorLab?.open();
        }, { once: true });
        script.addEventListener("error", () => {
            loading = false;
            script.remove();
        }, { once: true });
        document.body.append(script);
    }

    for (const target of targets) {
        target.addEventListener("click", (event) => {
            if (event.button !== 0 || event.ctrlKey || event.metaKey || event.shiftKey || event.altKey) return;
            const now = Date.now();
            if (now - firstClickAt > maximumDuration) clicks = 0;
            if (clicks === 0) firstClickAt = now;
            clicks++;
            if (clicks >= 5) {
                clicks = 0;
                // Preserve the brand link on ordinary clicks, but avoid a scroll
                // jump on the final secret shortcut click.
                event.preventDefault();
                openColorLab();
            }
        });
    }
});

// Aviation easter eggs: ↑ ↑ ↓ ↓ ← → ← → B A
// The full secret plays a radar discovery followed by a three-aircraft launch.
// Developer tools can also preview each sequence independently.
document.addEventListener("DOMContentLoaded", () => {
    const sequence = [
        "ArrowUp", "ArrowUp", "ArrowDown", "ArrowDown",
        "ArrowLeft", "ArrowRight", "ArrowLeft", "ArrowRight", "b", "a"
    ];
    const durations = { flyover: 4600, formation: 5100, radar: 7400 };
    const airplane = '<svg viewBox="0 0 80 80" aria-hidden="true" focusable="false">' +
        '<path d="M40 7c-3 0-5 6-5 13v20L10 55v7l25-7v13l-7 5v3l12-3 12 3v-3l-7-5V55l25 7v-7L45 40V20c0-7-2-13-5-13z"' +
        ' fill="#c8eaff" stroke="#207bc0" stroke-width="2"/>' +
        '<path d="M35 28h10M35 41h10" stroke="#f4d28e" stroke-width="3"/></svg>';
    const helicopter = '<svg viewBox="0 0 100 70" aria-hidden="true" focusable="false">' +
        '<path d="M9 45h24Q40 21 61 25c12 2 20 11 24 19l7 5H22z" fill="#c9eaff" stroke="#236da6" stroke-width="3" stroke-linejoin="round"/>' +
        '<path d="M11 31v17h22" fill="none" stroke="#236da6" stroke-width="3"/>' +
        '<path d="M46 32h20l11 12H36z" fill="#63b5e7"/>' +
        '<path d="M36 58h46M43 53l-7 5m40-5 6 5" fill="none" stroke="#f4d28e" stroke-width="3" stroke-linecap="round"/>' +
        '<g transform="translate(55 18)"><g class="konami-flight__rotor"><path d="M-38 0H38M0 -4V4" stroke="#f5fbff" stroke-width="4" stroke-linecap="round"/></g></g>' +
        '<path d="M55 19v7" stroke="#236da6" stroke-width="3"/></svg>';
    const drone = '<svg viewBox="0 0 86 76" aria-hidden="true" focusable="false">' +
        '<path d="M30 28 16 16m40 12 14-12M30 48 16 60m40-12 14 12" fill="none" stroke="#d0edff" stroke-width="5" stroke-linecap="round"/>' +
        '<g fill="#66b4e6" stroke="#e4f4ff" stroke-width="3">' +
        '<circle cx="14" cy="14" r="10"/><circle cx="72" cy="14" r="10"/>' +
        '<circle cx="14" cy="62" r="10"/><circle cx="72" cy="62" r="10"/></g>' +
        '<path d="M31 28h24l5 9-5 11H31l-5-11z" fill="#d4edff" stroke="#286b9a" stroke-width="3"/>' +
        '<circle cx="43" cy="38" r="5" fill="#f4d28e"/>' +
        '<g class="konami-flight__drone-props" stroke="#f4d28e" stroke-width="2.5" stroke-linecap="round">' +
        '<path d="M6 14h16M64 14h16M6 62h16M64 62h16"/></g></svg>';

    const translations = {
        en: {
            flyover: ["FLIGHT MODE ACTIVATED", "Cleared for takeoff"],
            formation: ["FORMATION FLIGHT", "Three aircraft in formation"],
            radar: ["RADAR CONTACT", "Three aircraft — cleared for takeoff"]
        },
        fr: {
            flyover: ["MODE PILOTE ACTIVÉ", "Autorisé au décollage"],
            formation: ["VOL EN FORMATION", "Trois appareils en formation"],
            radar: ["CONTACT RADAR", "Trois appareils — décollage autorisé"]
        }
    };
    let step = 0;
    let previousKeyAt = 0;
    let cleanupTimer = 0;

    function makeAircraft(type) {
        const node = document.createElement("div");
        node.className = "konami-flight__aircraft konami-flight__aircraft--" + type;
        node.setAttribute("aria-hidden", "true");
        if (type === "airplane") {
            const contrail = document.createElement("span");
            contrail.className = "konami-flight__contrail";
            node.append(contrail);
        }
        // All SVG markup is original, fixed in this source file (never user input).
        node.insertAdjacentHTML("beforeend", { airplane, helicopter, drone }[type]);
        return node;
    }

    function makeRadar() {
        const radar = document.createElement("div");
        radar.className = "konami-flight__radar";
        radar.setAttribute("aria-hidden", "true");
        const sweep = document.createElement("div");
        sweep.className = "konami-flight__radar-sweep";
        radar.append(sweep);
        for (const type of ["airplane", "helicopter", "drone"]) {
            const contact = document.createElement("span");
            contact.className = "konami-flight__contact konami-flight__contact--" + type;
            radar.append(contact);
        }
        return radar;
    }

    // Every replay gets fresh flight paths. The formation shares a direction,
    // but each aircraft has an independent curved trajectory and slight timing offset.
    // Using Web Animations keeps this dependency-free and avoids generated CSS rules.
    function animateAircraftPaths(aircraft, effect) {
        if (!("animate" in Element.prototype) ||
            window.matchMedia("(prefers-reduced-motion: reduce)").matches) return;

        const width = window.innerWidth;
        const height = window.innerHeight;
        const minY = Math.min(95, Math.max(28, height * .11));
        const maxY = Math.max(minY + 50, height - 140);
        const room = maxY - minY;
        const spread = Math.min(78, room * .18);
        const random = (min, max) => min + Math.random() * (max - min);
        const clamp = (value, min, max) => Math.max(min, Math.min(max, value));
        const lerp = (a, b, t) => a + (b - a) * t;

        function smoothHeight(anchors, t) {
            const segment = Math.min(2, Math.floor(t * 3));
            const u = Math.min(1, t * 3 - segment);
            const p0 = anchors[Math.max(0, segment - 1)];
            const p1 = anchors[segment];
            const p2 = anchors[segment + 1];
            const p3 = anchors[Math.min(3, segment + 2)];
            const u2 = u * u, u3 = u2 * u;
            return .5 * (
                2 * p1 + (-p0 + p2) * u +
                (2*p0 - 5*p1 + 4*p2 - p3) * u2 +
                (-p0 + 3*p1 - 3*p2 + p3) * u3
            );
        }

        aircraft.forEach((node, index) => {
            // Every aircraft picks its own route AND direction; no global formation path.
            const rightward = Math.random() >= .5;
            node.dataset.direction = rightward ? "ltr" : "rtl";
            const lane = minY + room * (index + 1) / (aircraft.length + 1);
            const anchors = Array.from({ length: 4 }, (_, point) =>
                clamp(lane + random(-spread, spread) +
                    (point === 1 || point === 2 ? random(-20, 20) : 0),
                    minY, maxY)
            );
            const startX = rightward ? -220 : width + 180;
            const endX = rightward ? width + 180 : -220;
            const totalWidth = endX - startX;
            const keyframes = Array.from({ length: 17 }, (_, frame) => {
                const t = frame / 16;
                const y = smoothHeight(anchors, t);
                const yBefore = smoothHeight(anchors, Math.max(0, t - .015));
                const yAfter = smoothHeight(anchors, Math.min(1, t + .015));
                // Small pitch changes follow the curve, without spinning aircraft.
                const pitch = clamp(
                    Math.atan2(yAfter - yBefore, Math.abs(totalWidth) * .03) * 180 / Math.PI,
                    -9, 9
                ) * (rightward ? 1 : -1);
                return {
                    offset: t,
                    transform: 'translate3d(' + lerp(startX, endX, t).toFixed(1) +
                        'px,' + y.toFixed(1) + 'px,0) rotate(' + pitch.toFixed(1) + 'deg)',
                    opacity: t < .08 ? t / .08 : (t > .92 ? (1-t)/.08 : 1)
                };
            });
            // The radar reveals contacts before the aircraft begin flying.
            const delay = (effect === "radar" ? 2160 : 0) + index * 145;
            const duration = effect === "flyover" ? 4200 : 4550;
            node.classList.add("konami-flight__aircraft--random");
            node.style.left = "0";
            node.style.top = "0";
            node.animate(keyframes, {
                duration: duration,
                delay: delay,
                fill: "both",
                easing: "linear"
            });
        });
    }

    function play(effect = "radar") {
        if (!Object.prototype.hasOwnProperty.call(durations, effect)) return false;
        window.clearTimeout(cleanupTimer);
        document.querySelector(".konami-flight")?.remove();

        const stage = document.createElement("div");
        stage.className = "konami-flight";
        stage.dataset.effect = effect;
        stage.setAttribute("role", "status");

        const language = document.documentElement.lang === "fr" ? "fr" : "en";
        const [heading, subheading] = translations[language][effect];
        const message = document.createElement("div");
        message.className = "konami-flight__message";
        const title = document.createElement("strong");
        const subtitle = document.createElement("span");
        title.textContent = heading;
        subtitle.textContent = subheading;
        message.append(title, subtitle);
        stage.setAttribute("aria-label", heading + ". " + subheading);

        if (effect === "radar") stage.append(makeRadar());
        const aircraft = [];
        for (const type of effect === "flyover" ? ["airplane"] : ["airplane", "helicopter", "drone"]) {
            const node = makeAircraft(type);
            node.dataset.aircraft = type;
            aircraft.push(node);
            stage.append(node);
        }
        stage.append(message);
        document.body.append(stage);
        animateAircraftPaths(aircraft, effect);

        cleanupTimer = window.setTimeout(() => {
            stage.remove();
            cleanupTimer = 0;
        }, durations[effect]);
        return true;
    }

    // Available to the color tester when the developer reveals it.
    window.DangFlightEasterEgg = { play };

    document.addEventListener("keydown", (event) => {
        if (event.repeat || event.ctrlKey || event.altKey || event.metaKey) return;
        const element = event.target;
        if (element instanceof Element &&
            (element.closest("input, textarea, select, [contenteditable]") ||
             element.closest("[role=textbox]"))) return;

        const key = event.key.length === 1 ? event.key.toLowerCase() : event.key;
        const now = Date.now();
        if (now - previousKeyAt > 4000) step = 0;
        previousKeyAt = now;
        if (key === sequence[step]) {
            step++;
            if (step === sequence.length) {
                step = 0;
                play("radar");
            }
        } else {
            step = key === sequence[0] ? 1 : 0;
        }
    });
});
