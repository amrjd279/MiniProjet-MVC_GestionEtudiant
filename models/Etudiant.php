<?php

class Etudiant {

    private $pdo;

    public function __construct() {

        $this->pdo = require __DIR__ . '/../config/database.php';

    }

    // Récupérer tous les étudiants
    public function getEtudiants() {

        $sql = "SELECT * FROM etudiants ORDER BY id DESC";

        $stmt = $this->pdo->query($sql);

        return $stmt->fetchAll();

    }

    // Ajouter un étudiant
    public function ajouterEtudiant($nom) {

        $sql = "INSERT INTO etudiants (nom) VALUES (:nom)";

        $stmt = $this->pdo->prepare($sql);

        $stmt->execute([
            ':nom' => $nom
        ]);

    }

    // Récupérer un étudiant par son identifiant
    public function getEtudiantById($id) {

        $sql = "SELECT * FROM etudiants WHERE id = :id";

        $stmt = $this->pdo->prepare($sql);

        $stmt->execute([
            ':id' => $id
        ]);

        return $stmt->fetch();

    }

    // Modifier un étudiant
    public function modifierEtudiant($id, $nom) {

        $sql = "UPDATE etudiants
                SET nom = :nom
                WHERE id = :id";

        $stmt = $this->pdo->prepare($sql);

        $stmt->execute([
            ':nom' => $nom,
            ':id' => $id
        ]);

    }

    // Supprimer un étudiant
    public function supprimerEtudiant($id) {

        $sql = "DELETE FROM etudiants WHERE id = :id";

        $stmt = $this->pdo->prepare($sql);

        $stmt->execute([
            ':id' => $id
        ]);

    }
}
