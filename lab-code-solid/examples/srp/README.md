# SRP : une classe, un rôle

SRP veut dire « Single Responsibility Principle ». Une classe doit avoir une seule raison de changer.

Ici, `RestaurantOrder` garde les lignes. `OrderTotalCalculator` calcule le prix. `ReceiptFormatter` prépare le texte du reçu.

## Lancer le test

Depuis `lab-code-solid` :

```bash
php examples/srp/example.php
```

## Résultat vérifié

```text
1 x Tajine, 1 x Thé
Total : 100,00 EUR
Test OK : le calcul du total
Test OK : le format du reçu
```

Le calcul et le texte du reçu sont vérifiés séparément.
