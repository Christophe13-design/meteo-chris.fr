<?=$this->extend('layouts/layout')?>

<?=$this->section('customtitle')?>
    Meteo France
<?=$this->endSection()?>

<?=$this->section('custommain')?>

    <main class="home__main">

      <h1 class="--translateFromLeft">Meteo France</h1>

        <!DOCTYPE html>
          <html>
          <head>
              <meta charset="utf-8">
              <title>Carte Météo avec Émoticônes</title>
              <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
              <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
              <style>
                  #map {
                      height: 95vh;
                      width: 100%;
                  }
                  .emoji-marker {
                      font-size: 24px;
                  }
              </style>
          </head>
          <body>
              <h2 style="text-align: center;"></h2>
              <div id="map"></div>

              <script>
                  const map = L.map('map').setView([46.5, 2.5], 5); // Centré sur la France

                  L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
                      attribution: '© OpenStreetMap'
                  }).addTo(map);

                  const apiKey = '6dabb3501ea7f2327065ac497982817f'; // ← Remplace par ta clé OpenWeatherMap

                  // Exemple de villes (tu peux en ajouter autant que tu veux, y compris à l'international)
                  const villes = [
                      { nom: 'Paris', lat: 48.8566, lon: 2.3522 },
                      { nom: 'Marseille', lat: 43.2965, lon: 5.3698 },
                      { nom: 'Lyon', lat: 45.75, lon: 4.85 },
                      { nom: 'Toulouse', lat: 43.6, lon: 1.4333 },
                      { nom: "Nice", lat: 43.7034, lon: 7.2663 },
                      { nom: "Nantes", lat: 47.2184, lon: -1.5536 },
                      { nom: "Strasbourg", lat: 48.5734, lon: 7.7521 },
                      { nom: "Montpellier", lat: 43.6117, lon: 3.8777 },
                      { nom: "Bordeaux", lat: 44.8378, lon: -0.5792 },
                      { nom: "Lille", lat: 50.6292, lon: 3.0573 },
                      { nom: 'Tokyo', lat: 35.6895, lon: 139.6917 }
                  ];

                  function getEmoji(code) {
                      // https://openweathermap.org/weather-conditions
                      if (code >= 200 && code < 300) return "⛈️";        // Orage
                      if (code >= 300 && code < 400) return "🌦️";        // Bruine
                      if (code >= 500 && code < 600) return "🌧️";        // Pluie
                      if (code >= 600 && code < 700) return "❄️";        // Neige
                      if (code === 781) return "🌪️";                     // Tornade
                      if (code === 771) return "💨";                     // Rafales
                      if (code === 762) return "🌋";                     // Cendres volcaniques
                      if (code === 731 || code === 751 || code === 761) return "🌫️"; // Brouillard, sable
                      if (code === 800) return "☀️";                    // Clair
                      if (code === 801) return "🌤️";                   // Peu nuageux
                      if (code === 802) return "⛅";                    // Partiellement nuageux
                      if (code === 803 || code === 804) return "☁️";    // Très nuageux
                      return "❓";
                  }

                  villes.forEach(ville => {
                      const url = `https://api.openweathermap.org/data/2.5/weather?lat=${ville.lat}&lon=${ville.lon}&appid=${apiKey}&lang=fr&units=metric`;

                      fetch(url)
                          .then(res => res.json())
                          .then(data => {
                              const meteoCode = data.weather[0].id;
                              const meteoDesc = data.weather[0].description;
                              const temp = data.main.temp;
                              const emoji = getEmoji(meteoCode);

                              const popup = `<b>${ville.nom}</b><br>${emoji} ${meteoDesc}<br>🌡️ ${temp}°C`;

                              const icon = L.divIcon({
                                  className: 'emoji-marker',
                                  html: emoji
                              });

                              L.marker([ville.lat, ville.lon], { icon: icon })
                                  .addTo(map)
                                  .bindPopup(popup);
                          })
                          .catch(() => {
                              console.error("Erreur météo pour " + ville.nom);
                          });
                  });
              </script>
          </body>
          </html>

     

    </main>

<?=$this->endSection()?>