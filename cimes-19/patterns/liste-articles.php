<?php
/**
 * Title: Liste d'articles de la page affichée
 * Slug: cimes-19/liste-articles
 * Inserter: no
 *
 * Articles de la catégorie, de la recherche… affichée (archives, recherche, liste par défaut). Carte : inc/carte-article.php.
 */
?>
<!-- wp:query {"queryId":4,"query":{"perPage":20,"pages":0,"offset":0,"postType":"post","order":"desc","orderBy":"date","author":"","search":"","exclude":[],"sticky":"","inherit":true}} -->
<div class="wp-block-query">
<?php echo include get_theme_file_path( 'inc/carte-article.php' ); // phpcs:ignore WordPress.Security.EscapeOutput -- balisage de blocs fixe ?>
</div>
<!-- /wp:query -->
