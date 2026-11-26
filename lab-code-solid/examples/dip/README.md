# DIP : dépendre d'un contrat

DIP veut dire « Dependency Inversion Principle ». Le service principal dépend d'une interface. Il ne crée pas lui-même le moyen de paiement.

`OrderService` reçoit `PaymentGateway` dans son constructeur. L'exemple utilise un adaptateur en mémoire. Un vrai système de paiement pourrait suivre le même contrat.

## Lancer le test

Depuis `lab-code-solid` :

```bash
php examples/dip/example.php
```

## Résultat vérifié

```text
Commande confirmée après paiement.
Montant transmis : 4800 centimes
Test OK : la confirmation de commande
Test OK : le montant transmis au paiement
```

Le service de commande peut utiliser un autre adaptateur sans changer sa règle métier.
