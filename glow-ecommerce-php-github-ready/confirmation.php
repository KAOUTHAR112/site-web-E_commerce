<?php

declare(strict_types=1);
require_once __DIR__ . '/bootstrap.php';
require_login();

$orderId = filter_var($_SESSION['id_commande'] ?? null, FILTER_VALIDATE_INT, [
    'options' => ['min_range' => 1],
]);

if ($orderId === false) {
    redirect('historique_commandes.php');
}

$db = connectMaBasi();
$clientId = (int) $_SESSION['user_id'];
$statement = $db->prepare(
    'SELECT c.id_commande, c.date_commande, c.statut_commande,
            COALESCE(SUM(l.quantite * l.prix_unitaire), 0) AS total
     FROM commande c
     LEFT JOIN ligne_commande l ON l.id_commande = c.id_commande
     WHERE c.id_commande = ? AND c.id_client = ?
     GROUP BY c.id_commande, c.date_commande, c.statut_commande'
);
$statement->bind_param('ii', $orderId, $clientId);
$statement->execute();
$order = $statement->get_result()->fetch_assoc();

if (!$order) {
    http_response_code(404);
    exit('Commande introuvable.');
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Commande confirmée</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-7">
            <div class="card shadow-sm border-0 text-center">
                <div class="card-header bg-success text-white py-3"><h1 class="h4 mb-0">Commande enregistrée</h1></div>
                <div class="card-body p-4">
                    <p class="lead">Merci, votre commande n°<?php echo (int) $order['id_commande']; ?> a été créée.</p>
                    <p>Statut : <strong><?php echo e($order['statut_commande']); ?></strong></p>
                    <p>Total : <strong><?php echo number_format((float) $order['total'], 2, ',', ' '); ?> €</strong></p>
                    <p>Mode de paiement : <?php echo e($_SESSION['mode_paiement'] ?? 'Non précisé'); ?></p>
                    <div class="d-flex gap-2 justify-content-center">
                        <a href="historique_commandes.php" class="btn btn-outline-primary">Voir l’historique</a>
                        <a href="index.php" class="btn btn-primary">Retour à la boutique</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
</body>
</html>
