<?php
/**
 * Carte d'article (vignette, date, titre, catégories), 2 par ligne sur ordinateur, + pagination + message « aucun article ».
 * Partagée par les compositions liste-actu.php (Actus & sorties) et liste-articles.php (catégories, recherche…) :
 * c'est le seul endroit à modifier pour changer la carte.
 */
return <<<'HTML'
		<!-- wp:post-template {"className":"c19-liste","layout":{"type":"grid","columnCount":2}} -->
			<!-- wp:group {"className":"c19-carte"} -->
			<div class="wp-block-group c19-carte">
				<!-- wp:post-featured-image {"isLink":true,"height":"95px","sizeSlug":"medium_large","className":"c19-carte-image"} /-->
				<!-- wp:group {"className":"c19-carte__texte"} -->
				<div class="wp-block-group c19-carte__texte">
					<!-- wp:post-date /-->
					<!-- wp:post-title {"level":2,"isLink":true} /-->
					<!-- wp:post-terms {"term":"category","separator":" "} /-->
				</div>
				<!-- /wp:group -->
			</div>
			<!-- /wp:group -->
		<!-- /wp:post-template -->
		<!-- wp:query-pagination {"paginationArrow":"arrow","className":"c19-pagination","layout":{"type":"flex","justifyContent":"center"}} -->
			<!-- wp:query-pagination-previous {"label":"Plus récents"} /-->
			<!-- wp:query-pagination-numbers /-->
			<!-- wp:query-pagination-next {"label":"Plus anciens"} /-->
		<!-- /wp:query-pagination -->
		<!-- wp:query-no-results -->
			<!-- wp:paragraph -->
			<p>Aucun article à afficher.</p>
			<!-- /wp:paragraph -->
		<!-- /wp:query-no-results -->
HTML;
