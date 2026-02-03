<?php
 require 'conn.php';
 if (isset($_POST['update'])){
    $id    = $_POST['id'];
    $name  = $_POST['name'];
    $gender   = $_POST['gender'];

    if (!empty($_FILES['image']['name'])) {
        $file     = $_FILES['image']['name'];
        $tmp_name = $_FILES['image']['tmp_name'];
        $path     = 'images/' . $file;
        move_uploaded_file($tmp_name, $path);
        $update = "UPDATE tbl_student SET
            name='$name', gender='$gender', profile='$file' WHERE id=$id";
    } else {
        $update = "UPDATE tbl_student SET 
            name='$name', gender='$gender' WHERE id=$id";
    }
    if($conn->query($update)){
        header('location: table.php');
    }
}
?>