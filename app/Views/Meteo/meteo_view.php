<?=$this->extend('layout')?>

<?=$this->section('customtitle')?>
    Météo
<?=$this->endSection()?>

<?=$this->section('custommain')?>
    
    <main class="home__main">       
        <?php if($meteo): ?>
            <div>
                <h1 class="--translateFromLeft">Météo à <?= esc($meteo['ville']) ?></h1>
                <p>
                    <img src="https://openweathermap.org/img/wn/<?= esc($meteo['icone']) ?>@2x.png" alt="icone météo">
                    <?= ucfirst(esc($meteo['description'])) ?> - <?= esc($meteo['temperature']) ?> °C
                </p>
            </div>
         <?php else: ?>
            <div class="alert alert-warning text-center">
                Impossible de récupérer la météo pour <?= esc($meteo['ville']) ?>.
            </div>
        <?php endif ?>
    </main>

<?=$this->endSection()?>