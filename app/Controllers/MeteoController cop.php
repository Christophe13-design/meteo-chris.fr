<?php

    namespace App\Controllers;
    use App\Models\OutilsModel;


    class MeteoController extends BaseController
    { 

        private $session_datas;
        private $session;
        private $client;
        private $apiKey;
        private $model;

        public function __construct()
        {
            $this->session = session();
            $this->client = service('curlrequest');
            //$this->apiKey = '6bb113a84fc19308bc390ded58dc1f0f';
            $this->apiKey = '014a2ef29ff909cb497ee3942acc627c';

           $this->session_datas = [
                'email' => $this->session->get('email'),
                'nom' => $this->session->get('nom'),
                'ville' => $this->session->get('ville')
            ];

        }
    // Affiche la carte météo France avec les emojis du temps qu'il fait dans les principales villes
         public function meteoFrance() : string 
            {
                 $data = [
                    'session' => $this->session_datas
                    ];
                return view('Meteo/meteo_france.php',$data);
            }

        public function meteoVille() : string 
            {
                 $data = [
                    'session' => $this->session_datas
                    ];
                return view('Meteo/meteo_ville.php',$data);
            }

             public function getMeteoVille()
                {
                     $ville = $this->request->getGet('ville');
                      $sessionDatas = [
                            'session' => $this->session_datas
                    ];

                    if (!$ville) {
                        return view('Meteo/erreur', ['message' => 'Aucune ville spécifiée.']);
                    }

                    $apiKey = '6dabb3501ea7f2327065ac497982817f'; // Remplace par ta vraie clé
                    $url = "https://api.openweathermap.org/data/2.5/weather?q=" . urlencode($ville) . "&appid=" . $apiKey . "&units=metric&lang=fr";

                    $response = @file_get_contents($url); // Le @ évite l'affichage brut d'erreurs

                    if (!$response) {
                        return view('Meteo/erreur', ['message' => 'Erreur de récupération de données météo.']);
                    }

                    $data = json_decode($response, true);

                    if (!isset($data['weather'])) {
                        return view('Meteo/erreur', ['message' => 'Ville non trouvée ou données indisponibles.']);
                    }

                    $sessionDatas['meteo'] = $data;
                    return view('Meteo/meteo_resultat',$sessionDatas);
                }

            // Affiche la page des outils météo

        public function outilsMeteo() : string 
            {
                 $data = [
                    'session' => $this->session_datas
                    ];
                return view('Meteo/outils_meteo.php',$data);
            }

      
             
        }
        

   
          
       
    
