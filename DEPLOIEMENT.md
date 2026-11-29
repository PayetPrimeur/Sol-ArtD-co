# Mise en ligne chez OVH (hébergement Perso ou supérieur)

À faire **uniquement après validation et paiement du client**. Pendant la phase de test, le code vit sur GitHub (`PayetPrimeur/Sol-ArtD-co`) et se teste en local avec `demarrer.bat` (GitHub Pages ne peut pas faire tourner du PHP).

## 1. Côté client (espace client OVH)
1. Hébergement web (offre Perso minimum, PHP 8.1 ou plus) et nom de domaine de l'entreprise.
2. Ajouter le développeur comme **contact technique**.
3. Créer l'adresse e-mail de contact (ex. `contact@domaine.fr`) qui recevra les demandes de devis.

## 2. Préparer l'hébergement
1. **PHP** : Multisite → PHP 8.2 ou plus récent, dossier racine `www`.
2. **Base de données** : créer une base MySQL, noter serveur, nom, utilisateur, mot de passe.
3. **SSL** : activer le certificat gratuit Let's Encrypt.

## 3. Envoyer les fichiers (FTP, ex. FileZilla)
- Le contenu de `www/` va dans `www/` de l'hébergement.
- `app/`, `storage/` et `bin/` vont **à côté** de `www/`, jamais dedans.
- Ne pas envoyer : `demarrer.bat`, `dev-router.php`, `storage/dev.sqlite`, les fichiers `.md`.

## 4. Configurer `app/config.php`
- `'env' => 'production'`, `'site_url' => 'https://www.domaine.fr'`
- Bloc `site` : adresse, téléphone, e-mail, zone d'intervention, horaires.
- `'contact_email'` : adresse qui reçoit les demandes.
- Bloc `db` → MySQL ; bloc `mail` → SMTP OVH (`ssl0.ovh.net`, port 465).
- Bloc `legal` : raison sociale, forme, SIREN, RCS/RM, TVA, directeur de la publication (obligatoire avant la mise en ligne).

## 5. Vérifier
1. `https://www.domaine.fr/check.php?key=CLE` : tout doit être vert ; tester l'envoi d'e-mail (`&testmail=1`).
2. `/admin/` : transmettre la clé d'installation au client par téléphone ; il crée lui-même son accès.
3. Valider les textes « À valider » avec le client (sinon ils restent masqués).
4. Tester le formulaire de contact et le bouton « devis avec cette composition » du showroom.
5. Vérifier `/robots.txt` et `/sitemap.xml`, puis déclarer le site dans Google Search Console et la fiche Google Business.
