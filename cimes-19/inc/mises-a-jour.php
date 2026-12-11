<?php
/**
 * Mises à jour du thème, depuis les versions publiées (releases) de son dépôt GitHub public, l'« Update URI » de
 * style.css : WordPress les propose dans Apparence > Thèmes et Tableau de bord > Mises à jour, et les installe comme
 * les autres (toutes seules si les mises à jour automatiques du thème sont activées). WordPress demande la dernière
 * version à GitHub quand il cherche les mises à jour : deux fois par jour, et à l'ouverture de ces pages. Si GitHub ne
 * répond pas, aucune mise à jour n'est proposée. Une version est publiée en poussant une étiquette vX.Y.Z sur main :
 * la CI (.github/workflows/ci.yml) y joint cimes-19-theme.zip.
 */

defined( 'ABSPATH' ) || exit;

const CIMES_19_THEME_DEPOT            = 'https://github.com/nclro/cimes19-wordpress-theme';
const CIMES_19_THEME_DERNIERE_VERSION = 'https://api.github.com/repos/nclro/cimes19-wordpress-theme/releases/latest';

/**
 * La mise à jour qu'offre une version publiée sur GitHub (sa description JSON, décodée en tableaux) : la version de
 * son étiquette (v1.2.0 donne 1.2.0), le cimes-19-theme.zip qui y est joint, et les versions de WordPress et de PHP
 * demandées, écrites dans ses notes par la CI. Null sinon : pas de réponse, autre étiquette, pas de zip.
 */
function cimes_19_theme_mise_a_jour( $publiee ) {
	if ( ! is_array( $publiee ) || ! preg_match( '/^v(\d+\.\d+\.\d+)$/', $publiee['tag_name'] ?? '', $version ) ) {
		return null;
	}
	$notes = (string) ( $publiee['body'] ?? '' );
	preg_match( '/^Requires at least: *([\d.]+)/m', $notes, $wordpress );
	preg_match( '/^Requires PHP: *([\d.]+)/m', $notes, $php );
	foreach ( $publiee['assets'] ?? array() as $fichier ) {
		if ( 'cimes-19-theme.zip' === ( $fichier['name'] ?? '' ) ) {
			// url : la page de la version sur GitHub. WordPress l'ouvre dans une fenêtre intégrée (« Voir les détails
			// de la version »), que GitHub laisse vide : il refuse d'y être affiché. La mise à jour, elle, marche.
			return array(
				'theme'        => 'cimes-19',
				'version'      => $version[1],
				'url'          => $publiee['html_url'] ?? CIMES_19_THEME_DEPOT,
				'package'      => $fichier['browser_download_url'] ?? '',
				'requires'     => $wordpress[1] ?? '',
				'requires_php' => $php[1] ?? '',
			);
		}
	}
	return null;
}

add_filter(
	'update_themes_github.com',
	function ( $mise_a_jour, $theme ) {
		if ( CIMES_19_THEME_DEPOT !== ( $theme['UpdateURI'] ?? '' ) ) {
			return $mise_a_jour;
		}
		// Un nom de logiciel à lui : celui de WordPress donnerait à GitHub l'adresse du site.
		$reponse = wp_remote_get( CIMES_19_THEME_DERNIERE_VERSION, array( 'user-agent' => 'Cimes 19' ) );
		$publiee = 200 === wp_remote_retrieve_response_code( $reponse ) ? json_decode( wp_remote_retrieve_body( $reponse ), true ) : null;
		return cimes_19_theme_mise_a_jour( $publiee ) ?? $mise_a_jour;
	},
	10,
	2
);

// Après l'installation ou la mise à jour d'un thème, tout le cache de WP Fastest Cache est vidé, CSS/JS minifiés
// compris : sinon, le style.css minifié resterait l'ancien. Sans effet si l'extension de cache n'est pas là.
add_action(
	'upgrader_process_complete',
	function ( $installateur, $operation ) {
		if ( 'theme' === ( $operation['type'] ?? '' ) ) {
			do_action( 'wpfc_clear_all_cache', true );
		}
	},
	10,
	2
);
