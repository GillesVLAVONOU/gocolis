# GoColis - Application de gestion de livraisons

Application web MVC en PHP 8+, MySQL, Bootstrap 5 pour la gestion complete des clients, commandes, colis, livraisons, tarifs, factures et paiements.

## 1) Structure du projet

```txt
gocolis/
├── app/
│   ├── controllers/
│   ├── models/
│   └── views/
├── config/
├── database/
├── public/
│   └── assets/
└── routes/
```

## 2) Installation (XAMPP/WAMP)

1. Copier le dossier `gocolis` dans `htdocs` (XAMPP) ou `www` (WAMP).
2. Creer la base en important `database/gocolis.sql` via phpMyAdmin.
3. Adapter les identifiants DB dans `config/config.php` si necessaire.
4. Activer Apache + MySQL.
5. Ouvrir : `http://localhost/gocolis/public`

## 3) Authentification

- Utilisateur: `admin`
- Mot de passe: `admin123`

## 4) Fonctions disponibles

- Authentification securisee par session
- Dashboard (clients, commandes, livraisons, total factures)
- CRUD Clients
- CRUD Commandes + ajout multiple de colis
- Gestion des livraisons (affectation + statut)
- CRUD Tarifs
- Generation de facture automatique selon poids total + zone
- Impression / export PDF via navigateur (Imprimer > Enregistrer en PDF)
- Enregistrement et historique des paiements

## 5) Securite appliquee

- PDO + requetes preparees
- Validation serveur minimale
- Echappement HTML dans les vues
- Sessions securisees (httponly + regeneration id)
