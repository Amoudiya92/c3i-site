<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Récupération et sécurisation des données
    $nom = htmlspecialchars($_POST['nom']);
    $prenom = htmlspecialchars($_POST['prenom']);
    $email = htmlspecialchars($_POST['email']);
    $sujet = htmlspecialchars($_POST['sujet']);
    $message = htmlspecialchars($_POST['message']);
    $date_complete = date('d-m-Y H:i:s');

    // Configuration des chemins
    $base_path = "/home/solkobou-amdy/C3iSarl";
    $nom_du_jour = date("Y-m-d");
    $chemin_complet = $base_path . "/archives/" . $nom_du_jour;

    // 1. Création du dossier si inexistant
    if (!is_dir($chemin_complet)) {
        mkdir($chemin_complet, 0777, true);
    }

    // 2. Préparation du nom de fichier (on utilise .doc pour une ouverture propre dans LibreWriter)
    $nom_fichier_propre = "contact_" . date("H-i-s") . "_" . $nom . ".doc";
    $chemin_fichier_final = $chemin_complet . "/" . $nom_fichier_propre;

    // 3. Construction du contenu
    $contenu = "RÉCEPTION NOUVEAU MESSAGE - C3I Sarl\n";
    $contenu .= "------------------------------------\n";
    $contenu .= "Date    : $date_complete\n";
    $contenu .= "Nom     : $nom\n";
    $contenu .= "Prénom  : $prenom\n";
    $contenu .= "Email   : $email\n";
    $contenu .= "Sujet   : $sujet\n";
    $contenu .= "------------------------------------\n";
    $contenu .= "MESSAGE :\n$message\n";

    // 4. Enregistrement physique sur le serveur
    file_put_contents($chemin_fichier_final, $contenu);

    // 5. Envoi du fichier au navigateur pour téléchargement (si vous le souhaitez toujours)
    // Note : On ne peut pas faire d' "echo" de texte AVANT les headers.
    header('Content-Type: application/msword'); 
    header('Content-Disposition: attachment; filename="' . $nom_fichier_propre . '"');
    header('Content-Length: ' . strlen($contenu));
    
    echo $contenu;
    exit;
}
?>