<?php
$conn = new mysqli("localhost", "root", "", "my_shop");
if ($conn->connect_error) die("Connexion échouée : " . $conn->connect_error);

$error = "";
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $address = $_POST['address'];

    if(empty($name) || empty($email) || empty($phone) || empty($address)){
        $error = "Tous les champs sont obligatoires";
    } else {
        $conn->query("INSERT INTO clients(name,email,phone,address)
                      VALUES('$name','$email','$phone','$address')");
        header("Location: index.php");
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>Ajouter un client</title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
</head>
<body>
<div class="container mt-5">
    <h2>Ajouter un nouveau client</h2>
    <?php if($error) echo "<div class='alert alert-danger'>$error</div>"; ?>
    <form method="post">
        <div class="mb-3">
            <label>Nom :</label>
            <input type="text" name="name" class="form-control">
        </div>
        <div class="mb-3">
            <label>Email :</label>
            <input type="email" name="email" class="form-control">
        </div>
        <div class="mb-3">
            <label>Téléphone :</label>
            <input type="text" name="phone" class="form-control">
        </div>
        <div class="mb-3">
            <label>Adresse :</label>
            <input type="text" name="address" class="form-control">
        </div>
        <button class="btn btn-success" type="submit">Ajouter</button>
        <a class="btn btn-secondary" href="index.php">Annuler</a>
    </form>
</div>
</body>
</html>

