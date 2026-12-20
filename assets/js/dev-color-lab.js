/* Opt-in developer tool. Open via ?dev_colors=1 or five clicks on the name. */
(() => {
    "use strict";
    const groups = [
        { name: "Site / light sections", colors: [
            ["Headings", "--navy"], ["Body text", "--text"],
            ["Secondary text", "--muted"], ["Links / accents", "--blue"],
            ["Dark-blue links", "--blue-dark"]
        ] },
        { name: "Professional Experience", colors: [
            ["Background · start", "--experience-bg-start"],
            ["Background · middle", "--experience-bg-middle"],
            ["Background · end", "--experience-bg-end"],
            ["Headings", "--experience-heading-color"],
            ["Paragraphs", "--experience-body-color"],
            ["Group intro", "--experience-intro-color"],
            ["Section labels / dates", "--experience-label-color"],
            ["Company", "--experience-company-color"],
            ["Expand links", "--experience-link-color"]
        ] },
        { name: "Flight Experience", colors: [
            ["Section · top", "--flight-bg-start"],
            ["Section · bottom", "--flight-bg-end"],
            ["Card background", "--flight-card-bg"],
            ["Card title", "--flight-card-text"],
            ["Statistic tile background", "--flight-metric-bg"],
            ["Statistic values", "--flight-metric-text"],
            ["Show / Hide text", "--flight-details-text"]
        ] }
    ];
    const storageKey = "dangherve-color-lab-v1";
    const root = document.documentElement;
    const names = groups.flatMap(group => group.colors.map(item => item[1]));
    const initialStyle = getComputedStyle(root);
    const defaults = Object.fromEntries(
        names.map(name => [name, initialStyle.getPropertyValue(name).trim().toLowerCase()])
    );
    const hexPattern = /^#[0-9a-f]{6}$/i;
    const values = { ...defaults };
    const controls = new Map();
    function create(tag, cls, label) {
        const node = document.createElement(tag);
        if (cls) node.className = cls;
        if (label !== undefined) node.textContent = label;
        return node;
    }
    const panel = create("aside", "dev-color-lab");
    panel.setAttribute("aria-label", "Developer color tester");
    const header = create("div", "dev-color-lab__header");
    header.append(create("strong", "", "Color tester"));
    const collapseButton = create("button", "", "−");
    const closeButton = create("button", "", "×");
    for (const button of [collapseButton, closeButton]) button.type = "button";
    collapseButton.setAttribute("aria-label", "Minimize color tester");
    closeButton.setAttribute("aria-label", "Exit developer color tester");
    header.append(collapseButton, closeButton);
    const body = create("div", "dev-color-lab__body");
    body.append(create("p", "dev-color-lab__intro",
        "Live preview. Changes are saved only in this browser's developer mode."));
    panel.append(header, body);
    const message = create("p", "dev-color-lab__message", "");
    function showMessage(value) { message.textContent = value; }
    function persist() {
        try { localStorage.setItem(storageKey, JSON.stringify(values)); }
        catch (_) { showMessage("Storage unavailable; preview still works."); }
    }
    function setColor(name, value, save = true) {
        const color = value.toLowerCase();
        if (!hexPattern.test(color)) return false;
        values[name] = color;
        root.style.setProperty(name, color);
        const control = controls.get(name);
        if (control) {
            control.picker.value = color;
            control.text.value = color.toUpperCase();
            control.text.classList.remove("is-invalid");
        }
        if (save) persist();
        return true;
    }
    for (const [groupIndex, group] of groups.entries()) {
        const section = create("details");
        section.open = groupIndex === 0;
        section.append(create("summary", "", group.name));
        const rows = create("div", "dev-color-lab__rows");
        for (const [label, name] of group.colors) {
            const row = create("div", "dev-color-lab__row");
            const title = create("label", "", label);
            const picker = create("input");
            picker.type = "color";
            picker.id = "dev-color-" + name.slice(2);
            title.htmlFor = picker.id;
            picker.value = defaults[name];
            const textInput = create("input");
            textInput.type = "text";
            textInput.maxLength = 7;
            textInput.value = defaults[name].toUpperCase();
            textInput.setAttribute("aria-label", label + " hex color");
            textInput.setAttribute("spellcheck", "false");
            controls.set(name, { picker: picker, text: textInput });
            picker.addEventListener("input", () => {
                setColor(name, picker.value);
                showMessage("");
            });
            textInput.addEventListener("input", () => {
                const color = textInput.value.trim();
                const valid = hexPattern.test(color);
                textInput.classList.toggle("is-invalid", !valid);
                if (valid) { setColor(name, color); showMessage(""); }
            });
            textInput.addEventListener("blur", () => {
                if (!hexPattern.test(textInput.value.trim())) {
                    textInput.value = values[name].toUpperCase();
                    textInput.classList.remove("is-invalid");
                }
            });
            row.append(title, picker, textInput);
            rows.append(row);
        }
        section.append(rows);
        body.append(section);
    }
    try {
        const stored = JSON.parse(localStorage.getItem(storageKey) || "{}");
        if (stored && typeof stored === "object" && !Array.isArray(stored)) {
            for (const name of names) {
                if (typeof stored[name] === "string" && hexPattern.test(stored[name])) {
                    setColor(name, stored[name], false);
                }
            }
        }
    } catch (_) { showMessage("Saved colors could not be read."); }
    // Reusable preview controls for the aviation easter eggs.
    // They are intentionally available only when the developer panel is open.
    const animationSection = create("details");
    animationSection.open = true;
    animationSection.append(create("summary", "", "Aviation animations"));
    const animationBody = create("div", "dev-color-lab__rows");
    animationBody.append(create("p", "dev-color-lab__intro",
        "Preview each effect. Konami (↑ ↑ ↓ ↓ ← → ← → B A) plays the radar launch."));
    const animationActions = create("div", "dev-color-lab__actions");
    for (const [effect, label] of [
        ["flyover", "✈ Plane flyover"],
        ["formation", "🚁 Formation"],
        ["radar", "◎ Radar + takeoff"]
    ]) {
        const button = create("button", "", label);
        button.type = "button";
        button.addEventListener("click", () => {
            const didPlay = window.DangFlightEasterEgg?.play(effect);
            showMessage(didPlay ? "Playing: " + label : "Animation is not available.");
        });
        animationActions.append(button);
    }
    animationBody.append(animationActions);
    animationSection.append(animationBody);
    body.append(animationSection);

    const actions = create("div", "dev-color-lab__actions");
    const copyButton = create("button", "", "Copy CSS");
    const resetButton = create("button", "", "Reset colors");
    const cssButton = create("button", "", "Show CSS");
    for (const button of [copyButton, resetButton, cssButton]) button.type = "button";
    actions.append(copyButton, resetButton, cssButton);
    body.append(actions, message);
    const code = create("textarea", "dev-color-lab__code");
    code.readOnly = true;
    code.setAttribute("aria-label", "CSS values for the stylesheet");
    body.append(code);
    function exportCSS() {
        return ":root {\n" + names.map(name => "    " + name + ": " + values[name] + ";").join("\n") + "\n}";
    }
    function showCSS() {
        code.value = exportCSS();
        code.classList.add("is-visible");
        code.select();
    }
    copyButton.addEventListener("click", async () => {
        if (navigator.clipboard && navigator.clipboard.writeText) {
            try {
                await navigator.clipboard.writeText(exportCSS());
                showMessage("CSS copied.");
                return;
            } catch (_) { /* Fall back to selectable CSS. */ }
        }
        showCSS();
        showMessage("Select and copy the CSS shown below.");
    });
    cssButton.addEventListener("click", () => {
        showCSS();
        showMessage("Copy these variables into the site's :root rule.");
    });
    resetButton.addEventListener("click", () => {
        for (const name of names) {
            root.style.removeProperty(name);
            values[name] = defaults[name];
            const control = controls.get(name);
            control.picker.value = defaults[name];
            control.text.value = defaults[name].toUpperCase();
            control.text.classList.remove("is-invalid");
        }
        try { localStorage.removeItem(storageKey); } catch (_) { /* No storage. */ }
        if (code.classList.contains("is-visible")) code.value = exportCSS();
        showMessage("Stylesheet defaults restored.");
    });
    collapseButton.addEventListener("click", () => {
        const collapsed = panel.classList.toggle("is-collapsed");
        collapseButton.textContent = collapsed ? "+" : "−";
        collapseButton.setAttribute("aria-label", collapsed ? "Expand color tester" : "Minimize color tester");
    });
    function openPanel() {
        if (!panel.isConnected) document.body.append(panel);
        panel.classList.remove("is-collapsed");
        collapseButton.textContent = "−";
        collapseButton.setAttribute("aria-label", "Minimize color tester");
        // Restore the active preview after reopening, without rewriting saved values.
        for (const name of names) root.style.setProperty(name, values[name]);
    }
    function closePanel() {
        panel.remove();
        // The palette is still stored for later, but ordinary browsing keeps
        // exactly the stylesheet's default colors.
        for (const name of names) root.style.removeProperty(name);
        const url = new URL(window.location.href);
        if (url.searchParams.has("dev_colors")) {
            url.searchParams.delete("dev_colors");
            window.history.replaceState(
                window.history.state, "", url.pathname + url.search + url.hash
            );
        }
        // Language links were rendered before the developer URL was closed.
        // Avoid re-opening the panel unexpectedly on language switch.
        document.querySelectorAll(".language a").forEach(link => {
            const target = new URL(link.href, window.location.href);
            target.searchParams.delete("dev_colors");
            link.href = target.pathname + target.search + target.hash;
        });
    }
    closeButton.addEventListener("click", closePanel);
    window.DangColorLab = { open: openPanel, close: closePanel };
    openPanel();
})();
