<?php

declare(strict_types=1);
require_once __DIR__ . '/bootstrap.php';
require_login();

if (empty($_SESSION['panier'])) {
    set_flash('warning', 'Votre panier est vide.');
    redirect('filtrage.php');
}

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();

    $allowedPayments = ['Carte bancaire', 'Paiement à la livraison'];
    $paymentMethod = (string) ($_POST['mode_paiement'] ?? '');

    if (!in_array($paymentMethod, $allowedPayments, true)) {
        $message = 'Mode de paiement invalide.';
    } else {
        $db = connectMaBasi();
        $db->begin_transaction();

        try {
            $clientId = (int) $_SESSION['user_id'];
            $status = $paymentMethod === 'Carte bancaire' ? 'Payée' : 'En attente';

            $orderStatement = $db->prepare(
                'INSERT INTO commande (id_client, date_commande, statut_commande) VALUES (?, NOW(), ?)'
            );
            $orderStatement->bind_param('is', $clientId, $status);
            $orderStatement->execute();
            $orderId = $db->insert_id;

            $productStatement = $db->prepare('SELECT name, price FROM products WHERE id = ? LIMIT 1');
            $lineStatement = $db->prepare(
                'INSERT INTO ligne_commande (id_commande, id_produit, quantite, prix_unitaire) VALUES (?, ?, ?, ?)'
            );

            foreach ($_SESSION['panier'] as $productId => $cartItem) {
                $productId = (int) $productId;
                $quantity = normalize_quantity($cartItem['quantity'] ?? 1);

                $productStatement->bind_param('i', $productId);
                $productStatement->execute();
                $databaseProduct = $productStatement->get_result()->fetch_assoc();

                if (!$databaseProduct) {
                    throw new RuntimeException('Un produit du panier n’existe plus.');
                }

                $price = (float) $databaseProduct['price'];
                $lineStatement->bind_param('iiid', $orderId, $productId, $quantity, $price);
                $lineStatement->execute();
            }

            $db->commit();
            $_SESSION['id_commande'] = $orderId;
            $_SESSION['mode_paiement'] = $paymentMethod;
            unset($_SESSION['panier']);

            redirect('confirmation.php');
        } catch (Throwable $exception) {
            $db->rollback();
            error_log('Order creation failed: ' . $exception->getMessage());
            $message = 'La commande n’a pas pu être enregistrée. Veuillez réessayer.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Finaliser la commande</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-7 col-lg-6">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-primary text-white text-center py-3">
                    <h1 class="h4 mb-0">Finaliser la commande</h1>
                </div>
                <div class="card-body p-4">
                    <?php if ($message !== ''): ?>
                        <div class="alert alert-danger"><?php echo e($message); ?></div>
                    <?php endif; ?>
                    <p class="text-muted">Le paiement est simulé dans cette application académique. Aucune donnée bancaire n’est collectée.</p>
                    <form method="POST" action="effectuer_commande.php">
                        <?php echo csrf_field(); ?>
                        <div class="mb-3">
                            <label for="mode_paiement" class="form-label">Mode de paiement</label>
                            <select name="mode_paiement" id="mode_paiement" class="form-select" required>
                                <option value="Carte bancaire">Carte bancaire — simulation</option>
                                <option value="Paiement à la livraison">Paiement à la livraison</option>
                            </select>
                        </div>
                        <button type="submit" class="btn btn-success w-100">Confirmer la commande</button>
                    </form>
                    <a href="index.php" class="btn btn-link w-100 mt-2">Retour au panier</a>
                </div>
            </div>
        </div>
    </div>
</div>
</body>
</html>
