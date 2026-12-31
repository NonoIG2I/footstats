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
if (! valider("connecte","SESSION")) {
	$_REQUEST["msg"] = "Il faut être connecté !"; 
	include("templates/login.php"); 
}  
else {
	?>

	<div class="page-header">
	<h1>Mon Profil</h1>
	<p class="p1">Ici, vous pouvez voir les informations vous concernant.</p>
	</div>

	<?php if ($msg) echo $msg; ?>

		<h2>Mes informations</h2>

	<?php
		if(isCoach($_SESSION["idUser"])) {
			$users = afficherProfil($_SESSION["idUser"]);
			mkTable($users,array("Identifiant","Club","Equipe","Année","Poste"));
		} else {
			$users = afficherProfil($_SESSION["idUser"]);
			mkTable($users,array("Identifiant","Club","Equipe","Année","Poste","Pied fort"));
		}
	?>    

		<h2>Modifier mes informations</h2>

	<?php
		mkForm("controleur.php");
		mkInput("text","nouvId","", "Votre identifiant"); 
		mkInput("submit","action","Modifier identifiant");
		endForm();
		mkForm("controleur.php"); 
		mkInput("year","annee","", "Votre année de naissance"); 
		mkInput("submit","action","Modifier année");
		endForm(); 
		if (!isCoach($_SESSION["idUser"])) {
			mkForm("controleur.php");
			//Modifier le poste
			$postes = array(); 
				$postes[] = array("poste"=>"Gardien");
				$postes[] = array("poste"=>"Défenseur");
				$postes[] = array("poste"=>"Milieu");
				$postes[] = array("poste"=>"Attaquant");				 
			mkSelect("poste",$postes,"poste","poste");
			mkInput("submit","action","Modifier poste");
			endForm(); 

			mkForm("controleur.php");
			//Modifier le pied fort
			/* $pieds = array(); 
				$pieds[] = array("pied"=>"Droit");
				$pieds[] = array("pied"=>"Gauche");
				$pieds[] = array("pied"=>"Ambidextre");			 
			mkSelect("pied_fort",$pieds,"pied_fort","pied");
			mkInput("submit","action","Modifier pied fort"); */
			endForm(); 
		}
		endForm();
	?>    

		<h2>Modifier mon mot de passe</h2>

	<?php
		mkForm("controleur.php"); 
		mkInput("password","passe","", "Votre nouveau mot de passe"); 
		mkInput("submit","action","Modifier");
		endForm();

} // FIN si user connecte 
?>