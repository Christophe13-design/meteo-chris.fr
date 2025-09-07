<?=$this->extend('layouts/layout')?>

<?=$this->section('customtitle')?>
    Mon profil
<?=$this->endSection()?>

<?=$this->section('custommain')?>

      <style>
                main.auth__main {
                    background-image: url("<?= base_url('img/backgrounds/orage.jpg') ?>"); /* Change le nom selon ton image */
                    background-size: cover;
                    background-position: center;
                    min-height: 100vh;
                    display: flex;
                    justify-content: center;
                    align-items: center;
                    padding: 30px;
                }

                .auth__main .container {
                    background-color: rgba(255, 255, 255, 0.95);
                    padding: 30px;
                    border-radius: 10px;
                    box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
                    width: 100%;
                    max-width: 500px;
                }

                .auth__main h1 {
                    text-align: center;
                    margin-bottom: 20px;
                }
            </style>

<main class="auth__main">
    <div>
        <!-- <h1>Mon profil</h1> -->
            <style>
                .profil-wrapper {
                    display: flex;
                    justify-content: space-between;
                    align-items: flex-start;
                    gap: 30px;
                }

                .profil-infos {
                    flex: 1;
                }

                .profil-outils {
                    flex: 2;
                    background: #fff;
                    padding: 20px;
                    border-radius: 10px;
                    box-shadow: 0 2px 8px rgba(0,0,0,0.1);
                }

                .outil-grid {
                    display: flex;
                    flex-wrap: wrap;
                    gap: 20px;
                }

                .outil-card {
                    width: 220px;
                    border: 1px solid #ddd;
                    border-radius: 8px;
                    padding: 15px;
                    background: #fefefe;
                    box-shadow: 0 2px 5px rgba(0,0,0,0.05);
                    text-align: center;
                }

                .outil-card img {
                    width: 100%;
                    height: 120px;
                    object-fit: cover;
                    border-radius: 5px;
                }

                .outil-card h3 {
                    margin: 10px 0 5px;
                }

                .outil-card a {
                    color: #007bff;
                    text-decoration: none;
                    font-size: 0.9em;
                }
            </style>

            <div class="profil-wrapper">

                <!-- Infos profil à gauche -->
                <div class="profil-infos">
                    <h1>Mon profil</h1>
                    <p><strong>Nom :</strong> <?= esc($session['nom']) ?></p>
                    <p><strong>Email :</strong> <?= esc($session['email']) ?></p>
                    <p><strong>Ville :</strong> <?= esc($session['ville']) ?></p>


                <!-- Outils à droite -->
                <div class="profil-outils">
                    <h2>Mes outils météo</h2>

                    <?php if (empty($outils)): ?>
                        <p>Vous n'avez ajouté aucun outil.</p>
                    <?php else: ?>
                        <div class="outil-grid">
                            <?php foreach ($outils as $outil): ?>
                                <div class="outil-card">
                                    <?php if (!empty($outil['image'])): ?>
                                        <img src="<?= base_url('/uploads/' . esc($outil['image'])) ?>" alt="<?= esc($outil['nom']) ?>">
                                    <?php endif; ?>
                                    <h3><?= esc($outil['nom']) ?></h3>
                                    <p><?= esc($outil['description']) ?></p>
                                    <p><strong><?= esc($outil['prix']) ?> €</strong></p>
                                    <a href="<?= base_url('/meteo/modifierOutil/' . $outil['id']) ?>">✏️ Modifier</a>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                                            
                       
                </div>
                </div>
            </div>
                    <a href="<?= base_url('/meteo/ajouterOutil') ?>" style="
                            display: inline-block;
                            margin-top: 20px;
                            padding: 10px 20px;
                            background-color: rgb(13, 112, 233);
                            color: white;
                            border-radius: 5px;
                            text-decoration: none;
                            font-weight: bold;
                        "> Ajouter un outil météo</a>
       

              
     
</main>

<?=$this->endSection()?>
