# Flight hours: original layout with right-aligned icons

The visual layout is restored from commit 63da621:
the view pill sits beside the section heading, there is no additional toolbar,
the three cards use the original typography and statistic tiles, and the
aircraft detail breakdown is a simple name/hour list without progress bars.

Aircraft icons use a slightly larger 58px area (with the drone SVG rendered at 54px)
and positioned in the **top-right corner**. Category label and large
flight-hour total remain on the left.

Professional Experience returns to its dark timeline style, now on a clearer blue gradient (#1b5d93 → #123e69) with translucent dark cards, white headings and light-blue details. Flight Experience remains unchanged, with its lighter sky-blue cards (#2376ae).

Each card retains its equal-height outer box. The metrics reserve two rows (184px) on desktop, aligning the Show/Hide controls across Airplane, Helicopter and UAV. On phones they return to natural height, and each card still opens independently.

Use the opt-in developer color tester with `?dev_colors=1` to preview palette changes, reset and copy CSS. See `docs/color-lab.md`. It is not loaded during ordinary browsing.

## Dynamic compact/detailed selector

- Compact: all three aircraft lists closed.
- Detailed logbook: all three lists open.
- Each category's Show/Hide control changes **only that category**.
- The top pill automatically highlights Compact only when **all three** lists
  are closed, and Detailed only when **all three** lists are open. With a
  mixed selection, neither option is highlighted.
- Clicking a top pill option still opens or closes all three lists.
- The URL and language links reflect a uniform selection. In a mixed state
  the URL omits the `flight_design` parameter because there is no common
  preset, without reloading the page. Individual open/closed states are not
  persisted after a page reload.
- Without JavaScript, the selector remains a normal link, and native HTML
  disclosure still works independently.

## Flight-hours data

ODS reading, formulas, caching, and notification handling are unchanged.
Configure the file path in `config/flight_hours.php` and make sure the
PHP process can read the ODS from outside the public document root.

`master` is unchanged.
