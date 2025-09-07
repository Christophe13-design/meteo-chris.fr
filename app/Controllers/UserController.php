<?php

    namespace App\Controllers;
    use App\Models\UserModel;

    class UserController extends BaseController
    {
        
        private $session_datas;
        private $session;
        private $userModel;

        public function __construct()
        {
            $this->session = session();
            $this->userModel = model('UserModel');

           $this->session_datas = [
                'email' => $this->session->get('email'),
                'nom' => $this->session->get('nom'),
                'ville' => $this->session->get('ville')
            ];

            helper('form');
        }


        public function inscription() : string
        {
            $data = [
                'session' => $this->session_datas
            ];

            if(!$this->request->is('post'))
            {
                return view('Utilisateur/inscription', $data);
            }
            else
            {

                $rules = [

                    "email" =>  [
                                "label" => "email",
                                "rules" => "valid_email|required|is_unique[utilisateur.email]" ,
                                "errors" => [
                                    "valid_email" => "format email requis" ,
                                    "is_unique" => "cet email existe deja" ,
                                    "required" => "email obligatoire"
                                ]
                    ], 

                    "mot_de_passe" => [
                                "label" => "mot_de_passe",
                                "rules" => "min_length[8]|max_length[50]|required" ,
                                "errors" => [
                                    "min_length" => "mot de passe trop court" ,
                                    "max_length" => "mot de passe trop long" ,
                                    "required" => "mot de passe obligatoire"
                                ]
                    ],

                    "nom" => [
                                "label" => "nom",
                                "rules" => "min_length[3]|max_length[50]|required" ,
                                "errors" => [
                                    "min_length" => "nom trop court" ,
                                    "max_length" => "nom trop long" ,
                                    "required" => "nom obligatoire"
                                ]
                    ],

                    "ville" => [
                                "label" => "ville",
                                "rules" => "min_length[3]|max_length[50]|required" ,
                                "errors" => [
                                    "min_length" => "nom trop court" ,
                                    "max_length" => "nom trop long" ,
                                    "required" => "ville obligatoire"
                                ]
                    ]

                ];

                if(!$this->validate($rules))
                {
                    
                    return view('Utilisateur/inscription', $data);
                }
                else
                {
                    $email = $this->request->getPostGet('email');
                    $motDePasse = $this->request->getPost('mot_de_passe');
                    $nom = $this->request->getPost('nom'); 
                    $ville = $this->request->getPost('ville');

                    $datas = [
                        "email" => $email,
                        "mot_de_passe" => password_hash($motDePasse ,PASSWORD_DEFAULT),
                        'nom' => $nom,
                        'ville' => $ville  
                    ];

                    if($this->userModel->addUser($datas))
                    {

                        $data['text'] = 'Inscription réussie';
                        $data['link'] = base_url('connexion');
                        
                        return view('success', $data);
                    }
                    else
                    {
                        return view('Utilisateur/inscription', $data);
                    }
                }
            }

        }


        public function connexion() : string
        {

            $data = [
                'session' => $this->session_datas
            ];

            if(!$this->request->is('post'))
            {
                return view('Utilisateur/connexion', $data);
            }
            else
            {

                $rules = [

                    "email" =>  [
                                "label" => "email",
                                "rules" => "valid_email|required" ,
                                "errors" => [
                                    "valid_email" => "format email requis" ,
                                    "required" => "email obligatoire"
                                ]
                    ], 

                    "mot_de_passe" => [
                                "label" => "mot_de_passe",
                                "rules" => "min_length[8]|max_length[50]|required" ,
                                "errors" => [
                                    "min_length" => "mot de passe trop court" ,
                                    "max_length" => "mot de passe trop long" ,
                                    "required" => "mot de passe obligatoire"
                                ]
                    ],

                ];

                if(!$this->validate($rules))
                {
                    
                    return view('Utilisateur/connexion', $data);
                }
                else
                {
                    $email = $this->request->getPostGet('email');
                    $motDePasse = $this->request->getPost('mot_de_passe');
                    $user = $this->userModel->searchUser($email); 

                    if($user){

                        if(password_verify($motDePasse, $user->mot_de_passe)){
                            
                            $datas = [
                                "id" => $user->id,
                                "email" => $user->email,
                                'nom' => $user->nom,
                                'ville' => $user->ville
                            ];

                            $this->session->set($datas);

                            $successDatas = [
                                'session' => $datas,
                                'text' => 'Connexion réussie',
                                'link' => base_url('/')
                            ];

                            return view('success', $successDatas);
                        }
                        else{

                            $data = [
                                'session' => $this->session->get(),
                                'text' => 'Mauvais mot de passe',
                                'link' => base_url('connexion')
                            ];

                            return view('fail', $data);

                        }
                        
                    }
                    else{

                            $data = [
                                'session' => $this->session->get(),
                                'text' => 'Utilisateur innexistant',
                                'link' => base_url('connexion')
                            ];

                            return view('fail', $data);
                    }
                }
            }

        }


        public function deconnexion() : string
        {
            $this->session->destroy();
            $this->session->close();

            $data = [
                'text' => 'Déconnexion réussie',
                'link' => base_url('/')
            ];
            
            return view('success', $data);
        }

     public function profil(): string
            {
                $data = [
                    'session' => $this->session_datas
                ];

                return view('Utilisateur/mon_profil', $data);
            }

        public function monProfil()
            {
                if (!session()->has('id')) {
                    return redirect()->to('/connexion');
                }

                $model = new \App\Models\OutilsModel();
                $outils = $model->where('id_utilisateur', session('id'))->findAll();

                return view('Utilisateur/mon_profil', [
                    'session' => session()->get(),
                    'outils' => $outils
                ]);
            }



        

    }
