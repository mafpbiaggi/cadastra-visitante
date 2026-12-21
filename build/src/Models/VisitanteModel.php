<?php

namespace App\Models;

use PDOException;

class VisitanteModel {

    private $conn;

    public function __construct($conn)
    {
        $this->conn = $conn;
    }

    public function addVisitante(array $data)
    {
        try {

            $stmt = $this->conn->prepare("INSERT INTO visitors (visit_date, name, age, email, phone, attends_church,
                                    prayer_request, referral_source, referral_source_other, referral_source_social_media, record_source, created_at, updated_at) VALUES (:visit_date, :name, :age, :email,
                                    :phone, :attends_church, :prayer_request, :referral_source, :referral_source_other, :referral_source_social_media, 2, NOW(), NOW())");
            
            $stmt->bindValue(':visit_date', $data['visit_date']);
            $stmt->bindValue(':name', $data['name']);
            $stmt->bindValue(':age', $data['age']);
            $stmt->bindValue(':email', $data['email']);
            $stmt->bindValue(':phone', $data['phone']);
            $stmt->bindValue(':attends_church', $data['attends_church']);
            $stmt->bindValue(':prayer_request', $data['prayer_request']);
            $stmt->bindValue(':referral_source', $data['referral_source']);
            $stmt->bindValue(':referral_source_other', $data['referral_source_other']);
            $stmt->bindValue(':referral_source_social_media', $data['referral_source_social_media']);
            $stmt->execute();

            return true;
     
        } catch (PDOException $e) {

            error_log($e->getMessage());

            return false;
        }
    }
}
