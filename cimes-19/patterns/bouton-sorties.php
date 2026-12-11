<?php
/**
 * Title: Bouton « Toutes les sorties »
 * Slug: cimes-19/bouton-sorties
 * Inserter: no
 *
 * Sous le bandeau « Les sorties » de l'accueil : lien vers la catégorie d'adresse « sortie », donné par WordPress
 * (suit le réglage des permaliens). Sans cette catégorie, la bande n'est pas affichée (functions.php).
 * Style : theme.json > Boutons.
 */
?>
<!-- wp:buttons {"className":"c19-bouton-actu","layout":{"type":"flex","justifyContent":"center"}} -->
<div class="wp-block-buttons c19-bouton-actu"><!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( get_category_link( get_category_by_slug( 'sortie' ) ) ); ?>">Toutes les sorties →</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons -->
