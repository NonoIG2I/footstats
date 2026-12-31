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
if (!valider("connecte","SESSION")) {
	// On choisit de charger la vue de login 
	$_REQUEST["msg"] = "L'interface d'administration des utilisateurs nécessite de se connecter !"; 
	include("templates/login.php");
}  
else {

	?>

	<div class="page-header">
      <h1>Détails du match</h1>
	  <p class="p1">Ici, vous pouvez sélectionner vos joueurs ainsi que rentrer les événements en temps réel.</p>
    </div>

	<?php if ($msg) echo $msg; 
		echo '<h1 style="font-style:italic;color:darkgrey;">' . (isMatchEncours($_GET['id']) ? "Match en cours" : "Match terminé") . '</h1>';
	?>

		<h2>Liste des joueurs sélectionnés</h2>
		
		<?php
		$users=liste_joueurs_match($_SESSION["idEquipe"], $_GET['id']);
		mkTable($users,array("id_user","nom","prenom","numero"));

		if (isMatchEncours($_GET['id']) && isCoach($_SESSION["idUser"]) && !(est_termine($_GET['id']))) {
		?>			
			<h2>Associer numéro à un joueur</h2>
		
			<?php
			mkForm("controleur.php");	
			echo '<input type="hidden" name="idMatch" value="' . $_GET['id'] . '">';	
			$mesjoueurs = listerMesJoueurs($_SESSION["idClub"],$_SESSION["idEquipe"]);
			?>

			<label for="email">Identifiant : </label>
			<?php
			mkSelect("idJoueur", $mesjoueurs,"Identifiant", "Identifiant",valider("idJoueur"),"Prénom");
			$numero = [];

			for ($i=1; $i <= 14; $i++) {
				$numero[] = ['val' => $i, 'label' => $i];
			}
			mkSelect("Numero", $numero, "val", "label");
			mkInput("submit","action","Associer");
			endForm();
			

		}	// fin si match non terminé

		if (!(est_termine($_GET['id'])) && isCoach($_SESSION["idUser"])) {
		?>	

		<h2>Finaliser joueur</h2>
		
		<?php
			mkForm("controleur.php");
            mkInput("submit","action","Terminer");
            echo '<input type="hidden" name="idMatch" value="' . $_GET['id'] . '">';
            endForm();
		}
		if ((est_termine($_GET['id'])) || (!isMatchEncours($_GET['id']))) {
		?>	

		<h2>Historique du match</h2>

		<?php
		$idMatch=valider("id");
		afficher_event($idMatch);

		if (isMatchEncours($_GET['id']) && isCoach($_SESSION["idUser"])) {
		?>			
			<h2>Ajouter un événement</h2>
			<p>FORMAT : MIN CODE NUM</p>

			<div style="background:#202221;color:#eee;border:1px solid #d4af37;border-radius:10px;padding:10px 15px;margin-bottom:15px;max-width:640px;font-size:13px;">
				<strong style="color:#d4af37;">Pense-bête</strong> (MIN : minute, NUM : n° du joueur, ex. <code>3 CJ 9</code>)
				<table style="width:100%;margin-top:6px;">
					<tr><td style="color:#d4af37;width:50px;"><b>BM</b></td><td>But marqué</td><td><code>12 BM 9</code></td></tr>
					<tr><td style="color:#d4af37;"><b>PD</b></td><td>Passe décisive</td><td><code>12 PD 7</code></td></tr>
					<tr><td style="color:#d4af37;"><b>CSC</b></td><td>But contre son camp</td><td><code>40 CSC 4</code></td></tr>
					<tr><td style="color:#d4af37;"><b>F</b></td><td>Faute</td><td><code>25 F 13</code></td></tr>
					<tr><td style="color:#d4af37;"><b>CJ</b></td><td>Carton jaune (2e = exclusion)</td><td><code>3 CJ 9</code></td></tr>
					<tr><td style="color:#d4af37;"><b>CR</b></td><td>Carton rouge (exclusion)</td><td><code>7 CR 13</code></td></tr>
					<tr><td style="color:#d4af37;"><b>E</b></td><td>Entrée d'un remplaçant</td><td><code>60 E 14</code></td></tr>
					<tr><td style="color:#d4af37;"><b>S</b></td><td>Sortie (juste après l'entrée, même minute)</td><td><code>60 S 5</code></td></tr>
					<tr><td style="color:#d4af37;"><b>BE</b></td><td>But encaissé (sans numéro)</td><td><code>75 BE</code></td></tr>
				</table>
			</div>

			<?php
			mkForm("controleur.php");
            mkInput("text","CODE","", "Entrez l'action"); 
            echo '<input type="hidden" name="idMatch" value="' . $_GET['id'] . '">';
            mkInput("submit","action","Entrer");
            endForm(); 
            mkForm("controleur.php");
            mkInput("submit","action","Fin du match");
            echo '<input type="hidden" name="idMatch" value="' . $_GET['id'] . '">';
            endForm();

		}	// fin si match non terminé
	}
} // FIN si user connecte 
?>
