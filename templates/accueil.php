<?php
if (basename($_SERVER["PHP_SELF"]) != "index.php") {
    header("Location:../index.php?view=accueil");
    die("");
}
if ($msg = valider("msg")) {
    $msg = '<h2 style="color:red;text-align:center;">' . stripslashes($msg) . "</h2>";
}
?>

<style>
  body {
    background-color: #0d0d0d;
    color: #f0f0f0;
    font-family: 'Arial', sans-serif;
  }

  h1, h2 {
    color: white;
    text-align: center;
    margin-top: 40px;
  }

  h2 span.yellow {
    color: #ffc44d;
  }

  img {
    margin-right: 7px;
    margin-bottom: 7px;
  }

  .stats-section {
    text-align: center;
    margin: 40px auto;
    max-width: 900px;
  }

  .stats-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
    gap: 20px;
    margin: 30px 0;
  }

  .stat-card {
    background-color: #1a1a1a;
    padding: 20px;
    border-radius: 10px;
    font-size: 18px;
    font-weight: bold;
    color: white;
  }

  .feature-grid {
    display: flex;
    flex-wrap: wrap;
    justify-content: center;
    gap: 40px;
    margin-top: 30px;
  }

  .feature {
    width: 250px;
    text-align: left;
    font-size: 16px;
    color: #ccc;
  }

  .faq-item {
    border-bottom: 1px solid #ccc;
    padding: 10px 0;
    margin: 0 20px;
  }

  .faq-question {
    display: flex;
    justify-content: space-between;
    cursor: pointer;
    font-weight: bold;
    font-size: 18px;
  }

  .faq-toggle {
    font-size: 24px;
    transition: transform 0.3s ease;
  }

  .faq-answer {
    display: none;
    margin-top: 10px;
    font-size: 16px;
  }

  .faq-item.open .faq-answer {
    display: block;
  }

  .faq-item.open .faq-toggle {
    transform: rotate(45deg);
  }

  .form-graphique {
    display: flex;
    justify-content: center;
    gap: 12px;
    margin: 30px 0;
  }

  .form-graphique div {
    width: 40px;
    height: 40px;
    border-radius: 50%;
    line-height: 40px;
    text-align: center;
    color: white;
    font-weight: bold;
  }

  .V { background-color: #28a745; }
  .N { background-color: #f39c12; }
  .D { background-color: #c0392b; }
</style>

<div class="page-header">
  <h1>Bienvenue sur FOOTSTATS !</h1>
</div>

<?php if ($msg) echo $msg; ?>

<div class="stats-section">
  <h2>Analyses statistiques de votre <span class="yellow">équipe</span></h2>
  <p>FootStats permet aux entraîneurs et joueurs de suivre les statistiques de leur équipe : pourcentage de victoires, nombre de buts par match, etc.</p>

  <h2>Effectuez un suivi joueur par <span class="yellow">joueur</span></h2>
  <div class="stats-grid">
    <div class="stat-card">15 matchs joués</div>
    <div class="stat-card">6 buts</div>
    <div class="stat-card">4 passes décisives</div>
    <div class="stat-card">1 carton rouge</div>
  </div>

  <div class="feature-grid">
    <div class="feature"><img src="ressources/sliders-horizontal.svg"><b>Vues personnalisées</b><br>Triez les colonnes et découvrez les meilleurs joueurs par stat.</div>
    <div class="feature"><img src="ressources/handshake.svg"><b>Outil collaboratif</b><br>Suivez la progression des joueurs et échangez avec eux.</div>
    <div class="feature"><img src="ressources/timer.svg"><b>Temps réel</b><br>Mettez à jour les stats instantanément pendant le match.</div>
  </div>
</div>

<div class="stats-section">
  <h2>Faites progresser votre équipe</h2>
  <div class="form-graphique">
    <div class="V">V</div>
    <div class="N">N</div>
    <div class="V">V</div>
    <div class="D">D</div>
    <div class="V">V</div>
  </div>

  <div class="feature-grid">
    <div class="feature"><img src="ressources/chart.svg"><b>Analyse de la forme</b><br>Visualisez les performances récentes.</div>
    <div class="feature"><img src="ressources/zap.svg"><b>MàJ instantanées</b><br>Stats mises à jour dès la fin du match.</div>
  </div>
</div>

<h2>FAQ</h2>
    <div class="faq-item">
      <div class="faq-question">
        <span>Comment les entraîneurs ajoutent-ils un nouveau match et saisissent-ils les statistiques en temps réel ?</span>
        <span class="faq-toggle"><img src="ressources/plus.svg"></span>
      </div>
      <div class="faq-answer">
        Les entraîneurs peuvent ajouter un match depuis la page "Matchs" en remplissant un formulaire détaillé. Une fois le match créé, ils peuvent saisir les statistiques en temps réel pendant la rencontre à l'aide de raccourcis afin de faciliter une saisie efficace et rapide.
      </div>
    </div>

    <div class="faq-item">
      <div class="faq-question">
        <span>Les joueurs peuvent-ils modifier leurs propres statistiques ?</span>
        <span class="faq-toggle"><img src="ressources/plus.svg"></span>
      </div>
      <div class="faq-answer">
        Non, seuls les entraîneurs peuvent modifier les statistiques. Les joueurs ont un accès en lecture uniquement.
      </div>
    </div>

    <div class="faq-item">
      <div class="faq-question">
        <span>Comment les joueurs consultent-ils leurs statistiques ?</span>
        <span class="faq-toggle"><img src="ressources/plus.svg"></span>
      </div>
      <div class="faq-answer">
        Une fois connectés, les joueurs peuvent accéder à la page "Joueurs" pour consulter leurs stats personnelles et celles de leur équipe.
      </div>
    </div>

<script>
  document.querySelectorAll('.faq-item').forEach(item => {
    item.querySelector('.faq-question').addEventListener('click', () => {
      item.classList.toggle('open');
    });
  });
</script>