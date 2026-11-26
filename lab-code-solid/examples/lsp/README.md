# LSP : remplacer sans surprise

LSP veut dire « Liskov Substitution Principle ». Une classe qui suit un contrat peut remplacer une autre classe qui suit le même contrat.

`checkout()` accepte `PaymentMethod`. Le paiement en espèces et le paiement par carte respectent tous les deux ce contrat.

## Lancer le test

Depuis `lab-code-solid` :

```bash
php examples/lsp/example.php
```

## Résultat vérifié

```text
Espèces : paiement accepté pour 2500 centimes
Carte : paiement accepté pour 2500 centimes
Test OK : le paiement en espèces
Test OK : le paiement par carte
```

Les deux moyens de paiement peuvent être utilisés par la même fonction.
