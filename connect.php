<?php
    try {
        $conn=mysqli_connect('localhost','root','','db_php_11_12');
        // echo 'success';
    } catch (Exception $th) {
        echo $th->getMessage();
    }