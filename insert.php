<?php
require 'conn.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!is_dir('images')) {
        mkdir('images', 0777, true);
    }
    $name   = $_POST['name'];
    $gender = $_POST['gender'];
    $file     = time() . '_' . $_FILES['image']['name'];
    $tmp_name = $_FILES['image']['tmp_name'];
    move_uploaded_file($tmp_name, "images/$file");
    $sql = "INSERT INTO tbl_student (name, gender, profile)
            VALUES ('$name', '$gender', '$file')";
    $conn->query($sql);
    $select_id = "select id from tbl_student order by id desc Limit 1";  //order by id desc Limit 1 yk ah jong kory
    $ex= $conn->query($select_id);
    $row =mysqli_fetch_assoc($ex);
    echo $row['id'];

}
