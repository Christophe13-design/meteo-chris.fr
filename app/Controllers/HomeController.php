<?php

    namespace App\Controllers;

    class HomeController extends BaseController
        { 

            private $session_datas;
            private $session;


            public function __construct()
            {
                $this->session = session();

                $this->session_datas = [
                    'email' => $this->session->get('email'),
                    'nom' => $this->session->get('nom'),
                    'ville' => $this->session->get('ville')
                ];
            }


            public function index(): string
            {
                $data = [
                    'session' => $this->session_datas
                ];

                return view('Home/home', $data);
            }

        }
