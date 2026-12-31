<?php

// Si la page est appelée directement par son adresse, on redirige en passant pas la page index
if (basename($_SERVER["PHP_SELF"]) != "index.php")
{
	header("Location:../index.php?view=login");
	die("");
}

// Chargement eventuel des données en cookies
$login = valider("login", "COOKIE");
$passe = valider("passe", "COOKIE"); 
if ($checked = valider("remember", "COOKIE")) $checked = "checked"; 

// Si un message est présent dans la chaine de requete, on l'affiche 
if ($msg = valider("msg")) {
	$msg = '<h2 style="color:red;text-align:center;">' . stripslashes($msg)  . "</h2>";
}

?>

<div class="page-header">
	<h1>Connexion</h1>
</div>

<?php if ($msg) echo $msg; ?>

 <form role="form" action="controleur.php">
  <div class="form-group">
    <label for="email">Identifiant</label>
    <input type="text" class="form-control" id="identifiant" name="id_utilisateur" placeholder="Votre identifiant" value="<?php echo $login;?>" required>
  </div>
  <div class="form-group">
    <label for="pwd">Mot de passe</label>
    <input type="password" class="form-control" id="passe" name="passe" placeholder="Votre mot de passe" value="<?php echo $passe;?>" required>
  </div>
  <div class="checkbox">
    <label><input type="checkbox" name="remember" <?php echo $checked;?> >Se souvenir de moi</label>
  </div>
  <button type="submit" name="action" value="Connexion" class="btn btn-default">Connexion</button>
</form>