<?php 
    class Fare extends Model{
        public function getAll() {
            $result = $this->db->query("select * from fares order by price asc"); 
            return $result->fetch_all(MYSQLI_ASSOC);
        }

        public function findById($id) { 
            $query = "select * from fares where id = ? limit 1";
            $statement = $this->db->prepare($query);
            $statement->bind_param("i", $id);
            $statement->execute();

            return $statement->get_result()->fetch_assoc();
        }

        public function create($airlineId, $originId, $destinationId, $price) {
            $query = "insert into fares (airline_id, origin_id, destination_id, price)
                        values(?, ?, ?, ?)";
            $statement = $this->db->prepare($query);
            $statement->bind_param("iiid", $airlineId, $originId, $destinationId, $price) ;

            return $statement->execute();
        }
    }