---
marp: true
theme: default
size: 16:9
paginate: true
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
  ul, ol { padding-left: 1.15em; }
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

# lab-scrum

### Comprendre Scrum et le travail en équipe

Présenté par : **Mohammed Yassir Mesbahi**<br>
Encadrant : **ES-SARRAJ Fouad**

<!-- Pitch : Ce lab présente Scrum. Nous allons voir comment une équipe travaille. Nous allons faire une petite simulation.
Notes : Je présente le sujet du lab. Je nomme les personnes responsables. Je décris l'activité de la séance. -->

---

## Plan

1. Introduction et outils
2. Définitions
3. Problème
4. Solution et simulation

<!-- Pitch : Nous allons commencer par Scrum et ses outils. Nous allons expliquer les mots importants. Nous allons finir par une simulation.
Notes : Je montre les quatre parties. Chaque partie prépare la suivante. La dernière partie présente le travail pratique. -->

---

## Introduction et outils

- **Scrum** aide une équipe à travailler sur un produit.
- L'équipe avance par périodes courtes appelées **Sprints**.
- Un tableau ou un document peut aider à suivre le travail.
- Scrum n'exige pas un logiciel spécial.

<!-- Pitch : Scrum organise le travail d'une équipe. Le travail avance pendant des Sprints. Un simple tableau peut aider l'équipe.
Notes : Je présente Scrum avec des mots simples. Je précise que le logiciel n'est pas obligatoire. Je montre un outil facile à utiliser. -->

---

## Définitions

| Mot | Sens simple |
|:---|:---|
| Product Backlog | Liste ordonnée des besoins du produit |
| Sprint Backlog | Travail choisi pour le Sprint |
| Sprint | Période de travail courte |
| Increment | Résultat utilisable du Sprint |
| Objectif de Sprint | Résultat que l'équipe veut atteindre |

<!-- Pitch : Le Product Backlog contient les besoins du produit. Le Sprint Backlog contient le travail choisi. L'increment est un résultat utilisable.
Notes : Je lis les mots du tableau. Je compare les deux listes. Je termine avec le résultat attendu. -->

---

## L'équipe Scrum

| Rôle | Responsabilité principale |
|:---|:---|
| Product Owner | Aider à choisir les besoins importants |
| Scrum Master | Aider l'équipe à bien utiliser Scrum |
| Developers | Créer un résultat utilisable |

Les trois responsabilités forment une seule **Scrum Team**.

<!-- Pitch : La Scrum Team a trois responsabilités. Chaque responsabilité aide le produit à avancer. L'équipe travaille vers un objectif commun.
Notes : Je présente les trois responsabilités. Je décris leur rôle avec des mots simples. Je rappelle que les personnes travaillent ensemble. -->

---

<!-- _class: dark -->

## Les événements d'un Sprint

1. **Sprint Planning** : choisir le travail et son objectif.
2. **Daily Scrum** : organiser le travail de la journée.
3. **Sprint Review** : regarder le résultat avec les personnes concernées.
4. **Sprint Retrospective** : choisir une amélioration pour l'équipe.

Le Sprint contient ces événements et donne un rythme au travail.

<!-- Pitch : Le Sprint commence par le choix du travail. L'équipe vérifie son avancement chaque jour. À la fin, elle regarde le résultat et cherche une amélioration.
Notes : Je présente les événements dans l'ordre. Je dis pourquoi l'équipe se réunit. Je relie chaque événement au Sprint. -->

---

## Les éléments de Scrum

- Le **Product Backlog** organise les besoins. Son engagement est l'objectif de produit.
- Le **Sprint Backlog** montre le travail choisi. Son engagement est l'objectif de Sprint.
- L'**Increment** est le résultat créé. La Definition of Done vérifie sa qualité.

<!-- Pitch : Scrum utilise trois éléments principaux. Chaque élément a un engagement associé. Ces engagements aident l'équipe à vérifier le travail.
Notes : Je présente les trois éléments. Je montre leur engagement associé. Je relie ces engagements au travail de l'équipe. -->

---

<!-- _class: dark -->

## Problème

**Comprendre la méthode Scrum et savoir comment travailler avec Scrum.**

Une équipe peut avoir besoin d'un cadre simple pour organiser le travail et vérifier ses résultats.

<!-- Pitch : Le problème est de comprendre Scrum. Il faut aussi savoir comment travailler avec cette méthode. Ce lab répond à ce besoin.
Notes : Je reprends le problème donné pour le lab. Je le relie au travail d'une équipe. Je prépare la présentation de la solution. -->

---

## Solution : simuler un Sprint pour le Blog des Lauréats

**Produit :** partager des expériences professionnelles avec les apprenants.

**Objectif de Sprint (exemple) :** permettre aux apprenants de lire un article après sa validation.

| Acteur | Besoin dans le Product Backlog |
|:---|:---|
| Lauréat | Soumettre un article professionnel |
| Modération | Vérifier et classer l'article |
| Apprenant | Lire un article publié |

<!-- Pitch : Le produit est le Blog des Lauréats. Les lauréats partagent leurs expériences avec les apprenants. La modération vérifie les articles.
Notes : Je présente le produit donné pour le lab. Je nomme ses utilisateurs principaux. Je précise le but proposé pour le Sprint. -->

---

## Simulation : déroulement du Sprint

1. **Sprint Planning :** choisir les besoins et les tâches de l'équipe.
2. **Daily Scrum :** organiser le travail et parler des blocages.
3. **Sprint Review :** montrer un article soumis, vérifié et visible.
4. **Sprint Retrospective :** choisir une amélioration pour le prochain Sprint.

**Livrable :** le parcours d'un article, de sa soumission à sa lecture.

<!-- Pitch : L'équipe choisit son travail pendant le Sprint Planning. Elle organise son travail pendant le Daily Scrum. Elle montre le résultat et choisit une amélioration.
Notes : Je présente les événements dans l'ordre. Je relie chaque événement au Blog des Lauréats. Je termine avec le livrable de la simulation. -->
