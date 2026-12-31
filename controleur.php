<?php
session_start();

include_once "libs/maLibUtils.php";	
include_once "libs/modele.php"; 
include_once "libs/maLibSecurisation.php"; 


$qs = "";
$dataQS = array(); 

// voir les entetes HTTP venant du client : 
// tprint($_SERVER);
// die("");

if ($action = valider("action"))
{
	ob_start ();
	echo "Action = '$action' <br />";

	if ($action != "Connexion") 
		securiser("login");

	switch($action)
	{
		// Connexion
		case 'Connexion' :
			// On verifie la presence des champs login et passe
			if ($login = valider("id_utilisateur"))
			if ($passe = valider("passe"))
			{
				if (verifUser($login,$passe)) {
					if (valider("remember")) {
						setcookie("id_utilisateur",$login , time()+60*60*24*30);
						setcookie("passe",$password, time()+60*60*24*30);
						setcookie("remember",true, time()+60*60*24*30);
					} else {
						setcookie("id_utilisateur","", time()-3600);
						setcookie("passe","", time()-3600);
						setcookie("remember",false, time()-3600);
					}
					$qs = "?view=accueil";
					break;
				}
			}
			$qs = "?view=login&msg=" .urlencode("Identifiant ou mot de passe incorrect. Veuillez réessayer !");
		break;

		case 'Logout' :
		case 'logout' :
			session_destroy();
			$qs = "?view=login";
		break;
		
		// Rendre un ou des utilisateur(s) coach
		case 'Promouvoir' : 				
			if ($idUser = valider("idUser")) 
			if (isCoach($idUser) == 0) {
				if (valider("connecte","SESSION"))
				if (isAdmin($_SESSION["idUser"]))
				if (is_array($idUser)) {
					foreach($idUser as $nextIdUser) {
						promouvoirUser($nextIdUser); 
					}
				} else {
					promouvoirUser($idUser) ; 
				}
				$qs = "?view=admin";
				break;
			}
			$qs = "?view=admin&msg=" .urlencode("L'utilisateur sélectionné est déjà un coach.");
		break;

		// Rendre un ou des utilisateur(s) joueur
		case 'Rétrograder' : 				
			if ($idUser = valider("idUser"))
			if (isCoach($idUser)) {
				if (valider("connecte","SESSION"))
				if (isAdmin($_SESSION["idUser"]))
				if (is_array($idUser)) {
					foreach($idUser as $nextIdUser) {
						retrograderUser($nextIdUser); 
					}
				} else {
					retrograderUser($idUser) ; 
				}
				$qs = "?view=admin";
				break;
			}
			$qs = "?view=admin&msg=" .urlencode("L'utilisateur sélectionné est déjà un joueur.");
		break;
		
		case 'Changer club' :
		case 'Changer Club' :				 
			if ($idUser = valider("idUser"))
			if ($clubs = valider("club")) 
			if (valider("connecte","SESSION"))
			if (isAdmin($_SESSION["idUser"])) 
			if (is_array($idUser)) {
				foreach($idUser as $nextIdUser) {
					changerClub($nextIdUser,$clubs); 
				}
			}  
			else {
				changerClub($idUser,$clubs);  
			}

			$qs = "?view=admin";
		break;

		case 'Changer equipe' :
		case 'Changer Equipe' :				 
			if ($idUser = valider("idUser"))
			if ($equipes = valider("equipe")) 
			if (valider("connecte","SESSION"))
			if (isAdmin($_SESSION["idUser"])) 
			if (is_array($idUser)) {
				foreach($idUser as $nextIdUser) {
					changerEquipe($nextIdUser,$equipes); 
				}
			}  
			else {
				changerEquipe($idUser,$equipes);  
			}

			$qs = "?view=admin";
		break;
		
		case 'Associer' : 
			if ($idMatch = valider("idMatch"));
            if ($idjoueur = valider("idJoueur"));
			if ($numero = valider("Numero"));
            if (valider("connecte","SESSION"));
            if (isCoach($_SESSION["idUser"]));
			if(!joueur_selectionne($idMatch,$idjoueur)) {
				if(!tester_numero_donner($idMatch,$numero)) {
					if ($numero<=11) {
						$num=1;
						$remplacant=0;
						ajouter_joueur_match($idMatch,$idjoueur,$numero,$num,$remplacant);
						$qs = "?view=details_match&id=$idMatch"; 
        				break;	


					} else {
						$num=0;
						$remplacant=1;
						ajouter_joueur_match($idMatch,$idjoueur,$numero,$num,$remplacant);
						$qs = "?view=details_match&id=$idMatch"; 
        				break;	


					} 
				} else {$qs = "?view=details_match&id=$idMatch&msg=" .urlencode("Numéro déjà donné."); break;}
			}
			else {
				$qs = "?view=details_match&id=$idMatch&msg=" .urlencode("Joueur est déjà sélectionné."); 
				break;
			}
            
            $qs = "?view=details_match&id=$idMatch"; 
        	break;			
				
		// On doit gérer la suppression d'un utilisateur
		case 'Supprimer' :
			if ($idUser = valider("idUser"))  
			if (valider("connecte","SESSION"))
			if (isAdmin($_SESSION["idUser"]))
			if (is_array($idUser)) {
				foreach($idUser as $nextIdUser) {
					supprimerUser($nextIdUser); 
				}
			} else {
				supprimerUser($idUser) ; 
			}
			$qs = "?view=admin";	
		break;

		case 'Modifier' : 
			$qs = "?view=profil&msg=" .urlencode("Erreur !");
			if ($passe = valider("passe"))
			if (valider("connecte","SESSION")) {
				changerPasse($_SESSION["idUser"],$passe);
				session_destroy();
				$qs = "?view=login&msg=" .urlencode("Mot de passe modifié, il faut vous reconnecter."); 
			}
		break; 

		case 'Modifier identifiant' : 
			$qs = "?view=profil&msg=" .urlencode("Erreur !");
			if ($nouvId = valider("nouvId"))
			if (valider("connecte","SESSION")) {
				changerId($_SESSION["idUser"],$nouvId);
				session_destroy();
				$qs = "?view=login&msg=" .urlencode("Informations modifiées, il faut vous reconnecter."); 
			}
		break; 

		case 'Modifier année' : 
			$qs = "?view=profil&msg=" .urlencode("Erreur !");
			if ($annee = valider("annee"))
			if (valider("connecte","SESSION")) {
				changerAnnee($_SESSION["idUser"],$annee);
				session_destroy();
				$qs = "?view=login&msg=" .urlencode("Informations modifiées, il faut vous reconnecter."); 
			}
		break; 

		case 'Modifier poste' : 
			$qs = "?view=profil&msg=" .urlencode("Erreur !");
			if ($poste = valider("poste"))
			if (valider("connecte","SESSION")) {
				changerPoste($_SESSION["idUser"],$poste);
				session_destroy();
				$qs = "?view=login&msg=" .urlencode("Informations modifiées, il faut vous reconnecter.");
			}
		break; 

		/* case 'Modifier pied fort' : 
			$qs = "?view=profil&msg=" .urlencode("Erreur !");
			if ($piedfort = valider("pied_fort"))
			if (valider("connecte","SESSION")) {
				changerPiedFort($_SESSION["idUser"],$piedfort);
				session_destroy();
				$qs = "?view=login&msg=" .urlencode("Informations modifiées, il faut vous reconnecter."); 
			}
		break;	 */	

		case 'Créer Utilisateur':
			$id = valider("id_utilisateur");
			$mdp = valider("mdp");
			$nom = valider("nom");
			$prenom = valider("prenom");
			$role = valider("est_coach");
		
			if (!$id || !$mdp || !$nom || !$prenom || $role === NULL) {
				$qs = "?view=admin&msg=" . urlencode("Champs requis manquants ou invalides !");
				break;
			}
		
			if ($id == existe_user($id)) {
				$qs = "?view=admin&msg=" . urlencode("L'utilisateur existe déjà !");
				break;
			}
		
			if (!valider("connecte", "SESSION") || !isAdmin($_SESSION["idUser"])) {
				$qs = "?view=admin&msg=" . urlencode("Accès non autorisé !");
				break;
			}
		
			mkUser($id, $mdp, $nom, $prenom, $role);
			$qs = "?view=admin";
		break;
		
		case 'Créer match' : 
            if ($equipeAdv = valider("equipe_adverse"))
            if ($club = valider("club_adverse"))
            if ($date= valider("date"))
            if (valider("connecte","SESSION"))
            if (isCoach($_SESSION["idUser"]))
			if(estDateDansFutur($date)){
				if(!existe_club($club)){
					creer_club($club);
					$idClub= recup_id_club($club);
					if (!existe_equipe_dans_club($idClub,$equipeAdv)) { //
						creer_equipe($equipeAdv,$idClub);
						$idEquipeAdv= recup_id_equipe($equipeAdv,$idClub);
						creer_match($date,$_SESSION["idEquipe"],$idEquipeAdv);
						break;
					}
				}
				if(existe_club($club)){
					$idClub= recup_id_club($club);
					if ($idClub!=$_SESSION["idClub"]) {
						if(!existe_equipe_dans_club($idClub,$equipeAdv)){
							creer_equipe($equipeAdv,$idClub,);
						}
						$idEquipeAdv= recup_id_equipe($equipeAdv,$idClub);
						creer_match($date,$_SESSION["idEquipe"],$idEquipeAdv);
					} else {
						$qs = "?view=matchs&msg=" .urlencode("Vous ne pouvez pas jouer contre votre club. Veuillez réessayer !"); 
						break;
					}
				}
			}
			else {
				$qs = "?view=matchs&msg=" .urlencode("Vous ne pouvez pas jouer dans le passé !"); 
						break;
			}
            $qs = "?view=matchs"; 
        break;
	
		// Retirer un joueur de l'effectif (uniquement pour coach)
		case 'Retirer' : 
			if ($id_joueur = valider("idJoueur"))
			if (valider("connecte","SESSION"))
			if (isCoach($_SESSION["idUser"])) 
			if (existe_user($id_joueur))
			{
				retirer_joueur($id_joueur);
			}
			$qs = "?view=effectif"; 
		break;	

		// Ajouter un joueur à l'effectif (uniquement pour coach)
		case 'Ajouter' :
			if ($id_joueur = valider("id_joueur"))
			if (valider("connecte","SESSION"))
			if (isCoach($_SESSION["idUser"])) 
			if (existe_user($id_joueur))
			if (!verif_equipe($id_joueur))
			if (!verif_club($id_joueur))
			{
				ajouter_joueur($id_joueur,$_SESSION["idEquipe"],$_SESSION["idClub"]);
			}
			$qs = "?view=effectif"; 
		break;

		// Possibilité pour le joueur de quitter son club et son équipe
		case 'Quitter' : 
			if (valider("connecte","SESSION"))
			if (!isCoach($_SESSION["idUser"]))
			{
				quitter_equipe($_SESSION["idUser"]);
				$_SESSION["idEquipe"]= recupIdEquipe($id);
				$_SESSION["idClub"]= recupIdClub($id);
			}
			$qs = "?view=accueil"; 
		break;	
		
		case 'Fin du match' : 
            if($idMatch=valider("idMatch"))
            if (valider("connecte","SESSION"))
            if (isCoach($_SESSION["idUser"]))
            {

                match_termine($idMatch);
            }
            $qs = "?view=details_match&id=$idMatch"; 
        break;

		case 'Terminer' : 
            if($idMatch=valider("idMatch"))
            if (valider("connecte","SESSION"))
            if (isCoach($_SESSION["idUser"]))
			if(compterLignes($pdo,$idMatch)>=11)
            {
				if (!tester_si_but_present()) {
							ajouter_joueur_fictif($idMatch);
						}
                changer_termine($idMatch);
				$qs = "?view=details_match&id=$idMatch";
				break;
            }
            $qs = "?view=details_match&id=$idMatch&msg=" . urlencode("11 joueur minimum"); 
        	break;

		case 'Comparer' : 
            if ($id1=valider("idJoueur1"))
            if($id2=valider("idJoueur2"))
            if($id1!=$id2){
                $qs = "?view=joueurs&id1=$id1&id2=$id2"; 
                 break;
            }
            $qs = "?view=joueurs&msg=".urlencode("On ne peut pas comparer 2 fois le même joueur !"); 
        break;

        case 'Entrer' : 
            if($CODE=valider("CODE"))
            if($idMatch=valider("idMatch"))
            if (valider("connecte","SESSION"))
            if (isCoach($_SESSION["idUser"]))
            {
				$CODE = strtoupper(trim($CODE));
				$pattern = '/^(\d{1,3})\s+(?:(BE)|(CR|CJ|E|S|F|BM|CSC|PD)\s+([1-9]\d?))$/';

                if (preg_match($pattern, $CODE, $matches)) {
                    $min = (int) $matches[1];
                    if (!empty($matches[2])) {
                        $code = 'BE';
                        $num = 0;
                    } else {
                        $code = $matches[3];
                        $num = (int) $matches[4];
                    }

                    $idUser = chercher_numero($num,$idMatch);
					if (!$idUser) {
						$qs = "?view=details_match&id=$idMatch&msg=" .urlencode("Aucun joueur n°$num dans ce match.");
						break;
					}
					$qs = verifier_action($idMatch,$idUser,$code,$min);
					break;
                 } else {
					$qs = "?view=details_match&id=$idMatch&msg=" .urlencode("Syntaxe invalide.");
					break;
                }
            }
            $qs = "?view=details_match&id=$idMatch"; 
        break;
	}
}

$urlBase = rtrim(dirname($_SERVER["PHP_SELF"]), '/\\') . "/index.php";

if ($qs == "") {
	$qs = parse_url($_SERVER["HTTP_REFERER"]. "&cle=val", PHP_URL_QUERY);
	$tabQS = explode('&', $qs);
	array_map('parseDataQS', $tabQS);
	$qs = "?view=" . $dataQS["view"];
}

header("Location:" . $urlBase . $qs);

ob_end_flush();

function parseDataQS($qs) {
	global $dataQS; 
	$t = explode('=',$qs);
	$dataQS[$t[0]]=$t[1]; 
}
?>