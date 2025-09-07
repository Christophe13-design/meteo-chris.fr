<?=$this->extend('layouts/layout')?>

<?=$this->section('customtitle')?>
    Inscription
<?=$this->endSection()?>

<?=$this->section('custommain')?>

    <main class="auth__main">

        <div class="container">

            <h1>Inscription</h1>

            <?= form_open('inscription') ?>  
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

                <div class="mb-3">
                    <label for="nom" class="form-label">Nom</label>
                    <input type="text" name="nom" id="noml" class="form-control" placeholder="Entrez votre nom..." 
                    value="<?= set_value("nom")?>" required>
                    <div class="text-danger"><?= validation_show_error("nom") ?></div>
                </div>

                <div class="mb-3">
                    <label for="ville" class="form-label">Ville</label>
                    <input type="text" name="ville" id="ville" class="form-control" placeholder="Entrez votre ville..." 
                    value="<?= set_value("ville")?>" required>
                    <div class="text-danger"><?= validation_show_error("ville") ?></div>
                </div>

                <input type="submit" value="S'inscrire" id="submit" class="btn btn-primary" style="width: 150px">
            <?= form_close() ?>

            <div class="text-center mt-3">
                <a href="<?=base_url("connexion")?>">Se connecter</a>
            </div>
      
        </div>

    </main>

<?=$this->endSection()?>
