<?php

namespace App\Interfaces;

interface DataRepository {

    public function getAll($table);

    public function save($data);

}