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
	$_REQUEST["msg"] = "Il faut être connecté !"; 
	include("templates/login.php"); 
}  
else {
?>

    <div class="page-header">
      <h1>Mon Equipe</h1>
	  <p class="p1">Ici, vous pouvez voir les statistiques et récentes performances de votre équipe.</p>
    </div>

	<?php if ($msg) echo $msg; ?>

	<h2>Derniers matchs</h2>

	<div class="forme" id="resultatsContainer"></div>
	<script>
		// Fonction pour afficher les icônes selon les résultats
		function afficherDerniersResultats(resultats) {
			const container = document.getElementById("resultatsContainer");
			container.innerHTML = '';

			resultats.forEach(resultat => {
			const div = document.createElement("div");
			div.classList.add("icone");

			if (resultat === 'V') {
				div.classList.add("victoire");
				div.textContent = 'V';
			} else if (resultat === 'D') {
				div.classList.add("defaite");
				div.textContent = 'D';
			} else if (resultat === 'N') {
				div.classList.add("nul");
				div.textContent = 'N';
			}

			container.appendChild(div);
			});
		}
	</script>

	<?php
	$resultats = afficher_forme($pdo, $_SESSION["idEquipe"]);
	?>

	<script>
	const resultats = <?= json_encode($resultats); ?>;
	console.log("Résultats reçus :", resultats);
	afficherDerniersResultats(resultats);
	</script>
	
	<h2>Statistiques de mon équipe</h2>

	<?php
	afficher_stats_equipe( $pdo, $_SESSION["idEquipe"])
	?>   

	<h2>Tous les matchs</h2>	

	<?php
	afficher_matchs_equipe($pdo,$_SESSION["idEquipe"]);
	?>		
	
	<?php
	if (!isCoach($_SESSION["idUser"])) {
	?>			
		<h2>Quitter l'equipe</h2>	

		<?php
		mkForm("controleur.php");
		mkInput("submit","action","Quitter");
		endForm(); 	
		?>  

	<?php
	}	// fin si user n'est pas coach 
} // FIN si user connecte 
?>