<?php

// --- Configuration ---
$dossierUpload = 'uploads/';
$tailleMax = 2 * 1024 * 1024; // 2 Mo
$formatsAutorises = [
    'application/pdf',
    'image/jpeg',
    'image/png',
    'image/gif',
    'text/plain',
];
$extensionsAutorisees = ['pdf', 'jpg', 'jpeg', 'png', 'gif', 'txt'];

// --- Variables ---
$message = '';
$succes = false;

// --- Traitement ---
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Vérifier qu'un fichier a été envoyé
    if (!isset($_FILES['fichier']) || $_FILES['fichier']['error'] === UPLOAD_ERR_NO_FILE) {
        $message = 'Aucun fichier sélectionné.';
    } else {
        $fichier = $_FILES['fichier'];

        // Vérifier les erreurs d'upload
        if ($fichier['error'] !== UPLOAD_ERR_OK) {
            $message = 'Erreur lors de l\'envoi du fichier (code : ' . $fichier['error'] . ').';
        }
        // Vérifier la taille
        elseif ($fichier['size'] > $tailleMax) {
            $message = 'Le fichier dépasse la taille maximale autorisée (2 Mo).';
        }
        // Vérifier le type MIME
        elseif (!in_array($fichier['type'], $formatsAutorises)) {
            $message = 'Format de fichier non autorisé. Formats acceptés : PDF, JPG, PNG, GIF, TXT.';
        }
        // Vérifier l'extension
        else {
            $extension = strtolower(pathinfo($fichier['name'], PATHINFO_EXTENSION));

            if (!in_array($extension, $extensionsAutorisees)) {
                $message = 'Extension de fichier non autorisée.';
            }
            // Vérification MIME côté serveur (double vérification)
            else {
                $finfo = new finfo(FILEINFO_MIME_TYPE);
                $mimeReel = $finfo->file($fichier['tmp_name']);

                if (!in_array($mimeReel, $formatsAutorises)) {
                    $message = 'Le contenu du fichier ne correspond pas à un format autorisé.';
                }
                // Tout est OK : déplacer le fichier
                else {
                    // Créer le dossier uploads s'il n'existe pas
                    if (!is_dir($dossierUpload)) {
                        mkdir($dossierUpload, 0755, true);
                    }

                    // Sécuriser le nom du fichier
                    $nomFichier = time() . '_' . basename($fichier['name']);
                    $cheminDestination = $dossierUpload . $nomFichier;

                    if (move_uploaded_file($fichier['tmp_name'], $cheminDestination)) {
                        $succes = true;
                        $message = 'Le fichier « ' . htmlspecialchars($fichier['name']) . ' » a été envoyé avec succès !';
                    } else {
                        $message = 'Erreur lors du déplacement du fichier sur le serveur.';
                    }
                }
            }
        }
    }
} else {
    $message = 'Aucun formulaire soumis.';
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Résultat de l'upload</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
        }

        .container {
            background-color: #fff;
            padding: 40px;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            text-align: center;
            max-width: 500px;
            width: 90%;
        }

        h1 {
            margin-bottom: 20px;
            color: #333;
        }

        .message {
            padding: 15px 20px;
            border-radius: 5px;
            margin-bottom: 25px;
            font-size: 15px;
        }

        .message.succes {
            background-color: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }

        .message.erreur {
            background-color: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }

        a.retour {
            display: inline-block;
            background-color: #333;
            color: #fff;
            text-decoration: none;
            padding: 12px 40px;
            border-radius: 5px;
            font-size: 16px;
            transition: background-color 0.3s;
        }

        a.retour:hover {
            background-color: #555;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Résultat</h1>

        <div class="message <?php echo $succes ? 'succes' : 'erreur'; ?>">
            <?php echo $message; ?>
        </div>

        <a href="index.html" class="retour">Retour</a>
    </div>
</body>
</html>
