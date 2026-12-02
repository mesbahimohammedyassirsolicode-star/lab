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
  .logos { position: absolute; top: 44px; right: 65px; display: flex; gap: 18px; align-items: center; }
  .logos img { height: 46px; max-width: 130px; object-fit: contain; }
---
<!-- _class: title -->

<div class="logos"><img src="../assets/ofppt-logo.png" alt="Logo OFPPT"><img src="../assets/solicode-logo.png" alt="Logo Solicode"></div>

<!--
Pitch du lab :
Je découvre Alpine.js pour rendre une page interactive.
J'apprends les actions et les données dans une page.
Je crée un exemple pour mon prototype.

Notes de l'orateur :
Je présente le lab Alpine.js.
Je m'appelle Mohammed Yassir Mesbahi.
Mon encadrant est ES-SARRAJ Fouad.
-->

# Lab Alpine.js

**Étudiant :** Mohammed Yassir Mesbahi  
**Encadrant :** ES-SARRAJ Fouad  
**Date :** [À compléter]

---

## Plan

<!--
Pitch du lab :
Je découvre Alpine.js pour rendre une page interactive.
J'apprends les actions et les données dans une page.
Je crée un exemple pour mon prototype.

Notes de l'orateur :
Je présente les quatre parties du lab.
Je parle des notions et des exercices.
Je termine par la pratique.
-->

1. Introduction et stack technique
2. Définitions
3. Problème et besoin
4. Solution et pratique

---

## Introduction et stack technique

<!--
Pitch du lab :
Je découvre Alpine.js pour rendre une page interactive.
J'apprends les actions et les données dans une page.
Je crée un exemple pour mon prototype.

Notes de l'orateur :
Alpine.js ajoute des actions à une page.
Le HTML décrit le contenu de la page.
Le navigateur montre le résultat.
-->

- Alpine.js ajoute des interactions dans le HTML.
- HTML décrit la page.
- Alpine.js gère les actions simples.
- Navigateur : [À compléter]
- Éditeur : [À compléter]

---

## Définitions

<!--
Pitch du lab :
Je découvre Alpine.js pour rendre une page interactive.
J'apprends les actions et les données dans une page.
Je crée un exemple pour mon prototype.

Notes de l'orateur :
`x-data` garde une donnée.
`x-on` écoute une action.
`x-show` affiche ou cache une zone.
-->

- `x-data` garde les données d'un composant.
- `x-text` affiche une valeur.
- `x-on` écoute une action.
- `x-model` relie un champ à une valeur.
- `x-show` affiche ou cache une zone.
- `x-for` affiche une liste.

---

## Problème et besoin

<!--
Pitch du lab :
Je découvre Alpine.js pour rendre une page interactive.
J'apprends les actions et les données dans une page.
Je crée un exemple pour mon prototype.

Notes de l'orateur :
Mon problème est à compléter.
Je décris mon besoin réel.
Je ne présente pas une supposition comme un fait.
-->

- Problème de mon prototype : [À compléter par l'étudiant]
- Besoin : [À compléter par l'étudiant]
- Pourquoi Alpine.js aide : [À compléter après le choix du problème]

**Ne pas présenter un problème inventé comme un fait.**

---

## Solution et pratique

<!--
Pitch du lab :
Je découvre Alpine.js pour rendre une page interactive.
J'apprends les actions et les données dans une page.
Je crée un exemple pour mon prototype.

Notes de l'orateur :
Je teste les directives dans une page.
Je note le résultat de chaque exercice.
J'adapte un exemple à mon prototype.
-->

- Ajouter Alpine.js selon la documentation officielle.
- Tester `x-data` et `x-text`.
- Ajouter une action avec `x-on`.
- Tester `x-model`, `x-show` et `x-for`.
- Adapter un exercice au prototype : [À compléter]
- Résultat du test : [À compléter après réalisation]
