<?php 
    class Airline extends Model{
        public function getAll() {
            $result = $this->db->query("SELECT * FROM airlines ORDER BY name ASC"); 
            return $result->fetch_all(MYSQLI_ASSOC);
        }

        public function findById($id) { 
            $query = "SELECT * FROM airlines WHERE id = ? LIMIT 1";
            $statement = $this->db->prepare($query);
            $statement->bind_param("i", $id);
            $statement->execute();

            return $statement->get_result()->fetch_assoc();
        }

        public function create($name, $code) {
            $query = "INSERT INTO airlines (name, code)
                        VALUES(?, ?)";
            $statement = $this->db->prepare($query);
            $statement->bind_param("ss", $name, $code);

            return $statement->execute();
        }
    }