<?php
session_start();
if(!isset($_SESSION['admin'])){
    header("Location: login.php");
    exit;
}

// Connexion à la base de données
$host = "localhost";
$db = "entreprise";
$user = "root";
$pass = "";
$conn = new mysqli($host, $user, $pass, $db);
if($conn->connect_error){
    die("Connexion échouée: " . $conn->connect_error);
}

// Récupérer les données pour modification
$editData = null;
if(isset($_GET['edit_id'])){
    $id = $_GET['edit_id'];
    $res = $conn->query("SELECT * FROM employes WHERE id=$id");
    $editData = $res->fetch_assoc();
}

// Ajout d'un employé
if(isset($_POST['add'])){
    $nom = $_POST['nom'];
    $email = $_POST['email'];
    $poste = $_POST['poste'];
    $conn->query("INSERT INTO employes (nom,email,poste) VALUES ('$nom','$email','$poste')");
    header("Location: dashboard.php");
    exit;
}

// Modification
if(isset($_POST['edit'])){
    $id = $_POST['id'];
    $nom = $_POST['nom'];
    $email = $_POST['email'];
    $poste = $_POST['poste'];
    $conn->query("UPDATE employes SET nom='$nom', email='$email', poste='$poste' WHERE id=$id");
    header("Location: dashboard.php");
    exit;
}

// Suppression
if(isset($_GET['delete'])){
    $id = $_GET['delete'];
    $conn->query("DELETE FROM employes WHERE id=$id");
    header("Location: dashboard.php");
    exit;
}

// Recherche
$search = "";
if(isset($_GET['search'])){
    $search = $_GET['search'];
    $result = $conn->query("SELECT * FROM employes WHERE nom LIKE '%$search%' OR email LIKE '%$search%'");
}else{
    $result = $conn->query("SELECT * FROM employes");
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Dashboard Admin</title>
<style>
body { font-family: Arial, sans-serif; background: #f4f6f9; margin:0; padding:0; }
.container { width: 90%; max-width: 1100px; margin: 30px auto; background: #fff; padding: 20px; border-radius: 10px; box-shadow:0 3px 8px rgba(0,0,0,0.1); }
h1 { text-align: center; color: #2c3e50; }
form { margin: 20px 0; padding:15px; background: #f9fafc; border-radius:8px; }
form input[type=text], form input[type=email] { width: 30%; padding:10px; margin:5px; border:1px solid #ccc; border-radius:6px; }
form button { padding:10px 15px; background:#3498db; color:#fff; border:none; border-radius:6px; cursor:pointer; }
form button:hover { background:#2980b9; }
table { width:100%; border-collapse: collapse; margin-top:20px; }
table th, table td { padding:12px; border:1px solid #ddd; text-align:center; }
table th { background:#3498db; color:white; text-transform: uppercase; }
table tr:nth-child(even) { background:#f2f2f2; }
.action-btn { padding:6px 10px; margin:0 3px; border-radius:5px; color:#fff; text-decoration:none; font-size:13px; }
.action-btn.edit { background:#27ae60; }
.action-btn.delete { background:#e74c3c; }
.action-btn:hover { opacity:0.8; }
.search-bar { margin: 10px 0; text-align:right; }
.search-bar input { padding:6px; border-radius:6px; border:1px solid #ccc; }
.search-bar button { padding:6px 10px; border-radius:6px; background:#3498db; color:#fff; border:none; cursor:pointer; }
.search-bar button:hover { background:#2980b9; }
.logout { float:right; text-decoration:none; background:#e74c3c; color:#fff; padding:6px 10px; border-radius:6px; }
.logout:hover { opacity:0.8; }
</style>
</head>
<body>
<div class="container">
    <a href="logout.php" class="logout">Se déconnecter</a>
    <h1>Dashboard Admin</h1>

    <form method="GET" class="search-bar">
        <input type="text" name="search" placeholder="Rechercher..." value="<?php echo isset($search) ? htmlspecialchars($search) : ''; ?>">
        <button type="submit">🔍</button>
    </form>

    <form method="POST">
        <input type="hidden" name="id" value="<?php echo isset($editData['id']) ? $editData['id'] : ''; ?>">
        <input type="text" name="nom" placeholder="Nom" required value="<?php echo isset($editData['nom']) ? htmlspecialchars($editData['nom']) : ''; ?>">
        <input type="email" name="email" placeholder="Email" required value="<?php echo isset($editData['email']) ? htmlspecialchars($editData['email']) : ''; ?>">
        <input type="text" name="poste" placeholder="Poste" required value="<?php echo isset($editData['poste']) ? htmlspecialchars($editData['poste']) : ''; ?>">
        <?php if(isset($editData)): ?>
            <button type="submit" name="edit">Enregistrer</button>
            <a href="dashboard.php"><button type="button">Annuler</button></a>
        <?php else: ?>
            <button type="submit" name="add">Ajouter</button>
        <?php endif; ?>
    </form>

    <table>
        <tr>
            <th>ID</th>
            <th>Nom</th>
            <th>Email</th>
            <th>Poste</th>
            <th>Actions</th>
        </tr>
        <?php while($row = $result->fetch_assoc()): ?>
        <tr>
            <td><?php echo $row['id']; ?></td>
            <td><?php echo htmlspecialchars($row['nom']); ?></td>
            <td><?php echo htmlspecialchars($row['email']); ?></td>
            <td><?php echo htmlspecialchars($row['poste']); ?></td>
            <td>
                <a href="?edit_id=<?php echo $row['id']; ?>" class="action-btn edit">Modifier</a>
                <a href="?delete=<?php echo $row['id']; ?>" onclick="return confirm('Supprimer cet employé ?');" class="action-btn delete">Supprimer</a>
            </td>
        </tr>
        <?php endwhile; ?>
    </table>
</div>
</body>
</html>
