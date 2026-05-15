<?php

namespace App\Models;

use CodeIgniter\Model;
class ApiModel extends Model
{
    protected $table = 'mem_h_member';  // ชื่อตาราง
    protected $primaryKey = 'mem_id';        // คีย์หลักของตาราง

    public function getAll(){
        $query = $this->db->query("SELECT  top 1000 * FROM mem_h_member");
        return $query->getResult(); // แปลงผลลัพธ์เป็น array
    }
    

    public function getById($id){
    if (empty($id)) {
        log_message('error', 'memid is empty');
        return null;
    }

    try {
        return $this->db->table($this->table)
                        ->where('mem_id', $id)
                        ->get()
                        ->getRow();
    } catch (\Exception $e) {
        log_message('error', '[ApiModel::getById] Error: ' . $e->getMessage());
        return null;
    }
}


    // public function insertData($data)
    // {
    //     $sql = "INSERT INTO user_api (firstname, lastname, email) VALUES (?, ?, ?)";
    //     return $this->db->query($sql, [$data['firstname'], $data['lastname'], $data['email']]);
    // }


  
    // public function updateData($id, $data)
    // {
    //     $sql = "UPDATE user_api SET firstname = ?, lastname = ?, email = ? WHERE id = ?";
    //     return $this->db->query($sql, [$data['firstname'], $data['lastname'], $data['email'], $id]);
    // }
    


    // public function deleteData($id)
    // {
    //     return $this->db->query("DELETE FROM user_api WHERE id = ?", [$id]);
    // }
}    
