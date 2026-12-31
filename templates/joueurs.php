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
		<h1>Les joueurs</h1>
		<p class="p1">Ici, vous pouvez voir les statistiques de tous les joueurs, y compris les votre si vous êtes joueur.</p>
		</div> 

		<?php if ($msg) echo $msg; ?>

	<?php
	if (!isCoach($_SESSION["idUser"])) {
	?>			

		<h2>Mes statistiques</h2>

		<?php
			afficher_stats_joueur($pdo,$_SESSION["idUser"]);
		?>

	<?php
	}	// fin si user n'est pas coach 
	?>

		<h2>Comparaison entre 2 joueurs</h2>

		<?php
            mkForm("controleur.php");

            $mesjoueurs = listerMesJoueurs($_SESSION["idClub"],$_SESSION["idEquipe"]);
            mkSelect("idJoueur1", $mesjoueurs,"Identifiant", "Identifiant",valider("idJoueur"),"Prénom");
            mkSelect("idJoueur2", $mesjoueurs,"Identifiant", "Identifiant",valider("idJoueur"),"Prénom");

            mkInput("submit","action","Comparer");
            endForm();
            if((isset($_GET["id1"]))&&(isset($_GET["id2"]))){
            comparer_stats_joueurs($pdo, $_GET["id1"], $_GET["id2"]);
            }
        ?>

		<h2>Tous les joueurs</h2>

		<?php
			afficher_stats_tous_joueurs($pdo,$_SESSION["idEquipe"]); // A corriger (valeurs fausses)
		?>
		
<?php
} // FIN si user connecte 
?>