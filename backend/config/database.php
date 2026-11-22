<?php
function connection(){
    // Match phpMyAdmin's MySQL host and avoid localhost resolving to IPv6 (::1).
    $host = "127.0.0.1";
    $username = "root";
    $password = "";
    $database = "dlms";

    $con = new mysqli($host, $username, $password, $database);

    if ($con->connect_error){
        die("Connection failed: " . $con->connect_error);
    }
    return $con;
}
?>
