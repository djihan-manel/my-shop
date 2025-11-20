<?php
$conn = new mysqli("localhost", "root", "", "my_shop");
if ($conn->connect_error) die("Connexion échouée : " . $conn->connect_error);

if(!isset($_GET['id'])) {
    header("Location: index.php");
    exit;
}

$id = $_GET['id'];
$row = $conn->query("SELECT * FROM clients WHERE id=$id")->fetch_assoc();
if(!$row) {
    header("Location: index.php");
    exit;
}

$error = "";
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $address = $_POST['address'];

    if(empty($name) || empty($email) || empty($phone) || empty($address)){
        $error = "Tous les champs sont obligatoires";
    } else {
        $conn->query("UPDATE clients SET name='$name', email='$email', phone='$phone', address='$address' WHERE id=$id");
        header("Location: index.php");
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>Modifier un client</title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
</head>
<body>
<div class="container mt-5">
    <h2>Modifier les informations du client</h2>
    <?php if($error) echo "<div class='alert alert-danger'>$error</div>"; ?>
    <form method="post">
        <div class="mb-3">
            <label>Nom :</label>
            <input type="text" name="name" class="form-control" value="<?= $row['name'] ?>">
        </div>
        <div class="mb-3">
            <label>Email :</label>
            <input type="email" name="email" class="form-control" value="<?= $row['email'] ?>">
        </div>
        <div class="mb-3">
            <label>Téléphone :</label>
            <input type="text" name="phone" class="form-control" value="<?= $row['phone'] ?>">
        </div>
        <div class="mb-3">
            <label>Adresse :</label>
            <input type="text" name="address" class="form-control" value="<?= $row['address'] ?>">
        </div>
        <button class="btn btn-primary" type="submit" name="update">Enregistrer</button>
        <a class="btn btn-secondary" href="index.php">Annuler</a>
    </form>
</div>
</body>
</html>

