<?= $this->extend('layouts/layout') ?>

<?= $this->section('customtitle') ?>
    Mon profil
<?= $this->endSection() ?>

<?= $this->section('custommain') ?>

<style>
    main.auth__main {
        background-image: url("<?= base_url('img/backgrounds/orage.jpg') ?>");
        background-size: cover;
        background-position: center;
        min-height: 100vh;
        padding: 40px;
        position: relative;
    }

    main.auth__main::before {
        content: '';
        position: absolute;
        inset: 0;
        background-color: rgba(0, 0, 0, 0.5); /* Voile sombre */
        z-index: 1;
    }

    .profil-wrapper {
        position: relative;
        z-index: 2;
        display: flex;
        gap: 30px;
        max-width: 1200px;
        margin: auto;
        flex-wrap: wrap;
    }

    .profil-infos, .profil-outils {
        background-color: rgba(255, 255, 255, 0.95);
        border-radius: 12px;
        padding: 30px;
        box-shadow: 0 4px 12px rgba(0,0,0,0.15);
    }

    .profil-infos {
        flex: 1 1 300px;
        min-width: 280px;
    }

    .profil-outils {
        flex: 2 1 600px;
        min-width: 300px;
    }

    .profil-outils h2 {
        margin-bottom: 20px;
        border-bottom: 1px solid #ccc;
        padding-bottom: 8px;
        color: #2c3e50;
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
        background: #fff;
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
        color: #2c3e50;
    }

    .outil-card a {
        color: #007bff;
        text-decoration: none;
        font-size: 0.9em;
    }

    .ajouter-btn {
        display: inline-block;
        margin-top: 30px;
        padding: 12px 25px;
        background-color: #0d70e9;
        color: white;
        border-radius: 6px;
        text-decoration: none;
        font-weight: bold;
    }
</style>

<main class="auth__main">
    <div class="profil-wrapper">

        <!-- Colonne gauche : Profil -->
        <div class="profil-infos">
            
            <?php if (!empty($session['photo_profil'])): ?>
                <img src="<?= base_url('uploads/profils/' . esc($session['photo_profil'])) ?>" alt="Photo de profil" style="width: 120px; height: 120px; border-radius: 50%; object-fit: cover; margin-bottom: 20px;">
            <?php else: ?>
                <img src="<?= base_url('img/default-user.png') ?>" alt="Photo par défaut" style="width: 120px; height: 120px; border-radius: 50%; object-fit: cover; margin-bottom: 20px;">
            <?php endif; ?>

            <h1>Mon profil</h1>
            <p><strong>Nom :</strong> <?= esc($session['nom']) ?></p>
            <p><strong>Email :</strong> <?= esc($session['email']) ?></p>
            <p><strong>Ville :</strong> <?= esc($session['ville']) ?></p>
        </div>

        <!-- Colonne droite : Outils -->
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

            <!-- Bouton Ajouter sous les outils -->
            <a href="<?= base_url('/meteo/ajouterOutil') ?>" class="ajouter-btn"> Ajouter un outil météo</a>
        </div>
    </div>
</main>

<?= $this->endSection() ?>
