<?php
require_once __DIR__ . '/../../securite/Auth.php';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Administration des utilisateurs</title>
    <link rel="stylesheet" href="/mvc/Flight-MVC/public/css/style.css">
</head>
<body>

<div class="container">

    <h1>Gestion des comptes utilisateurs</h1>

    <nav>
        <a href="/mvc/Flight-MVC/public/">Tableau de bord</a> |

        <form action="/mvc/Flight-MVC/public/logout"
              method="POST"
              style="display:inline;">
            <?= Auth::csrfField() ?>
            <button type="submit" class="btn-logout">Déconnexion</button>
        </form>
    </nav>

    <?php if (isset($_GET['success'])): ?>
        <p role="status">
            <?= htmlspecialchars($_GET['success'], ENT_QUOTES, 'UTF-8') ?>
        </p>
    <?php endif; ?>

    <?php if (isset($_GET['error'])): ?>
        <p role="alert">
            <?= htmlspecialchars($_GET['error'], ENT_QUOTES, 'UTF-8') ?>
        </p>
    <?php endif; ?>

    <?php if (empty($users)): ?>

        <p>Aucun utilisateur enregistré.</p>

    <?php else: ?>

        <table border="1" cellpadding="8">
            <thead>
                <tr>
                    <th>Nom</th>
                    <th>Prénom</th>
                    <th>Email</th>
                    <th>Rôle</th>
                    <th>État du compte</th>
                    <th>Actions</th>
                </tr>
            </thead>

            <tbody>
            <?php foreach ($users as $user): ?>
                <tr>
                    <td><?= htmlspecialchars($user['nom'], ENT_QUOTES, 'UTF-8') ?></td>
                    <td><?= htmlspecialchars($user['prenom'], ENT_QUOTES, 'UTF-8') ?></td>
                    <td><?= htmlspecialchars($user['email'], ENT_QUOTES, 'UTF-8') ?></td>
                    <td><?= htmlspecialchars($user['role'], ENT_QUOTES, 'UTF-8') ?></td>

                    <td>
                        <?= (int) $user['is_active'] === 1 ? 'Actif' : 'Désactivé' ?>
                    </td>

                    <td>
                        <?php if ((int) $user['id'] !== (int) $_SESSION['user_id']): ?>

                            <form method="POST"
                                  action="/mvc/Flight-MVC/public/administration/changer-role">

                                <?= Auth::csrfField() ?>

                                <input type="hidden" name="id"
                                       value="<?= (int) $user['id'] ?>">

                                <select name="role" required>
                                    <option value="utilisateur"
                                        <?= $user['role'] === 'utilisateur' ? 'selected' : '' ?>>
                                        Utilisateur
                                    </option>

                                    <option value="gestionnaire"
                                        <?= $user['role'] === 'gestionnaire' ? 'selected' : '' ?>>
                                        Gestionnaire
                                    </option>

                                    <option value="administrateur"
                                        <?= $user['role'] === 'administrateur' ? 'selected' : '' ?>>
                                        Administrateur
                                    </option>
                                </select>

                                <button type="submit">Modifier le rôle</button>
                            </form>

                            <form method="POST"
                                  action="/mvc/Flight-MVC/public/administration/changer-statut">

                                <?= Auth::csrfField() ?>

                                <input type="hidden" name="id"
                                       value="<?= (int) $user['id'] ?>">

                                <input type="hidden" name="is_active"
                                       value="<?= (int) $user['is_active'] === 1 ? 0 : 1 ?>">

                                <button type="submit">
                                    <?= (int) $user['is_active'] === 1
                                        ? 'Désactiver'
                                        : 'Activer' ?>
                                </button>
                            </form>

                        <?php else: ?>
                            Compte actuellement connecté
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>

    <?php endif; ?>

</div>

<script src="/mvc/Flight-MVC/public/js/forms.js"></script>
</body>
</html>
