<?php
/**
 * Layout watcher – keeps the Dropdown Menu laid out on WordPress 7.2+.
 *
 * A temporary workaround for Ollie Menu Designer's markup, not part of the
 * modal behaviour. Removal steps and condition:
 * `agents.d/removable-workarounds.md`.
 *
 * @package Kntnt\Modal_Mega_Menu_Ollie
 * @since   0.2.0
 */

declare( strict_types = 1 );

namespace Kntnt\Modal_Mega_Menu_Ollie;

/**
 * Rewrites the Dropdown Menu's layout watcher into a form WordPress 7.2 runs.
 *
 * Ollie Menu Designer (0.3.4 and earlier) gives the panel its width and
 * position from a second `watch` directive, `data-wp-watch--layout`. Since
 * WordPress 7.2 the Interactivity API runs a `watch` directive only when it
 * has no suffix, so that callback never runs: the panel keeps its CSS width
 * inside the menu item, and a full-width menu opens as a narrow column that
 * can run off the edge of the screen.
 *
 * The unique-ID form `data-wp-watch---layout` is the supported way to attach a
 * second watcher, and WordPress 6.9 and later run it. Older versions read it as
 * a suffix of `-layout` and run it as well, since they run suffixed watchers.
 * The rewrite is idempotent: it never matches the unique-ID form, so it turns
 * inert by itself if Ollie Menu Designer adopts that form.
 *
 * @since 0.2.0
 */
final class Layout_Watcher {

	/**
	 * The suffixed attribute WordPress 7.2 ignores, with its `=` so that the
	 * unique-ID form cannot match.
	 *
	 * @since 0.2.0
	 */
	private const string SUFFIXED = 'data-wp-watch--layout=';

	/**
	 * The same watcher in unique-ID form, which WordPress 6.9 and later run.
	 *
	 * @since 0.2.0
	 */
	private const string UNIQUE_ID = 'data-wp-watch---layout=';

	/**
	 * Rewrites the layout watcher in one rendered Dropdown Menu block.
	 *
	 * Hooked to `render_block_ollie/mega-menu`, so it sees only that block's
	 * HTML. The attribute name is specific to Ollie Menu Designer's
	 * `render.php`, so a plain string replacement cannot touch anything else.
	 *
	 * @since 0.2.0
	 *
	 * @param string $block_content The block's rendered HTML.
	 * @return string The HTML with the layout watcher in unique-ID form.
	 */
	public static function rewrite( string $block_content ): string {
		return str_replace( self::SUFFIXED, self::UNIQUE_ID, $block_content );
	}

}
