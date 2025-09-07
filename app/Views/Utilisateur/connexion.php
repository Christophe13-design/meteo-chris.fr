<?= $this->extend('layouts/layout') ?>

<?= $this->section('customtitle') ?>
    Connexion
<?= $this->endSection() ?>

<?= $this->section('custommain') ?>

<style>
    main.auth__main {
        background-image: url("<?= base_url('img/backgrounds/fond-meteo.jpg') ?>"); /* Change le nom selon ton image */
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

    <div class="container">

        <h1>Connexion</h1>

        <?= form_open('connexion') ?>  
            <div class="mb-3">
                <label for="email" class="form-label">Email</label>
                <input type="text" name="email" id="email" class="form-control" placeholder="Entrer un email..." 
                value="<?= set_value("email")?>" required>
                <div class="text-danger"><?= validation_show_error("email") ?></div>
            </div>

            <div class="mb-3">
                <label for="mot_de_passe" class="form-label">Mot de passe</label>
                <input type="password" name="mot_de_passe" id="mot_de_passe" class="form-control" placeholder="Entrer un mot de passe..." 
                value="<?= set_value("mot_de_passe")?>" required>
                <div class="text-danger"><?= validation_show_error("mot_de_passe") ?></div>
            </div>

            <input type="submit" value="Se connecter" id="submit" class="btn btn-primary" style="width: 150px">
        <?= form_close() ?>

        <div class="text-center mt-3">
            <a href="<?=base_url("inscription")?>">S'inscrire</a>
        </div>
  
    </div>

</main>

<?= $this->endSection() ?>
