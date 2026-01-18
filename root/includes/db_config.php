

<?php
$host = "localhost";
$user = "root"; 
$pass = ""; 
$dbname = "restaurant_db";

// Samaynta xiriirka
$conn = new mysqli($host, $user, $pass, $dbname);

// Hubinta xiriirkaa
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// In lagu qori karo xarfaha caalamiga ah (sida Somaliga)
$conn->set_charset("utf8");
?>