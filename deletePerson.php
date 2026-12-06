<?php
    /*
     * deletePerson.php : traitement de la suppression (TP6 slide 9)
     * Fichier qui contient uniquement du PHP (vu dans le slide 58)
     */

    // Début de la session (vu dans le slide 125)
    session_start();

    // Récupération du tableau $persons depuis la session (vu dans le slide 125)
    // isset() + ternaire (vu dans le slide 130) : tableau vide [] si la session n'existe pas encore (slide 63)
    $persons = isset($_SESSION['persons']) ? $_SESSION['persons'] : [];

    // Nombre de personnes : count() (vu dans le slide 65)
    $lignes = count($persons);

    // ------------------------------------------------------------------
    // 1) Récupération de l'ID envoyé avec POST (vu dans le slide 92)
    //    isset() + ternaire (vu dans le slide 130), trim() (vu dans le slide 130)
    // ------------------------------------------------------------------
    $idSaisi = isset($_POST['id']) ? trim($_POST['id']) : "";

    // Casting en entier (vu dans les slides 62 et 130)
    $id = (int) $idSaisi;

    // ------------------------------------------------------------------
    // 2) Validation côté serveur
    //    L'ID correspond au numéro affiché dans la colonne N° (de 1 à $lignes)
    // ------------------------------------------------------------------
    $erreur = "";

    // if / elseif (vu dans le slide 67), opérateurs == != < > || (vu dans le slide 66)
    if (strlen($idSaisi) == 0) {                 // strlen() (vu dans le slide 130)
        $erreur = "L'ID est obligatoire.";
    } elseif ($id . "" != $idSaisi) {            // concaténation (vu dans le slide 60)
        $erreur = "L'ID doit être un nombre entier.";
    } elseif ($id < 1 || $id > $lignes) {
        $erreur = "Aucune personne ne porte le numéro " . $id . ".";
    }

    // ------------------------------------------------------------------
    // 3) Suppression ou retour au formulaire
    // ------------------------------------------------------------------
    if ($erreur != "") {
        // Message gardé dans la session pour formDelete.php (vu dans le slide 125)
        $_SESSION['erreur'] = $erreur;
        // Redirection (header('Location: ...'), imposé dans TP6 slide 9)
        header('Location: formDelete.php');
    } else {
        // array_splice() : supprime une portion du tableau (vu dans le slide 65)
        // Le numéro N° commence à 1 alors que l'indice du tableau commence à 0 (vu dans le slide 63),
        // d'où $id - 1 (opérateur arithmétique, vu dans le slide 66).
        // array_splice() réindexe le tableau : les numéros seront donc recalculés dans index.php.
        array_splice($persons, $id - 1, 1);

        // Mise à jour de la session (vu dans le slide 125)
        $_SESSION['persons'] = $persons;

        // Retour à la page principale (TP6 slide 9)
        header('Location: index.php');
    }
?>
