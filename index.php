<?php
require 'auth.php';
require 'db.php';

// 🔍 Récupération du mot de recherche
$search = $_GET['search'] ?? '';

// 🔎 Requête selon le filtre
if (!empty($search)) {
  $stmt = $pdo->prepare("
      SELECT * FROM medicaments 
      WHERE nom LIKE :search OR fournisseur LIKE :search
      ORDER BY id DESC
  ");
  $stmt->execute(['search' => "%$search%"]);
} else {
  $stmt = $pdo->query("SELECT * FROM medicaments ORDER BY id DESC");
}

$medicaments = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>
<!DOCTYPE html>
<html lang="fr">
<header><!-- Dans index.php, quelque part en haut, par exemple dans le header -->
  <div style="text-align: right; margin: 10px;">
    <a href="logout.php"
      style="padding: 8px 12px; background-color:  rgba(0, 122, 204, 0.9); color: white; text-decoration: none; border-radius: 5px;">
      Déconnexion
    </a>
  </div>
</header>

<head>
  <meta charset="UTF-8">
  <title>Gestion des Médicaments</title>
  <link rel="stylesheet" href="assets/style.css">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>

<?php if (isset($_GET['success']) && $_GET['success'] == 1): ?>
  <div class="bg-emerald-500 text-white text-center py-3 font-semibold">
    ✅ Médicament modifié avec succès !
  </div>

<?php endif; ?>

<body class="home">
  <h1>💊 Gestion des Médicaments</h1>

  <!-- 🔍 Barre de recherche -->


  <a href="ajouter.php" class="btn">➕ Ajouter un médicament</a>
  <div class="search-container">
    <form method="get">
      <input type="text" name="search" placeholder="Rechercher un médicament..." value="<?= htmlspecialchars($search) ?>">
      <button type="submit" class="search-btn">Rechercher</button>
      <a href="index.php" class="reset-btn" style="text-decoration:none; padding:10px 15px; border-radius:6px;">Réinitialiser</a>
    </form>
  </div>

  <table>
    <thead>
      <tr>
        <th>Nom</th>
        <th>Prix (DH)</th>
        <th>Quantité</th>
        <th>Expiration</th>
        <th>Fournisseur</th>
        <th>Actions</th>
      </tr>
    </thead>
    <tbody>
      <?php if (count($medicaments) > 0): ?>
        <?php foreach ($medicaments as $m): ?>
          <tr>
            <td><?= htmlspecialchars($m['nom']) ?></td>
            <td><?= htmlspecialchars($m['prix']) ?></td>
            <td><?= htmlspecialchars($m['quantite']) ?></td>
            <td><?= htmlspecialchars($m['date_expiration']) ?></td>
            <td><?= htmlspecialchars($m['fournisseur']) ?></td>
            <td>
              <a href="modifier.php?id=<?= $m['id'] ?>" class="edit">✏️</a>
              <a href="supprimer.php?id=<?= $m['id'] ?>" class="delete" onclick="return confirm('Supprimer ce médicament ?');">🗑️</a>
            </td>
          </tr>
        <?php endforeach; ?>
      <?php else: ?>
        <tr>
          <td colspan="6" style="text-align:center;">Aucun médicament trouvé</td>
        </tr>
      <?php endif; ?>
    </tbody>
  </table>
  <script src="script.js"></script>

</body>

</html>