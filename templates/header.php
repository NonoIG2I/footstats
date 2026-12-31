<?php

// Si la page est appelée directement par son adresse, on redirige en passant pas la page index
if (basename($_SERVER["PHP_SELF"]) != "index.php")
{
	header("Location:../index.php");
	die("");
}

echo "<?xml version=\"1.0\" encoding=\"utf-8\" ?>";
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Strict//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-strict.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">

<!-- **** H E A D **** -->
<head>	
	<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
	<title>FOOTSTATS</title>
	<link rel="icon" type="image/png" href="ressources/BE.png">
	<link href="bootstrap/css/bootstrap.min.css" rel="stylesheet" />
	<link href="bootstrap/css/bootstrap-theme.min.css" rel="stylesheet" />
	<link href="css/sticky-footer.css" rel="stylesheet" />
	<link href="css/style.css" rel="stylesheet" />

	<script src="js/jquery.js"></script>
	<script src="bootstrap/js/bootstrap.min.js"></script>

</head>
<!-- **** F I N **** H E A D **** -->


<!-- **** B O D Y **** -->
<body>

<!-- style inspiré de http://www.bootstrapzero.com/bootstrap-template/sticky-footer --> 

<!-- Wrap all page content here -->
<div id="wrap">
  
  <!-- Fixed navbar -->
  <div class="navbar navbar-default navbar-fixed-top">
    <div class="container">
      <div class="navbar-header">
        <button type="button" class="navbar-toggle" data-toggle="collapse" data-target=".navbar-collapse">
          <span class="icon-bar"></span>
        </button>
	<a class="navbar-brand" href="index.php?view=accueil">
		<img src="ressources/logo.PNG" alt="FOOTSTATS">
	</a>
      </div>
      <div class="collapse navbar-collapse">
        <ul class="nav navbar-nav">
			<?=mkHeadLink("Accueil","accueil",$view)?>
			<?php
			// Si l'utilisateur n'est pas connecte, on affiche un lien de connexion 
			if (!valider("connecte","SESSION")) {
				echo mkHeadLink("Se connecter","login",$view); 
			}
			else {
				if ($_SESSION["idEquipe"]!=NULL) {
					echo mkHeadLink("Mon équipe","equipe",$view);
					echo mkHeadLink("Les joueurs","joueurs",$view);
				}		
				if (isCoach($_SESSION["idUser"]) && $_SESSION["idEquipe"]!=NULL) {
					echo mkHeadLink("Les matchs","matchs",$view);
					echo mkHeadLink("Mon effectif","effectif",$view);
				}
				if (isAdmin($_SESSION["idUser"])) 
					echo mkHeadLink("Administration","admin",$view);
			}
			?>
        </ul>
		<ul class="nav navbar-nav navbar-right">
			<?php
			if (valider("connecte","SESSION")) {
				echo mkHeadLink("Mon Profil","profil",$view);
			}
			?>
		</ul>
      </div>
    </div>
  </div>

  <div class="container">