<?php 
    class User extends Model {
        public function findByEmail($email){
            $query = "SELECT * FROM users WHERE email = ? LIMIT 1";
            $statement = $this->db->prepare($query);
            $statement->bind_param("s", $email);
            $statement->execute();

            return $statement->get_result()->fetch_assoc();
        }

        public function create($name, $email, $password){
            $password = password_hash($password, PASSWORD_DEFAULT);
            $insertQuery = "INSERT INTO users (name, email, password) 
                            VALUES (?, ?, ?)";
            $statement = $this->db->prepare($insertQuery);
            $statement->bind_param("sss", $name, $email, $password);
            return $statement->execute();
        }
    }