<?php

class AuthModel {
    private $db;

    public function __construct() {
        $database = new Database();
        $this->db = $database->getConnection();
    }

    // Find staff account using Staff ID
    public function findByStaffNum($staff_num) {

        $sql = "SELECT fld_staff_num,
                       fld_staff_name,
                       fld_staff_email,
                       fld_staff_password,
                       fld_staff_role
                FROM tbl_staffs_a223784
                WHERE fld_staff_num = :staff_num";

        $stmt = $this->db->prepare($sql);

        $stmt->bindValue(
            ':staff_num',
            $staff_num,
            PDO::PARAM_STR
        );

        $stmt->execute();

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
}

?>
