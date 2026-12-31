<?php

//Dans ce fichier, on définit diverses fonctions permettant de récupérer des données utile.

// inclure ici la librairie faciliant les requêtes SQL
include_once("maLibSQL.pdo.php");


function listerUtilisateurs($classe = "both")
{
	// cette fonction liste tous les utilisteurs. On peut distinguer les coachs des joueurs
	$SQL = "SELECT * FROM Users";
	if ($classe == "coach")
		$SQL .= " WHERE est_coach=1";
	if ($classe == "noncoach")
		$SQL .= " WHERE est_coach=0";
	// echo $SQL;
	return parcoursRs(SQLSelect($SQL));
}

function listerMesJoueurs($idClub, $idEquipe)
{
	// cette fonction liste toutes les joueurs appartenant à un club et équipe précis
	$SQL = "SELECT id_utilisateur AS 'Identifiant', nom AS 'Nom', prenom AS 'Prénom', poste AS 'Poste', annee AS 'Année', pied_fort AS 'Pied fort'
    FROM Users
    WHERE id_equipe = $idEquipe AND id_club = $idClub AND est_coach = 0";
	return parcoursRs(SQLSelect($SQL));
}

function verifUserBdd($login,$passe)
{
	$SQL="SELECT id_utilisateur FROM Users WHERE id_utilisateur='$login' AND mdp='$passe'";
	return SQLGetChamp($SQL);
}

function isAdmin($idUser)
{
	// vérifie si l'utilisateur est un admin
	$SQL ="SELECT est_admin FROM Users WHERE id_utilisateur='$idUser'";
	return SQLGetChamp($SQL); 
}

function isCoach($idUser)
{
	// vérifie si l'utilisateur est un coach
	$SQL ="SELECT est_coach FROM Users WHERE id_utilisateur='$idUser'";
	return SQLGetChamp($SQL); 
}

function recupIdEquipe($idUser)
{
	// récupére l'idEquipe de l'utilisateur connecté
	$SQL ="SELECT id_equipe FROM Users WHERE id_utilisateur='$idUser'";
	return SQLGetChamp($SQL); 
}

function recupIdClub($idUser)
{
	// récupére l'idClub de l'utilisateur connecté
	$SQL ="SELECT id_club FROM Users WHERE id_utilisateur='$idUser'";
	return SQLGetChamp($SQL); 
}

function recupNomEquipe($idUser)
{
	// récupére le nom de l'équipe de l'utilisateur connecté
	$SQL ="SELECT nom_equipe FROM Users JOIN Equipes ON Equipes.id_equipe = Users.id_equipe WHERE id_utilisateur='$idUser'";
	return SQLGetChamp($SQL); 
}

function recupNomClub($idUser)
{
	// récupére le nom de club de l'utilisateur connecté
	$SQL ="SELECT nom_club FROM Users JOIN Clubs ON Clubs.id_club = Users.id_club WHERE id_utilisateur='$idUser'";
	return SQLGetChamp($SQL); 
}

function quitter_equipe($idUser)
{
	// permet à un joueur de quitter l'équipe et le club
	$SQL= "UPDATE Users SET id_equipe=NULL, id_club=NULL WHERE id_utilisateur = '$idUser'"; 
	return SQLUpdate($SQL);
}

function ajouter_joueur($idUser,$idEquipe,$idClub)
{
	// Cette fonction est effectuee par le coach afin qu'il ajoute un joueur à son equipe 
	$SQL= "UPDATE Users SET id_equipe='$idEquipe', id_club='$idClub' WHERE id_utilisateur = '$idUser'"; 
	return SQLUpdate($SQL); 
}

function retirer_joueur($idUser)
{
	// Cette fonction est effectuee par le coach afin qu'il retire au joueur de son equipe 
	$SQL= "UPDATE Users SET id_equipe=NULL, id_club=NULL WHERE id_utilisateur = '$idUser'"; 
	return SQLUpdate($SQL); 
}

function supprimerUser($idUser)
{
	// cette fonction fait de l'utilisateur un simple mortel
	$SQL = "DELETE FROM Users WHERE id_utilisateur='$idUser'";
	return SQLDelete($SQL);
}

function promouvoirUser($idUser)
{
	// cette fonction rend un utilisateur coach
	$SQL = "UPDATE Users SET est_coach=1, poste='Coach', pied_fort=NULL, numero_joueur=NULL, id_equipe=NULL, id_club=NULL WHERE id_utilisateur = '$idUser'";
	return SQLDelete($SQL);
}

function retrograderUser($idUser)
{
	// cette fonction rend un utilisateur joueur
	$SQL = "UPDATE Users SET est_coach=0, poste=NULL, pied_fort=NULL, numero_joueur=NULL, id_equipe=NULL, id_club=NULL WHERE id_utilisateur = '$idUser'";
	return SQLDelete($SQL);
}

function existe_user($idUser)
{
	// vérifie si l'id de l'utilisateur existe
	$SQL="SELECT id_utilisateur FROM Users WHERE id_utilisateur='$idUser'";
	return SQLGetChamp($SQL);
}

function verif_equipe($idUser)
{
	// vérifie si l'utilisateur appartient à l'équipe
	$SQL="SELECT id_equipe FROM Users WHERE id_utilisateur='$idUser'";
	return SQLGetChamp($SQL);
}

function verif_club($idUser)
{
	// vérifie si l'utilisateur appartient au club
	$SQL="SELECT id_club FROM Users WHERE id_utilisateur='$idUser'";
	return SQLGetChamp($SQL);
}

function mkUser($idUser, $passe, $nom, $prenom, $role=0, $idClub=NULL, $idEquipe=NULL)
{
	// Cette fonction crée un nouvel utilisateur et renvoie l'identifiant de l'utilisateur créé
    $idClubSQL = is_null($idClub) ? 'NULL' : "'$idClub'";
    $idEquipeSQL = is_null($idEquipe) ? 'NULL' : "'$idEquipe'";
	$SQL= "INSERT INTO Users(id_utilisateur, mdp, nom, prenom, est_coach, id_club, id_equipe) VALUES('$idUser', '$passe','$nom', '$prenom','$role', $idClubSQL, $idEquipeSQL)"; 
	return SQLInsert($SQL); 
}

function changerClub($idUser,$club)
{
	// cette fonction modifie la valeur du champ 'id_club' de l'utilisateur concerné
	$SQL = "UPDATE Users SET id_club='$club', id_equipe=NULL WHERE id_utilisateur='$idUser'";
	return SQLUpdate($SQL);
}

function changerEquipe($idUser,$equipe)
{
	// cette fonction modifie la valeur du champ 'id_equipe' de l'utilisateur concerné
	$SQL = "UPDATE Users SET id_equipe='$equipe' WHERE id_utilisateur='$idUser'";
	return SQLUpdate($SQL);
}

function changerAnnee($idUser,$annee)
{
	// cette fonction modifie la valeur du champ 'annee' de l'utilisateur concerné
	$SQL = "UPDATE Users SET annee='$annee' WHERE id_utilisateur='$idUser'";
	return SQLUpdate($SQL);
}

function changerPoste($idUser,$poste)
{
	// cette fonction modifie la valeur du champ 'poste' de l'utilisateur concerné
	$SQL = "UPDATE Users SET poste='$poste' WHERE id_utilisateur='$idUser'";
	return SQLUpdate($SQL);
}

function changerPiedFort($idUser,$pied_fort)
{
	// cette fonction modifie la valeur du champ 'pied_fort' de l'utilisateur concerné
	$SQL = "UPDATE Users SET pied_fort='$pied_fort' WHERE id_utilisateur='$idUser'";
	return SQLUpdate($SQL);
}

function changerId($idUser,$nouvId)
{
	// cette fonction modifie l'identifiant de l'utilisateur concerné
	$SQL = "UPDATE Users SET id_utilisateur='$nouvId' WHERE id_utilisateur='$idUser'";
	return SQLUpdate($SQL);
}

function changerPasse($idUser,$passe)
{
	// cette fonction modifie la valeur du champ 'mdp' de l'utilisateur concerné
	$SQL = "UPDATE Users SET mdp='$passe' WHERE id_utilisateur='$idUser'";
	return SQLUpdate($SQL);
}

function afficherProfil($idUser)
{
	// cette fonction affiche les informations de l'utilisateur concerné
	$SQL = "SELECT id_utilisateur as 'Identifiant', annee as 'Année', poste as 'Poste', pied_fort as 'Pied fort', e.nom_equipe as 'Equipe', c.nom_club as 'Club'
    FROM Users u
    JOIN Clubs c ON c.id_club = u.id_club
    JOIN Equipes e ON e.id_equipe = u.id_equipe
    WHERE id_utilisateur='$idUser'";
	return parcoursRs(SQLSelect($SQL));
}

function recupPoste($idUser)
{
	// cette fonction récupére le poste de l'utilisateur concerné
	$SQL = "SELECT poste FROM Users WHERE id_utilisateur='$idUser'";
	return parcoursRs(SQLSelect($SQL));
}

function afficher_stats_tous_joueurs(PDO $connexion, int $idequipe)
{
    try {
        $temps_par_joueur = [];

        // Récupérer tous les matchs de l’équipe
        $SQL1 = "
            SELECT DISTINCT aj.id_match
            FROM A_joue_match aj
            JOIN Users u ON aj.id_user = u.id_utilisateur
            WHERE u.id_equipe = :idequipe
        ";
        $stmt = $connexion->prepare($SQL1);
        $stmt->execute([':idequipe' => $idequipe]);
        $matchs = $stmt->fetchAll(PDO::FETCH_COLUMN);

        if (!empty($matchs)) {
            // Récupérer les joueurs de l'équipe
            $SQL2 = "
                SELECT u.id_utilisateur
                FROM Users u
                WHERE u.id_equipe = :idequipe AND u.est_coach = 0
            ";
            $stmt2 = $connexion->prepare($SQL2);
            $stmt2->execute([':idequipe' => $idequipe]);
            $joueurs = $stmt2->fetchAll(PDO::FETCH_COLUMN);

            foreach ($joueurs as $iduser) {
                $temps_par_joueur[$iduser] = 0;
            }

            foreach ($matchs as $idmatch) {
                $SQL3 = "
                    SELECT aj.id_user, aj.est_titulaire
                    FROM A_joue_match aj
                    JOIN Users u ON aj.id_user = u.id_utilisateur
                    WHERE aj.id_match = :idmatch AND u.id_equipe = :idequipe
                ";
                $stmt3 = $connexion->prepare($SQL3);
                $stmt3->execute([':idmatch' => $idmatch, ':idequipe' => $idequipe]);
                $joueurs_match = $stmt3->fetchAll(PDO::FETCH_ASSOC);

                $SQL4 = "
                    SELECT id_user, code, minute_action
                    FROM Evenements
                    WHERE id_match = :idmatch AND code IN ('E', 'S')
                    ORDER BY minute_action ASC
                ";
                $stmt4 = $connexion->prepare($SQL4);
                $stmt4->execute([':idmatch' => $idmatch]);
                $evenements = $stmt4->fetchAll(PDO::FETCH_ASSOC);

                $events_par_joueur = [];
                foreach ($evenements as $ev) {
                    $events_par_joueur[$ev['id_user']][] = $ev;
                }

                foreach ($joueurs_match as $joueur) {
                    $iduser = $joueur['id_user'];
                    $est_titulaire = $joueur['est_titulaire'];

                    $minute_entree = $est_titulaire ? 0 : null;
                    $temps_total = 0;
                    $evs = $events_par_joueur[$iduser] ?? [];

                    foreach ($evs as $ev) {
                        if ($ev['code'] === 'E') {
                            if ($minute_entree === null) {
                                $minute_entree = $ev['minute_action'];
                            }
                        } elseif ($ev['code'] === 'S') {
                            if ($minute_entree !== null) {
                                $temps_total += $ev['minute_action'] - $minute_entree;
                                $minute_entree = null;
                            }
                        }
                    }

                    if ($minute_entree !== null) {
                        $temps_total += 90 - $minute_entree;
                    }

                    $temps_par_joueur[$iduser] += $temps_total;
                }
            }
        }

        // Récupérer les stats classiques
        $sql = "SELECT
                    u.id_utilisateur,
                    u.nom,
                    u.prenom,
                    COALESCE(mj.matchs_joues, 0) AS matchs_joues,
                    COALESCE(mj.titularisations, 0) AS titularisations,
                    COALESCE(ev.buts_marques, 0) AS buts_marques,
                    COALESCE(ev.contres_son_camp, 0) AS contres_son_camp,
                    COALESCE(ev.passes_decisives, 0) AS passes_decisives,
                    COALESCE(ev.fautes, 0) AS fautes,
                    COALESCE(ev.cartons_jaunes, 0) AS cartons_jaunes,
                    COALESCE(ev.cartons_rouges, 0) AS cartons_rouges
                FROM Users u
                LEFT JOIN (
                    SELECT
                        ajm.id_user,
                        COUNT(DISTINCT ajm.id_match) AS matchs_joues,
                        SUM(ajm.est_titulaire = 1) AS titularisations
                    FROM A_joue_match ajm
                    GROUP BY ajm.id_user
                ) mj ON mj.id_user = u.id_utilisateur
                LEFT JOIN (
                    SELECT
                        e.id_user,
                        SUM(e.code = 'BM') AS buts_marques,
                        SUM(e.code = 'CSC') AS contres_son_camp,
                        SUM(e.code = 'PD') AS passes_decisives,
                        SUM(e.code = 'F') AS fautes,
                        SUM(e.code = 'CJ') AS cartons_jaunes,
                        SUM(e.code = 'CR') AS cartons_rouges
                    FROM Evenements e
                    GROUP BY e.id_user
                ) ev ON ev.id_user = u.id_utilisateur
                WHERE u.id_equipe = :idequipe
                ORDER BY u.nom, u.prenom";

        $stmt = $connexion->prepare($sql);
        $stmt->bindParam(':idequipe', $idequipe, PDO::PARAM_INT);
        $stmt->execute();

        $resultats = $stmt->fetchAll(PDO::FETCH_ASSOC);

        echo <<<HTML
<style>
    th.triable {
        cursor: pointer;
        user-select: none;
    }
    th.triable::after {
        content: ' 🔽';
        font-size: 0.8em;
        opacity: 0.5;
    }
    th.triable.asc::after {
        content: ' 🔼';
    }
</style>

<table id="statsTable" border="1" cellpadding="5" cellspacing="0">
    <thead>
        <tr>
            <th class="triable">Nom</th>
            <th class="triable">Prénom</th>
            <th class="triable">Matchs joués</th>
            <th class="triable">Temps jeu</th>
            <th class="triable">Titularisations</th>
            <th class="triable">Buts marqués</th>
            <th class="triable">CSC</th>
            <th class="triable">Passes décisives</th>
            <th class="triable">Fautes</th>
            <th class="triable">Cartons jaunes</th>
            <th class="triable">Cartons rouges</th>
        </tr>
    </thead>
    <tbody>
HTML;

        foreach ($resultats as $joueur) {
            $id = $joueur['id_utilisateur'];
            $temps = $temps_par_joueur[$id] ?? 0;

            echo "<tr>";
            echo "<td>" . htmlspecialchars($joueur['nom']) . "</td>";
            echo "<td>" . htmlspecialchars($joueur['prenom']) . "</td>";
            echo "<td>" . $joueur['matchs_joues'] . "</td>";
            echo "<td>" . $temps . "</td>";
            echo "<td>" . $joueur['titularisations'] . "</td>";
            echo "<td>" . $joueur['buts_marques'] . "</td>";
            echo "<td>" . $joueur['contres_son_camp'] . "</td>";
            echo "<td>" . $joueur['passes_decisives'] . "</td>";
            echo "<td>" . $joueur['fautes'] . "</td>";
            echo "<td>" . $joueur['cartons_jaunes'] . "</td>";
            echo "<td>" . $joueur['cartons_rouges'] . "</td>";
            echo "</tr>";
        }

        echo <<<HTML
    </tbody>
</table>

<script>
    const table = document.getElementById("statsTable");
    const headers = table.querySelectorAll("th.triable");
    let ordre = {};

    headers.forEach((header, index) => {
        header.addEventListener("click", () => {
            const tbody = table.querySelector("tbody");
            const lignes = Array.from(tbody.querySelectorAll("tr"));
            const isAsc = ordre[index] = !ordre[index];

            headers.forEach(h => h.classList.remove("asc"));
            if (isAsc) header.classList.add("asc");

            lignes.sort((a, b) => {
                let valA = a.children[index].innerText.trim();
                let valB = b.children[index].innerText.trim();

                const numA = parseFloat(valA);
                const numB = parseFloat(valB);
                const estNombre = !isNaN(numA) && !isNaN(numB);

                if (estNombre) {
                    return isAsc ? numA - numB : numB - numA;
                } else {
                    return isAsc ? valA.localeCompare(valB) : valB.localeCompare(valA);
                }
            });

            lignes.forEach(ligne => tbody.appendChild(ligne));
        });
    });
</script>
HTML;

    } catch (PDOException $e) {
        echo "Erreur : " . $e->getMessage();
    }
}


function afficher_matchs_equipe(PDO $connexion, int $idequipe, $statut="both")
{
	// cette fonction affiche tous les matchs d'une équipe
    try {
        $SQL = "
            SELECT
                m.id_match,
                m.date_match,
                eq1.nom_equipe AS equipe,
                c1.nom_club AS club,
                eq2.nom_equipe AS equipeadv,
                c2.nom_club AS clubadv,
                SUM(CASE WHEN ev.code = 'BM' THEN 1 ELSE 0 END) AS buts_marques,
                SUM(CASE WHEN ev.code IN ('CSC', 'BE') THEN 1 ELSE 0 END) AS buts_encaisses
            FROM Matchs m
            JOIN Equipes eq1 ON m.id_equipe = eq1.id_equipe
            JOIN Clubs c1 ON eq1.id_club = c1.id_club
            JOIN Equipes eq2 ON m.id_adversaire = eq2.id_equipe
            JOIN Clubs c2 ON eq2.id_club = c2.id_club
        ";

	if ($statut == "termine") {
		$SQL .= "LEFT JOIN Evenements ev ON ev.id_match = m.id_match
            WHERE m.id_equipe = :idequipe AND m.match_en_cours = 0
            GROUP BY m.id_match, eq1.nom_equipe, eq2.nom_equipe
            ORDER BY m.date_match DESC,m.id_match DESC";
	}
	if ($statut == "encours") {
		$SQL .= "LEFT JOIN Evenements ev ON ev.id_match = m.id_match
            WHERE m.id_equipe = :idequipe AND m.match_en_cours = 1
            GROUP BY m.id_match, eq1.nom_equipe, eq2.nom_equipe
            ORDER BY m.date_match DESC,m.id_match DESC";
	}
	if ($statut == "both") {
		$SQL .= "LEFT JOIN Evenements ev ON ev.id_match = m.id_match
            WHERE m.id_equipe = :idequipe
            GROUP BY m.id_match, eq1.nom_equipe, eq2.nom_equipe
            ORDER BY m.date_match DESC,m.id_match DESC";
	}

        $stmt = $connexion->prepare($SQL);
        $stmt->bindParam(':idequipe', $idequipe, PDO::PARAM_INT);
        $stmt->execute();

        $matches = $stmt->fetchAll(PDO::FETCH_ASSOC);

        // Affichage
        echo "<table border='1' cellpadding='5' cellspacing='0'>";
        echo "<tr>
                <th>Date</th>
                <th>Club</th>
                <th>Équipe</th>
                <th>Buts Marqués</th>
                <th>Buts Encaissés</th>
                <th>Club adverse</th>
                <th>Équipe adverse</th>
                <th>Détails</th>
              </tr>";

        foreach ($matches as $row) {
            echo "<tr>";
            echo "<td>" . htmlspecialchars($row['date_match']) . "</td>";
            echo "<td>" . htmlspecialchars($row['club']) . "</td>";
            echo "<td>" . htmlspecialchars($row['equipe']) . "</td>";
            echo "<td>" . htmlspecialchars($row['buts_marques']) . "</td>";
            echo "<td>" . htmlspecialchars($row['buts_encaisses']) . "</td>";
            echo "<td>" . htmlspecialchars($row['clubadv']) . "</td>";
            echo "<td>" . htmlspecialchars($row['equipeadv']) . "</td>";
            echo "<td><a href=\"?view=details_match&id=" . htmlspecialchars($row['id_match']) . "\">Détails du match</a></td>";
            echo "</tr>";
        }

        echo "</table>";

    } catch (PDOException $e) {
        echo "Erreur : " . $e->getMessage();
    }
}

function isMatchEncours($idMatch) {
    // cette fonction récupére l'état du match
	$SQL = "SELECT match_en_cours FROM Matchs WHERE id_match='$idMatch'";
	return SQLGetChamp($SQL); 
}

function afficher_stats_joueur(PDO $connexion, string $idJoueur)
{
	// cette fonction affiche toutes les stats du joueur connecté sous forme de graphiques
    try {
        // Récupération des infos du joueur
        $stmt = $connexion->prepare("SELECT id_utilisateur, nom, prenom FROM Users WHERE id_utilisateur = :idJoueur");
        $stmt->bindParam(':idJoueur', $idJoueur, PDO::PARAM_STR);
        $stmt->execute();
        $joueurInfo = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$joueurInfo) {
            echo "<p>Joueur introuvable.</p>";
            return;
        }

        $sql = "
            SELECT
                stats.matchs_joues,
                stats.titularisations,
                SUM(CASE WHEN e.code = 'BM' THEN 1 ELSE 0 END) AS buts_marques,
                SUM(CASE WHEN e.code = 'CSC' THEN 1 ELSE 0 END) AS contres_son_camp,
                SUM(CASE WHEN e.code = 'PD' THEN 1 ELSE 0 END) AS passes_decisives,
                SUM(CASE WHEN e.code = 'F' THEN 1 ELSE 0 END) AS fautes,
                SUM(CASE WHEN e.code = 'CJ' THEN 1 ELSE 0 END) AS cartons_jaunes,
                SUM(CASE WHEN e.code = 'CR' THEN 1 ELSE 0 END) AS cartons_rouges
            FROM (
                SELECT
                    ajm.id_user,
                    COUNT(DISTINCT ajm.id_match) AS matchs_joues,
                    SUM(CASE WHEN ajm.est_titulaire = 1 THEN 1 ELSE 0 END) AS titularisations
                FROM A_joue_match ajm
                WHERE ajm.id_user = :idJoueur
                GROUP BY ajm.id_user
            ) AS stats
            LEFT JOIN Evenements e ON e.id_user = stats.id_user
        ";

        $stmt = $connexion->prepare($sql);
        $stmt->bindParam(':idJoueur', $idJoueur, PDO::PARAM_STR);
        $stmt->execute();
        $stats = $stmt->fetch(PDO::FETCH_ASSOC);

        // Valeurs par défaut si null
        foreach ($stats as $key => $value) {
            if (is_null($stats[$key])) $stats[$key] = 0;
        }

        echo "<h3>Statistiques de {$joueurInfo['prenom']} {$joueurInfo['nom']}</h3>";
        echo <<<HTML
            <style>
                .chart {
                    border-radius: 10px;
                    padding: 10px;
                    margin-top: 16px;
                    margin-right: 16px;
                    background-color: #202221;
                    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
                    display: inline-block;
                    justify-content: left;
                    align-items: top;
                }
                canvas {
                    display: block;
                    margin: 0 auto;
                }
            </style>

            <div class="chart">
                <canvas id="statsBar1" width="520" height="250"></canvas>
            </div>
            <div class="chart">
                <canvas id="statsDoughnut1" width="250" height="250"></canvas>
            </div>
            <div class="chart">
                <canvas id="statsDoughnut2" width="250" height="250"></canvas>
            </div>
            
            <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
            <script>
                const stats = {
                    matchs_joues: {$stats['matchs_joues']},
                    titularisations: {$stats['titularisations']},
                    buts_marques: {$stats['buts_marques']},
                    contres_son_camp: {$stats['contres_son_camp']},
                    passes_decisives: {$stats['passes_decisives']},
                    fautes: {$stats['fautes']},
                    cartons_jaunes: {$stats['cartons_jaunes']},
                    cartons_rouges: {$stats['cartons_rouges']}
                };

                // Graphique 1
                new Chart(document.getElementById("statsBar1"), {
                    type: "bar",
                    data: {
                        labels: ["Matchs joués", "Titularisations", "Buts", "CSC", "Passes décisives", "Fautes", "Cartons Jaunes", "Cartons Rouges"],
                        datasets: [{
                            label: "Au total",
                            data: [stats.matchs_joues, stats.titularisations, stats.buts_marques, stats.contres_son_camp, stats.passes_decisives,stats.fautes,stats.cartons_jaunes,stats.cartons_rouges],
                            backgroundColor: ["#ffc44d", "#f0b237", "#e1a322", "#d1940d", "#b57f00"]
                        }]
                    },
                    options: {
                        responsive: false,
                        plugins: {
                            title: {
                                display: true,
                                text: "Stats personnelles",
                                color: "white"   
                            }
                        },
                        scales: {
                            y: {
                                beginAtZero: true,
                                grid: {
                                    color: 'rgba(19, 18, 18, 0.4)'
                                }
                            },
                            x: {
                                grid: {
                                    color: 'rgba(19, 18, 18, 0.4)'
                                }
                            }
                        }
                    }
                });

                // Graphique 2
                new Chart(document.getElementById("statsDoughnut1"), {
                    type: "doughnut",
                    data: {
                        labels: ["Buts", "Passes décisives", "CSC"],
                        datasets: [{
                            data: [stats.buts_marques, stats.passes_decisives, stats.contres_son_camp],
                            backgroundColor: ["#ffc44d", "lightgray", "#f44336"],
                            borderColor: 'rgba(0, 0, 0, 0.3)',
                            borderWidth: 1    
                        }]
                    },
                    options: {
                        responsive: false,
                        plugins: {
                            title: {
                                display: true,
                                text: "Répartition des actions offensives",
                                color: "white"
                            }
                        }
                    }
                });

                // Graphique 3
                new Chart(document.getElementById("statsDoughnut2"), {
                    type: "doughnut",
                    data: {
                        labels: ["Fautes", "Cartons Jaunes", "Cartons Rouges"],
                        datasets: [{
                            data: [stats.fautes, stats.cartons_jaunes, stats.cartons_rouges],
                            backgroundColor: ["lightgray", "#ffc44d", "#f44336"],
                            borderColor: 'rgba(0, 0, 0, 0.3)',
                            borderWidth: 1    
                        }]
                    },
                    options: {
                        responsive: false,
                        plugins: {
                            title: {
                                display: true,
                                text: "Répartition des actions défensives",
                                color: "white"
                            }
                        }
                    }
                });
            </script>
        HTML;
        
    } catch (PDOException $e) {
        echo "Erreur : " . $e->getMessage();
    }
}

//fonction qui permet de voir si un club existe 
function existe_club($Club)
{
	$SQL="SELECT nom_club FROM Clubs WHERE nom_club='$Club'";
	return SQLGetChamp($SQL);
}

//fonction qui permet de recup l'id d'un club avec son nom 
function recup_id_club($Club)
{
	$SQL="SELECT id_club FROM Clubs WHERE nom_club = '$Club';";
	return SQLGetChamp($SQL);
}

//fonction qui permet de recup l'id d'une equipe avec son nom 
function recup_id_equipe($equipe,$idClub)
{
	$SQL="SELECT id_equipe FROM Equipes WHERE nom_equipe = '$equipe' AND id_club = '$idClub';";
	return SQLGetChamp($SQL);
}

//fonction qui permet de tester si une equipe existe dans un club passe en parametre 
function existe_equipe_dans_club($idClub,$idEquipe)
{
	$SQL="SELECT *
FROM Equipes e
JOIN Clubs c ON e.id_club = c.id_club
WHERE e.nom_equipe = '$idEquipe' AND c.id_club = '$idClub'";
return SQLGetChamp($SQL);
}

//fonction qui permet de creer un club 
function creer_club($nomClub){
	$SQL= "INSERT INTO Clubs(nom_club) VALUES('$nomClub')"; 
	return SQLInsert($SQL); 
}

//fonction qui permer de creer une equipe 
function creer_equipe($nomEquipe,$idClub){
	$SQL= "INSERT INTO Equipes(nom_equipe,id_club) VALUES('$nomEquipe', '$idClub')"; 
	return SQLInsert($SQL); 
}

//fonction qui permet de creer un match 
function creer_match($date,$idEquipe,$idEquipeAdv){
	$SQL= "INSERT INTO Matchs(date_match,id_equipe,match_en_cours,id_adversaire) VALUES('$date', '$idEquipe',1, '$idEquipeAdv')"; 
	return SQLInsert($SQL); 
}

function afficher_stats_equipe(PDO $connexion, int $idEquipe) {
    try {
        $sql = "
            SELECT 
                m.id_match,
                SUM(CASE WHEN ev.code = 'BM' THEN 1 ELSE 0 END) AS buts_marques,
                SUM(CASE WHEN ev.code IN ('CSC', 'BE') THEN 1 ELSE 0 END) AS buts_encaisses,
                SUM(CASE WHEN ev.code = 'F' THEN 1 ELSE 0 END) AS fautes,
                SUM(CASE WHEN ev.code = 'CJ' THEN 1 ELSE 0 END) AS cartons_jaunes,
                SUM(CASE WHEN ev.code = 'CR' THEN 1 ELSE 0 END) AS cartons_rouges
            FROM Matchs m
            LEFT JOIN Evenements ev ON m.id_match = ev.id_match
            WHERE m.id_equipe = :idEquipe
            GROUP BY m.id_match
        ";

        $stmt = $connexion->prepare($sql);
        $stmt->bindParam(':idEquipe', $idEquipe, PDO::PARAM_INT);
        $stmt->execute();

        $matchs = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $matchsJoues = count($matchs);
        $victoires = 0;
        $defaites = 0;
        $nuls = 0;
        $totalBM = 0;
        $BMparMatch = 0;
        $totalBE = 0;
        $BEparMatch = 0;
        $totalFautes = 0;
        $totalCJ = 0;
        $totalCR = 0;

        foreach ($matchs as $match) {
            $bm = $match['buts_marques'];
            $be = $match['buts_encaisses'];
            $fautes = $match['fautes'];
            $cj = $match['cartons_jaunes'];
            $cr = $match['cartons_rouges'];
            $totalBM += $bm;
            $totalBE += $be;
            $totalFautes += $fautes;
            $totalCJ += $cj;
            $totalCR += $cr;

            if ($bm > $be) {
                $victoires++;
            } elseif ($bm < $be) {
                $defaites++;
            } else {
                $nuls++;
            }
        }

        $BMparMatch = round($totalBM/$matchsJoues,2);
        $BEparMatch = round($totalBE/$matchsJoues,2);
        $fautesParMatch = round($totalFautes/$matchsJoues,2);
        $CJParMatch = round($totalCJ/$matchsJoues,2);
        $CRParMatch = round($totalCR/$matchsJoues,2);

        // Encode les données PHP vers JS
        $statsJS = json_encode([
            'matchsJoues' => $matchsJoues,
            'victoires' => $victoires,
            'nuls' => $nuls,
            'defaites' => $defaites,
            'totalBE' => $totalBE,
            'totalBM' => $totalBM,
            'totalFautes' => $totalFautes,
            'totalCJ' => $totalCJ,
            'totalCR' => $totalCR,
            'BMparMatch' => $BMparMatch,
            'BEparMatch' => $BEparMatch,
            'fautesParMatch' => $fautesParMatch,
            'CJParMatch' => $CJParMatch,
            'CRParMatch' => $CRParMatch
        ]);

    echo <<<HTML
    <style>
        .chart {
            border-radius: 10px;
            padding: 10px;
            margin-top: 16px;
            margin-right: 16px;
            background-color: #202221;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
            display: inline-block;
            justify-content: left;
            align-items: top;
        }

        canvas {
            display: block;
            margin: 0 auto;
        }
    </style>

    <div class="chart">
        <canvas id="resultatsChart" width="300" height="250"></canvas>
    </div>
    <div class="chart">
        <canvas id="totalChart" width="360" height="250"></canvas>
    </div>
    <div class="chart">
        <canvas id="moyennesChart" width="360" height="250"></canvas>
    </div>  

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        const stats = $statsJS;

        // Graphique 1 : Résultats (victoires, nuls, défaites)
        new Chart(document.getElementById("resultatsChart"), {
            type: "doughnut",
            data: {
                labels: ["Victoires", "Nuls", "Défaites"],
                datasets: [{
                    data: [stats.victoires, stats.nuls, stats.defaites],
                    backgroundColor: ["#4caf50", "#e7632f", "#f44336"],
                    borderColor: 'rgba(0, 0, 0, 0.3)',
                    borderWidth: 1    
                }]
            },
            options: {
                responsive: false,
                plugins: {
                    title: {
                        display: true,
                        text: "Répartition des résultats",
                        color: "white"
                    }
                }
            }
        });

        // Graphique 2 : Stats globales
        new Chart(document.getElementById("totalChart"), {
            type: "bar",
            data: {
                labels: ["Buts marqués", "Buts encaissés", "Fautes", "Cartons jaunes", "Cartons rouges"],
                datasets: [{
                    label: "Au total",
                    data: [stats.totalBM, stats.totalBE, stats.totalFautes, stats.totalCJ, stats.totalCR],
                    backgroundColor: ["#ffc44d", "#f0b237", "#e1a322", "#d1940d", "#b57f00"]
                }]
            },
            options: {
                responsive: false,
                plugins: {
                    title: {
                        display: true,
                        text: "Stats globales",
                        color: "white"   
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        grid: {
                            color: 'rgba(19, 18, 18, 0.4)'
                        }
                    },
                    x: {
                        grid: {
                            color: 'rgba(19, 18, 18, 0.4)'
                        }
                    }
                }
            }
        });

        // Graphique 3 : Moyennes par match
        new Chart(document.getElementById("moyennesChart"), {
            type: "bar",
            data: {
                labels: ["Buts marqués", "Buts encaissés", "Fautes", "Cartons jaunes", "Cartons rouges"],
                datasets: [{
                    label: "Par match",
                    data: [stats.BMparMatch, stats.BEparMatch, stats.fautesParMatch, stats.CJParMatch, stats.CRParMatch],
                    backgroundColor: ["#ffc44d", "#f0b237", "#e1a322", "#d1940d", "#b57f00"]
                }]
            },
            options: {
                responsive: false,
                plugins: {
                    title: {
                        display: true,
                        text: "Moyennes par match",
                        color: "white"   
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        grid: {
                            color: 'rgba(19, 18, 18, 0.4)'
                        }
                    },
                    x: {
                        grid: {
                            color: 'rgba(19, 18, 18, 0.4)'
                        }
                    }
                }
            }
        });

    </script>
    HTML;

    } catch (PDOException $e) {
        echo "Erreur : " . $e->getMessage();
    }
}

function afficher_forme(PDO $connexion, int $idEquipe): array {
    try {
        $sql = "
            SELECT 
                m.id_match,
                m.date_match,
                SUM(CASE WHEN ev.code = 'BM' THEN 1 ELSE 0 END) AS buts_marques,
                SUM(CASE WHEN ev.code IN ('CSC', 'BE') THEN 1 ELSE 0 END) AS buts_encaisses
            FROM Matchs m
            LEFT JOIN Evenements ev ON m.id_match = ev.id_match
            WHERE m.id_equipe = :idEquipe
            GROUP BY m.id_match, m.date_match
            ORDER BY m.date_match DESC
            LIMIT 5
        ";

        $stmt = $connexion->prepare($sql);
        $stmt->bindParam(':idEquipe', $idEquipe, PDO::PARAM_INT);
        $stmt->execute();

        $matchs = $stmt->fetchAll(PDO::FETCH_ASSOC);
        $resultats = [];

        foreach ($matchs as $match) {
            $bm = (int)$match['buts_marques'];
            $be = (int)$match['buts_encaisses'];

            if ($bm > $be) {
                $resultats[] = 'V';
            } elseif ($bm < $be) {
                $resultats[] = 'D';
            } else {
                $resultats[] = 'N';
            }
        }

        return $resultats;

    } catch (PDOException $e) {
        return [];// En cas d'erreur, retourne un tableau vide
    }
}

function liste_joueurs_match($idEquipe, $idMatch)
{
	// cette fonction liste les joeurs participant à un match
	$SQL = "SELECT *
    FROM A_joue_match aj
    JOIN Users u ON aj.id_user = u.id_utilisateur
    JOIN Equipes e ON u.id_equipe = e.id_equipe
    WHERE aj.id_match = '$idMatch'
    AND u.id_equipe = '$idEquipe';";
	return parcoursRs(SQLSelect($SQL));
}

function ajouter_joueur_match($idMatch,$idjoeur,$numero,$num,$remplacant){

    $SQL= "INSERT INTO A_joue_match (id_match, id_user, est_titulaire, numero,Remplacant) VALUES ('$idMatch', '$idjoeur', '$num', '$numero','$remplacant');"; 
    return SQLInsert($SQL); 
}

function tester_numero_donner($idMatch,$numero){

    $SQL= " SELECT * FROM A_joue_match WHERE numero = '$numero' AND id_match = '$idMatch'";
    return SQLGetChamp($SQL);
}

function joueur_selectionne($idMatch,$idjoeur){

    $SQL= " SELECT * FROM A_joue_match WHERE id_user = '$idjoeur' AND id_match = '$idMatch'";
    return SQLGetChamp($SQL);
}

function match_termine($id){
    $SQL = "UPDATE Matchs SET match_en_cours= 0 WHERE id_match='$id'";
    return SQLUpdate($SQL);
}

function chercher_numero($num,$match){
    $SQL= "SELECT id_user FROM A_joue_match WHERE id_match = '$match' AND numero = '$num';";
    return SQLGetChamp($SQL);
}

function mettre_joueur_remplacant($idMatch,$iduser){
    $SQL = "UPDATE A_joue_match SET Remplacant= 1  WHERE id_match= '$idMatch' AND id_user = '$iduser'";
    return SQLUpdate($SQL);
}
function mettre_joueur_pas_remplacant($idMatch,$iduser){
    $SQL = "UPDATE A_joue_match SET Remplacant= 0  WHERE id_match= '$idMatch' AND id_user = '$iduser'";
    return SQLUpdate($SQL);
}

function est_remplacant($idMatch,$iduser){
    $SQL= " SELECT Remplacant FROM A_joue_match WHERE id_match= '$idMatch' AND id_user = '$iduser'";
    return SQLGetChamp($SQL);
}

function mettre_joueur_exclu($idMatch,$iduser){
    $SQL = "UPDATE A_joue_match SET Exclu= 1  WHERE id_match= '$idMatch' AND id_user = '$iduser'";
    return SQLUpdate($SQL);
}

function recup_carton_jaune($idMatch,$iduser){
    $SQL= " SELECT code FROM Evenements WHERE id_match= '$idMatch' AND id_user = '$iduser' AND code='CJ'";
    return SQLGetChamp($SQL);
}

function est_exclu($idMatch,$iduser){
    $SQL= " SELECT Exclu FROM A_joue_match WHERE id_match='$idMatch' AND id_user = '$iduser'";
    return SQLGetChamp($SQL);
}

function recup_derniere_action($idMatch){
    $SQL= " SELECT code FROM Evenements WHERE id_match= '$idMatch' ORDER BY minute_action DESC LIMIT 1;";
    return SQLGetChamp($SQL);
}
function recup_derniere_minute($idMatch){
    $SQL= " SELECT minute_action FROM Evenements WHERE id_match= '$idMatch' ORDER BY minute_action DESC LIMIT 1;";
    return SQLGetChamp($SQL);
}
function verifier_action($idMatch, $idJoueur, $CODE, $min) {
    $derniereMinute = recup_derniere_minute($idMatch);
    $derniereAction = recup_derniere_action($idMatch);
    $actionsClassiques = ["PD", "BM", "CSC", "F", "BE"];

    // Ne pas agir dans le passé
    if ($min < $derniereMinute) {
        return "?view=details_match&id=$idMatch&msg=" . urlencode("Impossible d'ajouter une action dans la passé !");
    }

    // Un joueur exclu ne peut rien faire
    if (est_exclu($idMatch, $idJoueur)) {
        return "?view=details_match&id=$idMatch&msg=" . urlencode("Le choisir choisi est exclu !");
    }

    // ENTRÉE DANS LE MATCH
    if ($CODE == "E") {
        if (!est_remplacant($idMatch, $idJoueur)) {
            return "?view=details_match&id=$idMatch&msg=" . urlencode("Le choisir choisi n'est pas remplaçant !");
        }
        ajouter_action($idMatch, $idJoueur, "E", $min);
        mettre_joueur_pas_remplacant($idMatch, $idJoueur);
        return "?view=details_match&id=$idMatch";
    }

    // SORTIE DU MATCH
    if ($CODE == "S") {
        // dernière action du match doit être "E"
        if ($derniereAction != "E") {
            return "?view=details_match&id=$idMatch&msg=" . urlencode("Avant de faire entrer un joueur, il faut entrer une sortie !");
        }

        if (est_remplacant($idMatch, $idJoueur)) {
            return "?view=details_match&id=$idMatch&msg=" . urlencode("Un remplaçant ne paut pas être sorti !");
        }

        $minuteEntree = recup_derniere_minute($idMatch);
        if ($minuteEntree === null) {
            return "?view=details_match&id=$idMatch&msg=" . urlencode("Un joueur ne peut pas sortir s'il n'est pas entré !");
        }

        if ($min != $minuteEntree) {
            return "?view=details_match&id=$idMatch&msg=" . urlencode("La minute de sortie doit être la même que celle d'entrée !");
        }

        ajouter_action($idMatch, $idJoueur, "S", $min);
        mettre_joueur_remplacant($idMatch, $idJoueur);
        return "?view=details_match&id=$idMatch";
    }

    // CARTON JAUNE
    if ($CODE == "CJ") {
        if (est_remplacant($idMatch, $idJoueur)) {
            return "?view=details_match&id=$idMatch&msg=" . urlencode("Un remplaçcant ne peut pas recevoir de carton !");
        }

        if (!recup_carton_jaune($idMatch,$idJoueur)) {
                ajouter_action($idMatch,$idJoueur,$CODE,$min);
            }
            else{
                
                ajouter_action($idMatch,$idJoueur,$CODE,$min);
                ajouter_action($idMatch,$idJoueur,"S",$min);
                mettre_joueur_exclu($idMatch,$idJoueur);
            }

        return "?view=details_match&id=$idMatch";
    }

    // CARTON ROUGE
    if ($CODE == "CR") {
        if (est_remplacant($idMatch, $idJoueur)) {
            return "?view=details_match&id=$idMatch&msg=" . urlencode("Un remplaçcant ne peut pas recevoir de carton !");
        }

        ajouter_action($idMatch, $idJoueur, "CR", $min);
        ajouter_action($idMatch, $idJoueur, "S", $min);
        mettre_joueur_exclu($idMatch, $idJoueur);
        return "?view=details_match&id=$idMatch";
    }

    // AUTRES ACTIONS : PD, BM, BE, F, CSC
    if (in_array($CODE, $actionsClassiques)) {
        if (est_remplacant($idMatch, $idJoueur)) {
            return "?view=details_match&id=$idMatch&msg=" . urlencode("Un remplaçcant ne peut pas faire d'action !");
        }

        ajouter_action($idMatch, $idJoueur, $CODE, $min);
        return "?view=details_match&id=$idMatch";
    }

    return "?view=details_match&id=$idMatch&msg=" . urlencode("Action inconnue ou non autorisée !");
}

function ajouter_action($idMatch,$idjoeur,$CODE,$min){
    $SQL= "INSERT INTO Evenements (id_match, id_user, code, minute_action) VALUES ('$idMatch', '$idjoeur', '$CODE', '$min');"; 
    return SQLInsert($SQL); 
}

function ajouter_joueur_fictif($idmatch){
    $SQL= "INSERT INTO A_joue_match (id_match, id_user, est_titulaire, numero) VALUES ('$idmatch', 'But', NULL , 0);"; 
    return SQLInsert($SQL); 
}

function tester_si_but_present(){
    $SQL = "SELECT * FROM A_joue_match WHERE id_user='But'";
	return SQLSelect($SQL);
}

function compterLignes($pdo,$idMatch) {
    $stmt = $pdo->query("SELECT COUNT(*) FROM A_joue_match WHERE numero != 0 AND id_match='$idMatch'");
    return (int) $stmt->fetchColumn();
}

function choisir_pattern($ligne){
    if ($ligne==11) {
        return '/^([0-9]|[1-8][0-9]|90)\s(?:(BE)|(CR|CJ|E|S|F|BM|CSC|PD)\s([1-9]|1[0-1]))$/';
    }
    if ($ligne==12) {
        return '/^([0-9]|[1-8][0-9]|90)\s(?:(BE)|(CR|CJ|E|S|F|BM|CSC|PD)\s([1-9]|1[0-2]))$/';
    }
    if ($ligne==13) {
        return '/^([0-9]|[1-8][0-9]|90)\s(?:(BE)|(CR|CJ|E|S|F|BM|CSC|PD)\s([1-9]|1[0-3]))$/';
    }
    if ($ligne==14) {
        return '/^([0-9]|[1-8][0-9]|90)\s(?:(BE)|(CR|CJ|E|S|F|BM|CSC|PD)\s([1-9]|1[0-4]))$/';
    }
}

function est_termine($idmatch){
    $SQL ="SELECT terminé FROM Matchs WHERE id_match='$idmatch'";
	return SQLGetChamp($SQL); 
}

function changer_termine($idmatch) {
    $SQL = "UPDATE Matchs SET terminé = 1 WHERE id_match='$idmatch'";
    return SQLUpdate($SQL);
}

function comparer_stats_joueurs(PDO $connexion, string $idJoueur1, string $idJoueur2)
{
    try {
        // Fonction pour récupérer les stats d’un joueur
        function getStats(PDO $connexion, string $idJoueur): array|null {
            $stmt = $connexion->prepare("SELECT id_utilisateur, nom, prenom FROM Users WHERE id_utilisateur = :idJoueur");
            $stmt->bindParam(':idJoueur', $idJoueur, PDO::PARAM_STR);
            $stmt->execute();
            $info = $stmt->fetch(PDO::FETCH_ASSOC);

            if (!$info) return null;

            $sql = "
                SELECT
                    stats.matchs_joues,
                    stats.titularisations,
                    SUM(CASE WHEN e.code = 'BM' THEN 1 ELSE 0 END) AS buts_marques,
                    SUM(CASE WHEN e.code = 'CSC' THEN 1 ELSE 0 END) AS contres_son_camp,
                    SUM(CASE WHEN e.code = 'PD' THEN 1 ELSE 0 END) AS passes_decisives,
                    SUM(CASE WHEN e.code = 'F' THEN 1 ELSE 0 END) AS fautes,
                    SUM(CASE WHEN e.code = 'CJ' THEN 1 ELSE 0 END) AS cartons_jaunes,
                    SUM(CASE WHEN e.code = 'CR' THEN 1 ELSE 0 END) AS cartons_rouges
                FROM (
                    SELECT
                        ajm.id_user,
                        COUNT(DISTINCT ajm.id_match) AS matchs_joues,
                        SUM(CASE WHEN ajm.est_titulaire = 1 THEN 1 ELSE 0 END) AS titularisations
                    FROM A_joue_match ajm
                    WHERE ajm.id_user = :idJoueur
                    GROUP BY ajm.id_user
                ) AS stats
                LEFT JOIN Evenements e ON e.id_user = stats.id_user
            ";

            $stmt = $connexion->prepare($sql);
            $stmt->bindParam(':idJoueur', $idJoueur, PDO::PARAM_STR);
            $stmt->execute();
            $stats = $stmt->fetch(PDO::FETCH_ASSOC);

            return array_merge($info, $stats);
        }

        // Récupération des stats des deux joueurs
        $joueur1 = getStats($connexion, $idJoueur1);
        $joueur2 = getStats($connexion, $idJoueur2);

        if (!$joueur1 || !$joueur2) {
            echo "<p>Un ou les deux joueurs n'ont pas été trouvés.</p>";
            return;
        }

        // Liste des statistiques à comparer
        $statListe = [
            "matchs_joues" => "Matchs joués",
            "titularisations" => "Titularisations",
            "buts_marques" => "Buts",
            "contres_son_camp" => "CSC",
            "passes_decisives" => "Passes D",
            "fautes" => "Fautes",
            "cartons_jaunes" => "Jaunes",
            "cartons_rouges" => "Rouges"
        ];

        // Affichage du tableau
        echo "<h3>Comparaison : {$joueur1['prenom']} {$joueur1['nom']} vs {$joueur2['prenom']} {$joueur2['nom']}</h3>";
        echo "<table border='1' cellpadding='6' cellspacing='0'>";
        echo "<tr><th>Statistiques</th><th>{$joueur1['prenom']} {$joueur1['nom']}</th><th>{$joueur2['prenom']} {$joueur2['nom']}</th></tr>";

        foreach ($statListe as $key => $label) {
            $val1 = (int)$joueur1[$key];
            $val2 = (int)$joueur2[$key];

            if ($val1 > $val2) {
                $color1 = "background-color: rgba(20, 151, 27, 0.5);";
                $color2 = "background-color: rgba(184, 2, 2, 0.5);";
            } elseif ($val2 > $val1) {
                $color1 = "background-color:rgba(184, 2, 2, 0.5);";
                $color2 = "background-color:rgba(20, 151, 27, 0.5);";
            } else {
                $color1 = $color2 = "background-color: #0000005e;";
            }

            echo "<tr>
                    <td><strong>$label</strong></td>
                    <td style='$color1 text-align: center;'>$val1</td>
                    <td style='$color2 text-align: center;'>$val2</td>
                  </tr>";
        }

        echo "</table>";

    } catch (PDOException $e) {
        echo "Erreur : " . $e->getMessage();
    }
}
function afficher_event($idMatch)
{
    $SQL = "SELECT E.id_action, E.id_match, U.nom, U.prenom, E.code AS Action, E.minute_action AS Minute 
        FROM Evenements E
        JOIN Users U ON E.id_user = U.id_utilisateur
        WHERE E.id_match='$idMatch' 
        ORDER BY E.minute_action;";
    $events = parcoursRs(SQLSelect($SQL));

    $descriptions = [
        'BM'  => 'But marqué',
        'BE'  => 'But encaissé',
        'CJ'  => 'Carton jaune',
        'CR'  => 'Carton rouge',
        'PD'  => 'Passe décisive',
        'CSC' => 'But contre son camp',
        'E'   => 'Entrée sur le terrain',
        'S'   => 'Sortie du terrain',
        'F'   => 'Faute',
    ];

    // CSS
    echo '<style>
        .timeline {
            display: flex;
            flex-direction: column;
            gap: 10px;
            max-width: 600px;
            font-family: Arial, sans-serif;
        }
        .event {
            display: flex;
            align-items: center;
            background: #202221cf;
            border-radius: 10px;
            padding: 10px 15px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }
        .minute {
            width: 60px;
            font-weight: bold;
            color: #ffffff;
            text-align: right;
        }
        .icon {
            width: 32px;
            height: 32px;
            margin: 0 15px;
        }
        .details {
            flex-grow: 1;
            color: #ffffff;
            padding-left: 10px;
        }
        .empty {
            text-align: center;
            color: #888;
            margin-top: 20px;
        }
    </style>';

    echo "<div class='timeline'>";

    if (empty($events)) {
        echo "<p class='empty'>Aucun événement trouvé pour ce match.</p>";
    } else {
        foreach ($events as $event) {
            $code = $event['Action'];
            $description = $descriptions[$code] ?? $code;
            $nomPrenom = htmlspecialchars($event['prenom'] . ' ' . $event['nom']);
            $imagePath = "ressources/$code.png";

            // Vérifier que le fichier existe sinon image par défaut
            if (!file_exists($imagePath)) {
                $imagePath = "ressources/default.png";
            }

            echo "<div class='event'>
                    <span class='minute'>{$event['Minute']}'</span>
                    <img class='icon' src='{$imagePath}' alt='{$code}' />
                    <span class='details'>{$nomPrenom} - {$description}</span>
                  </div>";
        }
    }

    echo "</div>";
}

function estDateDansFutur($date)
{
    $dateDonnee = new DateTime($date);
    $dateActuelle = new DateTime();
    $dateDonnee->setTime(0, 0, 0);
    $dateActuelle->setTime(0, 0, 0);

    return $dateDonnee >= $dateActuelle;
}

?>