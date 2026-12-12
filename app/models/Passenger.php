<?php 
    class Passenger extends Model{
        public function getAll() {
            $result = $this->db->query("SELECT * from passengers order by passenger_first_name asc"); 
            return $result->fetch_all(MYSQLI_ASSOC);
        }

        public function findById($id) { 
            $query = "SELECT * from passengers WHERE id = ? LIMIT 1";
            $statement = $this->db->prepare($query);
            $statement->bind_param("i", $id);
            $statement->execute();

            return $statement->get_result()->fetch_assoc();
        }

        public function create($passengerTitle, $passengerFirstName, $passengerLastName, 
                                    $contactTitle, $contactFirstName, $contactLastName, $contactEmail) {
            $query = "INSERT INTO passengers (passenger_title, passenger_first_name, passenger_last_name, 
                                            contact_title, contact_first_name, contact_last_name, contact_email)
                                        VALUES(?, ?, ?, ?, ?, ?, ?)";
            $statement = $this->db->prepare($query);
            $statement->bind_param("sssssss", $passengerTitle, $passengerFirstName, $passengerLastName, 
                                        $contactTitle, $contactFirstName, $contactLastName, $contactEmail);
            return $statement->execute();
        }
    }