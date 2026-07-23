<?php

declare(strict_types=1);
require_once __DIR__ . '/bootstrap.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit('Méthode non autorisée.');
}

verify_csrf();
$_SESSION['panier'] ??= [];

$productId = filter_var($_POST['product_id'] ?? null, FILTER_VALIDATE_INT, [
    'options' => ['min_range' => 1],
]);

if ($productId === false) {
    set_flash('danger', 'Produit invalide.');
    redirect('filtrage.php');
}

if (isset($_POST['delete'])) {
    unset($_SESSION['panier'][$productId]);
    set_flash('success', 'Produit retiré du panier.');
    redirect($_SERVER['HTTP_REFERER'] ?? 'index.php');
}

$quantity = normalize_quantity($_POST['quantity'] ?? 1);

if (isset($_POST['update'])) {
    if (isset($_SESSION['panier'][$productId])) {
        $_SESSION['panier'][$productId]['quantity'] = $quantity;
        set_flash('success', 'Quantité mise à jour.');
    }
    redirect($_SERVER['HTTP_REFERER'] ?? 'index.php');
}

if (isset($_POST['add'])) {
    $db = connectMaBasi();
    $statement = $db->prepare('SELECT id, name, price FROM products WHERE id = ? LIMIT 1');
    $statement->bind_param('i', $productId);
    $statement->execute();
    $product = $statement->get_result()->fetch_assoc();

    if (!$product) {
        set_flash('danger', 'Le produit demandé n’existe pas.');
        redirect('filtrage.php');
    }

    if (isset($_SESSION['panier'][$productId])) {
        $_SESSION['panier'][$productId]['quantity'] = min(
            99,
            $_SESSION['panier'][$productId]['quantity'] + $quantity
        );
    } else {
        $_SESSION['panier'][$productId] = [
            'name' => $product['name'],
            'price' => (float) $product['price'],
            'quantity' => $quantity,
        ];
    }

    set_flash('success', 'Produit ajouté au panier.');
    redirect($_SERVER['HTTP_REFERER'] ?? 'filtrage.php');
}

redirect('index.php');
