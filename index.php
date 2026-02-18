<?php
session_start();

// 1. Initialisation du tableau de produits dans la session si vide
if (!isset($_SESSION['produits'])) {
    $_SESSION['produits'] = [
        [
            'id' => 5,
            'libelle' => 'SAMSUNG SERIE 9',
            'prix' => 7500,
            'discount' => 0,
            'categorie' => 'TV',
            'image' => 'samsung_serie9.png',
            'date_creation' => '2022-11-14 00:00:00'
        ],
        [
            'id' => 6,
            'libelle' => 'SAMSUNG S8',
            'prix' => 6000,
            'discount' => 10,
            'categorie' => 'TV',
            'image' => 'samsung_s8.png',
            'date_creation' => '2022-11-17 00:00:00'
        ]
    ];
}

// 2. Logique CRUD (Ajout / Suppression)
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['action']) && $_POST['action'] == 'ajouter') {
        $nouveauProduit = [
            'id' => rand(12, 999),
            'libelle' => $_POST['libelle'],
            'prix' => $_POST['prix'],
            'discount' => $_POST['discount'],
            'categorie' => $_POST['categorie'],
            'image' => 'default.png', // Simplifié pour l'exemple
            'date_creation' => date('Y-m-d H:i:s')
        ];
        $_SESSION['produits'][] = $nouveauProduit;
    }
}

if (isset($_GET['delete'])) {
    $idToDelete = $_GET['delete'];
    foreach ($_SESSION['produits'] as $key => $produit) {
        if ($produit['id'] == $idToDelete) {
            unset($_SESSION['produits'][$key]);
        }
    }
    $_SESSION['produits'] = array_values($_SESSION['produits']); // Réindexer
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Ecommerce - Gestion Stock</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4">
    <div class="container">
        <a class="navbar-brand" href="#">Ecommerce</a>
    </div>
</nav>

<div class="container">
    <div class="row">
        <div class="col-md-4">
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-primary text-white">Ajouter un produit</div>
                <div class="card-body">
                    <form method="POST">
                        <input type="hidden" name="action" value="ajouter">
                        <div class="mb-3">
                            <label class="form-label">Libellé</label>
                            <input type="text" name="libelle" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Prix ($)</label>
                            <input type="number" name="prix" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Discount (%)</label>
                            <input type="number" name="discount" class="form-control" value="0">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Catégorie</label>
                            <select name="categorie" class="form-select">
                                <option value="TV">TV</option>
                                <option value="Produits laitiers">Produits laitiers</option>
                                <option value="Cosmetic/maquillage">Cosmetic/maquillage</option>
                            </select>
                        </div>
                        <button type="submit" class="btn btn-success w-100">Ajouter produit</button>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-md-8">
            <div class="card shadow-sm">
                <div class="card-header bg-white">
                    <h5 class="mb-0">Liste des produits</h5>
                </div>
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>#ID</th>
                                <th>Libellé</th>
                                <th>Prix</th>
                                <th>Remise</th>
                                <th>Catégorie</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($_SESSION['produits'] as $p): ?>
                            <tr>
                                <td><?php echo $p['id']; ?></td>
                                <td><strong><?php echo $p['libelle']; ?></strong></td>
                                <td><?php echo $p['prix']; ?> $</td>
                                <td><span class="badge bg-danger"><?php echo $p['discount']; ?>%</span></td>
                                <td><?php echo $p['categorie']; ?></td>
                                <td>
                                    <a href="#" class="btn btn-sm btn-info text-white">Modifier</a>
                                    <a href="?delete=<?php echo $p['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Supprimer ?')">Supprimer</a>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
</body>
</html>
