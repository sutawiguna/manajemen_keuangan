<?php

namespace App\Models;

class Transaksi extends BaseModel {

    public function save($data){

        $sql = "INSERT INTO transaksi 
                (tgl_transaksi, jenis_transaksi, nominal, deskripsi, id_pengguna)
                VALUES (?, ?, ?, ?, ?)";

        $stmt = $this->conn->prepare($sql);

        $stmt->bind_param(
            "ssdsi",
            $data['tanggal'],
            $data['kategori'],
            $data['jumlah'],
            $data['keterangan'],
            $_SESSION['user_id']
        );

        return $stmt->execute();
    }

}