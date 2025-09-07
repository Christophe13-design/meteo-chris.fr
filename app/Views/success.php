<?=$this->extend('layouts/layout')?>

<?=$this->section('customcss')?>
    <link rel="stylesheet" href="<?= base_url('css/style.css')?>">
<?=$this->endSection()?>

<?=$this->section('custommain')?>

    <main class="auth__main">

        <div>
            <div class="alert alert-secondary" role="alert"><?= $text ?></div>
            <div class="text-center"><a href="<?= $link ?>">Retour</a></div>
        </div>

    </main>

<?=$this->endSection()?>