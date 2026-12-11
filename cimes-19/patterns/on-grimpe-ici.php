<?php
/**
 * Title: On grimpe ici (adresse et horaires du mur)
 * Slug: cimes-19/on-grimpe-ici
 * Inserter: no
 *
 * Contenu de départ de la partie de modèle « On grimpe ici » (parts/on-grimpe-ici.html), en bas de l'accueil :
 * titre « On grimpe ici (et là) », « ici » vers Ladoumègue (/le-mur/), « là » vers Les Lilas (/le-mur/les-lilas/).
 * Lien « Calendrier de la grimpe » (ex-« Calendrier des référents ») vers la page du calendrier (/le-mur/calendrier-des-referents/), plus vers le tableur.
 * Pour changer les horaires ou les liens : Apparence > Modèles > Cimes 19 > Page d'accueil, partie « On grimpe ici » ;
 * le texte modifié est enregistré dans le site et passe devant ce fichier. Style : style.css section 6.
 * Liens calculés avec l'adresse du site (marche aussi sur une copie de test).
 */
?>
<!-- wp:group {"align":"wide","layout":{"type":"default"}} -->
<div class="wp-block-group alignwide"><!-- wp:heading {"className":"c19-ici__titre"} -->
<h2 class="wp-block-heading c19-ici__titre">On grimpe <a href="<?php echo esc_url( home_url( '/le-mur/' ) ); ?>">ici</a> (et <a href="<?php echo esc_url( home_url( '/le-mur/les-lilas/' ) ); ?>">là</a>)</h2>
<!-- /wp:heading -->

<!-- wp:columns {"className":"c19-ici__colonnes"} -->
<div class="wp-block-columns c19-ici__colonnes"><!-- wp:column {"width":"40%"} -->
<div class="wp-block-column" style="flex-basis:40%"><!-- wp:paragraph -->
<p><strong>Centre sportif Jules Ladoumègue</strong><br>37 route des Petits Ponts, 75019 Paris</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"c19-ici__liens"} -->
<p class="c19-ici__liens"><a href="<?php echo esc_url( home_url( '/le-mur/calendrier-des-referents/' ) ); ?>">Calendrier de la grimpe →</a><br><a href="<?php echo esc_url( home_url( '/le-mur/le-topo/' ) ); ?>">Le topo →</a><br><a href="<?php echo esc_url( home_url( '/le-mur/grimper-chez-les-voisins/' ) ); ?>">Grimper chez les voisins →</a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column -->

<!-- wp:column {"width":"60%"} -->
<div class="wp-block-column" style="flex-basis:60%"><!-- wp:group {"className":"c19-creneaux","layout":{"type":"grid","minimumColumnWidth":"9rem"}} -->
<div class="wp-block-group c19-creneaux"><!-- wp:group {"className":"c19-creneau","layout":{"type":"default"}} -->
<div class="wp-block-group c19-creneau"><!-- wp:paragraph {"className":"c19-creneau__jour"} -->
<p class="c19-creneau__jour">Lundi</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p>12h-13h30 <mark style="background-color:rgba(0, 0, 0, 0)" class="has-inline-color has-accent-2-color">●</mark><br>17h30-22h30</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"c19-creneau","layout":{"type":"default"}} -->
<div class="wp-block-group c19-creneau"><!-- wp:paragraph {"className":"c19-creneau__jour"} -->
<p class="c19-creneau__jour">Mercredi</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p>17h30-22h30</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"c19-creneau","layout":{"type":"default"}} -->
<div class="wp-block-group c19-creneau"><!-- wp:paragraph {"className":"c19-creneau__jour"} -->
<p class="c19-creneau__jour">Jeudi</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p>12h-13h30 <mark style="background-color:rgba(0, 0, 0, 0)" class="has-inline-color has-accent-2-color">●</mark><br>20h-22h30 <mark style="background-color:rgba(0, 0, 0, 0)" class="has-inline-color has-accent-2-color">●</mark></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"c19-creneau","layout":{"type":"default"}} -->
<div class="wp-block-group c19-creneau"><!-- wp:paragraph {"className":"c19-creneau__jour"} -->
<p class="c19-creneau__jour">Samedi <mark style="background-color:rgba(0, 0, 0, 0);color:#8fb8d8" class="has-inline-color">●</mark></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p>8h-13h <mark style="background-color:rgba(0, 0, 0, 0)" class="has-inline-color has-accent-2-color">●</mark></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:paragraph {"className":"c19-ici__note"} -->
<p class="c19-ici__note"><mark style="background-color:rgba(0, 0, 0, 0)" class="has-inline-color has-accent-2-color">●</mark> Ouvert aux voisins&nbsp;&nbsp;&nbsp; <mark style="background-color:rgba(0, 0, 0, 0);color:#8fb8d8" class="has-inline-color">●</mark> Séances parents-enfants</p>
<!-- /wp:paragraph --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div>
<!-- /wp:group -->
