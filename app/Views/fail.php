<?=$this->extend('layouts/layout')?>

<?=$this->section('customcss')?>
    <link rel="stylesheet" href="<?= base_url('css/style.css')?>">
<?=$this->endSection()?>

<?=$this->section('custommain')?>

    <main class="auth__main">

        <div>
            <div class="alert alert-danger" role="alert">Cette opération a échouée</div>
            <div class="text-center"><a href="<?= base_url('/')?>">Retour à la page d'accueil</a></div>
        </div>

    </main>

<?=$this->endSection()?>