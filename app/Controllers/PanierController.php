<?php

    namespace App\Controllers;

    use App\Models\OutilsModel;

    class PanierController extends BaseController
        {
            public function ajouter($id)
                {   
                    $model = new OutilsModel();
                    $outil = $model->find($id);

                   
                    if (!$outil) {
                        return redirect()->back()->with('error', 'Outil introuvable.');
                    }

                  
                    $panier = session()->get('panier') ?? [];

                    // Si déjà dans le panier, on incrémente
                    if (isset($panier[$id])) {
                        $panier[$id]['quantite']++;
                    } else {
                        $panier[$id] = [
                            'id' => $outil['id'],
                            'nom' => $outil['nom'],
                            'prix' => $outil['prix'],
                            'quantite' => 1
                        ];
                    }

                    session()->set('panier', $panier);

                    return redirect()->to('/panier')->with('success', 'Ajouté au panier');
                }

            public function voir()
                {
                    $panier = session()->get('panier') ?? [];
                    $total = 0;

                    foreach ($panier as $item) {
                        $total += $item['prix'] * $item['quantite'];
                    }

                    return view('Panier/voir', [
                        'panier' => $panier,
                        'total' => $total
                    ]);
                }

            public function supprimer($id)
                {
                    $panier = session()->get('panier') ?? [];

                    if (isset($panier[$id])) {
                        unset($panier[$id]);
                        session()->set('panier', $panier);
                    }

                    return redirect()->to('/panier');
                }

            public function validerCommande()
                {   
                   
                    if (!session()->has('id')) {
                        return redirect()->to('/connexion');
                    }

                    $panier = session()->get('panier') ?? [];

                    if (empty($panier)) {
                        return redirect()->to('/panier')->with('error', 'Votre panier est vide.');
                    }

                    $db = \Config\Database::connect();
                    $db->transStart();

                    // Enregistrer la commande
                    $builder = $db->table('commandes');
                    $builder->insert([
                        'id_utilisateur' => session('id'),
                        'date_commande' => date('Y-m-d H:i:s')
                    ]);
                    $commande_id = $db->insertID();

                    // Enregistrer les détails
                    $detailsBuilder = $db->table('commande_details');
                    foreach ($panier as $item) {
                        $detailsBuilder->insert([
                            'commande_id' => $commande_id,
                            'outil_id' => $item['id'],
                            'nom' => $item['nom'],
                            'prix' => $item['prix'],
                            'quantite' => $item['quantite']
                        ]);
                    }

                    $db->transComplete();

                    // Vider le panier
                    session()->remove('panier');

                    return redirect()->to('/panier')->with('success', 'Commande validée avec succès !');
                }

        }
