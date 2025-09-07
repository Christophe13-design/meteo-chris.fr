<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?=$this->renderSection('metadescription')?>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <?=$this->renderSection('customcss')?>
    <link rel="stylesheet" href="<?= base_url('css/style.css') ?>">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <title><?=$this->renderSection('customtitle')?></title>
</head>
<body>
    
    <header>
        
        <nav class="navbar navbar-expand-lg navbar-light justify-content-between" style ="position: fixed; width: 100%; z-index: 1000;">

            <a class="navbar-brand p-3" href="<?= base_url('/') ?>"><img src="<?= base_url('img/icons/meteo-france.png') ?>" alt="meteo france"></a>
        
            <ul class="navbar-nav"> 

                <li class="nav-item p-2">
                    <a class="nav-link" href="<?= base_url('/') ?>">Acceuil</a>
                </li>

                <li class="nav-item dropdown p-2">
                    <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">Prévision</a>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="<?= base_url('meteo-france') ?>">Météo France</a></li>
                        <li><a class="dropdown-item" href="<?= base_url('meteo-ville') ?>">Méteo Ville</a></li>
                        <li><a class="dropdown-item" href="<?= base_url('outils-meteo') ?>">Outils Météorologiques</a></li>
                    </ul>
                </li>
                
                <li class="nav-item p-2">
                    <a class="nav-link" href="<?= base_url('nos-services') ?>">Nos services</a>
                </li>
                
                <?php if(isset($session['email'])) : ?>
                    <li class="nav-item p-2">
                        <a class="nav-link" href="<?= base_url('deconnexion') ?>">Se déconnecter</a>
                    </li>
                     <li class="nav-item p-2">
                         <a class="nav-link" href="<?= base_url('mon-profil') ?>">Mon profil</a>
                    </li>
                <?php else : ?>
                    <li class="nav-item p-2">
                        <a class="nav-link" href="<?= base_url('connexion') ?>">Se connecter</a>
                    </li>
                <?php endif ?>
            </ul>

        </nav>

    </header>