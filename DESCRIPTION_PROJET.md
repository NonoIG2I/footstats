# FootStats — Description du projet

## Contexte

Projet de 1re année (mai 2025) réalisé par Noa Mellin et Arthur Caron. Dans le football amateur, le suivi des performances (temps de jeu, buts, passes décisives, cartons, forme) se fait souvent sur papier ou tableur. FootStats centralise ces données et les transforme en statistiques lisibles.

## Rôles

- **Coach** : gère son effectif, crée les matchs, saisit les événements en direct.
- **Joueur** : consulte ses statistiques, compare ses performances, suit les résultats.

## Fonctionnalités

- **Accueil (`accueil.php`)** : présentation de l'outil, indicateurs clés, FAQ.
- **Équipe (`equipe.php`)** : série des 5 derniers matchs (V/N/D), graphiques (répartition des résultats, totaux, moyennes par match), historique complet avec accès aux détails.
- **Joueurs (`joueurs.php`)** : tableau triable par colonne (matchs joués, temps de jeu, titularisations, buts, CSC, passes décisives, fautes, cartons jaunes/rouges) et comparaison directe de deux joueurs.
- **Matchs (`matchs.php`, coach)** : liste des matchs en cours et terminés, création d'un nouveau match.
- **Feuille de match (`details_match.php`, coach)** : sélection de l'effectif du match (11 joueurs minimum, numéros uniques), saisie des événements en direct, fil chronologique, clôture de la rencontre.
- **Effectif (`effectif.php`, coach)** : liste des joueurs (poste, pied fort, année), ajout et retrait de joueurs libres.
- **Profil (`profil.php`)** : informations personnelles, modification de l'identifiant, de l'année de naissance et du mot de passe.

## Événements en direct : format `MIN CODE NUM`

Chaque événement est saisi sur une ligne, validée par expression régulière :

- `MIN` : minute de l'action
- `CODE` : type d'événement (but, passe décisive, faute, carton jaune/rouge, entrée/sortie, CSC…)
- `NUM` : numéro du joueur concerné dans la feuille de match

Exemple : `23 BM 9` → but du joueur n°9 à la 23e minute.

## Technique

- Back-end : PHP 8, architecture MVC légère (`index.php`, `controleur.php`, `libs/modele.php`, `libs/maLib*.php`)
- Base de données : MySQL 8 (`database/footstats.sql` : Users, Clubs, Equipes, Matchs, A_joue_match, Evenements)
- Front-end : HTML5, CSS3, Bootstrap, jQuery, graphiques JS
- Déploiement : Docker Compose (Apache/PHP, MySQL, phpMyAdmin optionnel)
