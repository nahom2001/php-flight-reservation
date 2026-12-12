<?php      

    class Database {
        private static $connection = null;
        public static function getConnection() {
            if(self::$connection === null){
                #database connection
                self::$connection = new mysqli(SERVER, USERNAME, PASSWORD, DB_NAME);
                if(self::$connection->connect_error) {
                    die("connection error" . self::$connection->connect_error);
                }
            self::$connection->set_charset("utf8mb4");
            }
            return self::$connection;
        }
    }