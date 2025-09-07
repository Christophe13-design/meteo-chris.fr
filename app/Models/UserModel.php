<?php

    namespace App\Models;
    use CodeIgniter\Model;

    class UserModel extends Model{

        protected $table = 'utilisateur';
        protected $primaryKey = 'id';
        protected $userEmail = 'email';
        protected $userPassword = 'mot_de_passe';
        protected $nom = 'nom';
        protected $ville = 'ville';
   
        protected $useAutoIncrement = true;
        protected $allowedFields = ['id', 'email', 'mot_de_passe', 'nom', 'ville'];
        

        public function getOneUser(int $id) : mixed{

            return $this->where('id', $id)->get()->getRow();

        }

        public function addUser(array $datas) : bool{

            return $this->insert($datas);

        }

        public function updateUser(int $id, array $data) : bool{

            return $this->update($id, $data);

        }

        public function deleteUser(int $id) : bool{

            return $this->delete($id);

        }
        
        public function searchUser(string $email) : mixed {

            return $this->select('id, email, mot_de_passe, nom, ville')->where('email', $email)->get()->getRow();

        }    

    }