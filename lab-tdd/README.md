# lab-tdd

Ce lab présente le TDD (Test-Driven Development ou développement piloté par les tests) pour écrire du code plus sûr et testé.

## 1. Besoin du projet technique

Le problème : [À compléter par l'étudiant : quel problème de qualité ou de régression rencontre ton prototype ?]

Pourquoi ce lab est nécessaire : Écrire les tests avant le code aide à clarifier les exigences et évite les erreurs.

Ce que ça apporte au projet technique : [À compléter par l'étudiant : un code plus modulaire, testable et sans régression.]

L'IA peut améliorer : proposer des exemples de tests simples, expliquer la méthode Red-Green-Refactor. L'IA ne choisit pas le problème ni la solution de l'étudiant.

## 2. Notions et techniques à apprendre

Notions de base :
- Cycle Red-Green-Refactor.
- Écriture d'un test qui échoue d'abord (Red).
- Écriture du code minimal pour faire passer le test (Green).
- Nettoyage du code sans casser le test (Refactor).

Techniques :
- Utilisation d'un framework de test (ex: PHPUnit ou Jest).
- Assertions de base (`assertEquals`, `assertTrue`).

L'IA peut améliorer : fournir un glossaire simple en français A1 et des exemples de tests guidés.

## 3. Réalisation attendue

Forme :
- Un fichier de test et un fichier de code source dans le projet.
- Un rapport de lab (`rapport.md`).
- Une présentation Marp (`presentation.md`).

Contenu de l'exemple pratique :
- Un exemple de test unitaire simple (ex: une fonction de calcul ou de validation).
- Le cycle de test appliqué à un composant du prototype de l'étudiant.

L'IA est libre de proposer : des exemples de scénarios de test.

## Démarrage & Validation
- **Prérequis :** Environnement de test installé (ex: PHPUnit pour PHP ou Jest pour JavaScript), éditeur de texte.
- **Documentation officielle :** Documentation du framework de test choisi.
- **Critères de succès :** Le test échoue d'abord, puis passe après l'écriture du code, et la commande de test s'exécute avec succès.

### Exemple de Test (PHPUnit)

Crée un fichier de test `TestExemple.php` :

```php
use PHPUnit\Framework\TestCase;

class TestExemple extends TestCase {
    public function testAddition() {
        $this->assertEquals(4, 2 + 2);
    }
}
```

Exécute la commande de test. Vérifie que le test passe (Green).

## Informations administratives
- **Étudiant :** Mohammed Yassir Mesbahi
- **Encadrant :** ES-SARRAJ Fouad
- **Groupe :** [À compléter]
- **Date :** [À compléter]
- **Projet fil rouge :** [À compléter]
- **Prototype :** [À compléter]
