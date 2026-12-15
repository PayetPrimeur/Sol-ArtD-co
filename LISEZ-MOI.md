# Sol & ArtDéco — site vitrine en PHP

Même socle technique que le site Vignobles Labuzan (PHP 8.1+, sans framework, SQLite en local / MySQL chez OVH, administration intégrée).

## Organisation des dossiers
- `www/` → ce qui est visible sur Internet (pages, CSS, JS, polices, photos). Sur OVH : le dossier `www` de l'hébergement.
- `app/` → le code privé du site (jamais accessible depuis le web).
- `storage/` → fichiers privés (journal d'erreurs, base de test, sessions).
- `bin/`, `dev-router.php`, `demarrer.bat` → outils pour tester sur votre ordinateur.

## Tester sur votre ordinateur
### Avec WAMP : un double-clic
1. Clonez le dépôt dans un dossier à vous (ex. `C:\sol-artdeco`) : `git clone https://github.com/PayetPrimeur/Sol-ArtD-co.git C:\sol-artdeco`
2. Démarrez WAMP (icône verte).
3. Double-cliquez sur **demarrer.bat** (il récupère la dernière version depuis GitHub) et laissez la fenêtre noire ouverte.
4. Ouvrez http://localhost:8002 (port 8002 : Labuzan peut tourner en même temps sur le 8001).

Au premier lancement, `app/config.php` est créé avec une clé d'installation (ligne `install_key`). Diagnostic : http://localhost:8002/check.php?key=VOTRE_CLE

### En ligne de commande
`php bin/init.php` puis `php -S localhost:8002 -t www dev-router.php`

En local, les e-mails ne partent pas : ils sont écrits dans `storage/logs/mail.log` (à condition d'avoir renseigné `contact_email` dans `app/config.php`).

## Pages
| Page | Adresse |
|---|---|
| Accueil | `/` |
| Revêtements de sols et de murs | `/revetements-sols-murs/` |
| Moquette de pierre & résine (avec le showroom) | `/moquette-de-pierre-resine/` (`#showroom`) |
| Aménagements extérieurs | `/amenagements-exterieurs/` |
| Divers travaux de maçonnerie | `/travaux-de-maconnerie/` |
| Nos réalisations | `/nos-realisations/` (filtre : `?service=carrelage`…) |
| Contact / devis | `/contact/` |
| Mentions légales / Confidentialité | `/mentions-legales/`, `/confidentialite/` |

Le menu « Nos services » est un menu déroulant généré à partir de `services()` dans `app/services.php`.

## Ajouter un service
1. `app/services.php` → une entrée dans `services()` (nom, ligne du menu, icône, photo d'en-tête).
2. `app/routes.php` → son adresse ; `www/index.php` → l'ajouter à la liste `case` des pages service.
3. `app/data/pages.php` → ses textes (copier un bloc existant, ex. `carrelage`).
4. `app/media.php` → ses emplacements photo `xxx-hero` et `xxx-intro`.
5. `app/seo.php` → titre et description Google.

## Showroom moquette de pierre
- Nuancier : 18 teintes, photos du client recadrées dans `www/assets/teintes/` (`nom.webp` = grand format, `nom-t.webp` = vignette). Liste, noms et familles : `teintes()` dans `app/services.php`.
- Le sol est **généré grain par grain** dans le navigateur : chaque grain prend une couleur tirée de la photo de l'échantillon, sa taille suit la perspective de la scène, et la zone (fond, bordure, motif) est calculée dans le plan réel du sol, en mètres. Aucune texture répétée.
- Scènes : allée de garage, entrée, plage de piscine (photos de `www/assets/photos/`, la zone de sol est repérée par ses coordonnées en pixels), escalier et vue de dessus (dessinés). Pour changer une photo de scène, il faut aussi reprendre ses coordonnées dans l'objet `scenes` de `www/js/site.js`.
- Motifs : vague, bandes, éventail Art déco, losanges (fonction `motif()` du même fichier).
- Le bouton « Demander un devis avec cette composition » pré-remplit le formulaire de contact.

## Réalisations
Chantiers définis dans `realisations()` (`app/services.php`), étape par étape. Chaque photo a son emplacement dans l'administration (Photos → « Réalisation : … ») et peut y être remplacée.

## Visuels d'illustration
Trois images fournies par le client (allée de garage, plage de piscine, avant/après de l'entrée) sont des images de synthèse : elles portent la mention « Visuel d'illustration » et ne sont **pas** présentées comme des chantiers réels. La mention disparaît dès qu'une vraie photo est envoyée à leur place dans l'administration (`media_illustrations()` dans `app/media.php`).

## Où modifier quoi
- **Textes et photos (cliente)** : Administration › **Modifier mon site** (`/?edit=1`). Le site s'affiche avec une barre en bas : clic sur un texte = écriture sur place (gras, manuscrit), clic sur une photo = remplacement, clic sur une liste (FAQ, étapes, prestations, repères) = petite fenêtre avec ajout / suppression / ordre. Tout part en **brouillon** (table `site_drafts`), visible seulement en mode modification ; **Publier** met en ligne et garde l'état précédent dans l'**historique** (`site_history`, bouton « Revenir avant »).
- **Coordonnées et horaires (cliente)** : Administration › Coordonnées (téléphone, e-mail, adresse, ville, zone, horaires). La **ville** est ajoutée automatiquement aux titres Google (`{ à ville}` dans `app/seo.php`) et au titre principal de l'accueil. Valeurs de secours : bloc `site` de `app/config.php`.
- Réseaux sociaux, messages, sécurité : rubriques dédiées de l'administration. La page « Toutes les photos » reste disponible (liste).
- **Restent dans le code** (structure, pas du contenu) : menu et noms des services (`app/services.php`), nuancier des 18 teintes, chantiers de « Nos réalisations » (textes), mentions légales (`app/config.php`, bloc `legal`), couleurs et mise en page (`www/css/style.css`).
- Pour rendre un nouveau texte modifiable dans un gabarit : `ce('page.cle', 'Texte par défaut', 'p', ['class' => '…', 'data-label' => 'Nom lisible'])` ; pour une photo : un emplacement dans `media_slots()` + `media_url()`.

## Identité visuelle
- Inspirée du logo du client (diamant noir et gris sur fond de moquette de pierre orange) : anthracite, gris pierre, orange terre cuite, coins coupés en facettes, losanges.
- Logo redessiné en SVG : `www/assets/img/logo-diamant.svg` (plat, en-tête et pied de page), `logo-diamant-texture.svg` (rempli avec les vraies textures, bannière d'accueil), `favicon.svg`. Logo d'origine : `logo-client.png`.
- Textures de fond tirées des échantillons : `tex-noir.webp`, `tex-orange.webp`, `tex-gris.webp`.
- Polices choisies par la cliente : **Mystery Quest** pour le nom « Sol & ArtDéco », **Albert Sans** (variable) pour tout le reste. Hébergées dans `www/assets/fonts` (licence OFL).
- Les anciennes adresses des services (`/carrelage/`, `/dalle-beton/`…) redirigent en 301 vers les nouvelles (`app/redirects.php`).

## Contenus « à valider »
Les textes proposés (caractéristiques techniques de la moquette de pierre, déroulés de chantier…) sont entourés de pointillés rouges sur la version de test et **masqués en production** tant qu'ils ne sont pas cochés « Contenu vérifié » dans l'administration (Textes → À valider). Liste des informations à demander : `A-FOURNIR-PAR-LE-CLIENT.md`.

## Formulaire de contact
Nom, e-mail, téléphone, ville du chantier, type de travaux, message. Enregistré dans l'administration (Messages) et envoyé par e-mail. Protection : question anti-spam, champ piège, délai minimum, limite d'envois, case RGPD.

## Administration
Adresse `/admin/` (aucun lien depuis le site). Première configuration avec la clé d'installation ; ne pas créer le compte à la place du client (voir `DEPLOIEMENT.md`).
