<?php

require_once __DIR__ . '/../models/Etudiant.php';

class EtudiantController {

    public function afficherEtudiants() {

        $model = new Etudiant();

        // Créer un jeton de sécurité
        if (!isset($_SESSION['csrf_token'])) {

            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));

        }

        // Vérifier l'envoi d'un formulaire
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            // Vérifier le jeton
            $token = $_POST['csrf_token'] ?? '';

            if (
                !is_string($token) ||
                !hash_equals($_SESSION['csrf_token'], $token)
            ) {

                $_SESSION['flash'] = [
                    'type' => 'error',
                    'message' => 'Formulaire invalide.'
                ];

                header('Location: index.php');
                exit;
            }

            $action = $_POST['action'] ?? '';

            // AJOUTER
            if ($action === 'ajouter') {

                $nom = trim($_POST['nom'] ?? '');

                if ($nom !== '') {

                    $model->ajouterEtudiant($nom);

                    $_SESSION['flash'] = [
                        'type' => 'success',
                        'message' => 'Étudiant ajouté avec succès !'
                    ];

                } else {

                    $_SESSION['flash'] = [
                        'type' => 'error',
                        'message' => 'Veuillez saisir un nom.'
                    ];

                }

            }

            // MODIFIER
            elseif ($action === 'modifier') {

                $id = filter_var(
                    $_POST['id'] ?? '',
                    FILTER_VALIDATE_INT
                );

                $nom = trim($_POST['nom'] ?? '');

                if ($id !== false && $id > 0 && $nom !== '') {

                    if ($model->getEtudiantById($id)) {

                        $model->modifierEtudiant($id, $nom);

                        $_SESSION['flash'] = [
                            'type' => 'success',
                            'message' => 'Étudiant modifié avec succès !'
                        ];

                    } else {

                        $_SESSION['flash'] = [
                            'type' => 'error',
                            'message' => 'Étudiant introuvable.'
                        ];

                    }

                } else {

                    $_SESSION['flash'] = [
                        'type' => 'error',
                        'message' => 'Informations invalides.'
                    ];

                }

            }

            // SUPPRIMER
            elseif ($action === 'supprimer') {

                $id = filter_var(
                    $_POST['id'] ?? '',
                    FILTER_VALIDATE_INT
                );

                if ($id !== false && $id > 0) {

                    if ($model->getEtudiantById($id)) {

                        $model->supprimerEtudiant($id);

                        $_SESSION['flash'] = [
                            'type' => 'success',
                            'message' => 'Étudiant supprimé avec succès !'
                        ];

                    } else {

                        $_SESSION['flash'] = [
                            'type' => 'error',
                            'message' => 'Étudiant introuvable.'
                        ];

                    }

                }

            }

            header('Location: index.php');
            exit;
        }

        // Récupérer le message
        $flash = $_SESSION['flash'] ?? null;

        unset($_SESSION['flash']);

        // Récupérer tous les étudiants
        $etudiants = $model->getEtudiants();

        // Vérifier si on veut modifier un étudiant
        $etudiantAModifier = null;

        if (
            isset($_GET['action'], $_GET['id']) &&
            $_GET['action'] === 'modifier'
        ) {

            $id = filter_var(
                $_GET['id'],
                FILTER_VALIDATE_INT
            );

            if ($id !== false && $id > 0) {

                $etudiantAModifier = $model->getEtudiantById($id);

            }
        }

        require_once __DIR__ . '/../views/EtudiantView.php';

    }
}
