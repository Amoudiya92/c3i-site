<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Récupération et sécurisation des données
    $nom = htmlspecialchars($_POST['nom']);
    $prenom = htmlspecialchars($_POST['prenom']);
    $email = htmlspecialchars($_POST['email']);
    $sujet = htmlspecialchars($_POST['sujet']);
    $message = htmlspecialchars($_POST['message']);
    $date_complete = date('d-m-Y H:i:s');

    // Configuration du chemin absolu vers votre dossier
    $base_path = "/home/solkobou-amdy/C3iSarl";
    $nom_du_jour = date("Y-m-d");
    $chemin_complet = $base_path . "/archives/" . $nom_du_jour;

    // 1. Création du dossier du jour s'il n'existe pas
    if (!is_dir($chemin_complet)) {
        mkdir($chemin_complet, 0777, true);
    }

    // 2. Préparation du nom de fichier (Format texte .txt ou .doc pour LibreWriter)
    // Nous utilisons l'heure pour éviter que deux messages le même jour s'écrasent
    $nom_fichier = "contact_" . date("H-i-s") . "_" . $nom . ".txt";
    $chemin_final = $chemin_complet . "/" . $nom_fichier;

    // 3. Construction du contenu du document
    $contenu = "====================================\n";
    $contenu .= "RÉCEPTION MESSAGE - C3I Sarl\n";
    $contenu .= "====================================\n";
    $contenu .= "Date    : $date_complete\n";
    $contenu .= "Nom     : $nom\n";
    $contenu .= "Prénom  : $prenom\n";
    $contenu .= "Email   : $email\n";
    $contenu .= "Sujet   : $sujet\n";
    $contenu .= "------------------------------------\n";
    $contenu .= "MESSAGE :\n$message\n";
    $contenu .= "====================================\n";

    // 4. Enregistrement direct dans le dossier C3iSarl
    if (file_put_contents($chemin_final, $contenu)) {
        echo "<h3>Succès !</h3>";
        echo "Le message de $prenom $nom a été enregistré avec succès.<br>";
        echo "Emplacement : <strong>$chemin_final</strong>";
    } else {
        echo "<h3>Erreur</h3>";
        echo "Impossible d'écrire dans le dossier. Vérifiez les permissions de <strong>$base_path</strong>.";
    }
}
?>