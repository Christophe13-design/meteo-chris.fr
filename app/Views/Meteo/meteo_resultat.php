<?=$this->extend('layouts/layout')?>

<?=$this->section('customtitle')?>
    meteo resultat
<?=$this->endSection()?>

<?=$this->section('custommain')?>

    <main class="auth__main">

      <h1 class="--translateFromLeft">/</h1>

        <?php
            $condition = strtolower($meteo['weather'][0]['main']);

            // Icônes météo
            $emoticones = [
                'clear' => '☀️',
                'clouds' => '☁️',
                'rain' => '🌧️',
                'drizzle' => '🌦️',
                'thunderstorm' => '⛈️',
                'snow' => '❄️',
                'mist' => '🌫️',
                'fog' => '🌫️',
                'haze' => '🌁',
                'smoke' => '💨',
                'dust' => '🌪️',
                'sand' => '🌪️',
                'ash' => '🌋',
                'squall' => '🌬️',
                'tornado' => '🌪️'
            ];
            $icone = $emoticones[$condition] ?? '🌍';

            // Images de fond selon la météo
            $images = [
                'clear' => 'https://images.unsplash.com/photo-1502082553048-f009c37129b9', // soleil
                'clouds' => 'https://images.unsplash.com/photo-1527766833261-b09c3163a791',// nuages
                'rain' => 'https://images.unsplash.com/photos/CAxnf-NjBh4', // pluie
                'drizzle' => 'https://images.unsplash.com/photo-1542718618-9ebbb6b1a7f2', // bruine
                'thunderstorm' => 'https://images.unsplash.com/photo-1500674425229-f692875b0ab7', // orage
                'snow' => 'https://images.unsplash.com/photo-1608889176210-9c9e8df7f5c5', // neige
                'mist' => 'https://images.unsplash.com/photo-1483691278019-cb7253bee49f', // brouillard
                'fog' => 'https://images.unsplash.com/photo-1493463651204-0ed9b8f69aa8',
                'haze' => 'https://images.unsplash.com/photo-1470071459604-3b5ec3a7fe05',
                'tornado' => 'https://images.unsplash.com/photo-1593779823859-c21f8aefd8d0'
            ];
            $backgroundImage = $images[$condition] ?? 'https://images.unsplash.com/photo-1504384308090-c894fdcc538d';
        ?>

        <!DOCTYPE html>
        <html>
        <head>
            <title>Météo à <?= esc($meteo['name']) ?></title>
            <meta charset="utf-8">
            <style>
                body {
                    font-family: Arial, sans-serif;
                    text-align: center;
                    color: white;
                    background-image: url('<?= $backgroundImage ?>');
                    background-size: cover;
                    background-position: center;
                    background-repeat: no-repeat;
                    min-height: 100vh;
                }

                .overlay {
                    background-color: rgba(0, 0, 0, 0.6);
                    border-radius: 15px;
                    display: inline-block;
                    margin-top: 50px;
                }

                .meteo-icon {
                    font-size: 60px;
                    margin: 20px 0;
                }

                a {
                    color: #ffd700;
                    font-weight: bold;
                }
            </style>
        </head>
        <body>

            <div class="overlay">
                <h2>Météo à <?= esc($meteo['name']) ?> (<?= esc($meteo['sys']['country']) ?>)</h2>

                <div class="meteo-icon"><?= $icone ?></div>

                <p><strong>Condition :</strong> <?= esc($meteo['weather'][0]['description']) ?></p>
                <p><strong>Température :</strong> <?= esc($meteo['main']['temp']) ?> °C</p>
                <p><strong>Ressentie :</strong> <?= esc($meteo['main']['feels_like']) ?> °C</p>
                <p><strong>Vent :</strong> <?= esc($meteo['wind']['speed']) ?> km/h</p>
                <p><strong>Humidité :</strong> <?= esc($meteo['main']['humidity']) ?> %</p>

                <br>
                <a href="<?= site_url('meteo-ville') ?>">🔙 Rechercher une autre ville</a>
            </div>

        </body>
        </html>



    </main>

<?=$this->endSection()?>