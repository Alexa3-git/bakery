<?php
require_once 'conexiune.php';

// Luăm toate produsele din baza de date pentru a le afișa în tabelul de administrare
$query = $conn->prepare("SELECT * FROM produse");
$query->execute();
$produse = $query->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="ro">
<head>
    <meta charset="UTF-8">
    <title>Panou Administrare</title>
    <style>
        body { font-family: system-ui, sans-serif; padding: 40px; background-color: #f7f0ea; color: #333; }
        h1, h2 { color: #4C0700; }
        form { background: white; padding: 20px; border-radius: 8px; margin-bottom: 40px; max-width: 500px; box-shadow: 0 2px 5px rgba(0,0,0,0.1); }
        form input, form textarea { width: 100%; padding: 8px; margin: 10px 0; border: 1px solid #ccc; border-radius: 4px; }
        form button { background-color: #4C0700; color: white; padding: 10px 15px; border: none; border-radius: 4px; cursor: pointer; font-weight: bold; }
        table { width: 100%; border-collapse: collapse; background: white; box-shadow: 0 2px 5px rgba(0,0,0,0.1); }
        th, td { padding: 12px; text-align: left; border-bottom: 1px solid #ddd; }
        th { background-color: #4C0700; color: white; }
        .btn-sterge { color: red; text-decoration: none; font-weight: bold; }
        .back-link { display: inline-block; margin-bottom: 20px; color: #4C0700; text-decoration: none; font-weight: bold; }
    </style>
</head>
<body>

    <a href="index.php" class="back-link">← Înapoi la site-ul principal</a>
    <h1>Panou de Control - Management Produse</h1>
    
    <h2>Adaugă un produs nou</h2>
    <form action="adauga.php" method="POST">
        <label>Produs:</label>
        <input type="text" name="nume" required>

        <label>Descriere:</label>
        <textarea name="descriere" rows="3"></textarea>

        <label>Preț (mdl):</label>
        <input type="number" step="0.01" name="pret" required>

        <label>Link Imagine (URL):</label>
        <input type="text" name="imagine" required>

        <label>Categorie:</label>
        <input type="text" name="categorie" value="highlights" required>

        <button type="submit">Adaugă în bază</button>
    </form>

    <h2>Produse în acest moment</h2>
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Imagine</th>
                <th>Nume</th>
                <th>Preț</th>
                <th>Acțiuni</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach($produse as $p): ?>
            <tr>
                <td><?php echo $p['id']; ?></td>
                <td><img src="<?php echo $p['imagine']; ?>" width="50" height="50" style="object-fit: cover; border-radius: 5px;"></td>
                <td><?php echo $p['nume']; ?></td>
                <td><?php echo $p['pret']; ?> lei</td>
                <td>
                    <a class="btn-sterge" href="sterge.php?id=<?php echo $p['id']; ?>" onclick="return confirm('Sigur vrei să ștergi?')">Șterge</a>
                    <a class="btn-editeaza" href="editeaza.php?id=<?php echo $p['id']; ?>" style="color: blue; text-decoration: none; font-weight: bold; margin-right: 15px;">Editează</a>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

</body>
</html>