# GSB Suivi Web

Application web PHP MVC sans framework pour le suivi d'activite commerciale et administrative de GSB.

Cette version web est volontairement differente de l'application mobile :

- le mobile reste centre sur l'operationnel terrain
- le web sert au suivi des comptes rendus, a la gestion des frais, a la validation et au reporting simple

## Fonctionnalites

- authentification avec session PHP
- dashboard adapte au role connecte
- gestion des comptes rendus de visite
- gestion des notes de frais
- validation manageriale des comptes rendus
- validation administrative des frais
- suivi des statuts et historique personnel
- export CSV des frais traites

## Roles disponibles

L'application utilise exactement 3 roles :

1. `visiteur_medical`
2. `responsable_secteur`
3. `service_administratif`

## Modules par role

### Visiteur medical

- se connecter
- consulter son dashboard
- creer, modifier, supprimer ses comptes rendus en `brouillon` ou `refuse`
- soumettre ses comptes rendus
- creer, modifier, supprimer ses notes de frais en `saisie` ou `refusee`
- soumettre ses frais
- consulter uniquement ses propres donnees

### Responsable secteur

- consulter son dashboard manager
- voir les comptes rendus soumis par ses visiteurs
- valider ou refuser un compte rendu
- ajouter un commentaire de refus ou de validation
- suivre l'activite par visiteur

### Service administratif

- consulter son dashboard administratif
- valider ou refuser les notes de frais
- suivre les remboursements
- marquer un frais comme `remboursee`
- exporter les frais traites en CSV

## Statuts

### Comptes rendus

- `brouillon`
- `soumis`
- `valide`
- `refuse`

### Notes de frais

- `saisie`
- `soumise`
- `validee`
- `refusee`
- `remboursee`

## Structure technique conservee

Le projet garde l'architecture MVC existante :

```text
config/
controllers/
database/
helpers/
models/
public/
views/
index.php
install.php
```

## Base de donnees

Le schema principal est dans `database/gsb.sql`.

Tables principales :

- `users`
- `types_frais`
- `comptes_rendus`
- `frais`

Le script SQL recree aussi les donnees de demonstration.

## Comptes de test

Mot de passe commun : `gsb2026`

- visiteur medical : `vmartin`
- responsable secteur : `rsector`
- service administratif : `sadmin`

Autres visiteurs de demonstration :

- `jlefevre`
- `tnguyen`

## Installation

### Option 1 : script d'installation

1. Configurer un serveur MySQL accessible.
2. Lancer l'application web avec votre serveur PHP habituel.
3. Ouvrir `install.php`.
4. Renseigner les identifiants MySQL.
5. Le script recree la base `gsb`, charge le schema et met a jour `config/config.php`.

### Option 2 : import manuel

1. Creer la base `gsb` sur MySQL.
2. Importer `database/gsb.sql`.
3. Verifier ou ajuster `config/config.php`.

## Lancement

Exemple avec le serveur integre PHP :

```bash
php -S localhost:8000
```

Puis ouvrir :

- [http://localhost:8000/index.php?controller=login](http://localhost:8000/index.php?controller=login)
- [http://localhost:8000/install.php](http://localhost:8000/install.php)

## Ecrans principaux

- page de connexion
- dashboard par role
- liste + formulaire comptes rendus
- liste + formulaire notes de frais
- page de validation manager
- page de validation administrative

## Reutilisation de l'existant

La refonte conserve :

- le point d'entree `index.php`
- la configuration centralisee
- la connexion PDO singleton
- la gestion de session
- les helpers `Auth` et `View`
- le layout Bootstrap general

Les anciens modules `stock`, `commandes` et `utilisateurs` ont ete remplaces ou rediriges pour rester coherents avec le nouveau perimetre web GSB.

## Verification recommandee

Apres import de la base et demarrage du serveur :

1. Se connecter avec un `visiteur_medical`.
2. Verifier la creation et la soumission d'un compte rendu.
3. Verifier la creation et la soumission d'une note de frais.
4. Se connecter avec `rsector` et valider ou refuser un compte rendu.
5. Se connecter avec `sadmin` et valider, refuser puis rembourser un frais.
6. Tester l'export CSV des frais traites.

## Limites connues

- pas de gestion CRUD des utilisateurs dans cette version web
- pas de pieces jointes reelles pour les justificatifs, seulement une reference textuelle
- pas de tests automatises integres au projet

Projet concu pour un contexte BTS avec une logique claire, lisible et realiste, sans complexite inutile.
