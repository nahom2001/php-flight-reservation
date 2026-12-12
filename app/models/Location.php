<?php 

class Location extends Model {
    public function getAll() {
        $result = $this->db->query("SELECT * FROM locations ORDER BY city ASC");
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public function findByID($id) {
        $query = "SELECT * FROM locations WHERE id = ? LIMIT 1";
        $statement = $this->db->prepare($query);
        $statement->bind_param("i", $id);
        $statement->execute();

        return $statement->get_result()->fetch_assoc();
    }

    public function create($city, $country, $airportCode) {
        $query = "INSERT INTO locations(city, country, airport_code)
                    VALUES (?, ?, ?)";
        $statement = $this->db->prepare($query);
        $statement->bind_param("sss", $city, $country, $airportCode);

        return $statement->execute();
    }
}