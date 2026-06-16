<?php
include("../config/db.php");

error_reporting(E_ALL);
ini_set('display_errors', 1);

if(isset($_POST['submit'])){

    $nom = $_POST['nom'];
    $prenom = $_POST['prenom'];
    $telephone = $_POST['telephone'];
    $email = $_POST['email'];

    // 📷 gestion image
   $photo = $_FILES['photo']['name'];
$tmp = $_FILES['photo']['tmp_name'];

if(!empty($photo)){
    $extension = pathinfo($photo, PATHINFO_EXTENSION);
    $photo = time() . "." . $extension;

    move_uploaded_file($tmp, "../uploads/" . $photo);
}

    if(!empty($photo)){
        move_uploaded_file($tmp, "../uploads/" . $photo);
    }

    // 📥 insertion
    $sql = "INSERT INTO contacts(nom, prenom, telephone, email, photo)
            VALUES('$nom','$prenom','$telephone','$email','$photo')";

    if($conn->query($sql)){
        header("Location: index.php");
        exit();
    } else {
        echo "Erreur insertion";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Ajouter contact</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>
    <nav class="navbar navbar-dark bg-dark">
  <div class="container">
    <span class="navbar-brand mb-0 h1">📞 Répertoire</span>

    <div>
      <a href="index.php" class="btn btn-light btn-sm">Accueil</a>
      <a href="ajouter.php" class="btn btn-success btn-sm">+ Ajouter</a>
    </div>
  </div>
</nav>

<div class="container mt-5">

<h2>➕ Ajouter un contact</h2>

<form method="POST" enctype="multipart/form-data">

<div class="mb-3">
    <label>Nom</label>
    <input type="text" name="nom" class="form-control" required>
</div>

<div class="mb-3">
    <label>Prénom</label>
    <input type="text" name="prenom" class="form-control" required>
</div>

<div class="mb-3">
    <label>Téléphone</label>
    <input type="text" name="telephone" class="form-control" required>
</div>

<div class="mb-3">
    <label>Email</label>
    <input type="email" name="email" class="form-control" required>
</div>

<div class="mb-3">
    <label>Photo</label>
    <input type="file" name="photo" class="form-control">
</div>

<button type="submit" name="submit" class="btn btn-success">Ajouter</button>

<a href="index.php" class="btn btn-secondary">Retour</a>

</form>

</div>

</body>
</html>