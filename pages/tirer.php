<?php
require "../config/db.php";
require "index.php";

if (isset($_POST['id_espece'], $_POST['code_niveau'], $_POST['id_chasse'], $_POST['nb_poissons'])) {
    $stmt = $pdo->prepare("INSERT INTO TIRER (ID_ESPECE, CODE_NIVEAU, ID_CHASSE, NB_POISSONS) VALUES (?, ?, ?, ?)");
    $stmt->execute([$_POST['id_espece'], $_POST['code_niveau'], $_POST['id_chasse'], $_POST['nb_poissons']]);
    echo '<div class="message success"><i class="fas fa-check-circle icon"></i> Tir enregistré avec succès!</div>';
    echo '<meta http-equiv="refresh" content="2;url=' . $_SERVER['PHP_SELF'] . '">';
}

$especes = $pdo->query("SELECT * FROM ESPECE")->fetchAll();
$niveaux = $pdo->query("SELECT * FROM NIVEAU_TIR")->fetchAll();
$chasses = $pdo->query("SELECT C.*, CH.PSEUDO FROM CHASSE C JOIN CHASSEUR CH ON CH.ID_CHASSEUR = C.ID_CHASSEUR")->fetchAll();
$tirs = $pdo->query("SELECT T.*, E.NOM_POISSON, N.LIBELLE_NIVEAU, C.DATE_CHASSE, CH.PSEUDO FROM TIRER T JOIN ESPECE E ON E.ID_ESPECE = T.ID_ESPECE JOIN NIVEAU_TIR N ON N.CODE_NIVEAU = T.CODE_NIVEAU JOIN CHASSE C ON C.ID_CHASSE = T.ID_CHASSE JOIN CHASSEUR CH ON CH.ID_CHASSEUR = C.ID_CHASSEUR")->fetchAll();
?>

<div class="content-header">
    <h1><i class="fas fa-crosshairs icon"></i> Enregistrement des Tirs</h1>
</div>

<div class="card">
    <div class="card-header">
        <h2 class="card-title"><i class="fas fa-plus-circle icon"></i> Nouveau tir</h2>
    </div>
    <form method="POST" class="form-grid">
        <div class="form-group">
            <label class="form-label"><i class="fas fa-fish icon"></i> Espèce</label>
            <select name="id_espece" class="form-select" required>
                <?php foreach ($especes as $e): ?>
                    <option value="<?= $e['ID_ESPECE'] ?>"><?= $e['NOM_POISSON'] ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="form-group">
            <label class="form-label"><i class="fas fa-bullseye icon"></i> Niveau</label>
            <select name="code_niveau" class="form-select" required>
                <?php foreach ($niveaux as $n): ?>
                    <option value="<?= $n['CODE_NIVEAU'] ?>"><?= $n['LIBELLE_NIVEAU'] ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="form-group">
            <label class="form-label"><i class="fas fa-calendar-alt icon"></i> Chasse</label>
            <select name="id_chasse" class="form-select" required>
                <?php foreach ($chasses as $c): ?>
                    <option value="<?= $c['ID_CHASSE'] ?>"><?= $c['PSEUDO'] ?> - <?= $c['DATE_CHASSE'] ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="form-group">
            <label class="form-label"><i class="fas fa-fish icon"></i> Nombre de poissons</label>
            <input type="number" name="nb_poissons" class="form-input" required>
        </div>
        <div class="form-group">
            <button type="submit" class="btn btn-primary">
                <i class="fas fa-save icon"></i> Enregistrer le tir
            </button>
        </div>
    </form>
</div>

<div class="card">
    <div class="card-header">
        <h2 class="card-title"><i class="fas fa-history icon"></i> Historique des tirs</h2>
    </div>
    <div class="table-container">
        <table class="table">
            <tr>
                <th><i class="fas fa-fish icon"></i> Espèce</th>
                <th><i class="fas fa-bullseye icon"></i> Niveau</th>
                <th><i class="fas fa-user icon"></i> Chasseur</th>
                <th><i class="fas fa-calendar icon"></i> Date</th>
                <th><i class="fas fa-fish icon"></i> Poissons</th>
            </tr>
            <?php foreach ($tirs as $t): ?>
            <tr>
                <td><?= $t['NOM_POISSON'] ?></td>
                <td><?= $t['LIBELLE_NIVEAU'] ?></td>
                <td><?= $t['PSEUDO'] ?></td>
                <td><?= $t['DATE_CHASSE'] ?></td>
                <td><?= $t['NB_POISSONS'] ?></td>
            </tr>
            <?php endforeach; ?>
        </table>
    </div>
</div>

<?php require "footer.php"; ?>