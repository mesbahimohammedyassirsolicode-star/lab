---
marp: true
theme: default
paginate: true
size: 16:9
style: |
  @import url('https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;700&family=Space+Grotesk:wght@500;600;700&display=swap');
  :root { --ink: #10243e; --blue: #0866c6; --aqua: #00a9b7; --lime: #c8e93a; --paper: #f6f9fc; --muted: #64748b; }
  section { font-family: 'DM Sans', Arial, sans-serif; color: var(--ink); background: var(--paper); padding: 54px 70px 50px; font-size: 24px; line-height: 1.35; }
  h1, h2, h3 { font-family: 'Space Grotesk', Arial, sans-serif; color: var(--ink); }
  h1 { font-size: 54px; letter-spacing: -1.8px; margin: 0 0 12px; }
  h2 { font-size: 36px; letter-spacing: -1px; margin: 0 0 25px; }
  h3 { font-size: 23px; margin: 0 0 9px; color: var(--blue); }
  h2::after { content: ''; display: block; width: 56px; height: 5px; margin-top: 11px; background: var(--lime); border-radius: 4px; }
  p, li { font-size: 23px; }
  ul { padding-left: 1.15em; }
  li { margin: 9px 0; }
  strong { color: var(--blue); }
  table { width: 100%; border-collapse: separate; border-spacing: 0; overflow: hidden; border-radius: 12px; font-size: 20px; }
  th { background: var(--blue); color: white; padding: 12px 16px; text-align: left; }
  td { padding: 13px 16px; background: white; border-bottom: 2px solid var(--paper); }
  tr:last-child td { border-bottom: 0; }
  code { font-size: 17px; }
  a { color: var(--blue); }
  section::after { color: var(--blue); font-weight: 700; }
  section.title { color: white; background: linear-gradient(125deg, #06264a 0%, #0866c6 62%, #00a9b7 100%); }
  section.title h1, section.title h2, section.title strong { color: white; }
  section.title h2::after { background: var(--lime); }
  section.title::before { content: ''; position: absolute; width: 520px; height: 520px; border: 70px solid rgba(200,233,58,.22); border-radius: 50%; right: -210px; top: -260px; }
  section.dark { color: #eef7ff; background: #10243e; }
  section.dark h1, section.dark h2, section.dark h3, section.dark strong { color: white; }
  section.dark h2::after { background: var(--lime); }
  section.dark td { color: var(--ink); }
  .logos { position: absolute; top: 44px; right: 65px; display: flex; gap: 18px; align-items: center; }
  .logos img { height: 46px; max-width: 130px; object-fit: contain; }
---

<!-- _class: title -->

<div class="logos"><img src="../assets/ofppt-logo.png" alt="Logo OFPPT"><img src="../assets/solicode-logo.png" alt="Logo Solicode"></div>

# lab-github-kanban

### Comprendre un tableau Kanban avec GitHub Projects

Présenté par : **Mohammed Yassir Mesbahi**  
Encadrant : **ES-SARRAJ Fouad**

<!-- Pitch : Ce lab présente Kanban. Il utilise GitHub Projects. Il montre un modèle simple.
Notes : Je présente le sujet du lab. Je montre l'outil utilisé. Nous allons créer une carte de test. -->

---

## Plan

1. Introduction et outils
2. Définitions
3. Problème
4. Modèle et démonstration

<!-- Pitch : Nous allons voir l'outil. Nous allons définir les mots importants. Nous allons tester une carte.
Notes : Je présente les quatre parties. Chaque partie prépare la suivante. La dernière partie montre le tableau. -->

---

## Introduction et outils

- **GitHub Projects** organise le travail.
- Une vue tableau montre les tâches par état.
- Une carte représente une tâche.
- Le navigateur suffit pour faire ce lab.

<!-- Pitch : GitHub Projects aide à suivre le travail. Le tableau montre les tâches. Le navigateur permet de faire l'exercice.
Notes : Je présente l'outil principal. Je montre ce que représente une carte. Je n'ai pas besoin d'installer un logiciel. -->

---

## Définitions

- **Kanban :** une méthode visuelle pour suivre le travail.
- **Tableau :** une vue qui organise les tâches.
- **Carte :** une tâche dans le tableau.
- **État :** la place de la tâche dans le travail.

<!-- Pitch : Kanban rend le travail visible. Une carte représente une tâche. Son état indique où elle se trouve.
Notes : Je définis les mots du lab. Je donne un exemple avec une tâche. Ces mots aident à lire le tableau. -->

---

## Problème

Nous voulons comprendre comment utiliser un tableau Kanban.

Nous voulons aussi voir comment suivre une tâche dans le tableau.

<!-- Pitch : Le besoin est de comprendre le tableau. Nous voulons suivre une tâche. Le lab répond à ce besoin.
Notes : Je présente le besoin donné pour ce lab. Je ne donne pas d'autre problème. La suite montre un modèle simple. -->

---

## Solution : un modèle GitHub Projects

Nous avons réalisé un modèle de tableau Kanban dans GitHub Projects.

Pour l'exercice, le modèle utilise trois états :

| État | Sens |
| --- | --- |
| À faire | La tâche n'a pas commencé |
| En cours | La tâche est commencée |
| Terminé | La tâche est finie |

<!-- Pitch : Le modèle utilise GitHub Projects. Il présente trois états simples. Une carte change d'état avec le travail.
Notes : Je présente le modèle choisi. Les trois états servent à apprendre. Un projet peut utiliser d'autres états. -->

---

## Démarrage rapide

1. Ouvrir GitHub et créer un Project.
2. Ajouter une vue de type tableau.
3. Vérifier le champ d'état.
4. Ajouter une carte de test.

**Prérequis :** un compte GitHub, un navigateur et l'accès à GitHub Projects.

<!-- Pitch : Nous créons un projet GitHub. Nous choisissons une vue tableau. Ensuite nous ajoutons une carte.
Notes : Je vérifie les prérequis. Je montre les étapes de départ. Le nom des boutons peut varier selon l'interface. -->

---

## Démonstration : Hello World

**Titre de la carte :** Hello World — découvrir le tableau  
**Description :** Ouvrir le tableau et déplacer cette carte dans chaque état.

**À faire** → **En cours** → **Terminé**

<!-- Pitch : Nous ajoutons une carte Hello World. Nous la déplaçons dans le tableau. Nous vérifions les trois états.
Notes : Je crée une tâche de test. Je déplace la carte de gauche à droite. La tâche est terminée quand elle arrive au dernier état. -->
