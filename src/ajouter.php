<?php
require_once __DIR__ . '/db.php';

if (isset($_POST['ajouter'])) {
    $nom = $_POST['nom'];
    $email = $_POST['email'];
    $intitule = $_POST['intitule'];
    $descript = $_POST['descript'];
    $categorie_id = $_POST['categorie_id'];
    $niveau = $_POST['niveau'];
    $duree_heures = $_POST['duree_heures'];
    $prix = $_POST['prix'];
    $date_debut = $_POST['date_debut'];
    $nombre_places = $_POST['nombre_places'];
    $image_url = $_POST['image_url'];
    $statut = $_POST['statut'];
    $stmt = $pdo->prepare("SELECT id_formateur FROM formateurs WHERE email = ?");
    $stmt->execute([$email]);
    $formateur = $stmt->fetch();
    if (!$formateur) {
        $stmt = $pdo->prepare("INSERT INTO formateurs (formateur_nom, email) VALUES (?, ?)");
        $stmt->execute([$nom, $email]);
        $stmt = $pdo->prepare("SELECT id_formateur FROM formateurs WHERE email = ?");
        $stmt->execute([$email]);
        $formateur = $stmt->fetch();
    }
    $formateur_id = $formateur['id_formateur'];
    $stmt = $pdo->prepare("INSERT INTO formations
        (intitule, descript, categorie_id, formateur_id, niveau, duree_heures, prix, date_debut, nombre_places, image_url, statut)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->execute([$intitule, $descript, $categorie_id, $formateur_id, $niveau, $duree_heures, $prix, $date_debut, $nombre_places, $image_url, $statut]);
    header("Location: index.php");
    exit;
}