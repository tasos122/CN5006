<?php
require_once 'includes/auth.php';
requireLogin();

$role_id = (int)$_SESSION['role_id'];
$role_label = ($role_id === 2) ? 'Βιβλιοθηκονόμος' : 'Μέλος';
?>
<!DOCTYPE html>
<html lang="el">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Δημοτική Βιβλιοθήκη</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <header>
        <nav>
            <a href="index.php" class="logo">📚 Δημοτική Βιβλιοθήκη</a>
            <ul>
                <li><a href="index.php">Δημόσια Αρχική</a></li>
                <li><a href="logout.php">Αποσύνδεση</a></li>
            </ul>
        </nav>
    </header>

    <main>
        <div class="dashboard-grid">
            <aside class="sidebar">
                <h3>Μενού Πλοήγησης</h3>
                <ul>
                    <li><a href="dashboard.php">🏠 Αρχική Dashboard</a></li>

                    <?php if ($role_id === 1): ?>
                        <li><a href="member_catalog.php">📖 Κατάλογος & Κρατήσεις</a></li>
                        <li><a href="member_loans.php">📋 Οι Δανεισμοί μου</a></li>
                    <?php elseif ($role_id === 2): ?>
                        <li><a href="librarian_books.php">➕ Διαχείριση Βιβλίων</a></li>
                        <li><a href="librarian_loans.php">🔄 Διαχείριση Δανεισμών</a></li>
                    <?php endif; ?>
                </ul>
            </aside>

            <section class="card">
                <h1>Καλώς ήρθες, <?= htmlspecialchars($_SESSION['username']) ?>!</h1>
                <p style="margin-top: 0.5rem;">Συνδεθήκατε με ρόλο: <strong><?= $role_label ?></strong> (ID Ρόλου: <?= $role_id ?>)</p>
                <hr style="margin: 1.5rem 0; border: 0; border-top: 1px solid #e2e8f0;">
                <p>Αυτός είναι ο κεντρικός πίνακας ελέγχου (Dashboard) της εφαρμογής. Επιλέξτε μια λειτουργία από το αριστερό μενού. </p>
            </section>
        </div>
    </main>
    <script src="assets/js/language.js"></script>
</body>
</html>
