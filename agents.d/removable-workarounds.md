# Removable workarounds — what to drop when upstream catches up

Read when Ollie Menu Designer moves. Everything this plugin does is a stand-in for something Ollie Menu Designer could own itself; each entry names the exact upstream change that makes it redundant. The mechanics and the measurement reasoning live in `modal.md` – this file is only the removal roadmap.

The parts retire on different horizons: the layout watcher and the desktop cap are **bug workarounds** that come out on their own while the plugin lives on; the scroll lock is the **feature** the plugin exists for – if Ollie ships that natively, the whole plugin retires, not one file.

## The layout watcher — drop `classes/Layout_Watcher.php` when Ollie's markup runs on WordPress 7.2

Ollie Menu Designer (0.3.4 and earlier) lays the panel out – its width, `left` and `top` – from a second watcher, `data-wp-watch--layout="callbacks.initMenuLayout"` in `build/blocks/mega-menu/render.php`. Since WordPress 7.2 the Interactivity API runs a `watch` directive only when its suffix is `null`, so that callback never runs: the panel keeps its CSS width inside the menu item, and a full-width menu opens as a narrow column that can run off the screen. `Layout_Watcher::rewrite()` renames the attribute to the unique-ID form `data-wp-watch---layout`, which 6.9 and later parse as `watch` with unique ID `layout` and run. Before 6.9 the same name parses as suffix `-layout`, which those versions run as well.

| In the code | Works around | Delete it when |
|---|---|---|
| `classes/Layout_Watcher.php`, plus its `add_filter( 'render_block_ollie/mega-menu', … )` in `classes/Plugin.php` (constructor) | **Ollie Menu Designer** adds its layout watcher with a suffix, which WordPress 7.2 ignores. | Ollie Menu Designer's `render.php` no longer emits `data-wp-watch--layout=`. Check: `grep -rn 'data-wp-watch--layout=' wp-content/plugins/ollie-menu-designer/build/` finds nothing. The filter is already inert then, since it never matches the `---` form. Delete the file and its `add_filter`. |

## The desktop cap — drop `js/modal.js` when Ollie caps the desktop panel

`js/modal.js` caps a tall desktop menu to the space below it so it scrolls inside itself. It exists only because Ollie Menu Designer caps the panel on **mobile** (the `position: fixed` overlay has its own `overflow-y: scroll`) but not on **desktop**, where it leaves the panel `overflow: visible` with no `max-height`, so a menu taller than the viewport spills past the fold unreachably. Reported to OllieWP.

| In the code | Works around | Delete it when |
|---|---|---|
| `js/modal.js` – the whole clamp, plus its `wp_enqueue_script` in `classes/Plugin.php` (`enqueue_assets`) | **Ollie Menu Designer** caps only the mobile overlay, never the desktop panel. | Ollie caps the desktop panel's height the way it already does on mobile. Check: with this script removed, open a menu taller than the viewport on desktop – the panel stops at the viewport edge and scrolls internally on its own. Then delete the file and its enqueue; `js/` is now empty, so drop the `js` entry from `KEEP` in `build-release-zip.sh` too. |

The scroll lock in `css/modal.css` is unaffected – it stays as long as the plugin does (below).

## The feature — retire the plugin when the Dropdown Menu goes modal natively

`css/modal.css` locks the page behind an open menu so the Dropdown Menu behaves like a modal instead of an ordinary dropdown that scrolls the page underneath. This is the plugin's reason to exist, not a bug: Ollie Menu Designer's Dropdown Menu simply has no modal mode. A hoped-for upstream feature, not a filed bug.

There is nothing to delete surgically here short of the whole plugin. If Ollie Menu Designer's Dropdown Menu gains a native modal / page-lock option, this plugin is redundant. Check: enable that option upstream, open a menu, try to scroll – with `css/modal.css` removed, the page behind stays put on its own. Then retire the plugin (and `js/modal.js` with it, if it was still present).
