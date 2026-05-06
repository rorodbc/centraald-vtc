<?php
session_start(); // AJOUT OBLIGATOIRE

$booking_id = isset($_GET['booking_id']) ? htmlspecialchars($_GET['booking_id']) : '';
$session_id = isset($_SESSION['session_id']) ? htmlspecialchars($_SESSION['session_id']) : '';

// Mise à jour du statut dans la base de données
if ($booking_id) {
    define('DB_HOST', 'localhost');
    define('DB_USER', 'root');
    define('DB_PASS', '');
    define('DB_NAME', 'central');

    $conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
    if (!$conn->connect_error) {
        // Vérifier si la réservation existe
        $checkStmt = $conn->prepare("SELECT status FROM bookings WHERE booking_id = ?");
        $checkStmt->bind_param("s", $booking_id);
        $checkStmt->execute();
        $result = $checkStmt->get_result();

        if ($result->num_rows > 0) {
            // Mettre à jour le statut
            $stmt = $conn->prepare("UPDATE bookings SET status = 'cancelled' WHERE booking_id = ?");
            $stmt->bind_param("s", $booking_id);
            $stmt->execute();
            $stmt->close();
        }
        $checkStmt->close();
        $conn->close();
    }
}

// Nettoyer la session après mise à jour
unset($_SESSION['session_id']);
?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex, nofollow">
    <title>Paiement annulé - VTC Centraald</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            background: linear-gradient(145deg, #e9eef3 0%, #f5f7fa 100%);
            min-height: 100vh;
            font-family: 'Inter', system-ui, -apple-system, sans-serif;
        }

        .cancel-card {
            background: #ffffff;
            border-radius: 32px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.04), 0 8px 16px rgba(0, 0, 0, 0.03);
            border: 1px solid rgba(0, 0, 0, 0.03);
            transition: all 0.3s ease;
        }

        .cross-circle {
            width: 88px;
            height: 88px;
            background: linear-gradient(145deg, #f97316 0%, #ea580c 100%);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 24px;
            box-shadow: 0 12px 24px rgba(249, 115, 22, 0.2);
            animation: fadeScale 0.4s ease-out;
        }

        .cross-circle i {
            font-size: 44px;
            color: white;
        }

        @keyframes fadeScale {
            from {
                opacity: 0;
                transform: scale(0.8);
            }

            to {
                opacity: 1;
                transform: scale(1);
            }
        }

        h1 {
            font-size: 1.8rem;
            font-weight: 700;
            color: #1e293b;
            margin-bottom: 12px;
        }

        .lead-text {
            color: #475569;
            font-size: 1rem;
            font-weight: 400;
            margin-bottom: 28px;
        }

        .info-box {
            background: #fef9e8;
            border-radius: 24px;
            padding: 20px;
            margin: 20px 0;
            border: 1px solid #fde68a;
            transition: all 0.2s ease;
        }

        .info-box i {
            width: 36px;
            height: 36px;
            background: #fffbeb;
            border-radius: 12px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            margin-right: 12px;
            color: #d97706;
        }

        .info-box .info-text {
            font-size: 0.95rem;
            color: #92400e;
            font-weight: 500;
        }

        .info-box .info-sub {
            font-size: 0.85rem;
            color: #b45309;
            margin-top: 4px;
        }

        .btn-primary-custom {
            background: #f97316;
            color: white;
            padding: 14px 28px;
            border-radius: 48px;
            font-weight: 600;
            font-size: 0.95rem;
            transition: all 0.25s ease;
            border: none;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.05);
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }

        .btn-primary-custom:hover {
            background: #ea580c;
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(249, 115, 22, 0.2);
            color: white;
        }

        .btn-outline-custom {
            background: transparent;
            color: #475569;
            padding: 14px 28px;
            border-radius: 48px;
            font-weight: 500;
            font-size: 0.95rem;
            transition: all 0.25s ease;
            border: 1px solid #cbd5e1;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }

        .btn-outline-custom:hover {
            background: #f8fafc;
            border-color: #94a3b8;
            color: #1e293b;
        }

        .divider {
            height: 1px;
            background: linear-gradient(90deg, transparent, #e2e8f0, transparent);
            margin: 24px 0 20px;
        }

        .suggestion-box {
            background: #f8fafc;
            border-radius: 20px;
            padding: 16px;
            margin-top: 20px;
        }

        .suggestion-box p {
            margin: 0;
            font-size: 0.85rem;
            color: #64748b;
        }

        @media (max-width: 576px) {
            .cancel-card {
                padding: 2rem 1.5rem !important;
            }

            .cross-circle {
                width: 72px;
                height: 72px;
            }

            .cross-circle i {
                font-size: 36px;
            }

            .btn-primary-custom,
            .btn-outline-custom {
                padding: 12px 20px;
                font-size: 0.9rem;
                width: 100%;
            }

            .d-flex {
                flex-direction: column;
                gap: 12px !important;
            }
        }
    </style>
</head>

<body>
    <div class="container d-flex align-items-center justify-content-center min-vh-100 py-5">
        <div class="row justify-content-center w-100">
            <div class="col-lg-6 col-md-8 col-12">
                <div class="cancel-card text-center p-4 p-md-5">

                    <!-- Icône annulation -->
                    <div class="cross-circle">
                        <i class="fas fa-times"></i>
                    </div>

                    <!-- Titre principal -->
                    <h1>Paiement non finalisé</h1>

                    <!-- Message principal -->
                    <p class="lead-text">
                        Vous avez interrompu le processus de paiement. Aucun montant n'a été prélevé.
                    </p>

                    <!-- Information rassurante -->
                    <div class="info-box text-start">
                        <div class="d-flex align-items-center">
                            <i class="fas fa-shield-alt fa-fw"></i>
                            <div>
                                <div class="info-text">Transaction sécurisée</div>
                                <div class="info-sub">Aucune carte n'a été débitée. Vos données restent confidentielles.</div>
                            </div>
                        </div>
                    </div>

                    <!-- Proposition d'aide -->
                    <div class="suggestion-box text-start">
                        <div class="d-flex align-items-center">
                            <i class="fas fa-headset text-primary me-3" style="font-size: 1.2rem;"></i>
                            <div>
                                <small class="text-muted d-block">Un problème ? Une question ?</small>
                                <small class="text-dark fw-semibold">Service client 24h/24 : <a href="tel:+33699314215" class="text-decoration-none">06 99 31 42 15</a></small>
                            </div>
                        </div>
                    </div>

                    <div class="divider"></div>

                    <!-- Boutons d'action -->
                    <div class="d-flex gap-3 justify-content-center mt-2">
                        <a href="index.php#booking" class="btn-primary-custom">
                            <i class="fas fa-home me-2"></i> Accueil
                        </a>
                        <a href="javascript:history.back()" class="btn-outline-custom">
                            <i class="fas fa-redo-alt me-2"></i> Réessayer
                        </a>
                    </div>

                    <!-- Lien support silencieux -->
                    <div class="mt-4">
                        <small class="text-muted" style="font-size: 0.7rem;">
                            <i class="far fa-clock me-1"></i> Assistance disponible 7j/7
                        </small>
                    </div>

                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>