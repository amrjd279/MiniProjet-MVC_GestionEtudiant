<!DOCTYPE html>
<html lang="fr">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Gestion des étudiants</title>

    <link rel="stylesheet" href="assets/style.css">

</head>

<body>

    <div class="container">

        <!-- HEADER -->

        <header class="header">

            <div>
                <span class="logo">StudentManager</span>

                <h1>Gestion des étudiants</h1>

                <p>Gérez facilement votre liste d'étudiants.</p>
            </div>

            <div class="database-status">
                <span class="status-dot"></span>
                MySQL connecté
            </div>

        </header>


        <!-- STATISTIQUES -->

        <section class="stats">

            <div class="stat-card">

                <span>Total des étudiants</span>

                <strong><?php echo count($etudiants); ?></strong>

            </div>

            <div class="stat-card">

                <span>État de l'application</span>

                <strong class="online">En ligne</strong>

            </div>

        </section>


        <!-- MESSAGE -->

        <?php if ($flash !== null) { ?>

            <div class="alert <?php echo htmlspecialchars($flash['type']); ?>">

                <?php echo htmlspecialchars($flash['message']); ?>

            </div>

        <?php } ?>


        <!-- FORMULAIRE -->

        <section class="form-card">

            <?php if ($etudiantAModifier !== null) { ?>

                <h2>Modifier un étudiant</h2>

                <p>Modifiez les informations de l'étudiant.</p>

                <form method="POST" action="index.php">

                    <input type="hidden" name="csrf_token"
                        value="<?php echo htmlspecialchars($_SESSION['csrf_token']); ?>">

                    <input type="hidden" name="action" value="modifier">

                    <input type="hidden" name="id"
                        value="<?php echo $etudiantAModifier['id']; ?>">

                    <div class="form-group">

                        <label for="nom">Nom de l'étudiant</label>

                        <input
                            type="text"
                            id="nom"
                            name="nom"
                            value="<?php echo htmlspecialchars($etudiantAModifier['nom']); ?>"
                            maxlength="100"
                            required
                        >

                    </div>

                    <div class="form-actions">

                        <button type="submit" class="btn btn-primary">
                            Enregistrer les modifications
                        </button>

                        <a href="index.php" class="btn btn-secondary">
                            Annuler
                        </a>

                    </div>

                </form>

            <?php } else { ?>

                <h2>Ajouter un étudiant</h2>

                <p>Complétez le formulaire pour ajouter un étudiant.</p>

                <form method="POST" action="index.php">

                    <input type="hidden" name="csrf_token"
                        value="<?php echo htmlspecialchars($_SESSION['csrf_token']); ?>">

                    <input type="hidden" name="action" value="ajouter">

                    <div class="form-group">

                        <label for="nom">Nom de l'étudiant</label>

                        <input
                            type="text"
                            id="nom"
                            name="nom"
                            placeholder="Exemple : Amr Jaddad"
                            maxlength="100"
                            required
                        >

                    </div>

                    <button type="submit" class="btn btn-primary">
                        + Ajouter un étudiant
                    </button>

                </form>

            <?php } ?>

        </section>


        <!-- LISTE DES ETUDIANTS -->

        <section class="table-card">

            <div class="table-header">

                <div>

                    <h2>Liste des étudiants</h2>

                    <p>Retrouvez tous les étudiants enregistrés.</p>

                </div>

                <span class="count-badge">
                    <?php echo count($etudiants); ?> étudiant(s)
                </span>

            </div>


            <?php if (count($etudiants) > 0) { ?>

                <div class="table-responsive">

                    <table>

                        <thead>

                            <tr>

                                <th>ID</th>

                                <th>Nom</th>

                                <th>Date de création</th>

                                <th>Actions</th>

                            </tr>

                        </thead>

                        <tbody>

                            <?php foreach ($etudiants as $etudiant) { ?>

                                <tr>

                                    <td>
                                        #<?php echo $etudiant['id']; ?>
                                    </td>

                                    <td class="student-name">

                                        <?php echo htmlspecialchars(
                                            $etudiant['nom']
                                        ); ?>

                                    </td>

                                    <td>
                                        <?php echo htmlspecialchars(
                                            $etudiant['date_creation']
                                        ); ?>
                                    </td>

                                    <td>

                                        <div class="actions">

                                            <a
                                                href="index.php?action=modifier&id=<?php echo $etudiant['id']; ?>"
                                                class="btn btn-edit"
                                            >
                                                Modifier
                                            </a>

                                            <form
                                                method="POST"
                                                action="index.php"
                                                onsubmit="return confirm('Voulez-vous vraiment supprimer cet étudiant ?');"
                                            >

                                                <input type="hidden"
                                                    name="csrf_token"
                                                    value="<?php echo htmlspecialchars($_SESSION['csrf_token']); ?>">

                                                <input type="hidden"
                                                    name="action"
                                                    value="supprimer">

                                                <input type="hidden"
                                                    name="id"
                                                    value="<?php echo $etudiant['id']; ?>">

                                                <button
                                                    type="submit"
                                                    class="btn btn-delete"
                                                >
                                                    Supprimer
                                                </button>

                                            </form>

                                        </div>

                                    </td>

                                </tr>

                            <?php } ?>

                        </tbody>

                    </table>

                </div>

            <?php } else { ?>

                <div class="empty-state">

                    <h3>Aucun étudiant</h3>

                    <p>Ajoutez votre premier étudiant avec le formulaire.</p>

                </div>

            <?php } ?>

        </section>


        <!-- FOOTER -->

        <footer>

            Application développée avec PHP MVC, PDO et MySQL.

        </footer>

    </div>

</body>

</html>
