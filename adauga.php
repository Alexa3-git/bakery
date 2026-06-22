<?php
require_once 'conexiune.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nume = $_POST['nume'];
    $descriere = $_POST['descriere'];
    $pret = $_POST['pret'];
    $imagine = $_POST['imagine'];
    $categorie = $_POST['categorie'];

    $query = $conn->prepare("INSERT INTO produse (nume, descriere, pret, imagine, categorie) VALUES (:nume, :descriere, :pret, :imagine, :categorie)");

    $query->bindParam(':nume', $nume);
    $query->bindParam(':descriere', $descriere);
    $query->bindParam(':pret', $pret);
    $query->bindParam(':imagine', $imagine);
    $query->bindParam(':categorie', $categorie);

    if ($query->execute()) {
        header("Location: admin.php");
        exit();
    } else {
        echo "Eroare la inserare.";
    }
}
?>