<?php
$conn = new mysqli("localhost", "root", "", "my_shop");
if ($conn->connect_error) die("Connexion échouée : " . $conn->connect_error);

if(isset($_GET['id'])) {
    $id = $_GET['id'];
    $conn->query("DELETE FROM clients WHERE id=$id");
}

header("Location: index.php");
exit;
?>
