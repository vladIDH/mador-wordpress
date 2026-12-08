<?php
/**
 * The visits line in the admin (since 1.3.0): the notice for sites updated
 * from an earlier version, and the two buttons it carries.
 *
 * A site updated from 1.2.0 or earlier does not get the line on its own:
 * the administrator saved the code before the line existed, and never
 * agreed to it. Until they choose, the dashboard and the plugins screen
 * show one notice, with "Turn it on" (which turns it on and lands on
 * Settings → Mador, where it can be turned off again) and "Not now" (which
 * records the choice, so the notice does not come back). A new install
 * needs no notice: the checkbox sits ticked under the code field, with a
 * sentence saying what the line does.
 *
 * Both buttons go through `admin-post.php` with a nonce and need the
 * `manage_options` capability, like the settings form.
 *
 * @package Mador
 */

defined( 'ABSPATH' ) || exit;

/** Action name for `admin-post.php` and for the nonce. */
const MADOR_AZIONE_VISITE = 'mador_visite';

add_action( 'admin_notices', 'mador_avviso_visite' );
add_action( 'admin_post_' . MADOR_AZIONE_VISITE, 'mador_scelta_visite' );

/**
 * Address of one of the notice's buttons.
 *
 * @param string $scelta `si` or `no`.
 */
function mador_url_scelta_visite( string $scelta ): string {
	return wp_nonce_url(
		add_query_arg(
			array(
				'action' => MADOR_AZIONE_VISITE,
				'scelta' => $scelta,
			),
			admin_url( 'admin-post.php' )
		),
		MADOR_AZIONE_VISITE
	);
}

/** The notice, on the dashboard and the plugins screen, while the choice is open. */
function mador_avviso_visite(): void {
	if ( ! current_user_can( 'manage_options' ) || ! mador_visite_da_decidere() ) {
		return;
	}
	$schermo = function_exists( 'get_current_screen' ) ? get_current_screen() : null;
	if ( ! $schermo || ! in_array( $schermo->id, array( 'dashboard', 'plugins' ), true ) ) {
		return;
	}

	echo '<div class="notice notice-info">';
	printf( '<p><strong>%s</strong></p>', esc_html__( 'Turn on the count of visits from AI assistants', 'mador' ) );
	printf(
		'<p>%s</p>',
		esc_html__( 'Mador can add a small line to the pages of this site that counts the visits arriving from ChatGPT, Perplexity, Gemini and other assistants. Your Mador area then shows them next to the measurement. It is off on this site until you turn it on. No cookies, and Mador does not store the IP address of visitors.', 'mador' )
	);
	printf(
		'<p><a class="button button-primary" href="%1$s">%2$s</a> <a class="button" href="%3$s">%4$s</a> <a href="%5$s">%6$s</a></p>',
		esc_url( mador_url_scelta_visite( 'si' ) ),
		esc_html__( 'Turn it on', 'mador' ),
		esc_url( mador_url_scelta_visite( 'no' ) ),
		esc_html__( 'Not now', 'mador' ),
		esc_url( admin_url( 'options-general.php?page=mador#mador_visite' ) ),
		esc_html__( 'What the line sends', 'mador' )
	);
	echo '</div>';
}

/** The notice's buttons: records the choice, then goes back. */
function mador_scelta_visite(): void {
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_die( esc_html__( 'Sorry, you are not allowed to do that.', 'mador' ), 403 );
	}
	check_admin_referer( MADOR_AZIONE_VISITE );

	$scelta = isset( $_GET['scelta'] ) ? sanitize_key( wp_unslash( $_GET['scelta'] ) ) : '';
	if ( 'si' === $scelta ) {
		mador_imposta_visite( true );
		wp_safe_redirect( admin_url( 'options-general.php?page=mador&mador-visite=accese#mador_visite' ) );
		exit;
	}

	mador_imposta_visite( false );
	$indietro = wp_get_referer();
	wp_safe_redirect( $indietro ? $indietro : admin_url() );
	exit;
}
