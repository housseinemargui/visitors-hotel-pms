#  Visitors Hotel — Site Vitrine & Système de Gestion (PMS)

Application web complète de gestion hôtelière développée en **PHP** et **MySQL**, déployée en ligne sur InfinityFree.

##  Démo en ligne
- **Site Client :** [visitors-hotel.page.gd](http://visitors-hotel.page.gd)

##  Fonctionnalités
- **Espace Client (`index.php`) :** Présentation de l'hôtel, affichage dynamique des chambres et tarifs depuis MySQL, et formulaire de réservation en ligne.
- **Espace Administration / Réception (`admin.php`) :** Accès sécurisé par session, gestion des réservations (validation/annulation), mise à jour de l'état des chambres et supervision technique (Téléphonie IPBX & Sécurité Incendie SSI).

# Installation locale / Hébergement
1. Importer le fichier `database.sql` dans **phpMyAdmin**.
2. Renommer `config.example.php` en `config.php` et renseigner vos identifiants MySQL (`host`, `dbname`, `username`, `password`).
3. Déployer les fichiers sur un serveur PHP/MySQL (Apache, XAMPP ou InfinityFree).