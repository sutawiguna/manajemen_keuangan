<?php

namespace App\Models;

use App\Interfaces\DataRepository;

class BaseModel implements DataRepository {

    protected $conn;

    public function __construct($connection)
    {
        $this->conn = $connection;
    }

    public function getAll($table)
    {
        $query = "SELECT * FROM $table";
        $result = mysqli_query($this->conn, $query);

        $data = [];

        while($row = mysqli_fetch_assoc($result)){
            $data[] = $row;
        }

        return $data;
    }

    public function save($data)
    {
        return false;
    }
}