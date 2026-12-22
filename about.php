<?php session_start(); ?>
<!DOCTYPE html>
<html lang="el">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Σχετικά με εμάς - Δημοτική Βιβλιοθήκη</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <header>
        <nav>
            <a href="index.php" class="logo">📚 Δημοτική Βιβλιοθήκη</a>
            <ul>
                <li><a href="index.php">Αρχική</a></li>
                <li><a href="about.php">Σχετικά με εμάς</a></li>
                <?php if (isset($_SESSION['user_id'])): ?>
                    <li><a href="dashboard.php">Dashboard (<?= htmlspecialchars($_SESSION['username']) ?>)</a></li>
                    <li><a href="logout.php">Αποσύνδεση</a></li>
                <?php else: ?>
                    <li><a href="login.php">Σύνδεση</a></li>
                    <li><a href="register.php">Εγγραφή</a></li>
                <?php endif; ?>
            </ul>
        </nav>
    </header>

    <main>
        <section class="hero">
            <h1>Σχετικά με εμάς</h1>
            <p>Η Δημοτική Βιβλιοθήκη είναι ένας ανοιχτός χώρος γνώσης, δημιουργίας και πολιτισμού για όλους.</p>
        </section>

        <section class="grid-2 about-grid">
            <article class="card">
                <img src="assets/images/library-hero.png" alt="Το εσωτερικό της βιβλιοθήκης με βιβλιοστάσια">
                <h2>Ένας χώρος για όλους</h2>
                <p>Στόχος μας είναι να προσφέρουμε σε κάθε κάτοικο έναν φιλόξενο χώρο για διάβασμα, μελέτη, αναζήτηση πληροφοριών και δημιουργική απασχόληση. Η βιβλιοθήκη στηρίζει τη φιλαναγνωσία και ενθαρρύνει τη διά βίου μάθηση.</p>
            </article>
            <article class="card">
                <img src="https://images.unsplash.com/photo-1507842217343-583bb7270b66?auto=format&fit=crop&w=1000&q=85" alt="Ράφια βιβλίων σε φωτεινή βιβλιοθήκη">
                <h2>Οι υπηρεσίες μας</h2>
                <p>Οι επισκέπτες μπορούν να ανακαλύψουν ελληνική και ξένη λογοτεχνία, εκπαιδευτικά και επιστημονικά βιβλία, να αξιοποιήσουν το αναγνωστήριο και να ενημερωθούν για τις δράσεις φιλαναγνωσίας και τις πολιτιστικές εκδηλώσεις μας.</p>
            </article>
        </section>

        <section class="card about-mission">
            <h2>Η αποστολή μας</h2>
            <p>Επιδιώκουμε να κάνουμε τη γνώση προσβάσιμη σε όλους, να ενισχύουμε την εκπαιδευτική και πολιτιστική ζωή της πόλης και να καλλιεργούμε μια ζωντανή κοινότητα αναγνωστών. Με τη βοήθεια των έντυπων συλλογών και των ψηφιακών υπηρεσιών μας, δημιουργούμε γέφυρες επικοινωνίας ανάμεσα στους ανθρώπους και τα βιβλία.</p>
            <p><strong>Πού θα μας βρείτε:</strong> Φωκίωνος Νέγρη, Κυψέλη, Αθήνα, Τ.Κ. 11361.</p>
        </section>
    </main>

    <footer>
        <p>&copy; 2026 Δημοτική Βιβλιοθήκη. Με επιφύλαξη παντός δικαιώματος.</p>
    </footer>
    <script src="assets/js/language.js"></script>
</body>
</html>
