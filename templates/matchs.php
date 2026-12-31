<?php

// Si la page est appelée directement par son adresse, on redirige en passant pas la page index
// Pas de soucis de bufferisation, puisque c'est dans le cas où on appelle directement la page sans son contexte
if (basename($_SERVER["PHP_SELF"]) != "index.php")
{
	header("Location:../index.php?view=accueil");
	die("");
}

include_once("libs/modele.php");
include_once("libs/maLibUtils.php");
include_once("libs/maLibForms.php"); 

// Si un message est présent dans la chaine de requete, on l'affiche 
if ($msg = valider("msg")) {
	$msg = '<h2 style="color:red;text-align:center;">' . stripslashes($msg)  . "</h2>";
}

// Les utilisateurs non connectés ne devraient pas avoir accès à cette vue ! 
// SI (user non connecte) 
// On déclenche une redirection vers la page de connexion avec un message
if (!valider("connecte","SESSION")) {
	// On choisit de charger la vue de login 
	$_REQUEST["msg"] = "Il faut être connecté !";
	include("templates/login.php");
}  
else {
	?>

	<div class="page-header">
      <h1>Les matchs</h1>
	  <p class="p1">Ici, vous pouvez créer un match et ajouter les statistiques en temps réel. Une fois terminé, le match sera visible sur la page "Mon équipe".</p>
    </div>

	<?php if ($msg) echo $msg; ?>

		<h2>Matchs en cours</h2>

		<?php
		afficher_matchs_equipe($pdo,$_SESSION["idEquipe"],"encours");
		?>

		<h2>Matchs terminés</h2>

		<?php
		afficher_matchs_equipe($pdo,$_SESSION["idEquipe"],"termine");
		?>		

		<h2>Création d'un nouveau match</h2>

		<?php
		mkForm("controleur.php");	
		mkInput("date","date","","",array("id" => "inputDate",
												"label" => "Date :",
												"positionLabel" => "avant"));
		//echo "<br/>";
		mkInput("text","club_adverse","","Club adverse",array("id" => "inputAdv",
												"label" => "Club Adverse :",
												"positionLabel" => "avant")); 
		
		mkInput("text","equipe_adverse","","Equipe adverse",array("id" => "inputAdv",
												"label" => "Equipe Adverse :",
												"positionLabel" => "avant")); 
		mkInput("submit","action","Créer match");
		endForm();	

} // FIN si user connecte 
?>