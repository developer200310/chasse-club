<?php
require "../config/db.php";
require "index.php";

if (isset($_POST['code_niveau'], $_POST['libelle_niveau'], $_POST['nb_points'])) {
    $stmt = $pdo->prepare("INSERT INTO NIVEAU_TIR (CODE_NIVEAU, LIBELLE_NIVEAU, NB_DE_POINTS) VALUES (?, ?, ?)");
    $stmt->execute([$_POST['code_niveau'], $_POST['libelle_niveau'], $_POST['nb_points']]);
    echo '<div class="message success"><i class="fas fa-check-circle icon"></i> Niveau ajouté avec succès!</div>';
    echo '<meta http-equiv="refresh" content="2;url=' . $_SERVER['PHP_SELF'] . '">';
}

$niveaux = $pdo->query("SELECT * FROM NIVEAU_TIR")->fetchAll();
?>

<div class="content-header">
    <h1><i class="fas fa-bullseye icon"></i> Niveaux de Tir</h1>
</div>

<div class="card">
    <div class="card-header">
        <h2 class="card-title"><i class="fas fa-plus-circle icon"></i> Ajouter un niveau</h2>
    </div>
    <form method="POST" class="form-grid">
        <div class="form-group">
            <label class="form-label"><i class="fas fa-code icon"></i> Code niveau</label>
            <input type="text" name="code_niveau" class="form-input" maxlength="5" required>
        </div>
        <div class="form-group">
            <label class="form-label"><i class="fas fa-tag icon"></i> Libellé</label>
            <input type="text" name="libelle_niveau" class="form-input" required>
        </div>
        <div class="form-group">
            <label class="form-label"><i class="fas fa-star icon"></i> Points</label>
            <input type="number" name="nb_points" class="form-input" required>
        </div>
        <div class="form-group">
            <button type="submit" class="btn btn-primary">
                <i class="fas fa-save icon"></i> Ajouter le niveau
            </button>
        </div>
    </form>
</div>

<div class="card">
    <div class="card-header">
        <h2 class="card-title"><i class="fas fa-list icon"></i> Liste des niveaux</h2>
    </div>
    <div class="table-container">
        <table class="table">
            <tr>
                <th><i class="fas fa-code icon"></i> Code</th>
                <th><i class="fas fa-tag icon"></i> Libellé</th>
                <th><i class="fas fa-star icon"></i> Points</th>
            </tr>
            <?php foreach ($niveaux as $n): ?>
            <tr>
                <td><?= $n['CODE_NIVEAU'] ?></td>
                <td><?= $n['LIBELLE_NIVEAU'] ?></td>
                <td><?= $n['NB_DE_POINTS'] ?></td>
            </tr>
            <?php endforeach; ?>
        </table>
    </div>
</div>

<?php require "footer.php"; ?>