# Rhin & Roues — Note de cadrage technique

## 1. Ce que le CMS apporte

WordPress fournit l’administration, les comptes et rôles, les médias, les pages et l’éditeur de blocs. WooCommerce ajoute le catalogue, les variations, les stocks, le panier, les commandes, les taxes, la livraison, les coupons et les API. Le virement est intégré ; la carte bancaire nécessite l’extension Stripe et un compte de test.

Avec Strapi + Flutter, il fallait configurer les types de contenu, permissions et API, puis développer les écrans et interactions. Pour un parcours marchand équivalent, il faudrait aussi implémenter ou intégrer les règles de panier, stock, paiement et commande. Ici, nous privilégions la configuration métier et la charte.

Deux limites : les personnalisations avancées nécessitent parfois du PHP ou du JavaScript ; la dépendance aux extensions impose des mises à jour et des tests de compatibilité.

## 2. Modèle de données commercial

```mermaid
flowchart LR
    C[Client] --> B[Panier] --> O[Commande]
    C --> O
    B --> P[Produit]
    K[Catégorie] <-->|classe| P
    P --> V[Variation] --> A[Attribut]
    P --> A
    O --> L[Ligne de commande] --> P
    L -.-> V
    O --> T[Taxe]
    O --> D[Mode de livraison]
    O --> M[Paiement]
    B -.-> R[Code promo]
    O -.-> R
```

**Stockage** (préfixe `wp_` omis dans ce tableau) :

| Objets | Tables WordPress / WooCommerce |
|---|---|
| Produit, variation, code promo | `posts` (types `product`, `product_variation`, `shop_coupon`), `postmeta` |
| Catégorie, attribut | `terms`, `term_taxonomy`, `term_relationships` (`product_cat`, `pa_*`) ; `woocommerce_attribute_taxonomies` pour les attributs globaux |
| Client, panier | `users`, `usermeta` ; panier dans `woocommerce_sessions` ; adresses invitées dans la commande |
| Commande, paiement | HPOS : `wc_orders`, `wc_order_addresses`, `wc_order_operational_data`, `wc_orders_meta` ; sinon `posts`, `postmeta`. Stripe traite la transaction ; sa référence est liée à la commande. |
| Ligne de commande | `woocommerce_order_items`, `woocommerce_order_itemmeta` (articles, taxes, livraison, coupons appliqués) |
| Taxe, livraison | `woocommerce_tax_rates`, `woocommerce_shipping_zones` et tables associées (`_locations`, `_methods`), `options` |

Le panier est temporaire ; la commande est persistante. Le mode de stockage HPOS ou historique dépend de la configuration de l’installation.

## 3. Cycle de vie d’une commande et stock

| Statut | Acteur et effet sur le stock |
|---|---|
| Brouillon / attente de paiement | Le client démarre puis valide la commande ; WooCommerce peut réserver temporairement les quantités. |
| En attente (on-hold) | Virement à confirmer par le marchand ; stock géré réduit. |
| En cours | Stripe confirme le paiement ou le marchand valide le virement ; stock réduit si ce n’était pas déjà fait. |
| Terminée | Le marchand confirme le traitement ; aucune seconde déduction. |
| Annulée / échouée | Client (si autorisé), marchand, prestataire ou expiration ; réservation libérée, stock réduit rétabli en cas d’annulation et, depuis WooCommerce 11, d’échec. |
| Remboursée | Le marchand rembourse ; remise en stock selon l’option choisie. |

Notre test Stripe a donné une commande de 47,28 € au statut « En cours ». Le virement et les notifications Mailpit ont aussi été testés. Les autres transitions décrivent le fonctionnement standard, pas des tests tous réalisés.

## 4. Arbitrage : WooCommerce ou sur-mesure ?

Pour Rhin & Roues (12 produits, 3 catégories), nous retenons WooCommerce :

- **Délai :** hypothèse de 3 à 5 jours-personne contre 8 à 12 en sur-mesure, qui exige en plus le développement du panier, des commandes et des écrans marchands.
- **Coût :** à 200 €/jour-personne (hypothèse), 600 à 1 000 € contre 1 600 à 2 400 €. Aucune licence payante n’est nécessaire à notre démonstration ; hébergement et frais de paiement restent à budgéter dans les deux cas. Ces estimations ne sont pas des coûts mesurés.
- **Maintenance :** nos 5 requêtes et 10 assertions automatisées vérifient déjà l’API. WooCommerce évite de maintenir un moteur marchand maison, mais oblige à tester les mises à jour et les extensions.

Le sur-mesure serait préférable pour des règles métier spécifiques ou une application mobile native fortement personnalisée. Pour notre périmètre, le CMS réduit le développement sans supprimer les responsabilités de sécurité et de maintenance.

*Références : [tables WooCommerce](https://woocommerce.com/document/installed-database-tables/), [HPOS](https://developer.woocommerce.com/docs/features/orders/high-performance-order-storage/), [statuts](https://woocommerce.com/document/managing-orders/order-statuses/), [stock et échec](https://developer.woocommerce.com/2026/07/17/failed-order-stock-update/).*
