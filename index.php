<?php session_start(); ?>
<!DOCTYPE html>
<html lang="el">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Δημοτική Βιβλιοθήκη - Αρχική</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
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
            <h1>Καλώς ήρθατε στη Δημοτική Βιβλιοθήκη</h1>
            <p>Ένας σύγχρονος χώρος γνώσης, πολιτισμού και έρευνας ανοιχτός σε όλους τους πολίτες. Ανακαλύψτε χιλιάδες τίτλους βιβλίων και ψηφιακές υπηρεσίες δανεισμού.</p>
        </section>

        <section class="hero-library-image" aria-label="Φωτογραφία της βιβλιοθήκης">
            <img
                src="assets/images/library-hero.png"
                alt="Εσωτερικό σύγχρονης βιβλιοθήκης με βιβλιοστάσια και αναγνωστήριο">
        </section>

        <section class="grid-2">
            <div class="card">
                <img src="https://images.unsplash.com/photo-1507842217343-583bb7270b66?auto=format&fit=crop&w=800&q=80" alt="Αναγνωστήριο Βιβλιοθήκης">
                <h2>Οι Συλλογές & το Αναγνωστήριο</h2>
                <p>Διαθέτουμε πάνω από 25.000 τόμους ελληνικής και ξένης λογοτεχνίας, επιστημονικά συγγράμματα, καθώς και ήσυχο αναγνωστήριο με δωρεάν Wi-Fi.</p>
                <p><strong>Ωράριο Λειτουργίας:</strong> Δευτέρα - Παρασκευή, 08:30 - 20:00</p>
            </div>

            <div class="card">
                <h2>Πού θα μας βρείτε</h2>
                <p>Φωκίωνος Νέγρη, Κυψέλη, Αθήνα, Τ.Κ. 11361 | Τηλ: 210-1234567</p>
                <div id="map"></div>
            </div>
        </section>
    </main>

    <footer>
        <p>&copy; 2026 Δημοτική Βιβλιοθήκη. Με επιφύλαξη παντός δικαιώματος.</p>
    </footer>

    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <script>
        const coords = [38.0004, 23.7354];
        const map = L.map('map').setView(coords, 15);

        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '&copy; OpenStreetMap contributors'
        }).addTo(map);

        L.marker(coords).addTo(map)
            .bindPopup('<b>Δημοτική Βιβλιοθήκη</b><br>Κυψέλη, Αθήνα.')
            .openPopup();
    </script>
    <script src="assets/js/language.js"></script>
</body>
</html>
