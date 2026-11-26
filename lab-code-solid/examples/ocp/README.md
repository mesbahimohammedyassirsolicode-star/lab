# OCP : ajouter sans modifier

OCP veut dire « Open/Closed Principle ». Le code accepte de nouveaux comportements. On évite de modifier le calcul principal.

`DiscountCalculator` utilise le contrat `DiscountPolicy`. Une remise en pourcentage et une remise fixe donnent deux comportements différents.

## Lancer le test

Depuis `lab-code-solid` :

```bash
php examples/ocp/example.php
```

## Résultat vérifié

```text
Total avec 10 % de remise : 9000 centimes
Total avec 5 EUR de remise : 9500 centimes
Test OK : la remise en pourcentage
Test OK : la remise fixe
```

On peut ajouter une autre classe de remise sans changer `DiscountCalculator`.
