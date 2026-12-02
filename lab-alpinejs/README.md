# lab-alpinejs

Ce lab présente Alpine.js pour ajouter des interactions simples dans une page web.

## 1. Besoin du projet technique

Le problème : [À compléter par l'étudiant : quel problème concret rencontre ton prototype ?]

Pourquoi ce lab est nécessaire : Alpine.js aide à rendre une page web interactive sans configuration lourde.

Ce que ça apporte au projet technique : [À compléter par l'étudiant : gestion de l'état et affichage dynamique des composants du prototype.]

L'IA peut améliorer : proposer des exercices guidés, expliquer les directives et vérifier la syntaxe. L'IA ne choisit pas le problème ni la solution de l'étudiant.

## 2. Notions et techniques à apprendre

Notions de base :
- État d'un composant avec `x-data`.
- Affichage de texte avec `x-text`.
- Événements avec `x-on`.
- Liaison de formulaire avec `x-model`.
- Affichage conditionnel avec `x-show`.
- Listes avec `x-for`.

Techniques :
- Inclusion d'Alpine.js par script CDN.
- Manipulation de l'état local dans le HTML.
- Test interactif dans le navigateur.

L'IA peut améliorer : fournir un glossaire simple en français A1 et des exemples pas à pas.

## 3. Réalisation attendue

Forme :
- Fichiers HTML d'exercices dans le projet.
- Un rapport de lab (`rapport.md`).
- Une présentation Marp (`presentation.md`).

Contenu de l'exemple pratique :
- Un exemple Hello World avec `x-data` et `x-text`.
- Exercices sur les événements et l'affichage conditionnel.
- Un exercice de synthèse adapté au prototype de l'étudiant.

L'IA est libre de proposer : des exemples d'exercices et des vérifications de code.

## Démarrage & Validation
- **Prérequis :** Navigateur web moderne, éditeur de texte, bases de HTML.
- **Documentation officielle :** https://alpinejs.dev/start-here
- **Critères de succès :** Chaque exercice fonctionne dans le navigateur et l'étudiant peut expliquer le rôle des directives.

### Exemple Hello World

Crée un fichier `index.html` et ajoute ce code :

```html
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Lab Alpine.js</title>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
</head>
<body>
    <div x-data="{ message: 'Bonjour Alpine.js' }">
        <p x-text="message"></p>
    </div>
</body>
</html>
```

Ouvre le fichier dans un navigateur. Le texte « Bonjour Alpine.js » doit s'afficher. La version et la méthode d'installation sont à vérifier avec la documentation officielle.

## Informations administratives
- **Étudiant :** Mohammed Yassir Mesbahi
- **Encadrant :** ES-SARRAJ Fouad
- **Groupe :** [À compléter]
- **Date :** [À compléter]
- **Projet fil rouge :** [À compléter]
- **Prototype :** [À compléter]
