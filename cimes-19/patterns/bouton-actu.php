<?php
/**
 * Title: Bouton « Toute l'actu »
 * Slug: cimes-19/bouton-actu
 * Inserter: no
 *
 * Sous les cartes « Dernières actus » de l'accueil : lien vers la page Actus & sorties (adresse « news »),
 * calculé avec l'adresse du site (marche aussi sur une copie de test). Style : theme.json > Boutons.
 */
?>
<!-- wp:buttons {"className":"c19-bouton-actu","layout":{"type":"flex","justifyContent":"center"}} -->
<div class="wp-block-buttons c19-bouton-actu"><!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( home_url( '/news/' ) ); ?>">Toute l'actu →</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons -->
