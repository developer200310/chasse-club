<?php
require "../config/db.php";
require "index.php";

if (isset($_POST['date_chasse'], $_POST['id_chasseur'])) {
    $stmt = $pdo->prepare("INSERT INTO CHASSE (DATE_CHASSE, ID_CHASSEUR) VALUES (?, ?)");
    $stmt->execute([$_POST['date_chasse'], $_POST['id_chasseur']]);
    echo '<div class="message success"><i class="fas fa-check-circle icon"></i> Chasse ajoutée avec succès!</div>';
    echo '<meta http-equiv="refresh" content="2;url=' . $_SERVER['PHP_SELF'] . '">';
}

$chasseurs = $pdo->query("SELECT * FROM CHASSEUR")->fetchAll();
$chasses = $pdo->query("SELECT C.*, CH.PSEUDO FROM CHASSE C JOIN CHASSEUR CH ON CH.ID_CHASSEUR = C.ID_CHASSEUR")->fetchAll();
?>

<div class="content-header">
    <h1><i class="fas fa-calendar-alt icon"></i> Gestion des Chasses</h1>
</div>

<div class="card">
    <div class="card-header">
        <h2 class="card-title"><i class="fas fa-plus-circle icon"></i> Ajouter une chasse</h2>
    </div>
    <form method="POST" class="form-grid">
        <div class="form-group">
            <label class="form-label"><i class="fas fa-calendar-day icon"></i> Date</label>
            <input type="date" name="date_chasse" class="form-input" required>
        </div>
        <div class="form-group">
            <label class="form-label"><i class="fas fa-user icon"></i> Chasseur</label>
            <select name="id_chasseur" class="form-select" required>
                <?php foreach ($chasseurs as $c): ?>
                    <option value="<?= $c['ID_CHASSEUR'] ?>"><?= $c['PSEUDO'] ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="form-group">
            <button type="submit" class="btn btn-primary">
                <i class="fas fa-save icon"></i> Ajouter la chasse
            </button>
        </div>
    </form>
</div>

<div class="card">
    <div class="card-header">
        <h2 class="card-title"><i class="fas fa-list icon"></i> Liste des chasses</h2>
    </div>
    <div class="table-container">
        <table class="table">
            <tr>
                <th><i class="fas fa-hashtag icon"></i> ID chasse</th>
                <th><i class="fas fa-calendar-day icon"></i> Date</th>
                <th><i class="fas fa-user icon"></i> Chasseur</th>
            </tr>
            <?php foreach ($chasses as $c): ?>
            <tr>
                <td><?= $c['ID_CHASSE'] ?></td>
                <td><?= $c['DATE_CHASSE'] ?></td>
                <td><?= $c['PSEUDO'] ?></td>
            </tr>
            <?php endforeach; ?>
        </table>
    </div>
</div>

<?php require "footer.php"; ?>