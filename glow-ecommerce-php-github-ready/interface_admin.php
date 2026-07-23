<?php

declare(strict_types=1);
require_once __DIR__ . '/bootstrap.php';
require_admin();

$db = connectMaBasi();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $action = (string) ($_POST['action'] ?? '');

    try {
        if ($action === 'add_product' || $action === 'update_product') {
            $name = trim((string) ($_POST['name'] ?? ''));
            $description = trim((string) ($_POST['description'] ?? ''));
            $price = filter_var($_POST['price'] ?? null, FILTER_VALIDATE_FLOAT);
            $category = trim((string) ($_POST['category'] ?? ''));
            $subcategory = trim((string) ($_POST['subcategory'] ?? ''));
            $brand = trim((string) ($_POST['brand'] ?? ''));
            $imageUrl = trim((string) ($_POST['image_url'] ?? ''));

            if ($name === '' || $price === false || $price < 0 || $category === '') {
                throw new InvalidArgumentException('Nom, prix et catégorie sont obligatoires.');
            }

            if ($action === 'add_product') {
                $statement = $db->prepare(
                    'INSERT INTO products (name, description, price, category, subcategory, brand, image_url)
                     VALUES (?, ?, ?, ?, ?, ?, ?)'
                );
                $statement->bind_param('ssdssss', $name, $description, $price, $category, $subcategory, $brand, $imageUrl);
                $statement->execute();
                set_flash('success', 'Produit ajouté avec succès.');
            } else {
                $productId = filter_var($_POST['product_id'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
                if ($productId === false) {
                    throw new InvalidArgumentException('Produit invalide.');
                }
                $statement = $db->prepare(
                    'UPDATE products SET name = ?, description = ?, price = ?, category = ?, subcategory = ?, brand = ?, image_url = ? WHERE id = ?'
                );
                $statement->bind_param('ssdssssi', $name, $description, $price, $category, $subcategory, $brand, $imageUrl, $productId);
                $statement->execute();
                set_flash('success', 'Produit modifié avec succès.');
            }
        } elseif ($action === 'delete_product') {
            $productId = filter_var($_POST['product_id'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
            if ($productId === false) {
                throw new InvalidArgumentException('Produit invalide.');
            }
            $statement = $db->prepare('DELETE FROM products WHERE id = ?');
            $statement->bind_param('i', $productId);
            $statement->execute();
            set_flash('success', 'Produit supprimé.');
        } elseif ($action === 'update_client') {
            $clientId = filter_var($_POST['client_id'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
            $name = trim((string) ($_POST['name'] ?? ''));
            $firstName = trim((string) ($_POST['prenom'] ?? ''));
            $email = filter_var(trim((string) ($_POST['email'] ?? '')), FILTER_VALIDATE_EMAIL);

            if ($clientId === false || $name === '' || $firstName === '' || $email === false) {
                throw new InvalidArgumentException('Informations client invalides.');
            }

            $statement = $db->prepare("UPDATE users SET NOM = ?, PRENOM = ?, EMAIL = ? WHERE ID = ? AND role = 'client'");
            $statement->bind_param('sssi', $name, $firstName, $email, $clientId);
            $statement->execute();
            set_flash('success', 'Client modifié avec succès.');
        } elseif ($action === 'delete_client') {
            $clientId = filter_var($_POST['client_id'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
            if ($clientId === false) {
                throw new InvalidArgumentException('Client invalide.');
            }
            $statement = $db->prepare("DELETE FROM users WHERE ID = ? AND role = 'client'");
            $statement->bind_param('i', $clientId);
            $statement->execute();
            set_flash('success', 'Client supprimé.');
        }
    } catch (Throwable $exception) {
        error_log('Admin action failed: ' . $exception->getMessage());
        $publicMessage = $exception instanceof InvalidArgumentException
            ? $exception->getMessage()
            : 'L’opération n’a pas pu être exécutée. Vérifiez les dépendances associées.';
        set_flash('danger', $publicMessage);
    }

    redirect('interface_admin.php');
}

$editProduct = null;
$editClient = null;

$productIdToEdit = filter_input(INPUT_GET, 'edit_product', FILTER_VALIDATE_INT);
if ($productIdToEdit) {
    $statement = $db->prepare('SELECT * FROM products WHERE id = ? LIMIT 1');
    $statement->bind_param('i', $productIdToEdit);
    $statement->execute();
    $editProduct = $statement->get_result()->fetch_assoc();
}

$clientIdToEdit = filter_input(INPUT_GET, 'edit_client', FILTER_VALIDATE_INT);
if ($clientIdToEdit) {
    $statement = $db->prepare("SELECT ID, NOM, PRENOM, EMAIL FROM users WHERE ID = ? AND role = 'client' LIMIT 1");
    $statement->bind_param('i', $clientIdToEdit);
    $statement->execute();
    $editClient = $statement->get_result()->fetch_assoc();
}

$products = $db->query('SELECT * FROM products ORDER BY id DESC');
$clients = $db->query("SELECT ID, NOM, PRENOM, EMAIL FROM users WHERE role = 'client' ORDER BY ID DESC");
$flash = pull_flash();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Administration — Glow</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<nav class="navbar navbar-dark bg-dark">
    <div class="container">
        <a class="navbar-brand" href="interface_admin.php">Glow — Administration</a>
        <div class="d-flex align-items-center gap-3 text-white">
            <span><?php echo e($_SESSION['user_name'] ?? 'Administrateur'); ?></span>
            <a href="index.php" class="btn btn-outline-light btn-sm">Boutique</a>
            <form method="POST" action="deconnexion.php" class="m-0">
                <?php echo csrf_field(); ?>
                <button class="btn btn-danger btn-sm" type="submit">Déconnexion</button>
            </form>
        </div>
    </div>
</nav>

<main class="container py-4">
    <?php if ($flash): ?>
        <div class="alert alert-<?php echo e($flash['type']); ?>"><?php echo e($flash['message']); ?></div>
    <?php endif; ?>

    <section class="card border-0 shadow-sm mb-5">
        <div class="card-body">
            <h1 class="h3 mb-4"><?php echo $editProduct ? 'Modifier le produit' : 'Ajouter un produit'; ?></h1>
            <form method="POST" class="row g-3">
                <?php echo csrf_field(); ?>
                <input type="hidden" name="action" value="<?php echo $editProduct ? 'update_product' : 'add_product'; ?>">
                <?php if ($editProduct): ?><input type="hidden" name="product_id" value="<?php echo (int) $editProduct['id']; ?>"><?php endif; ?>
                <div class="col-md-6"><label class="form-label">Nom</label><input class="form-control" name="name" required value="<?php echo e($editProduct['name'] ?? ''); ?>"></div>
                <div class="col-md-2"><label class="form-label">Prix</label><input class="form-control" type="number" min="0" step="0.01" name="price" required value="<?php echo e($editProduct['price'] ?? ''); ?>"></div>
                <div class="col-md-4"><label class="form-label">Catégorie</label><input class="form-control" name="category" required value="<?php echo e($editProduct['category'] ?? ''); ?>"></div>
                <div class="col-md-4"><label class="form-label">Sous-catégorie</label><input class="form-control" name="subcategory" value="<?php echo e($editProduct['subcategory'] ?? ''); ?>"></div>
                <div class="col-md-4"><label class="form-label">Marque</label><input class="form-control" name="brand" value="<?php echo e($editProduct['brand'] ?? ''); ?>"></div>
                <div class="col-md-4"><label class="form-label">URL de l’image</label><input class="form-control" name="image_url" value="<?php echo e($editProduct['image_url'] ?? ''); ?>"></div>
                <div class="col-12"><label class="form-label">Description</label><textarea class="form-control" name="description" rows="3"><?php echo e($editProduct['description'] ?? ''); ?></textarea></div>
                <div class="col-12 d-flex gap-2">
                    <button class="btn btn-primary" type="submit"><?php echo $editProduct ? 'Enregistrer' : 'Ajouter'; ?></button>
                    <?php if ($editProduct): ?><a class="btn btn-outline-secondary" href="interface_admin.php">Annuler</a><?php endif; ?>
                </div>
            </form>
        </div>
    </section>

    <section class="mb-5">
        <h2 class="h3 mb-3">Produits</h2>
        <div class="table-responsive bg-white shadow-sm rounded">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-dark"><tr><th>ID</th><th>Nom</th><th>Prix</th><th>Catégorie</th><th>Marque</th><th>Actions</th></tr></thead>
                <tbody>
                <?php while ($product = $products->fetch_assoc()): ?>
                    <tr>
                        <td><?php echo (int) $product['id']; ?></td>
                        <td><?php echo e($product['name']); ?></td>
                        <td><?php echo number_format((float) $product['price'], 2, ',', ' '); ?> €</td>
                        <td><?php echo e($product['category']); ?></td>
                        <td><?php echo e($product['brand']); ?></td>
                        <td class="d-flex gap-2">
                            <a class="btn btn-warning btn-sm" href="?edit_product=<?php echo (int) $product['id']; ?>">Modifier</a>
                            <form method="POST" onsubmit="return confirm('Supprimer ce produit ?');">
                                <?php echo csrf_field(); ?>
                                <input type="hidden" name="action" value="delete_product">
                                <input type="hidden" name="product_id" value="<?php echo (int) $product['id']; ?>">
                                <button class="btn btn-danger btn-sm">Supprimer</button>
                            </form>
                        </td>
                    </tr>
                <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </section>

    <section>
        <h2 class="h3 mb-3">Clients</h2>
        <?php if ($editClient): ?>
            <div class="card border-0 shadow-sm mb-3"><div class="card-body">
                <form method="POST" class="row g-3">
                    <?php echo csrf_field(); ?>
                    <input type="hidden" name="action" value="update_client">
                    <input type="hidden" name="client_id" value="<?php echo (int) $editClient['ID']; ?>">
                    <div class="col-md-3"><input class="form-control" name="name" required value="<?php echo e($editClient['NOM']); ?>"></div>
                    <div class="col-md-3"><input class="form-control" name="prenom" required value="<?php echo e($editClient['PRENOM']); ?>"></div>
                    <div class="col-md-4"><input class="form-control" type="email" name="email" required value="<?php echo e($editClient['EMAIL']); ?>"></div>
                    <div class="col-md-2 d-flex gap-2"><button class="btn btn-primary">Enregistrer</button><a class="btn btn-outline-secondary" href="interface_admin.php">Annuler</a></div>
                </form>
            </div></div>
        <?php endif; ?>
        <div class="table-responsive bg-white shadow-sm rounded">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-dark"><tr><th>ID</th><th>Nom</th><th>Prénom</th><th>E-mail</th><th>Actions</th></tr></thead>
                <tbody>
                <?php while ($client = $clients->fetch_assoc()): ?>
                    <tr>
                        <td><?php echo (int) $client['ID']; ?></td>
                        <td><?php echo e($client['NOM']); ?></td>
                        <td><?php echo e($client['PRENOM']); ?></td>
                        <td><?php echo e($client['EMAIL']); ?></td>
                        <td class="d-flex gap-2">
                            <a class="btn btn-warning btn-sm" href="?edit_client=<?php echo (int) $client['ID']; ?>">Modifier</a>
                            <form method="POST" onsubmit="return confirm('Supprimer ce client ?');">
                                <?php echo csrf_field(); ?>
                                <input type="hidden" name="action" value="delete_client">
                                <input type="hidden" name="client_id" value="<?php echo (int) $client['ID']; ?>">
                                <button class="btn btn-danger btn-sm">Supprimer</button>
                            </form>
                        </td>
                    </tr>
                <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </section>
</main>
</body>
</html>
