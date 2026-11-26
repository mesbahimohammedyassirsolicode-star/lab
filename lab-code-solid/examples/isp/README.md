# ISP : des contrats simples

ISP veut dire « Interface Segregation Principle ». Une interface doit contenir seulement les méthodes utiles à ses utilisateurs.

`MenuDisplay` lit le menu avec `MenuReader`. `MenuEditor` le modifie avec `MenuWriter`. Chaque classe reçoit seulement le contrat dont elle a besoin.

## Lancer le test

Depuis `lab-code-solid` :

```bash
php examples/isp/example.php
```

## Résultat vérifié

```text
Menu avant : Tajine, Thé
Menu après : Tajine, Thé, Dessert
Test OK : la lecture du menu
Test OK : la modification du menu
```

La lecture et l'écriture du menu utilisent deux contrats séparés.
