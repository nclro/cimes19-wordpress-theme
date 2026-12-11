<?php
/**
 * Title: Liste d'Actus & sorties
 * Slug: cimes-19/liste-actu
 * Inserter: no
 *
 * Derniers articles, 20 par page (page Actus & sorties). Carte : inc/carte-article.php.
 */
?>
<!-- wp:query {"queryId":3,"query":{"perPage":20,"pages":0,"offset":0,"postType":"post","order":"desc","orderBy":"date","author":"","search":"","exclude":[],"sticky":"","inherit":false}} -->
<div class="wp-block-query">
<?php echo include get_theme_file_path( 'inc/carte-article.php' ); // phpcs:ignore WordPress.Security.EscapeOutput -- balisage de blocs fixe ?>
</div>
<!-- /wp:query -->
