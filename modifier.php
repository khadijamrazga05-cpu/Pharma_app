<?php
require 'db.php';

$id = $_GET['id'] ?? null;
if (!$id) {
 header("Location: index.php?success=1");
exit;
  exit;
}

$stmt = $pdo->prepare("SELECT * FROM medicaments WHERE id = ?");
$stmt->execute([$id]);
$med = $stmt->fetch();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $nom = $_POST['nom'];
  $desc = $_POST['description'];
  $prix = $_POST['prix'];
  $quantite = $_POST['quantite'];
  $date_exp = $_POST['date_expiration'];
  $fourn = $_POST['fournisseur'];

  $sql = "UPDATE medicaments SET nom=?, description=?, prix=?, quantite=?, date_expiration=?, fournisseur=? WHERE id=?";
  $stmt = $pdo->prepare($sql);
  $stmt->execute([$nom, $desc, $prix, $quantite, $date_exp, $fourn, $id]);
  header("Location: index.php");
  exit;
}
?>

<!DOCTYPE html>
<html lang="fr">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Modifier un Médicament</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <style>
    body {
      font-family: 'Inter', sans-serif;
      background: linear-gradient(135deg, rgba(16, 185, 129, 0.6), rgba(59, 130, 246, 0.5)),
        url('https://images.unsplash.com/photo-1588776814546-ec4a6c53e1c6?auto=format&fit=crop&w=1400&q=80');
      background-size: cover;
      background-position: center;
      background-repeat: no-repeat;
      backdrop-filter: blur(5px);
      min-height: 100vh;
    }

    .fade-in {
      animation: fadeIn 0.8s ease-in-out;
    }

    @keyframes fadeIn {
      from {
        opacity: 0;
        transform: translateY(15px);
      }

      to {
        opacity: 1;
        transform: translateY(0);
      }
    }
  </style>
</head>

<body class="flex flex-col items-center justify-center min-h-screen p-4">

  <div class="bg-white/90 p-8 md:p-12 rounded-2xl shadow-2xl w-full max-w-4xl fade-in">
    <h1 class="text-4xl font-extrabold mb-10 text-center text-gray-800 drop-shadow-sm">
      Modifier un Médicament
    </h1>

    <form method="POST" class="space-y-8">

      <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
        <div class="space-y-6">
          <div>
            <label for="nom" class="block text-sm font-medium text-gray-700 mb-1">Nom du Médicament <span class="text-red-500">*</span></label>
            <input type="text" id="nom" name="nom" value="<?= htmlspecialchars($med['nom']) ?>" required
              class="w-full p-3 border border-gray-300 rounded-lg focus:ring-emerald-500 focus:border-emerald-500 shadow-sm">
          </div>

          <div class="flex space-x-4">
            <div class="w-1/2">
              <label for="prix" class="block text-sm font-medium text-gray-700 mb-1">Prix (DH)</label>
              <input type="number" id="prix" name="prix" step="0.01" value="<?= htmlspecialchars($med['prix']) ?>"
                class="w-full p-3 border border-gray-300 rounded-lg focus:ring-emerald-500 focus:border-emerald-500 shadow-sm">
            </div>

            <div class="w-1/2">
              <label for="quantite" class="block text-sm font-medium text-gray-700 mb-1">Quantité</label>
              <input type="number" id="quantite" name="quantite" value="<?= htmlspecialchars($med['quantite']) ?>"
                class="w-full p-3 border border-gray-300 rounded-lg focus:ring-emerald-500 focus:border-emerald-500 shadow-sm">
            </div>
          </div>
        </div>

        <div class="space-y-6">
          <div>
            <label for="date_expiration" class="block text-sm font-medium text-gray-700 mb-1">Date d’expiration</label>
            <input type="date" id="date_expiration" name="date_expiration" value="<?= htmlspecialchars($med['date_expiration']) ?>"
              class="w-full p-3 border border-gray-300 rounded-lg focus:ring-emerald-500 focus:border-emerald-500 shadow-sm">
          </div>

          <div>
            <label for="fournisseur" class="block text-sm font-medium text-gray-700 mb-1">Fournisseur</label>
            <input type="text" id="fournisseur" name="fournisseur" value="<?= htmlspecialchars($med['fournisseur']) ?>"
              class="w-full p-3 border border-gray-300 rounded-lg focus:ring-emerald-500 focus:border-emerald-500 shadow-sm"
              placeholder="Entrez le nom du fournisseur">
          </div>
        </div>
      </div>

      <div>
        <label for="description" class="block text-sm font-medium text-gray-700 mb-1">Description</label>
        <textarea id="description" name="description" rows="3"
          class="w-full p-3 border border-gray-300 rounded-lg focus:ring-emerald-500 focus:border-emerald-500 shadow-sm"><?= htmlspecialchars($med['description']) ?></textarea>
      </div>

      <div class="flex justify-center space-x-6 pt-4">
        <button type="submit"
          class="flex items-center justify-center px-6 py-3 bg-emerald-600 text-white font-semibold rounded-lg shadow-md hover:bg-emerald-700 focus:ring-4 focus:ring-emerald-500 transform hover:scale-[1.02] transition">
          💾 Modifier
        </button>

        <a href="index.php"
          class="flex items-center justify-center px-6 py-3 bg-gray-200 text-gray-700 font-semibold rounded-lg shadow-md hover:bg-gray-300 focus:ring-4 focus:ring-gray-400 transition">
          ⬅ Retour
        </a>
      </div>
    </form>
  </div>

</body>

</html>