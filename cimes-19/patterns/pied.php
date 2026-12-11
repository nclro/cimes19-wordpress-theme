<?php
/**
 * Title: Pied de page : copyright, contact, accès admin
 * Slug: cimes-19/pied
 * Inserter: no
 *
 * Année du copyright : l'année en cours, calculée à chaque affichage (rien à changer au 1er janvier).
 * Lien « Accès admin » calculé avec l'adresse du site (marche aussi sur une copie de test).
 */
?>
<!-- wp:paragraph -->
<p>Copyright Cimes19 <?php echo esc_html( wp_date( 'Y' ) ); ?> - <a href="mailto:cimes19@gmail.com">Contact</a> - <a href="<?php echo esc_url( wp_login_url() ); ?>">Accès admin</a></p>
<!-- /wp:paragraph -->
