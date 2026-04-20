    <?php
    if ($_SERVER["REQUEST_METHOD"] === "POST") {

        // 🔐 1. Honeypot anti-spam (champ caché)
        if (!empty($_POST['website'])) {
            exit("Spam détecté.");
        }

        // 🔐 2. Nettoyage et validation des données
        function nettoyer($data) {
            return trim(htmlspecialchars($data, ENT_QUOTES, 'UTF-8'));
        }

        $nom = nettoyer($_POST['nom'] ?? '');
        $prenom = nettoyer($_POST['prenom'] ?? '');
        $email = filter_var($_POST['email'] ?? '', FILTER_VALIDATE_EMAIL);
        $sujet = nettoyer($_POST['sujet'] ?? '');
        $message = nettoyer($_POST['message'] ?? '');

        // ❗ Vérification obligatoire
        if (!$nom || !$prenom || !$email || !$message) {
            exit("Champs obligatoires manquants.");
        }

        $date_complete = date('d-m-Y H:i:s');

        // 📁 3. Chemin sécurisé
        $base_path = __DIR__; // plus sûr que chemin absolu
        $nom_du_jour = date("Y-m-d");
        $chemin_complet = $base_path . "/archives/" . $nom_du_jour;

        if (!is_dir($chemin_complet)) {
            mkdir($chemin_complet, 0755, true); // pas 0777
        }

        // 📝 4. Nom de fichier sécurisé
        $nom_safe = preg_replace("/[^a-zA-Z0-9]/", "_", $nom);
        $nom_fichier = "contact_" . date("H-i-s") . "_" . $nom_safe . ".txt";
        $chemin_fichier = $chemin_complet . "/" . $nom_fichier;

        // 🧾 5. Contenu
        $contenu = "RÉCEPTION NOUVEAU MESSAGE - C3I Sarl\n";
        $contenu .= "------------------------------------\n";
        $contenu .= "Date    : $date_complete\n";
        $contenu .= "Nom     : $nom\n";
        $contenu .= "Prénom  : $prenom\n";
        $contenu .= "Email   : $email\n";
        $contenu .= "Sujet   : $sujet\n";
        $contenu .= "------------------------------------\n";
        $contenu .= "MESSAGE :\n$message\n";

        file_put_contents($chemin_fichier, $contenu);

        // 📧 6. Envoi email
        $destinataire = "solkobouamoudiya19@gmail.com";
        $sujet_email = "Nouveau client - C3I Sarl";

        $message_email = nl2br($contenu);

        $headers = "MIME-Version: 1.0\r\n";
        $headers .= "Content-type:text/html;charset=UTF-8\r\n";
        $headers .= "From: solkobouamoudiya19@gmail.com\r\n";
        $headers .= "Reply-To: $email\r\n";

        mail($destinataire, $sujet_email, $message_email, $headers);

        // ✅ 7. Réponse utilisateur (pas de téléchargement forcé)
        echo "Votre demande a bien été envoyée.";
        exit;
    }
    ?>