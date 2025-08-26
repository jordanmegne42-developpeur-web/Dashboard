<?php include "config.php"; ?>
<?php
$id = $_GET['id'];
$sql = "DELETE FROM employes WHERE id=$id";

if ($conn->query($sql) === TRUE) {
  echo "🗑 Employé supprimé.";
  header("refresh:1;url=admin.php");
} else {
  echo "Erreur: " . $conn->error;
}
?>
