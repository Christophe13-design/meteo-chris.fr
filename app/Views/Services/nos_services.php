<?=$this->extend('layouts/layout')?>

<?=$this->section('customtitle')?>
    Nos Services
<?=$this->endSection()?>

<?=$this->section('custommain')?>
    <style>
          /******************** NOS services   **********************/
          .services {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 2rem;
            margin-top: 2rem;
          }

          .service-card {
            background: #f9f9f9;
            padding: 1.5rem;
            border-radius: 12px;
            box-shadow: 0 2px 6px rgba(0,0,0,0.1);
            text-align: center;
            transition: transform 0.2s ease;
          }

          .service-card:hover {
            transform: translateY(-5px);
          }

          .service-card i {
            font-size: 2rem;
            margin-bottom: 1rem;
            color: #0077b6;
          }

          /* Espace sous le titre pour éviter tout chevauchement visuel */
          .home__main h1 { margin-bottom: 1.25rem; }

          /* Grille des services */
          .services{
            display:grid;
            grid-template-columns:repeat(auto-fit, minmax(260px,1fr));
            gap:2rem;
          }

          /* Carte */
          .service-card{
            background:#fff;
            border-radius:16px;
            box-shadow:0 2px 10px rgba(0,0,0,.08);
            padding:1rem 1.25rem 1.25rem;
          }

          /* Cadre image : ratio fixe + coupe propre */
          .service-card .media{
            width:100%;
            aspect-ratio:16/9;         /* fixe la hauteur */
            overflow:hidden;
            border-radius:12px;
            margin-bottom:0.9rem;
          }

          /* Image contenue dans le cadre */
          .service-card .media img{
            width:100%;
            height:100%;
            object-fit:cover;          /* évite que ça dépasse */
            display:block;
          }

          /* Titres et texte */
          .service-card h3{
            margin:0 0 .35rem;
            text-align:center;
          }
          .service-card p{
            margin:0;
            text-align:center;
            line-height:1.4;
          }


    </style>
  <main class="home__main">
  <h1 class="--translateFromLeft">Nos Services</h1>

  <section class="services">
    <div class="service-card">
      <div class="media">
        <img src="<?= base_url('img/backgrounds/ciel-nuageux.jpg') ?>" alt="Prévisions locales">
      </div>
      <h3>Prévisions locales</h3>
      <p>Consultez la météo détaillée de votre ville en temps réel avec des mises à jour régulières.</p>
    </div>

    <div class="service-card">
      <div class="media">
        <img src="<?= base_url('img/backgrounds/carte-inter.png') ?>" alt="Carte interactive">
      </div>
      <h3>Carte interactive</h3>
      <p>Explorez la carte de France et cliquez sur une ville pour voir les prévisions instantanément.</p>
    </div>

    <div class="service-card">
      <div class="media">
        <img src="<?= base_url('img/backgrounds/alerte-meteo.png') ?>" alt="Alertes météo">
      </div>
      <h3>Alertes météo</h3>
      <p>Recevez des notifications en cas d’intempéries ou de conditions extrêmes près de chez vous.</p>
    </div>

    <div class="service-card">
      <div class="media">
        <img src="<?= base_url('img/backgrounds/toulouse-radar.png') ?>" alt="Boutique d’outils">
      </div>
      <h3>Boutique d’outils</h3>
      <p>Accédez à notre sélection d’outils pour mieux suivre et analyser la météo.</p>
    </div>
  </section>
</main>

<?=$this->endSection()?>
