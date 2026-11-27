# Rhin & Roues — Boutique de vélos et accessoires

> Le vélo, version alsacienne.

Projet universitaire de CMS et e-commerce : réalisation d'une boutique de vélos et d'accessoires à Strasbourg avec WordPress et WooCommerce. L'objectif est de proposer un parcours d'achat complet, de la consultation du catalogue à la confirmation de commande, et de rendre le site reproductible dans un environnement Docker.

**Environnement de démonstration :** [Boutique](http://localhost:8080) · [Administration](http://localhost:8080/wp-admin) · [Mailpit](http://localhost:8026)

## 1. Architecture et identité visuelle

| Composant | Rôle |
| --- | --- |
| WordPress | CMS, pages, thème et administration |
| WooCommerce | Catalogue, panier, commandes, taxes, livraison et paiements |
| MariaDB 11 | Base de données persistante |
| Docker Compose | Exécution des services dans un environnement commun |
| WP-CLI | Scripts de configuration, sauvegarde et restauration |
| Mailpit | Réception locale des e-mails de test, sans envoi aux clients réels |
| Stripe | Simulation des paiements par carte bancaire |
| Postman / Newman | Vérification automatisée des API |

```mermaid
flowchart LR
    C[Client / navigateur] -->|HTTP 8080| WP[WordPress + WooCommerce]
    N[Postman / Newman] -->|API REST| WP
    WP --> DB[(MariaDB)]
    WP -->|SMTP interne| M[Mailpit]
    WP <-->|Mode test| S[Stripe]
    CLI[WP-CLI] --> DB
    CLI --> F[(Volume wp_data)]
    WP --> F
    CLI --> B[Sauvegardes SQL et médias]
```

Les données MariaDB sont conservées dans `db_data` et les fichiers WordPress dans `wp_data`. Le thème `rhin-roues` est monté depuis le dépôt dans les conteneurs WordPress et WP-CLI : les modifications du thème restent donc versionnables. La base de données n'est pas publiée sur un port hôte.

La charte associe le rouge brique (`#B5412F`), le vert profond (`#1F4D3A`) et le crème (`#F6F1E7`). Les polices Bricolage Grotesque et Inter sont disponibles localement dans le thème. Voir [la charte graphique](charte/CHARTE.md).

## 2. Organisation du dépôt

```text
boutique-client/
├── .env.example             # Modèle de configuration sans secrets
├── .gitignore
├── docker-compose.yml
├── README.md
├── TACHES.md                # Répartition du travail
├── api/                    # Collection Postman
├── captures/               # Captures des tests et démonstrations
├── charte/                 # Charte et logo
├── images/                 # Images du catalogue
├── sauvegardes/            # Exports de démonstration SQL et médias
├── scripts/                # Configuration et maintenance WP-CLI
│   ├── restauration.sh
│   ├── sauvegarde.sh
│   ├── consentement.php
│   └── mailpit.php
└── theme/rhin-roues/        # Thème, modèles, styles et polices
```

Le dossier `captures/` contient neuf captures de démonstration (voir section 10). Le fichier `images/SOURCES.md` et la note d'analyse `NOTE.md` sont des livrables distincts, à intégrer par les membres responsables.

## 3. Installation et lancement

### Prérequis

- Git, Bash et Docker avec le plugin Compose (Docker Desktop sous Windows, avec intégration WSL si nécessaire).
- Une connexion Internet pour télécharger les images Docker, les extensions et les traductions.
- Node.js et npm pour les tests Newman (ou Postman pour les tests manuels).
- Les ports 8080 et 8026 disponibles.
- Un accès au dépôt GitHub privé.

### 3.1. Récupérer le projet

Depuis un terminal Bash (Linux, WSL ou Git Bash) :

```bash
git clone https://github.com/HA175-AZ/boutique-client.git
cd boutique-client
cp .env.example .env
```

Avant la fusion des contributions, utiliser la branche qui contient les changements souhaités. Les commandes de restauration ci-dessous supposent que les scripts documentés sont présents sur cette branche.

Modifier `.env` avec un éditeur et conserver `DB_NAME=boutique` et `DB_USER=wp`. Renseigner les deux valeurs de mots de passe (`DB_PASSWORD` et `DB_ROOT_PASSWORD`) avec des secrets forts et distincts. Ne jamais ajouter ce fichier à Git.

```bash
chmod 600 .env
git check-ignore -v .env
```

La seconde commande doit indiquer une règle d'exclusion. Les variables de MariaDB initialisent les comptes lors de la première création du volume : modifier `.env` sur une base déjà initialisée ne change pas automatiquement les mots de passe de cette base.

### 3.2. Restaurer la boutique

Démarrer Docker Desktop si nécessaire, puis :

```bash
bash scripts/restauration.sh
```

Sous Windows PowerShell, avec Git for Windows installé au chemin standard :

```powershell
& "C:\Program Files\Git\bin\bash.exe" scripts/restauration.sh
```

Le script démarre les services, attend la disponibilité de la base, importe le dernier fichier SQL (date dans le nom) et restaure l'archive de médias de la même date. Il installe WooCommerce et Stripe, active le thème Rhin & Roues, installe les traductions françaises, configure Mailpit, applique le consentement obligatoire et régénère les règles de permaliens.

L'installation de Stripe ne connecte pas automatiquement un compte de paiement : voir section 5.

**Attention :** la restauration importe une base SQL et peut écraser les commandes, réglages et comptes existants. Ne pas l'utiliser comme commande quotidienne de démarrage. Tester sur une installation isolée avant de restaurer un environnement contenant des données importantes.

### 3.3. Accéder aux services

```bash
docker compose ps
```

| Service | Adresse |
| --- | --- |
| Boutique | http://localhost:8080 |
| Administration | http://localhost:8080/wp-admin |
| Interface Mailpit | http://localhost:8026 |

Le compte administrateur de démonstration provient de la sauvegarde. Si nécessaire, identifier son ID et définir un nouveau mot de passe local (ne pas partager la sortie contenant le secret) :

```bash
docker compose run --rm -T cli wp user list --role=administrator --fields=ID,user_login,roles
docker compose run --rm cli wp user update 1 --prompt=user_pass
```

Remplacer `1` par l'ID constaté si différent. Utiliser un mot de passe fort, distinct des secrets de la base. Ne pas publier ensuite un export non assaini.

### 3.4. Utilisation quotidienne

```bash
docker compose up -d db wordpress mailpit  # Démarrer les services
docker compose stop                        # Arrêter sans effacer les volumes
```

Le service CLI est utilisé ponctuellement via `docker compose run --rm -T cli ...`. Ne pas exécuter `docker compose down -v` sauf si la suppression des volumes est volontaire et qu'une sauvegarde exploitable existe.

## 4. Fonctionnalités commerciales

| Fonction | Configuration / comportement |
| --- | --- |
| Catalogue | 12 produits répartis entre vélos de ville, VTT et accessoires |
| Variations | Choix de tailles sur les produits variables, notamment le vélo Neudorf |
| TVA | 20 %, prix affichés TTC |
| Livraison | Colissimo (8,28 €), point relais (5,88 €), option gratuite à partir de 100 €, selon l'éligibilité du panier |
| Promotion | Code `bienvenue10` : 10 % de réduction, minimum d'achat de 100 €, dans la période de validité configurée |
| Paiement | Virement bancaire et carte bancaire Stripe en mode test |
| Conditions générales de vente (CGV) | Acceptation obligatoire sur la page de commande |
| Notifications | E-mails de commande consultables dans Mailpit |

Pour réappliquer uniquement le consentement aux CGV sans restaurer la base :

```bash
docker compose run --rm -T cli wp eval-file /scripts/consentement.php
```

Ce script identifie automatiquement la page de commande, parcourt ses blocs et active l'attribut `checkbox` du bloc des conditions générales. Il ne réécrit pas la page si le réglage est déjà actif.

## 5. Configuration de Stripe en mode test

Après la restauration :

1. Ouvrir WooCommerce → Réglages → Paiements → Stripe.
2. Terminer la configuration et choisir **Créer ou connecter un compte de test**.
3. Connecter un compte de test et vérifier que le mode TEST est actif.
4. Activer le moyen de paiement par carte bancaire et enregistrer.
5. Depuis la boutique, ajouter un produit au panier et passer une commande avec des coordonnées fictives.

Utiliser uniquement la carte fictive officielle Stripe `4242 4242 4242 4242`, une date d'expiration future et un CVC de trois chiffres. Aucune carte réelle ne doit être utilisée dans cet environnement.

Vérifier la confirmation de commande et le statut dans WooCommerce → Commandes. Pour un produit physique, un paiement accepté peut faire passer la commande au statut « En cours ».

**Limite actuelle :** un paiement simulé a été validé localement, mais les webhooks Stripe ne sont pas configurés. La réception des événements asynchrones (par exemple certaines confirmations ou modifications de paiement) reste à tester sur un environnement adapté, accessible en HTTPS. Ne pas activer les paiements réels sur cette installation.

Documentation : [Connexion à Stripe](https://woocommerce.com/document/stripe/setup-and-configuration/connecting-to-stripe/) · [Tests Stripe](https://woocommerce.com/document/stripe/customer-experience/testing/).

## 6. API REST et tests automatisés

La [collection Postman](api/boutique.postman_collection.json) utilise la Store API publique de WooCommerce pour le parcours client et l'API REST d'administration pour vérifier le contrôle d'accès aux commandes.

Les en-têtes ci-dessous décrivent le mécanisme attendu des requêtes. Les en-têtes effectivement transmis peuvent être consultés dans la console Postman ou avec Newman en mode détaillé.

| Requête | En-têtes et résultat |
| --- | --- |
| `GET /wp-json/wc/store/v1/products` | Aucun jeton privé requis ; la réponse `Content-Type` JSON contient les produits (`200`). |
| `GET /wp-json/wc/store/v1/cart` | Aucun jeton initial requis pour créer une session de panier ; le serveur renvoie notamment un en-tête `Cart-Token` que la collection récupère (`200`). |
| `POST /wp-json/wc/store/v1/cart/add-item` | Le client envoie `Cart-Token` et `Content-Type: application/json` pour ajouter le produit ; la réponse JSON contient le panier actualisé (`201` observé). |
| `POST /wp-json/wc/store/v1/checkout` | Le client transmet le même jeton de panier et un corps JSON contenant des coordonnées fictives et le mode de paiement `bacs` ; la réponse JSON décrit le résultat de la commande (`200` observé). |
| `GET /wp-json/wc/v3/orders` | Sans en-tête d'authentification valide ni clés REST, le serveur refuse l'accès et renvoie une erreur JSON (`401` observé). |

`Cart-Token` identifie une session de panier ; il ne donne pas les droits d'administration. Il doit rester associé à cette session et ne pas être publié. Les opérations d'administration exigent une authentification autorisée.

### Exécution

Dans Postman, importer la collection, vérifier l'adresse `http://localhost:8080` et lancer les cinq requêtes dans l'ordre. En ligne de commande :

```bash
npx newman run api/boutique.postman_collection.json
```

Pour examiner les échanges HTTP :

```bash
npx newman run api/boutique.postman_collection.json --verbose
```

Ne pas publier les jetons ou les coordonnées présents dans les journaux. La collection crée une commande de test et peut modifier le stock ; utiliser une base de démonstration.

**Résultat observé le 27 novembre 2026 :** 5 requêtes exécutées, 10 assertions réussies, 0 échec. Une nouvelle exécution a été réalisée après les modifications locales et photographiée dans [la capture Newman](captures/08-newman.png). Le résultat de cette seconde exécution est à vérifier sur la capture. Un dernier contrôle sur la version fusionnée est recommandé.

Documentation : [Store API](https://developer.woocommerce.com/docs/apis/store-api/) · [Cart-Token](https://developer.woocommerce.com/docs/apis/store-api/cart-tokens/) · [Authentification REST](https://developer.woocommerce.com/docs/apis/rest-api/authentication/).

## 7. Sécurité

| Mesure | Risque couvert | État |
| --- | --- | --- |
| Exclure `.env`, les clés API et Stripe du dépôt ; vérifier les exports | Fuite de secrets et accès non autorisé | `.env` ignoré et absent des fichiers suivis ; aucune clé détectée par la recherche ciblée |
| Mots de passe forts et distincts, rôles limités au strict nécessaire | Compromission de comptes et privilèges excessifs | À appliquer sur chaque installation |
| Contrôler l'accès à l'API d'administration | Consultation non autorisée des données de commande | Test sans clé : HTTP 401 |
| HTTPS, SFTP et certificat valide | Interception des identifiants et données clients | À appliquer sur l'hébergement distant |
| Maintenir WordPress, WooCommerce, Stripe et les autres composants à jour | Exploitation de vulnérabilités connues | Versions à vérifier avant déploiement |
| Restreindre l'accès aux ports de développement et à Mailpit | Exposition de la boutique de test ou des e-mails | À renforcer ; les ports actuels ne sont pas limités à localhost |
| Sauvegardes privées, hors machine, et tests de restauration | Perte de données, panne et rançongiciel | Sauvegarde locale disponible ; copie externe à configurer |

### Audit Git réalisé et contrôles avant chaque envoi

```bash
git status --short
git grep -nE 'ck_|cs_|password|DB_PASSWORD'
```

Les noms de variables et les exemples sans valeur peuvent être des faux positifs. Examiner les résultats, y compris les exports SQL et les fichiers non suivis avant de les ajouter. Cette recherche ne constitue pas un audit exhaustif ; vérifier également les clés Stripe, les données personnelles et l'historique Git si nécessaire. Si un secret a été publié, le révoquer ou le renouveler.

Le 27 novembre 2026, la recherche ciblée des clés WooCommerce et Stripe dans les fichiers suivis et les modifications de l’historique Git local n’a détecté aucune correspondance. Aucun commit concernant `.env` n’a été trouvé dans les références locales examinées. Les trois adresses e-mail extraites des exports SQL des 25 et 26 novembre utilisent des domaines réservés aux exemples. Ces contrôles ne prouvent pas à eux seuls l’absence de tout secret ou de toute donnée personnelle.

Le dépôt doit contenir seulement des sauvegardes de démonstration assainies. Un export SQL peut inclure des comptes, des hachages de mots de passe, des réglages Stripe et des informations clients. Les archives de médias peuvent aussi contenir des données sensibles. Ne pas publier une sauvegarde brute après des tests personnels ou la connexion d'un compte Stripe.

## 8. Sauvegardes et restauration

### 8.1. Sauvegarde manuelle

```bash
bash scripts/sauvegarde.sh
```

Le script produit deux fichiers de même date dans `sauvegardes/` :

- `base-AAAA-MM-JJ.sql` : produits, pages, utilisateurs, commandes et réglages.
- `medias-AAAA-MM-JJ.tar.gz` : répertoire `wp-content/uploads`.

Le thème et les scripts sont conservés dans Git. Les extensions sont réinstallées par le script de restauration ; les versions ne sont pas toutes figées. Il ne s'agit pas d'une copie intégrale de l'environnement. Une nouvelle sauvegarde le même jour remplace les fichiers portant cette date.

Les sauvegardes de démonstration présentes dans le dépôt sont datées des 25 et 26 novembre 2026. Pour restaurer un couple compatible sur une installation de test, utiliser `bash scripts/restauration.sh` (section 3).

### 8.2. Sauvegarde automatique nocturne hors machine — procédure pour un serveur

Sur un hôte Linux allumé en permanence, prévoir une sauvegarde à 02 h avec une copie SSH vers un serveur de sauvegarde indépendant. Installer `rsync`, configurer une clé SSH dédiée et restreinte, vérifier les droits et le répertoire distant, puis adapter les chemins et l'hôte ci-dessous.

Créer un script privé hors du dépôt, par exemple `~/sauvegarde-rhin-roues.sh` :

```bash
#!/usr/bin/env bash
set -euo pipefail
umask 077
cd "$HOME/site_wordpress/boutique-client"
bash scripts/sauvegarde.sh
D="$(date +%F)"
rsync -az -e 'ssh -o BatchMode=yes' \
  "sauvegardes/base-$D.sql" "sauvegardes/medias-$D.tar.gz" \
  sauvegarde@backup.example.net:/srv/backups/rhin-roues/
```

Rendre le script exécutable avec `chmod 700 ~/sauvegarde-rhin-roues.sh`, le tester manuellement, puis ouvrir `crontab -e` et ajouter :

```cron
0 2 * * * /bin/bash "$HOME/sauvegarde-rhin-roues.sh" >> "$HOME/sauvegarde-rhin-roues.log" 2>&1
```

`backup.example.net` est un exemple, à remplacer par un serveur réel. Vérifier que Docker est démarré, que ses commandes sont accessibles au compte du cron et que les fichiers générés sont lisibles par ce compte. Sur WSL, la tâche ne s'exécute pas si la distribution et l'ordinateur sont arrêtés : privilégier un serveur permanent.

Les sauvegardes externes doivent être privées, protégées en transit et au repos, avec une politique de conservation (par exemple 7 sauvegardes quotidiennes et 4 hebdomadaires), des alertes d'échec et des restaurations périodiques sur un environnement isolé. Le stockage externe ne doit pas se trouver sur le même disque ni sur la même machine que le site. Cette automatisation n'a pas encore été mise en service.

### 8.3. Alternative : UpdraftPlus

[UpdraftPlus](https://wordpress.org/plugins/updraftplus/) facilite la planification, la restauration depuis l'administration et la sauvegarde de la base, des extensions, des thèmes et des médias vers plusieurs destinations distantes. Certaines destinations et fonctions avancées nécessitent une offre payante. Notre solution Bash + WP-CLI est simple à inspecter, versionner et intégrer à Docker, mais nécessite de configurer séparément la planification, le transfert hors machine et la rétention. UpdraftPlus ne remplace ni la gestion Git du thème, ni les scripts de configuration, ni un test réel de restauration. La restauration habituelle reste indépendante de cette extension et peut être lancée même si l’administration WordPress est inaccessible, contrairement à la procédure standard d’UpdraftPlus depuis l’interface.

**Test réalisé le 27 novembre 2026 :** UpdraftPlus 1.26.16 a été installé et activé dans Docker. Une sauvegarde manuelle a abouti, comprenant la base de données, les extensions, les thèmes, les médias, les extensions obligatoires (mu-plugins) et les autres fichiers. Voir [la preuve de réussite](captures/09-updraftplus.png). Les archives restent privées dans le volume WordPress et ne sont pas incluses dans Git. L’extension est utilisée ici à titre de comparaison ; elle n’est pas indispensable à la restauration par script.

## 9. Déploiement envisagé sur cPanel

Cette procédure est une proposition de déploiement sur un hébergement compatible WordPress et WooCommerce ; elle n'a pas été exécutée dans le cadre des tests locaux décrits ici.

1. Créer une base MySQL/MariaDB et un utilisateur dédié avec les droits nécessaires sur cette base.
2. Installer WordPress sur l'hébergement, transférer le thème et les médias par **SFTP** dans la racine du site (souvent `public_html`). Installer les extensions nécessaires.
3. Importer une sauvegarde SQL assainie via **phpMyAdmin** dans la base cible (après sauvegarde de la base cible si elle existe).
4. Adapter `wp-config.php` aux paramètres de l'hébergeur (`DB_NAME`, `DB_USER`, `DB_PASSWORD`, `DB_HOST`), vérifier le préfixe des tables et définir des clés de sécurité propres au serveur. Ne pas transférer le `.env` local ni les exports dans un dossier web public.
5. Remplacer les URL de développement par l'URL définitive avec un outil compatible avec les données sérialisées de WordPress, tel que `wp search-replace` si WP-CLI est disponible. Ne pas faire un remplacement SQL brut.
6. Activer le certificat HTTPS (AutoSSL si disponible), vérifier les URL, la redirection HTTP vers HTTPS, les permaliens et l'absence de contenu mixte.
7. Configurer un vrai service SMTP pour les e-mails et ne pas déployer la configuration Mailpit locale. Connecter Stripe avec des paramètres propres à l'environnement et configurer ses webhooks. Conserver le mode test jusqu'à validation complète.
8. Vérifier le catalogue, les médias, les commandes, la sécurité, les e-mails et la sauvegarde externe avant toute mise en service.

Référence : [Documentation cPanel sur SSL/TLS](https://docs.cpanel.net/cpanel/security/ssl-tls-status/).

## 10. Résultats des tests et preuves de fonctionnement

| Scénario | État |
| --- | --- |
| Restauration de la sauvegarde du 26/11 dans Docker | Réussie avant les derniers ajouts au script |
| Catalogue, variations, prix TTC, livraison et coupon | Vérifiés localement |
| Commande par virement et e-mails Mailpit | Vérifiés localement |
| Paiement Stripe simulé : antivol 39 € + livraison 8,28 € | Commande de 47,28 € au statut « En cours » |
| Consentement aux CGV | Fonctionnement confirmé ; script testé pour l'activation et la réexécution |
| Newman | 10/10 assertions lors du test initial |
| Vue mobile à 390 px | Page d’accueil vérifiée visuellement ; aucun débordement horizontal visible sur la capture |
| Restauration complète après intégration Stripe et CGV | Syntaxe du script vérifiée ; test complet recommandé après fusion |
| Newman après les derniers changements locaux | Nouvelle exécution capturée ; voir `08-newman.png` |
| UpdraftPlus | Sauvegarde manuelle réussie |
| Audit Git ciblé | Aucune clé détectée ; adresses des exports SQL fictives |
| Webhooks, déploiement cPanel, sauvegarde distante | Non mis en service dans cet environnement de démonstration |

### Captures d'écran

Neuf fichiers de capture sont disponibles dans `captures/`, dont les six demandés pour le rendu. Les captures doivent rester exemptes de secrets, jetons et informations personnelles.

| Capture | Contenu |
| --- | --- |
| [01-accueil.png](captures/01-accueil.png) | Page d'accueil de la boutique |
| [02-fiche-produit.png](captures/02-fiche-produit.png) | Fiche avec prix, galerie et variations |
| [03-panier.png](captures/03-panier.png) | Panier, frais et total |
| [04-commande.png](captures/04-commande.png) | Confirmation de commande ou parcours de validation |
| [05-mobile-390px.png](captures/05-mobile-390px.png) | Boutique en largeur de 390 px |
| [06-restauration-docker.png](captures/06-restauration-docker.png) | Boutique restaurée et preuve de fonctionnement Docker |
| [07-mailpit.png](captures/07-mailpit.png) | E-mail de commande (complément) |
| [08-newman.png](captures/08-newman.png) | Résultat des assertions (complément) |
| [09-updraftplus.png](captures/09-updraftplus.png) | Sauvegarde UpdraftPlus réussie (complément) |

Les six premières captures répondent aux catégories demandées ; les trois suivantes complètent les preuves de fonctionnement.

## 11. Sources des images

Le dossier `images/` regroupe les photos du catalogue et le logo. Le fichier `images/SOURCES.md`, à compléter par l'équipe, doit recenser pour chaque photo son nom de fichier, son auteur, l'URL d'origine et sa licence ou les conditions de réutilisation. Vérifier les droits et remplacer les images non autorisées ou portant un filigrane. Ne pas attribuer une image à une banque de photos sans avoir vérifié sa provenance.

## 12. Collaboration et limites

Chaque membre travaille sur sa branche, effectue des commits explicites, puis propose une pull request vers `main`. Les modifications du site de référence sont coordonnées avec le responsable WordPress. Les scripts permettent de reproduire des réglages sans écraser la base de travail d'un autre membre.

L'environnement est conçu pour la démonstration locale. Les principaux éléments à renforcer avant une mise en production sont la configuration HTTPS et des webhooks, la protection des accès, la fixation des versions Docker/extensions, la sauvegarde externe et les tests de restauration complète. Le passage en production n'est pas présenté comme acquis.

Voir [TACHES.md](TACHES.md) pour la répartition des responsabilités et les exigences du rendu.
