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
Je découvre le TDD pour écrire des tests avant le code.
J'apprends le cycle Red, Green et Refactor.
Je crée un test pour mon prototype.

Notes de l'orateur :
Je présente le lab TDD.
Je m'appelle Mohammed Yassir Mesbahi.
Mon encadrant est ES-SARRAJ Fouad.
-->

# Lab TDD (Test-Driven Development)

**Étudiant :** Mohammed Yassir Mesbahi  
**Encadrant :** ES-SARRAJ Fouad  
**Date :** [À compléter]

---

## Plan

<!--
Pitch du lab :
Je découvre le TDD pour écrire des tests avant le code.
J'apprends le cycle Red, Green et Refactor.
Je crée un test pour mon prototype.

Notes de l'orateur :
Je présente les quatre parties du lab.
Je parle du cycle de test et des exemples.
Je termine par la réalisation.
-->

1. Introduction et stack technique
2. Définitions et cycle TDD
3. Problème et besoin
4. Solution et pratique

---

## Introduction et stack technique

<!--
Pitch du lab :
Je découvre le TDD pour écrire des tests avant le code.
J'apprends le cycle Red, Green et Refactor.
Je crée un test pour mon prototype.

Notes de l'orateur :
Le TDD sécurise le développement.
On écrit le test avant le code source.
La stack utilise un framework de test.
-->

- Le TDD évite les régressions.
- On écrit le test avant le code.
- Langage / Framework : [PHP / PHPUnit ou JS / Jest]
- Éditeur : [À compléter]

---

## Définitions et cycle TDD

<!--
Pitch du lab :
Je découvre le TDD pour écrire des tests avant le code.
J'apprends le cycle Red, Green et Refactor.
Je crée un test pour mon prototype.

Notes de l'orateur :
Le rouge correspond au test qui échoue.
Le vert correspond au code minimal qui passe.
Le refactor nettoie le code sans casser le test.
-->

- **Red :** Écrire un test qui échoue.
- **Green :** Écrire le code minimal pour réussir.
- **Refactor :** Améliorer le code proprement.
- **Assertion :** Vérification d'un résultat attendu.

---

## Problème et besoin

<!--
Pitch du lab :
Je découvre le TDD pour écrire des tests avant le code.
J'apprends le cycle Red, Green et Refactor.
Je crée un test pour mon prototype.

Notes de l'orateur :
Mon problème est à compléter.
Je décris mon besoin en tests.
Je ne présente pas une supposition comme un fait.
-->

- Problème de mon prototype : [À compléter par l'étudiant]
- Besoin : [À compléter par l'étudiant]
- Pourquoi le TDD aide : [À compléter selon le code]

**Ne pas présenter un problème inventé comme un fait.**

---

## Solution et pratique

<!--
Pitch du lab :
Je découvre le TDD pour écrire des tests avant le code.
J'apprends le cycle Red, Green et Refactor.
Je crée un test pour mon prototype.

Notes de l'orateur :
Je crée un test unitaire simple.
Je vérifie qu'il échoue puis qu'il passe.
J'applique la méthode à mon prototype.
-->

- Écrire un test unitaire (Red).
- Lancer le test pour voir l'erreur.
- Écrire la fonction (Green).
- Lancer le test avec succès.
- Adapter un test au prototype : [À compléter]
