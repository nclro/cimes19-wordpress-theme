<?php
/**
 * Tests de cimes-19/inc/mises-a-jour.php, sans WordPress : la mise à jour qu'offre une version publiée sur GitHub, le
 * filtre qui la demande à GitHub, et le cache vidé après une mise à jour. Les versions sont écrites comme l'API de
 * GitHub les donne, réduites à ce qui est lu : https://docs.github.com/rest/releases/releases#get-the-latest-release
 * Lancement : php tests/mises-a-jour.php (local/verifier.sh le lance sous PHP 7.4 et le dernier PHP).
 */

define( 'ABSPATH', __DIR__ );

// Ce que mises-a-jour.php demande à WordPress, remplacé par des fonctions de test : les branchements sont gardés pour
// être appelés plus bas, GitHub répond $reponse_github, et les appels à GitHub et au cache sont notés dans $appels.
$branchements   = array();
$appels         = array();
$reponse_github = null;
function add_filter( $nom, $fonction ) {
	$GLOBALS['branchements'][ $nom ] = $fonction;
}
function add_action( $nom, $fonction ) {
	$GLOBALS['branchements'][ $nom ] = $fonction;
}
function do_action( ...$arguments ) {
	$GLOBALS['appels'][] = $arguments;
}
function wp_remote_get( ...$arguments ) {
	$GLOBALS['appels'][] = $arguments;
	return $GLOBALS['reponse_github'];
}
function wp_remote_retrieve_response_code( $reponse ) {
	return $reponse['response']['code'] ?? '';
}
function wp_remote_retrieve_body( $reponse ) {
	return $reponse['body'] ?? '';
}

// Appelle un branchement : ce qu'il renvoie, et les appels qu'il a faits.
function appeler( $branchement, ...$arguments ) {
	$GLOBALS['appels'] = array();
	$retour            = $GLOBALS['branchements'][ $branchement ]( ...$arguments );
	return array( $retour, $GLOBALS['appels'] );
}

require __DIR__ . '/../cimes-19/inc/mises-a-jour.php';

$zip            = array(
	'name'                 => 'cimes-19-theme.zip',
	'browser_download_url' => 'https://github.com/nclro/cimes19-wordpress-theme/releases/download/v1.2.0/cimes-19-theme.zip',
);
$publiee        = array(
	'tag_name' => 'v1.2.0',
	'html_url' => 'https://github.com/nclro/cimes19-wordpress-theme/releases/tag/v1.2.0',
	'body'     => "Thème Cimes 19 1.2.0.\r\n\r\nRequires at least: 6.7\r\nRequires PHP: 7.4\r\n",
	'assets'   => array( array( 'name' => 'notes.txt' ), $zip ),
);
$mise_a_jour    = array(
	'theme'        => 'cimes-19',
	'version'      => '1.2.0',
	'url'          => $publiee['html_url'],
	'package'      => $zip['browser_download_url'],
	'requires'     => '6.7',
	'requires_php' => '7.4',
);
$sans_exigences = array_merge( $mise_a_jour, array( 'requires' => '', 'requires_php' => '' ) );
$cas            = array(
	'une version avec son zip' => array( $publiee, $mise_a_jour ),
	'des notes sans exigences' => array( array( 'body' => 'Thème Cimes 19 1.2.0.' ) + $publiee, $sans_exigences ),
	'des exigences qui ne sont pas des numéros' => array( array( 'body' => "Requires at least: next\nRequires PHP: >=7.4" ) + $publiee, $sans_exigences ),
	'une version sans son zip' => array( array( 'assets' => array( array( 'name' => 'notes.txt' ) ) ) + $publiee, null ),
	"une étiquette qui n'est pas une version" => array( array( 'tag_name' => 'v1.2' ) + $publiee, null ),
	'pas de réponse de GitHub' => array( array(), null ),
	"une réponse qui n'est pas du JSON" => array( null, null ),
);

// Pour chaque cas : ce qui est attendu, ce qui est trouvé.
$resultats = array();
foreach ( $cas as $libelle => list( $donne, $attendu ) ) {
	$resultats[ $libelle ] = array( $attendu, cimes_19_theme_mise_a_jour( $donne ) );
}

$ce_theme       = array( 'UpdateURI' => CIMES_19_THEME_DEPOT );
$autre_theme    = array( 'UpdateURI' => 'https://github.com/quelquun/un-autre-theme' );
$requete_github = array( CIMES_19_THEME_DERNIERE_VERSION, array( 'user-agent' => 'Cimes 19' ) );
$reponse_github = array( 'response' => array( 'code' => 200 ), 'body' => json_encode( $publiee ) );
$resultats['le filtre, pour ce thème'] = array( array( $mise_a_jour, array( $requete_github ) ), appeler( 'update_themes_github.com', false, $ce_theme ) );
$resultats['le filtre, pour un autre thème'] = array( array( false, array() ), appeler( 'update_themes_github.com', false, $autre_theme ) );
$reponse_github = array( 'response' => array( 'code' => 404 ), 'body' => '{"message":"Not Found"}' );
$resultats['le filtre, GitHub sans version'] = array( array( false, array( $requete_github ) ), appeler( 'update_themes_github.com', false, $ce_theme ) );
$resultats["après l'installation d'un thème"] = array( array( null, array( array( 'wpfc_clear_all_cache', true ) ) ), appeler( 'upgrader_process_complete', null, array( 'type' => 'theme' ) ) );
$resultats["après celle d'une extension"] = array( array( null, array() ), appeler( 'upgrader_process_complete', null, array( 'type' => 'plugin' ) ) );

$echecs = 0;
foreach ( $resultats as $libelle => list( $attendu, $trouve ) ) {
	if ( $attendu !== $trouve ) {
		++$echecs;
		echo "ÉCHEC $libelle : " . json_encode( $trouve ) . "\n";
	}
}
echo ( count( $resultats ) - $echecs ) . " réussis, $echecs en échec\n";
exit( $echecs ? 1 : 0 );
