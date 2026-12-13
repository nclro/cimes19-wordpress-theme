<?php
/**
 * Cimes 19 : thème enfant de Twenty Twenty-Five.
 * Le style du club est dans style.css et theme.json ; ce fichier charge style.css et ajoute quelques réglages
 * d'affichage, listés dans readme.txt (ligne « functions.php »). Les fonctions du site sont dans l'extension Cimes 19.
 */

// Sur le site : style.css du thème enfant, après celui de Twenty Twenty-Five.
add_action(
	'wp_enqueue_scripts',
	function () {
		wp_enqueue_style( 'cimes-19', get_stylesheet_uri(), array(), wp_get_theme()->get( 'Version' ) );
		if ( is_front_page() ) {   // carrousel « A la une » (templates/front-page.html)
			wp_enqueue_script( 'cimes-19-carrousel', get_theme_file_uri( 'assets/js/carrousel.js' ), array(), wp_get_theme()->get( 'Version' ), array( 'strategy' => 'defer' ) );
		}
	},
	20
);

// Dans l'éditeur : mêmes styles, pour voir bannières, encadrés et titres comme sur le site.
add_action(
	'after_setup_theme',
	function () {
		add_editor_style( 'style.css' );
	}
);

// Sans l'extension Cimes 19, l'administration le signale.
add_action(
	'admin_notices',
	function () {
		if ( ! defined( 'CIMES_19_EXTENSION' ) && current_user_can( 'activate_plugins' ) ) {
			echo '<div class="notice notice-warning"><p>' . esc_html( "Le thème Cimes 19 a besoin de l'extension Cimes 19 (agenda, pastilles d'Actus & sorties, sorties terminées, Calendrier de la grimpe) : l'installer ou l'activer dans Extensions." ) . '</p></div>';
		}
	}
);

// Mises à jour du thème depuis son dépôt GitHub : inc/mises-a-jour.php (le cache est vidé ensuite par l'extension Cimes 19).
require get_theme_file_path( 'inc/mises-a-jour.php' );

// Vignettes des cartes (taille « medium_large », 768 px) : l'indication « sizes » par défaut (768 px) ferait
// télécharger des images 2,5 à 5 fois trop grandes. Largeur réellement affichée, selon la classe de l'image :
// - c19-carte-image (listes, inc/carte-article.php) : environ 300 px, pleine largeur sous 600 px ;
// - c19-sortie-image (« Les sorties » de l'accueil) : 4 colonnes d'environ 270 px, 2 sous 782 px, 1 sous 481 px ;
// - c19-une-image (carrousel « A la une », taille « large », 1024 px) : colonne d'environ 565 px, pleine largeur
//   sous 782 px ; seule la 1re diapositive est visible au chargement, les suivantes sont chargées en différé.
// Les autres images du site gardent l'indication de WordPress.
add_filter(
	'render_block_core/post-featured-image',
	function ( $html, $block ) {
		static $diapositives = 0;
		$classes = $block['attrs']['className'] ?? '';
		if ( str_contains( $classes, 'c19-carte-image' ) ) {
			$sizes = '(max-width: 600px) 100vw, 300px';
		} elseif ( str_contains( $classes, 'c19-sortie-image' ) ) {
			$sizes = '(max-width: 480px) 100vw, (max-width: 781px) 50vw, 300px';
		} elseif ( str_contains( $classes, 'c19-une-image' ) ) {
			$sizes = '(max-width: 781px) 100vw, 565px';
		} else {
			return $html;
		}
		$p = new WP_HTML_Tag_Processor( $html );
		if ( $p->next_tag( 'img' ) && str_contains( $classes, 'c19-une-image' ) && ++$diapositives > 1 ) {
			$p->set_attribute( 'loading', 'lazy' );
			$p->remove_attribute( 'fetchpriority' );
		}
		if ( $p->get_attribute( 'sizes' ) ) {
			$auto = 'lazy' === $p->get_attribute( 'loading' ) ? 'auto, ' : '';   // chargement différé : le navigateur mesure lui-même
			$p->set_attribute( 'sizes', $auto . $sizes );
		}
		return $p->get_updated_html();
	},
	10,
	2
);

// Police Lato normale et grasse : téléchargée dès le début de la page, sans attendre le CSS.
add_action(
	'wp_head',
	function () {
		foreach ( array( '400-normal', '700-normal' ) as $face ) {
			printf( '<link rel="preload" href="%s" as="font" type="font/woff2" crossorigin>' . "\n", esc_url( get_theme_file_uri( "assets/fonts/lato-latin-$face.woff2" ) ) );
		}
	},
	1
);

// Bandeau des articles (single.html) : une image mise en avant de moins de 1000 px de large serait floue
// en pleine largeur ; le bandeau prend alors le fond noir (style.css, .c19-entete-article).
add_filter(
	'render_block_data',
	function ( $block ) {
		if ( 'core/cover' === $block['blockName'] && ! empty( $block['attrs']['useFeaturedImage'] )
			&& str_contains( $block['attrs']['className'] ?? '', 'c19-entete-article' ) ) {
			$image = wp_get_attachment_image_src( get_post_thumbnail_id(), 'full' );
			if ( ! $image || $image[1] < 1000 ) {
				$block['attrs']['useFeaturedImage'] = false;
			}
		}
		return $block;
	}
);

// Carrousel « A la une » (front-page.html, image de classe c19-une-image) : une image mise en avant de moins de
// 600 px de large serait agrandie et floue. Elle est marquée c19-petite-image : style.css l'affiche entière, sans
// l'agrandir, sur un fond fait de la même image floutée (variable --c19-fond).
add_filter(
	'render_block_core/post-featured-image',
	function ( $html, $block, $instance ) {
		if ( ! str_contains( $block['attrs']['className'] ?? '', 'c19-une-image' ) || empty( $instance->context['postId'] ) ) {
			return $html;
		}
		$image = wp_get_attachment_image_src( get_post_thumbnail_id( $instance->context['postId'] ), 'full' );
		if ( ! $image || $image[1] >= 600 ) {
			return $html;
		}
		$p = new WP_HTML_Tag_Processor( $html );
		if ( $p->next_tag( 'figure' ) ) {
			$p->add_class( 'c19-petite-image' );
			$p->set_attribute( 'style', trim( $p->get_attribute( 'style' ) . ';--c19-fond:url("' . esc_url( $image[0] ) . '")', ';' ) );
		}
		return $p->get_updated_html();
	},
	10,
	3
);

// Bandeau des catégories, archives et résultats de recherche (archive.html, search.html, classe c19-entete-actu) :
// même photo et même cadrage que le bandeau de la page Actus & sorties (adresse « news »). Ce bandeau est la
// composition synchronisée « Bandeau », la même sur toutes les pages : changer sa photo change aussi celle des
// catégories et de la recherche. (Une bannière ordinaire en tête de la page news marche aussi.)
// La rubrique au-dessus du titre (« Actus & sorties », « Recherche ») est écrite dans archive.html et search.html.
add_filter(
	'render_block_core/cover',
	function ( $html, $block ) {
		if ( ! str_contains( $block['attrs']['className'] ?? '', 'c19-entete-actu' ) ) {
			return $html;
		}
		$actu = get_page_by_path( 'news' );
		foreach ( $actu ? parse_blocks( $actu->post_content ) : array() as $bloc ) {
			$blocs = array( $bloc );
			if ( 'core/block' === $bloc['blockName'] ) {   // composition synchronisée : on cherche dans ses blocs
				$compo = empty( $bloc['attrs']['ref'] ) ? null : get_post( $bloc['attrs']['ref'] );
				// comme WordPress à l'affichage : une composition en brouillon ou à la corbeille ne compte pas
				$blocs = $compo && 'wp_block' === $compo->post_type && 'publish' === $compo->post_status ? parse_blocks( $compo->post_content ) : array();
			}
			foreach ( $blocs as $b ) {
				if ( 'core/cover' !== $b['blockName'] || empty( $b['attrs']['url'] ) ) {
					continue;
				}
				$point = $b['attrs']['focalPoint'] ?? array( 'x' => 0.5, 'y' => 0.5 );
				$pos   = round( $point['x'] * 100 ) . '% ' . round( $point['y'] * 100 ) . '%';
				$attr  = array( 'class' => 'wp-block-cover__image-background', 'alt' => '', 'style' => "object-position:$pos", 'data-object-fit' => 'cover', 'data-object-position' => $pos, 'loading' => false, 'fetchpriority' => 'high' );   // en haut de page : pas de chargement différé
				$img   = empty( $b['attrs']['id'] ) ? '' : wp_get_attachment_image( $b['attrs']['id'], 'full', false, $attr );
				if ( ! $img ) {
					$img = sprintf( '<img class="%s" alt="" src="%s" style="%s" data-object-fit="cover" data-object-position="%s">', $attr['class'], esc_url( $b['attrs']['url'] ), esc_attr( $attr['style'] ), esc_attr( $pos ) );
				}
				// l'image juste après la balise d'ouverture du bandeau
				return preg_replace_callback( '/^\s*<div[^>]*>/', fn( $m ) => $m[0] . $img, $html, 1 );
			}
		}
		return $html;   // pas de bannière sur Actus & sorties : fond noir
	},
	10,
	2
);

// Menu de l'en-tête (parts/header.html) : relié au menu d'adresse interne « primary-navigation » (« Primary
// navigation » dans Apparence > Éditeur > Navigation ; on peut le renommer, pas le supprimer), sur le site comme dans
// l'éditeur. Sans ce lien, WordPress afficherait dans l'en-tête le menu publié le plus récent : une copie de menu, ou le
// menu des pastilles (extension Cimes 19), prendrait sa place. Le menu est retrouvé par son adresse, et son numéro
// recalculé à chaque fois (une copie de test du site fonctionne). S'il n'existe pas, WordPress fait son choix habituel.
const CIMES_19_MENU_PRINCIPAL = 'primary-navigation';
add_filter(
	'get_block_file_template',
	function ( $modele, $id, $type ) {
		if ( ! $modele || 'wp_template_part' !== $type || 'header' !== $modele->slug ) {
			return $modele;
		}
		$menu = get_page_by_path( CIMES_19_MENU_PRINCIPAL, OBJECT, array( 'wp_navigation' ) );
		if ( $menu && 'publish' === $menu->post_status ) {
			$modele->content = str_replace( '<!-- wp:navigation {', '<!-- wp:navigation {"ref":' . $menu->ID . ',', $modele->content );
		}
		return $modele;
	},
	10,
	3
);

// Classe « c19-page-<adresse> » sur les pages (ex. c19-page-formation-tutos-les-bases) :
// style.css reconnaît ainsi les pages Tutos par leur adresse, pas par leur numéro.
add_filter(
	'body_class',
	function ( $classes ) {
		if ( is_page() ) {
			$classes[] = 'c19-page-' . sanitize_html_class( get_post_field( 'post_name', get_queried_object_id() ) );
		}
		return $classes;
	}
);

// Boucles de requête de l'accueil (front-page.html), réglages ajoutés au bloc :
// - "c19Categorie" : catégorie choisie par son identifiant d'adresse (slug), qui ne change pas si la catégorie est
//   recréée, contrairement à son numéro (« A la une », « Les sorties ») ;
// - "c19SansDoublon" : sans les articles déjà affichés par une de ces boucles plus haut dans la page
//   (« Dernières actus » sans ceux de « A la une », « Les sorties » sans ceux des deux).
// Les articles affichés sont notés au passage par le filtre the_posts, sans requête en plus.
// shortcut: suppose une seule requête par boucle ; un bloc « Aucun résultat » ou une pagination ajoutés dans ces
// boucles referaient la requête et l'excluraient de ses propres articles.
function cimes_19_deja_affiches( $ids = array() ) {
	static $deja_affiches = array();
	$deja_affiches = array_merge( $deja_affiches, $ids );
	return $deja_affiches;
}
add_filter(
	'query_loop_block_query_vars',
	function ( $query, $block ) {
		$reglages = $block->context['query'] ?? array();
		if ( ! empty( $reglages['c19Categorie'] ) ) {
			$query['category_name'] = sanitize_title( $reglages['c19Categorie'] );
		}
		if ( ! empty( $reglages['c19SansDoublon'] ) ) {
			$query['post__not_in'] = array_merge( $query['post__not_in'] ?? array(), cimes_19_deja_affiches() );
		}
		if ( ! empty( $reglages['c19Categorie'] ) || ! empty( $reglages['c19SansDoublon'] ) ) {
			$query['c19_noter']           = true;   // lu par le filtre the_posts ci-dessous
			$query['ignore_sticky_posts'] = true;   // un article épinglé ne s'ajoute pas en tête de liste (ni en double)
		}
		return $query;
	},
	10,
	2
);
// Bande « Les sorties » de l'accueil : sans article à afficher (catégorie vide, ou toutes déjà plus haut),
// la boucle ne produit pas de liste ; la bande entière (titre, bouton) n'est alors pas affichée.
add_filter(
	'render_block_core/group',
	function ( $html, $block ) {
		if ( str_contains( $block['attrs']['className'] ?? '', 'c19-sorties' ) && ! str_contains( $html, 'wp-block-post-template' ) ) {
			return '';
		}
		return $html;
	},
	10,
	2
);
add_filter(
	'the_posts',
	function ( $posts, $wp_query ) {
		if ( $wp_query->get( 'c19_noter' ) ) {
			cimes_19_deja_affiches( wp_list_pluck( $posts, 'ID' ) );
		}
		return $posts;
	},
	10,
	2
);

// Forum FSGT : le thème ne publie rien sur le forum.
// L'extension WP Discourse reste installée : avec « Auto Publish » décoché (Réglages > WP Discourse), rien ne part
// sur le forum sauf demande faite à la main dans son panneau de l'éditeur.
