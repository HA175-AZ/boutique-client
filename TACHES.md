# Tâches restantes (rendu : lundi 7 décembre 2026, avant le cours)

Règles
- Une branche par personne : `git checkout -b prenom-tache`, puis pull request
- Ne jamais commiter `.env`. Aucun mot de passe ni clé dans Git
- Une seule personne modifie le site WordPress (Halil). Les autres travaillent sur des fichiers
- Après une modification du site : `& "C:\Program Files\Git\bin\bash.exe" scripts/sauvegarde.sh`, puis commit et push

## Déjà fait
Catalogue (12 produits), TVA, livraison, virement, code promo, pages légales, images, Postman, e-mails, sauvegarde et restauration, thème, logo, accueil, menu, pied de page.

## Halil : site
- [ ] Retouche visible de la fiche produit, avec justification
- [ ] Polices Bricolage Grotesque et Inter hébergées dans `theme/rhin-roues/`
- [ ] Images des 3 catégories
- [ ] Carte bancaire en mode test (Stripe), clés jamais dans Git
- [ ] Newman : 10 assertions sur 10

## Pote 1 : texte
- [ ] `NOTE.md` à la racine, 2 pages max :
  - [ ] 1. Ce que WordPress/WooCommerce fournit (vs Strapi + Flutter) + limites du CMS
  - [ ] 2. Schéma Mermaid : produit, variation, catégorie, attribut, client, panier, commande, ligne de commande, taxe, livraison, paiement, code promo, avec l'emplacement dans WordPress
  - [ ] 3. Cycle de vie d'une commande : statuts, qui les change, effet sur le stock
  - [ ] 4. Arbitrage WooCommerce ou sur-mesure : 3 arguments chiffrés (délai, coût, maintenance)
- [ ] `images/SOURCES.md` : fichier, auteur, lien (Unsplash/Pexels) pour chaque photo
- [ ] Commande de test complète (fiche produit, panier, virement) et capture de l'e-mail dans Mailpit (http://localhost:8026)

## Pote 2 : README et test de restauration
- [ ] Cloner le dépôt, créer `.env` depuis `.env.example` (DB_NAME=boutique, DB_USER=wp)
- [ ] Lancer `& "C:\Program Files\Git\bin\bash.exe" scripts/restauration.sh` (Docker Desktop ouvert) et vérifier http://localhost:8080
- [ ] `README.md` :
  - [ ] Lancement pas à pas
  - [ ] 6 captures minimum dans `captures/` : accueil, fiche produit, panier, commande, vue téléphone (390 px), boutique restaurée dans Docker
  - [ ] Une phrase par requête Postman (en-têtes envoyés et reçus) : products, cart, add-item, checkout, orders sans clé (401)
  - [ ] 5 mesures de sécurité, chacune avec le risque couvert
  - [ ] Cron de sauvegarde nocturne et où vont les fichiers (jamais sur le même disque)
  - [ ] Paragraphe cPanel (SFTP, phpMyAdmin, wp-config.php, HTTPS)
  - [ ] Note sur UpdraftPlus : ce qu'elle fait en plus et en moins
  - [ ] Sources des images (renvoi vers `images/SOURCES.md`)

## Tous
- [ ] Au moins un commit chacun, messages lisibles
- [ ] `git grep -nE "ck_|cs_|password|DB_PASSWORD"` : seulement des faux positifs
- [ ] Soutenance 5 min, tous parlent : client et charte (1), achat complet (2), restauration ou Postman en direct (1), ce qu'on ferait autrement (1)
- [ ] Lien du dépôt posté sur Teams, canal « CMS, Ecommerce »
