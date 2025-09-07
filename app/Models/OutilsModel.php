<?php

namespace App\Models;

use CodeIgniter\Model;

class OutilsModel extends Model
    {
            protected $table = "outils_meteo";
            protected $primaryKey = "id";
            protected $useAutoIncrement = true;

            protected $allowedFields = ['nom', 'description', 'image','prix', 'stock','id_utilisateur', 'date_creation', 'date_modification'];

            protected $useTimestamps = true;
            protected $createdField = 'date_creation';
            protected $updatedField = 'date_modification';

            public function listAllOutils(int $userId): array
                {
                    return $this
                        ->select('id, nom, description, image, date_creation')
                        ->where('id_utilisateur', $userId)
                        ->orderBy('date_creation', 'DESC')
                        ->findAll();
                }

            public function addOutil(array $data): bool
                {
                    return $this->insert($data);
                }

            public function deleteOutil(int $id, int $userId): bool
                {
                    return $this->where(['id' => $id, 'id_utilisateur' => $userId])->delete();
                }
    }
