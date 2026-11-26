# lab-code-solid : Découvrir les principes SOLID

Ce lab présente cinq règles pour écrire un code plus clair et plus facile à changer. Les exemples utilisent des fonctions d'un projet de gestion de restaurants.

## 1. Besoin du projet technique

Le problème : quand le projet de gestion des restaurants grandit, le code devient difficile à organiser et à tester. Un même bloc peut gérer les commandes, les paiements et l'affichage.

Pourquoi ce lab est nécessaire : des règles simples aident à séparer les rôles du code.

Ce que ça apporte au projet technique : le code est plus clair, plus facile à tester et à faire évoluer.

L'IA peut améliorer : proposer des tests, des schémas simples et de nouveaux exemples.

## 2. Notions et techniques à apprendre

Notions de base :
- **SRP** : une classe a un seul rôle.
- **OCP** : on peut ajouter un comportement sans modifier le code qui fonctionne.
- **LSP** : une classe enfant ou une implémentation peut remplacer son parent ou son contrat.
- **ISP** : une classe dépend seulement des méthodes dont elle a besoin.
- **DIP** : le code principal dépend d'un contrat, pas d'une classe concrète.

Techniques :
- Séparer les calculs, les données et l'affichage.
- Ajouter des règles de remise avec une interface.
- Remplacer un moyen de paiement par un autre.
- Séparer la lecture et la modification d'un menu.
- Injecter un service de paiement dans le traitement d'une commande.

L'IA peut améliorer : créer un glossaire simple, montrer les dépendances et proposer des tests guidés.

## 3. Réalisation attendue

Forme :
- Un dossier par principe avec un exemple PHP et un README court.
- Un exemple autonome par principe. Chaque exemple vérifie son résultat.
- Ce README donne les commandes et résume les résultats des tests.

| Principe | Fonction du projet | Résultat vérifié |
| --- | --- | --- |
| SRP | Calculer et imprimer une commande | Total et reçu corrects |
| OCP | Appliquer une remise | Remise en pourcentage et remise fixe |
| LSP | Payer une commande | Paiements espèces et carte acceptés |
| ISP | Lire et modifier le menu | Affichage et ajout d'un plat |
| DIP | Confirmer une commande payée | Service relié à un contrat de paiement |

Contenu de l'exemple pratique :
- Des exemples en PHP 8.0 ou plus.
- Une vérification intégrée dans chaque script.
- Un résultat attendu décrit dans le README de chaque exemple.

L'IA est libre de proposer : un schéma simple ou un exercice pour ajouter une nouvelle fonction.

## Démarrage & Validation

- **Prérequis :** PHP 8.0 ou plus. Aucun paquet ni base de données n'est requis.
- **Démarrage rapide :**

```bash
cd lab-code-solid
php -v
php -r "echo 'Hello, PHP!', PHP_EOL;"
```

- **Lancer tous les exemples :**

```bash
php examples/srp/example.php
php examples/ocp/example.php
php examples/lsp/example.php
php examples/isp/example.php
php examples/dip/example.php
```

- **Résultats des tests :** les cinq commandes ont été lancées avec PHP 8.4.25. Chaque script affiche `Test OK` après la vérification de son résultat. Les sorties détaillées sont dans les README des exemples.
- **Critères de succès :** les cinq scripts se terminent sans erreur et affichent leur résultat ainsi que `Test OK`.

## Présentation

Le plan se trouve dans [presentation.md](./presentation.md).
