# Developer color tester

Open the developer panel either by **clicking/tapping HERVÉ DANG in the header or hero five times within three seconds**, or by adding `dev_colors=1` to the URL of a local or test deployment, for example:

- `index.php?lang=en&dev_colors=1`
- `index.php?lang=fr&dev_colors=1`

The bottom-right panel previews CSS colors instantly. Use the color pickers or type a six-digit hex value.
It has three groups: shared site text, Professional Experience, and Flight Experience.

- **Copy CSS** copies current root CSS variables to your clipboard.
- **Show CSS** displays selectable CSS if clipboard access is unavailable.
- **Reset colors** restores the stylesheet defaults and clears saved preview values.
- **×** closes the panel immediately and restores normal page colors, removing the URL parameter if present. Five more clicks on the name reopens it.

Preview choices are saved only in this browser's localStorage. They apply only while the developer color panel is open, whether activated by the name shortcut or URL. Closing it removes preview overrides and keeps the normal language-switch links free of developer mode.
The tool does not change the repository. To use a color permanently, edit the variables at the top of `assets/css/style.css` and commit the result.

The external drone SVG and some decorative colors are not mapped to preview settings.

## Aircraft alignment

On desktop the statistics area reserves two rows (184px) in each aircraft card so the Show/Hide controls align. On small screens it returns to natural height. Each category opens independently.

## Konami easter egg

Enter **↑ ↑ ↓ ↓ ← → ← → B A** on the page (outside a form) to launch the complete radar-and-formation sequence: a rotating radar reveals three contacts, followed by an airplane, a helicopter, and a drone flying across the screen. Messages are bilingual. No audio, dependencies, or tracking; the visual overlay does not block clicks and removes itself automatically. Reduced-motion preferences hide all moving aircraft and radar effects while retaining a brief static message.

The developer color tester now has an **Aviation animations** group with three preview buttons:

- **Plane flyover** — original single-aircraft pass.
- **Formation** — airplane, helicopter, and drone fly together.
- **Radar + takeoff** — radar discovers three contacts before the full formation flies past (also triggered by the Konami sequence).

Preview buttons replay an effect immediately without typing the Konami sequence, and restarting an effect cancels the previous animation. On supported browsers, each aircraft takes a new, gently curved, randomly generated route on every replay (different altitudes, climbs, dips and a separate random left/right direction for every aircraft, including in Formation and Radar + takeoff). The radar discovery timing is preserved. CSS provides a fixed-route fallback when Web Animations are unavailable; reduced-motion users see the static message only.
