<?php
require "../config/db.php";
require "index.php";

if (isset($_POST['nom_poisson'], $_POST['poids_moyen'])) {
    $stmt = $pdo->prepare("INSERT INTO ESPECE (NOM_POISSON, POIDS_MOYEN) VALUES (?, ?)");
    $stmt->execute([$_POST['nom_poisson'], $_POST['poids_moyen']]);
    echo '<div class="message success"><i class="fas fa-check-circle icon"></i> Espèce ajoutée avec succès!</div>';
    echo '<meta http-equiv="refresh" content="2;url=' . $_SERVER['PHP_SELF'] . '">';
}

$especes = $pdo->query("SELECT * FROM ESPECE")->fetchAll();
?>

<div class="content-header">
    <h1><i class="fas fa-fish icon"></i> Gestion des Espèces</h1>
</div>

<div class="card">
    <div class="card-header">
        <h2 class="card-title"><i class="fas fa-plus-circle icon"></i> Ajouter une espèce</h2>
    </div>
    <form method="POST" class="form-grid">
        <div class="form-group">
            <label class="form-label"><i class="fas fa-tag icon"></i> Nom du poisson</label>
            <input type="text" name="nom_poisson" class="form-input" required>
        </div>
        <div class="form-group">
            <label class="form-label"><i class="fas fa-weight-hanging icon"></i> Poids moyen (kg)</label>
            <input type="number" step="0.1" name="poids_moyen" class="form-input" required>
        </div>
        <div class="form-group">
            <button type="submit" class="btn btn-primary">
                <i class="fas fa-save icon"></i> Ajouter l'espèce
            </button>
        </div>
    </form>
</div>

<div class="card">
    <div class="card-header">
        <h2 class="card-title"><i class="fas fa-list icon"></i> Liste des espèces</h2>
    </div>
    <div class="table-container">
        <table class="table">
            <tr>
                <th><i class="fas fa-id-card icon"></i> ID</th>
                <th><i class="fas fa-tag icon"></i> Nom</th>
                <th><i class="fas fa-weight-hanging icon"></i> Poids moyen</th>
            </tr>
            <?php foreach ($especes as $e): ?>
            <tr>
                <td><?= $e['ID_ESPECE'] ?></td>
                <td><?= $e['NOM_POISSON'] ?></td>
                <td><?= $e['POIDS_MOYEN'] ?> kg</td>
            </tr>
            <?php endforeach; ?>
        </table>
    </div>
</div>

<?php require "footer.php"; ?>