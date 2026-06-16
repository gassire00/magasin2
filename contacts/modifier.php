<?php
include("../config/db.php");

error_reporting(E_ALL);
ini_set('display_errors', 1);

// récupérer ID
$id = $_GET['id'];

// récupérer contact
$result = $conn->query("SELECT * FROM contacts WHERE id=$id");
$data = $result->fetch_assoc();

// update
if(isset($_POST['submit'])){

    $nom = $_POST['nom'];
    $prenom = $_POST['prenom'];
    $telephone = $_POST['telephone'];
    $email = $_POST['email'];

    // image
    $photo = $data['photo'];

    if(!empty($_FILES['photo']['name'])){
        $photo = $_FILES['photo']['name'];
        move_uploaded_file($_FILES['photo']['tmp_name'], "../uploads/".$photo);
    }

    $sql = "UPDATE contacts SET
            nom='$nom',
            prenom='$prenom',
            telephone='$telephone',
            email='$email',
            photo='$photo'
            WHERE id=$id";

    if($conn->query($sql)){
        header("Location: index.php");
        exit();
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Modifier contact</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

<div class="container mt-5">

<h2>✏️ Modifier contact</h2>

<form method="POST" enctype="multipart/form-data">

<div class="mb-3">
    <label>Nom</label>
    <input type="text" name="nom" class="form-control" value="<?= $data['nom'] ?>" required>
</div>

<div class="mb-3">
    <label>Prénom</label>
    <input type="text" name="prenom" class="form-control" value="<?= $data['prenom'] ?>" required>
</div>

<div class="mb-3">
    <label>Téléphone</label>
    <input type="text" name="telephone" class="form-control" value="<?= $data['telephone'] ?>" required>
</div>

<div class="mb-3">
    <label>Email</label>
    <input type="email" name="email" class="form-control" value="<?= $data['email'] ?>" required>
</div>

<div class="mb-3">
    <label>Photo actuelle</label><br>
    <img src="../uploads/<?= $data['photo'] ?>" width="80">
</div>

<div class="mb-3">
    <label>Nouvelle photo</label>
    <input type="file" name="photo" class="form-control">
</div>

<button type="submit" name="submit" class="btn btn-warning">Modifier</button>

<a href="index.php" class="btn btn-secondary">Retour</a>

</form>

</div>

</body>
</html>