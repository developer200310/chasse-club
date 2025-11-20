<?php
require "../config/db.php";
require "index.php";

if (isset($_POST['pseudo'], $_POST['date_naissance'])) {
    $next_id = $pdo->query("SELECT COALESCE(MAX(ID_CHASSEUR), 0) + 1 FROM CHASSEUR")->fetchColumn();
    $stmt = $pdo->prepare("INSERT INTO CHASSEUR (ID_CHASSEUR, PSEUDO, DATE_NAISSANCE) VALUES (?, ?, ?)");
    $stmt->execute([$next_id, $_POST['pseudo'], $_POST['date_naissance']]);
    echo '<div class="message success"><i class="fas fa-check-circle icon"></i> Chasseur ajouté avec succès!</div>';
    echo '<meta http-equiv="refresh" content="2;url=' . $_SERVER['PHP_SELF'] . '">';
}

$chasseurs = $pdo->query("SELECT * FROM CHASSEUR")->fetchAll();
?>

<div class="content-header">
    <h1><i class="fas fa-users icon"></i> Gestion des Chasseurs</h1>
</div>

<div class="card">
    <div class="card-header">
        <h2 class="card-title"><i class="fas fa-plus-circle icon"></i> Ajouter un chasseur</h2>
    </div>
    <form method="POST" class="form-grid">
        <div class="form-group">
            <label class="form-label"><i class="fas fa-user icon"></i> Pseudo</label>
            <input type="text" name="pseudo" class="form-input" required>
        </div>
        <div class="form-group">
            <label class="form-label"><i class="fas fa-birthday-cake icon"></i> Date de naissance</label>
            <input type="date" name="date_naissance" class="form-input" required>
        </div>
        <div class="form-group">
            <button type="submit" class="btn btn-primary">
                <i class="fas fa-save icon"></i> Ajouter le chasseur
            </button>
        </div>
    </form>
</div>

<div class="card">
    <div class="card-header">
        <h2 class="card-title"><i class="fas fa-list icon"></i> Liste des chasseurs</h2>
    </div>
    <div class="table-container">
        <table class="table">
            <tr>
                <th><i class="fas fa-id-card icon"></i> ID</th>
                <th><i class="fas fa-user icon"></i> Pseudo</th>
                <th><i class="fas fa-calendar icon"></i> Date de naissance</th>
            </tr>
            <?php foreach ($chasseurs as $c): ?>
            <tr>
                <td><?= $c['ID_CHASSEUR'] ?></td>
                <td><?= $c['PSEUDO'] ?></td>
                <td><?= $c['DATE_NAISSANCE'] ?></td>
            </tr>
            <?php endforeach; ?>
        </table>
    </div>
</div>

<?php require "footer.php"; ?>