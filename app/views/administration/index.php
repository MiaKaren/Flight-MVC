<?php
require_once __DIR__ . '/../../securite/Auth.php';
Auth::requireAdmin();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Administration - Gestion des utilisateurs</title>
</head>
<body>

    <h1>Gestion des utilisateurs</h1>

    <p>Bienvenue dans l'espace d'administration.</p>

    <p>
        <a href="/mvc/Flight-MVC/public/tasks">Retour aux tâches</a> |
        <a href="/mvc/Flight-MVC/public/logout">Déconnexion</a>
    </p>

    <h2>Liste des utilisateurs</h2>

    <?php if (empty($users)): ?>
        <p>Aucun utilisateur trouvé.</p>
    <?php else: ?>

        <table border="1" cellpadding="10" cellspacing="0">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nom</th>
                    <th>Prénom</th>
                    <th>Email</th>
                    <th>Rôle</th>
                    <th>Modifier le rôle</th>
                </tr>
            </thead>

            <tbody>
                <?php foreach ($users as $user): ?>
                    <tr>
                        <td><?= htmlspecialchars($user['id']) ?></td>
                        <td><?= htmlspecialchars($user['nom']) ?></td>
                        <td><?= htmlspecialchars($user['prenom']) ?></td>
                        <td><?= htmlspecialchars($user['email']) ?></td>
                        <td><?= htmlspecialchars($user['role']) ?></td>

                        <td>
                            <?php if ($user['id'] != $_SESSION['user_id']): ?>
                                <form method="POST"
                                      action="/mvc/Flight-MVC/public/administration/changer-role">

                                    <input type="hidden"
                                           name="id"
                                           value="<?= htmlspecialchars($user['id']) ?>">

                                    <select name="role">
                                        <option value="user"
                                            <?= $user['role'] === 'user' ? 'selected' : '' ?>>
                                            Utilisateur
                                        </option>

                                        <option value="admin"
                                            <?= $user['role'] === 'admin' ? 'selected' : '' ?>>
                                            Administrateur
                                        </option>
                                    </select>

                                    <button type="submit">Enregistrer</button>
                                </form>
                            <?php else: ?>
                                Votre compte
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

    <?php endif; ?>

</body>
</html>
