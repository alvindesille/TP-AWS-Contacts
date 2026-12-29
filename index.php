
<?php
require_once 'config.php';

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom = trim($_POST['nom'] ?? '');
    $prenom = trim($_POST['prenom'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $commentaires = trim($_POST['commentaires'] ?? '');

    if ($nom !== '' && $prenom !== '' && $email !== '' && $commentaires !== '') {
        $stmt = $mysqli->prepare(
            "INSERT INTO contact (nom, prenom, email, commentaires) VALUES (?, ?, ?, ?)"
        );
        $stmt->bind_param("ssss", $nom, $prenom, $email, $commentaires);
        $stmt->execute();
        $stmt->close();

        $message = "Contact ajouté avec succès.";
    } else {
        $message = "Tous les champs sont obligatoires.";
    }
}

if (isset($_GET['supprimer'])) {
    $numero = (int) $_GET['supprimer'];

    $stmt = $mysqli->prepare("DELETE FROM contact WHERE numero = ?");
    $stmt->bind_param("i", $numero);
    $stmt->execute();
    $stmt->close();

    header('Location: index.php');
    exit;
}

$resultat = $mysqli->query("SELECT * FROM contact ORDER BY numero");
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Mes contacts</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<h1>Mes contacts</h1>

<?php if ($message !== ''): ?>
    <p><?= htmlspecialchars($message) ?></p>
<?php endif; ?>

<table>
    <tr>
        <th>Numéro</th>
        <th>Nom</th>
        <th>Prénom</th>
        <th>Email</th>
        <th>Commentaires</th>
        <th>Action</th>
    </tr>

    <?php while ($contact = $resultat->fetch_assoc()): ?>
    <tr>
        <td><?= htmlspecialchars($contact['numero']) ?></td>
        <td><?= htmlspecialchars($contact['nom']) ?></td>
        <td><?= htmlspecialchars($contact['prenom']) ?></td>
        <td><?= htmlspecialchars($contact['email']) ?></td>
        <td><?= htmlspecialchars($contact['commentaires']) ?></td>
        <td>
            <a href="index.php?supprimer=<?= (int)$contact['numero'] ?>"
               onclick="return confirm('Supprimer ce contact ?')">X</a>
        </td>
    </tr>
    <?php endwhile; ?>
</table>

<h2>Ajouter un contact</h2>

<form method="POST">
    <input type="text" name="nom" placeholder="Votre nom" required>
    <input type="text" name="prenom" placeholder="Votre prénom" required>
    <input type="email" name="email" placeholder="Votre email" required>
    <textarea name="commentaires" placeholder="Saisissez votre commentaire" maxlength="50" required></textarea>
    <button type="submit">Envoyer</button>
    <button type="reset">Annuler</button>
</form>

</body>
</html>
