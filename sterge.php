<?php
require_once 'conexiune.php';

// Verificăm dacă am primit un ID prin URL (ex: sterge.php?id=3)
if (isset($_GET['id'])) {
    $id_produs = $_GET['id'];

    // Pregătim comanda SQL de ștergere în siguranță
    $query = $conn->prepare("DELETE FROM produse WHERE id = :id");
    
    // Conectăm parametrul :id cu variabila noastră
    $query->bindParam(':id', $id_produs, PDO::PARAM_INT);

    // Executăm ștergerea
    if ($query->execute()) {
        // Dacă a reușit, ne întoarcem instant la panoul de administrare
        header("Location: admin.php");
        exit();
    } else {
        echo "A apărut o eroare la ștergerea produsului.";
    }
} else {
    // Dacă cineva accesează fișierul direct fără ID, îl trimitem înapoi
    header("Location: admin.php");
    exit();
}
?>