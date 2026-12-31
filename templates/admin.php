<?php

// Si la page est appelée directement par son adresse, on redirige en passant pas la page index
// Pas de soucis de bufferisation, puisque c'est dans le cas où on appelle directement la page sans son contexte
if (basename($_SERVER["PHP_SELF"]) != "index.php")
{
	header("Location:../index.php?view=accueil");
	die("");
}

// Si un message est présent dans la chaine de requete, on l'affiche 
if ($msg = valider("msg")) {
	$msg = '<h2 style="color:red;text-align:center;">' . stripslashes($msg)  . "</h2>";
}

include_once("libs/modele.php");
include_once("libs/maLibUtils.php");
include_once("libs/maLibForms.php");

// Les utilisateurs non connectés ne devraient pas avoir accès à cette vue ! 
// SI (user non connecte) 
// On déclenche une redirection vers la page de connexion avec un message
if (! valider("connecte","SESSION") || (!isAdmin($_SESSION["idUser"]))) {
	// On choisit de charger la vue de login 
	$_REQUEST["msg"] = "L'interface d'administration des utilisateurs nécessite de se connecter !"; 
	include("templates/login.php");
}  
else {
	?>

	<div class="page-header">
      <h1>Administration du site</h1>
    </div>

	<?php if ($msg) echo $msg; ?>

		<h2>Liste des utilisateurs de la base </h2>

		<?php
		echo "Liste de tous les coachs :"; 
		$users = listerUtilisateurs("coach");
		mkTable($users,array("id_utilisateur","nom","prenom","id_club","id_equipe"));
		echo "<br/>";
		echo "Liste de tous les joueurs joueurs :"; 
		$users = listerUtilisateurs("noncoach");
		mkTable($users,array("id_utilisateur","nom","prenom","id_club","id_equipe"));
		?>

	<?php
	// la partie administration ne doit pas etre offerte aux utilisateurs connectés qui ne sont pas administrateurs
	if (isAdmin($_SESSION["idUser"])) {
	?>			
				<h2>Gestion des utilisateurs</h2>
	<?php
				mkForm("controleur.php");
				mkInput("hidden","entite","users");
				
				$users = listerUtilisateurs();
				$lastIdUser = valider("lastIdUser");
				mkSelect("idUser[]", $users,"id_utilisateur", "id_utilisateur",valider("idUser"),"id_club",
				"est_coach",
				array("0"=>"Joueurs", "1"=>"Coachs"));
				mkInput("submit","action","Supprimer");
				mkInput("submit","action","Promouvoir");
				mkInput("submit","action","Rétrograder");

				// Récupérer tous les clubs
				$stmt = $pdo->query("SELECT id_club, nom_club FROM Clubs");
				$clubs = $stmt->fetchAll(PDO::FETCH_ASSOC);

				// Récupérer l'id_club de l'utilisateur connecté depuis la session
				$id_club_user = $_SESSION['idClub'] ?? NULL;
				
				//Changer le joueur de club
				br();				 
				mkSelect("club",$clubs,"id_club","nom_club");
				mkInput("submit","action","Changer Club");
				
				endForm();
				?>
				
				<h2>Création d'un utilisateur</h2>
				
		<?php
				mkForm("controleur.php");	
				mkInput("text","nom","","Son nom",array("id" => "inputNom",
														"label" => "Nom :",
														"positionLabel" => "avant"));
				br();
				mkInput("text","prenom","","Son prénom",array("id" => "inputPrenom",
														"label" => "Prénom :",
														"positionLabel" => "avant"));
				br();
				mkInput("text","id_utilisateur","","Son identifiant",array("id" => "inputId",
														"label" => "Identifiant :",
														"positionLabel" => "avant")); 
				br();
				mkInput("password","mdp","","Son mot de passe",array("id" => "inputMdp",
														"label" => "Mot de passe :",
														"positionLabel" => "avant"));
				br();
				?>
				<label for="email">Rôle :</label>
				<label for="estJoueur">Joueur</label> <input checked type="radio" name="est_coach" id="joueur" value="0"/>
				<label for="estCoach">Coach</label> <input type="radio" name="est_coach" id="coach" value="1"/>
				<?php
				br();
				mkInput("submit","action","Créer Utilisateur");
				endForm();

	}	// fin si user est admin 
} // FIN si user connecte 
?>