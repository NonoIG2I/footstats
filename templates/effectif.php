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
if (! valider("connecte","SESSION") || (!isCoach($_SESSION["idUser"]))) {
	// On choisit de charger la vue de login 
	$_REQUEST["msg"] = "L'interface d'administration des utilisateurs nécessite de se connecter !"; 
	include("templates/login.php");
}  
else {
	?>

	<div class="page-header">
      <h1>Mon effectif</h1>
	  <p class="p1">Ici, vous pouvez voir votre effectif ainsi qu'ajouter et retirer des joueurs de votre équipe.</p>
    </div>

	<?php if ($msg) echo $msg; ?>

		<h2>Mon effectif</h2>

		<?php
		echo "Liste de mes joueurs :"; 
		$users = listerMesJoueurs($_SESSION["idClub"],$_SESSION["idEquipe"]);
		mkTable($users,array("Identifiant","Nom","Prénom","Année","Poste","Pied fort"));
		?>
					
		<h2>Ajouter un joueur</h2>

		<?php
		mkForm("controleur.php");	
		mkInput("text","id_joueur","","Son identifiant",array("id" => "inputId",
												"label" => "Identifiant :",
												"positionLabel" => "avant")); 
		mkInput("submit","action","Ajouter");
		endForm();	
		?>

		<h2>Retirer un joueur</h2>
		
		<?php
		mkForm("controleur.php");	
		$mesjoueurs = listerMesJoueurs($_SESSION["idClub"],$_SESSION["idEquipe"]);
		?>
		<label for="email">Identifiant : </label>
		<?php
		mkSelect("idJoueur", $mesjoueurs,"Identifiant", "Identifiant",valider("idJoueur"),"Prénom");
		mkInput("submit","action","Retirer");
		endForm();

} // FIN si user connecte 
?>