<?=$this->extend('layouts/layout')?>

<?=$this->section('customtitle')?>
    Meteo Ville
<?=$this->endSection()?>

<?=$this->section('custommain')?>

    <main class="home__main">

    <?=$this->section('customcss')?>
          <style>
              body {
                  margin: 0;
                  padding: 0;
                  height: 100vh;
                  background: #f0f0f0;
                  font-family: Arial, sans-serif;
                  position: relative;
              }

              .search-container {
                  position: absolute;
                  top: 25%;
                  left: 20%;
                  transform: translate(-20%, -25%);
                  background: white;
                  padding: 30px;
                  border-radius: 10px;
                  box-shadow: 0 0 15px rgba(0,0,0,0.1);
                  text-align: center;
              }

              input[type="text"] {
                  padding: 10px;
                  width: 300px;
                  border: 1px solid #ccc;
                  border-radius: 5px;
                  font-size: 16px;
              }

              button {
                  padding: 10px 20px;
                  margin-left: 10px;
                  border: none;
                  background-color: #2196f3;
                  color: white;
                  border-radius: 5px;
                  font-size: 16px;
                  cursor: pointer;
              }

              button:hover {
                  background-color: #0b7dda;
              }
          </style>
    <?=$this->endSection()?>
    
          <div class="search-container">
              <h3>Rechercher une ville</h3>
              <form action="<?= site_url('get-meteo-ville') ?>" method="get">
                  <input type="text" name="ville" placeholder="Ex: Marseille, Lyon, Nice..." required>
                  <button type="submit">🔍 Voir la météo</button>
              </form>
          </div>
    </main>

<?=$this->endSection()?>