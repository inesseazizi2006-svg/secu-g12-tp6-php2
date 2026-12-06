<?php
    /*
     * addPerson.php : traitement de l'ajout (TP6 slide 8)
     * Ce fichier ne contient que du PHP, pas de HTML (vu dans le slide 58)
     */

    // Début de la session (vu dans le slide 125)
    session_start();

    // On récupère le tableau $persons stocké dans la session par index.php (vu dans le slide 125)
    // isset() + ternaire (vu dans le slide 130) : tableau vide [] si la session n'existe pas encore (slide 63)
    $persons = isset($_SESSION['persons']) ? $_SESSION['persons'] : [];

    // ------------------------------------------------------------------
    // 1) Récupération des données envoyées avec POST (vu dans le slide 92)
    //    isset() : on vérifie que le champ existe (vu dans le slide 130)
    //    Opérateur ternaire ? : (forme simplifiée de condition, vu dans le slide 130)
    //    trim() : élimine les blancs à droite et à gauche (vu dans le slide 130)
    // ------------------------------------------------------------------
    $nom    = isset($_POST['nom'])    ? trim($_POST['nom'])    : "";
    $prenom = isset($_POST['prenom']) ? trim($_POST['prenom']) : "";
    $pointsSaisis = isset($_POST['points']) ? trim($_POST['points']) : "";

    // ------------------------------------------------------------------
    // 2) Validation côté serveur
    // ------------------------------------------------------------------
    $erreur = ""; // variable chaîne de caractères (vu dans le slide 60)

    // Casting (conversion) de la chaîne en entier (vu dans les slides 62 et 130)
    $points = (int) $pointsSaisis;

    // strlen() : taille d'une chaîne (vu dans le slide 130)
    // Conditions if / elseif (vu dans le slide 67), opérateurs de comparaison (vu dans le slide 66)
    if (strlen($nom) == 0) {
        $erreur = "Le nom est obligatoire.";
    } elseif (strlen($prenom) == 0) {
        $erreur = "Le prénom est obligatoire.";
    } elseif (strlen($pointsSaisis) == 0) {
        $erreur = "Les points sont obligatoires.";
    } elseif ($points . "" != $pointsSaisis || $points < 0) {
        // Si on reconvertit l'entier en chaîne (concaténation avec "", vu dans le slide 60)
        // et qu'on ne retrouve pas la saisie, c'est que la saisie n'était pas un entier.
        // Opérateur logique || (OU, vu dans le slide 66)
        $erreur = "Les points doivent être un nombre entier positif.";
    }

    // ------------------------------------------------------------------
    // 3) Ajout ou retour au formulaire
    // ------------------------------------------------------------------
    if ($erreur != "") {
        // On garde le message dans la session pour l'afficher dans formAdd.php (vu dans le slide 125)
        $_SESSION['erreur'] = $erreur;
        // Redirection vers le formulaire (header('Location: ...'), imposé dans TP6 slide 8)
        header('Location: formAdd.php');
    } else {
        // Ajout d'une case à la fin du tableau avec [] (vu dans le slide 63)
        // La nouvelle case est un tableau associatif nom / prenom / points (vu dans le slide 64)
        $persons[] = ['nom' => $nom, 'prenom' => $prenom, 'points' => $points];

        // On remet le tableau modifié dans la session pour que index.php le voie (vu dans le slide 125)
        $_SESSION['persons'] = $persons;

        // Retour à la page principale (TP6 slide 8)
        header('Location: index.php');
    }
?>
