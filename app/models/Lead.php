<?php
// app/models/Lead.php

class Lead {
    private $db;

    public function __construct() {
        // এখানে নিশ্চিত করুন আপনার core/Database.php ক্লাসটি সচল আছে
        $this->db = new Database(); 
    }

    // আপনার HomeController এই save মেথডটি কল করছে
    public function save($phone, $address) {
        $this->db->query("INSERT INTO leads (phone, address) VALUES (:phone, :address)");
        
        // ভ্যালু বাইন্ড করা (SQL Injection থেকে বাঁচতে)
        $this->db->bind(':phone', $phone);
        $this->db->bind(':address', $address);
        
        return $this->db->execute();
    }

    // অ্যাডমিন প্যানেলে দেখানোর জন্য এই মেথডটি লাগবে
    public function getAllLeads() {
        $this->db->query("SELECT * FROM leads ORDER BY created_at DESC");
        return $this->db->resultSet();
    }
}