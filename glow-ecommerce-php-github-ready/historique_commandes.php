<?php

declare(strict_types=1);
require_once __DIR__ . '/bootstrap.php';
require_login();

$db = connectMaBasi();
$clientId = (int) $_SESSION['user_id'];
$statement = $db->prepare(
    'SELECT c.id_commande, c.date_commande, c.statut_commande,
            COALESCE(SUM(lc.quantite * lc.prix_unitaire), 0) AS total
     FROM commande c
     LEFT JOIN ligne_commande lc ON lc.id_commande = c.id_commande
     WHERE c.id_client = ?
     GROUP BY c.id_commande, c.date_commande, c.statut_commande
     ORDER BY c.date_commande DESC'
);
$statement->bind_param('i', $clientId);
$statement->execute();
$result = $statement->get_result();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Historique des commandes</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: 'Poppins', sans-serif;
        }

        body {
            background: linear-gradient(135deg, #fdfcfb, #f8f9fa);
        }

        .container {
            margin-top: 50px;
        }

        .card {
            border: none;
            border-radius: 16px;
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.1);
        }

        .card-header {
            background: linear-gradient(135deg, #FFC43F, #FFB800);
            color: white;
            font-size: 24px;
            font-weight: bold;
            border-top-left-radius: 16px;
            border-top-right-radius: 16px;
        }

        .card-body {
            background: rgba(255, 255, 255, 0.8);
            border-bottom-left-radius: 16px;
            border-bottom-right-radius: 16px;
        }

        .table {
            background: rgba(255, 255, 255, 0.9);
            border-radius: 12px;
            overflow: hidden;
        }

        .table th {
            background: rgba(255, 196, 63, 0.8);
            color: white;
            text-align: center;
        }

        .table td {
            text-align: center;
            vertical-align: middle;
        }

        .badge-success {
            background-color: #28a745;
        }

        .badge-warning {
            background-color: #FFC107;
            color: #000;
        }

        .badge-secondary {
            background-color: #6c757d;
        }

        .btn-primary {
            background: linear-gradient(135deg, #FFC43F, #FFB800);
            border: none;
            font-weight: bold;
            color: white;
        }

        .btn-primary:hover {
            background: linear-gradient(135deg, #FFB800, #FFC43F);
            box-shadow: 0 4px 10px rgba(255, 196, 63, 0.5);
        }

        .alert-info {
            background: rgba(255, 196, 63, 0.2);
            color: #FFC43F;
            font-weight: bold;
        }
    </style>
</head>
<body>
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-md-10">
                <div class="card shadow-sm">
                    <div class="card-header text-center">
                        <h3>Historique des commandes</h3>
                    </div>
                    <div class="card-body">
                        <?php if (mysqli_num_rows($result) > 0): ?>
                            <table class="table table-bordered table-hover">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Date</th>
                                        <th>Statut</th>
                                        <th>Total</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php while ($commande = mysqli_fetch_assoc($result)): ?>
                                        <tr>
                                            <td><?php echo (int) $commande['id_commande']; ?></td>
                                            <td><?php echo e($commande['date_commande']); ?></td>
                                            <td>
                                                <?php if ($commande['statut_commande'] === 'Payée'): ?>
                                                    <span class="badge badge-success">Payée</span>
                                                <?php elseif ($commande['statut_commande'] === 'En attente'): ?>
                                                    <span class="badge badge-warning">En attente</span>
                                                <?php else: ?>
                                                    <span class="badge badge-secondary"><?php echo htmlspecialchars($commande['statut_commande']); ?></span>
                                                <?php endif; ?>
                                            </td>
                                            <td><?php echo number_format($commande['total'], 2); ?> €</td>
                                        </tr>
                                    <?php endwhile; ?>
                                </tbody>
                            </table>
                        <?php else: ?>
                            <div class="alert alert-info text-center">
                                Vous n'avez pas encore passé de commande.
                            </div>
                        <?php endif; ?>
                    </div>
                    <div class="card-footer text-center">
                        <a href="index.php" class="btn btn-primary">Retourner à la boutique</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>