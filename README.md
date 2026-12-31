# ⚽ FootStats

Application web de **suivi et d'analyse de statistiques de football amateur**, développée en 1re année (mai 2025) par **Noa Mellin** et **Arthur Caron**.

Les **coachs** gèrent l'effectif, créent les matchs et saisissent les événements en direct ; les **joueurs** consultent leurs statistiques, se comparent entre eux et suivent les résultats de l'équipe.

## ✨ Fonctionnalités

- **Accueil** : présentation, indicateurs clés, FAQ
- **Équipe** : 5 derniers résultats (V/N/D), graphiques (résultats, totaux, moyennes), historique des matchs
- **Joueurs** : tableau triable (matchs, temps de jeu, titularisations, buts, CSC, passes décisives, fautes, cartons) + **comparaison de 2 joueurs**
- **Matchs** *(coach)* : matchs en cours / terminés, création d'un match
- **Feuille de match en direct** *(coach)* : 11 joueurs minimum, saisie rapide `MIN CODE NUM` (ex. `23 BM 9`) validée par regex, fil chronologique, clôture du match
- **Effectif** *(coach)* : ajout / retrait de joueurs
- **Profil** : modification de l'identifiant, de l'année de naissance et du mot de passe

Détails : [DESCRIPTION_PROJET.md](DESCRIPTION_PROJET.md)

## 🧱 Stack & architecture

PHP 8 (MVC léger) · MySQL 8 · Bootstrap 3 · jQuery · graphiques JS · Docker

```
index.php          # routeur de vues
controleur.php     # actions (connexion, matchs, événements...)
libs/              # modele.php (requêtes), maLib*.php (SQL, sécurité, formulaires), config.php
templates/         # vues
database/          # footstats.sql (schéma + données de démo)
```

## 🚀 Lancement rapide (Docker)

```bash
git clone https://github.com/NonoIG2I/footstats.git
cd footstats
cp .env.example .env      # puis éditez .env (mots de passe au choix)
docker compose up -d --build
```

Site : <http://localhost:8080>

phpMyAdmin (optionnel, local uniquement) :

```bash
docker compose --profile tools up -d    # http://127.0.0.1:8081
```

Arrêt et remise à zéro (supprime la base) :

```bash
docker compose down -v
```

## 👤 Comptes de démo

| Rôle   | Identifiant | Mot de passe |
|--------|-------------|--------------|
| Coach  | `coach1`    | `demo123`    |
| Joueur | `joueur01`  | `demo123`    |

Les données sont fictives et anonymisées. `admin` / `demo123` donne accès à l'espace administrateur.

## ⚠️ Limites connues

Projet pédagogique : mots de passe stockés en clair et requêtes SQL non préparées. À ne pas déployer tel quel en production.
