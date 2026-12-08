<?php
/**
 * The Mador visits line (since 1.3.0): `<script async src="https://mador.ai/agenti.js" data-codice="…">`
 * in the head of every page, once a report code is saved.
 *
 * It is the same line the Mador area offers to copy by hand. In the
 * visitor's browser it looks at where the visit comes from (the referrer
 * host and `utm_source`) and, only when that is an AI assistant such as
 * ChatGPT, Perplexity, Gemini, Copilot or Claude, sends Mador the report
 * code, the page path and the assistant. Nothing is sent for any other
 * visit. No cookies, no local storage, no identifiers: it stores nothing
 * on the visitor's device and does not recognise anyone between visits.
 * Mador keeps only daily counts per assistant and page.
 *
 * On a new install it starts once the report code is saved, with a
 * sentence under the code field saying so. A site updated from 1.2.0 or
 * earlier keeps it off until the administrator turns it on, from the
 * dashboard notice or the settings (`inc/visite-admin.php`). It can be
 * turned off in Settings → Mador. The plugin prints the tag only on the
 * public site, never in the admin.
 *
 * @package Mador
 */

defined( 'ABSPATH' ) || exit;

add_action( 'wp_head', 'mador_riga_visite', 2 );

/** Prints the visits line, when a report code is saved, the option is on and the page is public. */
function mador_riga_visite(): void {
	if ( is_admin() || ! mador_visite() || ! mador_pagina_pubblica() ) {
		return;
	}
	$codice = mador_codice();
	if ( '' === $codice ) {
		return;
	}

	wp_print_script_tag(
		array(
			'src'         => mador_url_visite(),
			'async'          => true,
			'data-codice'    => $codice,
			// Loading the script does not send the page address to mador.ai.
			'referrerpolicy' => 'no-referrer',
		)
	);
}

/** Address of the visits script on Mador. */
function mador_url_visite(): string {
	return MADOR_ORIGINE . '/agenti.js';
}

/**
 * Whether the page being shown is public: not a preview, not shown to a
 * logged-in user, and, for a single post or page, published and without a
 * password. On private, draft or password-protected pages the line stays
 * out, so their path never leaves the site, even when a visitor arrives
 * from an assistant. Logged-in users are left out too: member-only pages of
 * a membership plugin look published, and only members see them. A theme
 * or plugin can leave out more pages: `add_filter( 'mador_visite_pagina',
 * '__return_false' )` on them.
 */
function mador_pagina_pubblica(): bool {
	if ( is_preview() || is_user_logged_in() ) {
		return false;
	}
	if ( is_singular() ) {
		$post = get_queried_object();
		if ( ! $post instanceof WP_Post ) {
			return true;
		}
		// The password itself, not `post_password_required()`: that one turns
		// false once a visitor has unlocked the page, and the page is no
		// more public for it.
		if ( '' !== (string) $post->post_password || 'publish' !== get_post_status( $post ) ) {
			return false;
		}
	}
	/**
	 * Filters whether the visits line goes on the page being shown.
	 *
	 * @param bool $pubblica True when the page passed the checks above.
	 */
	return (bool) apply_filters( 'mador_visite_pagina', true );
}
