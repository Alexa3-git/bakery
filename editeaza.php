<?php
require_once 'conexiune.php';

// 1. Verificăm dacă avem un ID valid primit prin URL
if (!isset($_GET['id'])) {
    header("Location: admin.php");
    exit();
}

$id = $_GET['id'];

// 2. Extragere date actuale ale produsului selectat pentru a le pune în formular
$query = $conn->prepare("SELECT * FROM produse WHERE id = :id");
$query->bindParam(':id', $id, PDO::PARAM_INT);
$query->execute();
$produs = $query->fetch(PDO::FETCH_ASSOC);

if (!$produs) {
    echo "Produsul nu a fost găsit!";
    exit();
}

// 3. Procesarea formularului când utilizatorul apasă pe "Salvează Modificările"
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nume = $_POST['nume'];
    $descriere = $_POST['descriere'];
    $pret = $_POST['pret'];
    $imagine = $_POST['imagine'];
    $categorie = $_POST['categorie'];

    // Comanda SQL de tip UPDATE
    $update_query = $conn->prepare("UPDATE produse SET nume = :nume, descriere = :descriere, pret = :pret, imagine = :imagine, categorie = :categorie WHERE id = :id");
    
    $update_query->bindParam(':nume', $nume);
    $update_query->bindParam(':descriere', $descriere);
    $update_query->bindParam(':pret', $pret);
    $update_query->bindParam(':imagine', $imagine);
    $update_query->bindParam(':categorie', $categorie);
    $update_query->bindParam(':id', $id, PDO::PARAM_INT);

    if ($update_query->execute()) {
        header("Location: admin.php");
        exit();
    } else {
        echo "Eroare la actualizarea produsului.";
    }
}
?>

<!DOCTYPE html>
<html lang="ro">
<head>
    <meta charset="UTF-8">
    <title>Editează Produs</title>
    <style>
        body { font-family: system-ui, sans-serif; padding: 40px; background-color: #f7f0ea; color: #333; }
        h1 { color: #4C0700; }
        form { background: white; padding: 20px; border-radius: 8px; max-width: 500px; box-shadow: 0 2px 5px rgba(0,0,0,0.1); }
        form input, form textarea { width: 100%; padding: 8px; margin: 10px 0; border: 1px solid #ccc; border-radius: 4px; }
        form button { background-color: #4C0700; color: white; padding: 10px 15px; border: none; border-radius: 4px; cursor: pointer; font-weight: bold; }
        .back-link { display: inline-block; margin-bottom: 20px; color: #4C0700; text-decoration: none; font-weight: bold; }
    </style>
</head>
<body>

    <a href="admin.php" class="back-link">← Anulează și înapoi la Admin</a>
    <h1>Editează Produsul: <?php echo $produs['nume']; ?></h1>

    <form action="" method="POST">
        <label>Nume Produs:</label>
        <input type="text" name="nume" value="<?php echo $produs['nume']; ?>" required>

        <label>Descriere:</label>
        <textarea name="descriere" rows="3"><?php echo $produs['descriere']; ?></textarea>

        <label>Preț (RON):</label>
        <input type="number" step="0.01" name="pret" value="<?php echo $produs['pret']; ?>" required>

        <label>Link Imagine (URL):</label>
        <input type="text" name="imagine" value="<?php echo $produs['imagine']; ?>" required>

        <label>Categorie:</label>
        <input type="text" name="categorie" value="<?php echo $produs['categorie']; ?>" required>

        <button type="submit">Salvează Modificările</button>
    </form>

</body>
</html>