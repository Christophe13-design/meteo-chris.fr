<?=$this->extend('layouts/layout')?>

<?=$this->section('customtitle')?>
    Acceuil
<?=$this->endSection()?>

<?=$this->section('custommain')?>

    <main class="home__main">

      <h1 class="--translateFromLeft">Accueil</h1>
      <h2 class="--translateFromLeft"><?= isset($session['nom']) ? 'Bonjour ' . $session['nom'] : '' ?></h2>

    </main>

<?=$this->endSection()?>