<?php
include("../config/db.php");

error_reporting(E_ALL);
ini_set('display_errors', 1);

// 🔍 recherche
$search = isset($_GET['search']) ? $_GET['search'] : "";

// 📄 pagination
$limit = 5;
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
if($page < 1) $page = 1;

$start = ($page - 1) * $limit;

// 📊 requête contacts (avec recherche + pagination)
$sql = "SELECT * FROM contacts 
        WHERE nom LIKE '%$search%' 
        OR prenom LIKE '%$search%'
        ORDER BY id DESC
        LIMIT $start, $limit";

$result = $conn->query($sql);

// 📊 total pages
$totalSql = $conn->query("SELECT COUNT(*) as total FROM contacts 
                          WHERE nom LIKE '%$search%' 
                          OR prenom LIKE '%$search%'");

$total = $totalSql->fetch_assoc()['total'];
$pages = max(1, ceil($total / $limit));
?>

<!DOCTYPE html>
<html>
<head>
    <title>Répertoire</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>
    <nav class="navbar navbar-dark bg-dark">
  <div class="container">
    <span class="navbar-brand mb-0 h1">📞 Répertoire</span>

    <div>
     <a href="/index.php" class="btn btn-success btn-sm">Accueil</a>
<a href="ajouter.php" class="btn btn-success btn-sm">+ Ajouter</a>
    </div>
  </div>
</nav>

<div class="container mt-4">

<h2>📞 Répertoire téléphonique</h2>

<!-- 🔍 SEARCH -->
<form method="GET" class="mb-3">
    <input type="text" name="search" class="form-control"
           placeholder="Rechercher un contact..."
           value="<?= htmlspecialchars($search) ?>">
</form>

<a href="ajouter.php" class="btn btn-primary mb-3">+ Ajouter contact</a>

<!-- 📋 TABLE -->
<table class="table table-bordered table-hover">
    <thead class="table-dark">
        <tr>
            <th>Photo</th>
            <th>Nom</th>
            <th>Prénom</th>
            <th>Téléphone</th>
            <th>Email</th>
            <th>Action</th>
        </tr>
    </thead>

    <tbody>

    <?php if($result && $result->num_rows > 0): ?>

        <?php while($row = $result->fetch_assoc()): ?>
        <tr>
            <td>
                <img src="../uploads/<?= $row['photo'] ?>" width="50" height="50" style="object-fit:cover; border-radius:50%;">
            </td>
            <td><?= htmlspecialchars($row['nom']) ?></td>
            <td><?= htmlspecialchars($row['prenom']) ?></td>
            <td><?= htmlspecialchars($row['telephone']) ?></td>
            <td><?= htmlspecialchars($row['email']) ?></td>
           <td>
    <a href="modifier.php?id=<?= $row['id'] ?>"
       class="btn btn-warning btn-sm">Modifier</a>

    <a href="supprimer.php?id=<?= $row['id'] ?>"
       onclick="return confirm('Supprimer ?')"
       class="btn btn-danger btn-sm">Supprimer</a>
</td>
       
        <?php endwhile; ?>

    <?php else: ?>
        <tr>
            <td colspan="6" class="text-center">Aucun contact trouvé</td>
        </tr>
    <?php endif; ?>

    </tbody>
</table>

<!-- 🔢 PAGINATION -->
<nav>
<ul class="pagination">

<?php for($i = 1; $i <= $pages; $i++): ?>
<li class="page-item <?= ($i == $page) ? 'active' : '' ?>">
    <a class="page-link" href="?page=<?= $i ?>&search=<?= urlencode($search) ?>">
        <?= $i ?>
    </a>
</li>
<?php endfor; ?>

</ul>
</nav>

</div>

</body>
</html>