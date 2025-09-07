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

       public function outilsMeteo()
            {    
                 $data = [
                    'session' => $this->session_datas
                    ];
                if (!session()->has('id')) 
                    {
                    return redirect()->to('/connexion');
                }

                $model = new \App\Models\OutilsModel();
                $userId = session('id');

                $outils = $model->where('id_utilisateur', $userId)->findAll();

                return view('Meteo/outils_meteo', [
                    'outils' => $outils,
                    'session' => session()->get(),
                    'validation' => \Config\Services::validation()
                ]);
                

      
             
        }

        public function ajouterOutil()
            {   
                 $data = [
                    'session' => $this->session_datas
                    ];
                 // Vérifie si l'utilisateur est connecté (sinon, redirection)
                if (!session()->has('id')) {
                    return redirect()->to('/connexion');
                }

                // Règles de validation du formulaire
                $validationRules = [
                    'nom'        => 'required|max_length[100]',
                    'description'=> 'required',
                    'image'      => 'uploaded[image]|mime_in[image,image/jpg,image/jpeg,image/png]|max_size[image,2048]'
                ];

                 // Si les données ne sont pas valides, on renvoie en arrière avec les erreurs
                if (!$this->validate($validationRules)) {
                    return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
                }

                $image = $this->request->getFile('image');
                $imageName = $image->getRandomName();
                $image->move(ROOTPATH . 'public/uploads', $imageName);

                $model = new OutilsModel();
                $model->addOutil([
                    'nom'           => $this->request->getPost('nom'),
                    'description'   => $this->request->getPost('description'),
                    'prix'          => $this->request->getPost('prix'),
                    'stock'         => $this->request->getPost('stock'),
                    'image'         => $imageName,
                    'id_utilisateur'=> session('id')
                ]);

                return redirect()->to('/meteo/outilsMeteo');
            }

    public function supprimerOutil($id)
        {   
             $data = [
                    'session' => $this->session_datas
                    ];
            if (!session()->has('id')) {
                return redirect()->to('/connexion');
            }

            $model = new OutilsModel();
            $model->deleteOutil($id, session('id'));

            return redirect()->to('/meteo/outilsMeteo');
        }
        
        public function acheter($id)
            {   
                $data = [
                    'session' => $this->session_datas
                    ];
                if (!session()->has('id')) {
                    return redirect()->to('/connexion');
                }

                $model = new \App\Models\OutilsModel();
                $outil = $model->find($id);

                if ($outil && $outil['stock'] > 0) {
                    $nouveauStock = $outil['stock'] - 1;
                    $model->update($id, ['stock' => $nouveauStock]);

                    return redirect()->to('/meteo/outilsMeteo')->with('success', 'Merci pour votre achat !');
                }


                return redirect()->to('/meteo/outilsMeteo')->with('error', 'Article indisponible');
            }

                // Affiche le formulaire de modification pré-rempli
            public function modifierOutil($id)
                {   
                    $data = [
                    'session' => $this->session_datas
                    ];
                    if (!session()->has('id')) {
                        return redirect()->to('/connexion');
                    }

                    $model = new \App\Models\OutilsModel();
                    $outil = $model->find($id);

                    // Vérifie que l’outil existe et appartient à l’utilisateur connecté
                    if (!$outil || $outil['id_utilisateur'] != session('id')) {
                        return redirect()->to('/meteo/outilsMeteo')->with('error', "Outil introuvable ou accès refusé.");
                    }

                    return view('Meteo/modifier_outil', [
                        'outil' => $outil,
                        'validation' => \Config\Services::validation()
                    ]);
                }

            // Traite la modification du formulaire
            public function validerModificationOutil($id)
                {   
                    $data = [
                    'session' => $this->session_datas
                    ];
                    if (!session()->has('id')) {
                        return redirect()->to('/connexion');
                    }

                    $model = new \App\Models\OutilsModel();
                    $outil = $model->find($id);

                    if (!$outil || $outil['id_utilisateur'] != session('id')) {
                        return redirect()->to('/meteo/outilsMeteo')->with('error', "Modification non autorisée.");
                    }

                    $rules = [
                        'nom'        => 'required|max_length[100]',
                        'description'=> 'required',
                        'prix'       => 'required|decimal',
                        'stock'      => 'required|integer'
                    ];

                    // Si une nouvelle image est envoyée, on ajoute la validation
                    if ($this->request->getFile('image')->isValid()) {
                        $rules['image'] = 'uploaded[image]|mime_in[image,image/jpg,image/jpeg,image/png]|max_size[image,2048]';
                    }

                    if (!$this->validate($rules)) {
                        return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
                    }

                    $data = [
                        'nom'        => $this->request->getPost('nom'),
                        'description'=> $this->request->getPost('description'),
                        'prix'       => $this->request->getPost('prix'),
                        'stock'      => $this->request->getPost('stock')
                    ];

                    // S'il y a une nouvelle image
                    $image = $this->request->getFile('image');
                    if ($image && $image->isValid()) {
                        $imageName = $image->getRandomName();
                        $image->move(ROOTPATH . 'public/uploads', $imageName);
                        $data['image'] = $imageName;
                    }

                    $model->update($id, $data);

                    return redirect()->to('/meteo/outilsMeteo')->with('success', 'Outil mis à jour avec succès.');
                }

            public function formulaireAjout()
                {   
                    $data = [
                    'session' => $this->session_datas
                    ];
                    if (!session()->has('id')) {
                        return redirect()->to('/connexion');
                    }

                    return view('Meteo/ajouter_outil', [
                        'session' => session()->get(),
                        'validation' => \Config\Services::validation()
                    ]);
                }



    }

   
          
       
    
