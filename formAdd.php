<?php
    /*
     * formAdd.php : page d'insertion (TP6 slide 8)
     * Commentaire sur plusieurs lignes (vu dans le slide 59)
     */

    // Début de la session, avant la balise html (vu dans le slide 125)
    // Nécessaire pour lire un éventuel message d'erreur laissé par addPerson.php
    session_start();

    // Variable chaîne de caractères vide (vu dans le slide 60)
    $erreur = "";

    // isset() : la variable existe-t-elle dans la session ? (vu dans les slides 130 et 125)
    if (isset($_SESSION['erreur'])) {
        $erreur = $_SESSION['erreur'];
        // On vide le message pour qu'il ne s'affiche qu'une seule fois
        // (affectation d'une chaîne vide, vu dans les slides 59 et 60)
        $_SESSION['erreur'] = "";
    }
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Ajouter une personne</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container form_page">

        <h2>Ajouter une personne</h2>

        <?php
            // Condition : on n'affiche le message que s'il n'est pas vide (vu dans le slide 67)
            // Opérateur d'inégalité != (vu dans le slide 66)
            if ($erreur != "") {
                // echo + concaténation (vu dans les slides 25 et 60)
                echo "<p class=\"erreur\">" . $erreur . "</p>";
            }
        ?>

        <!-- Formulaire envoyé à addPerson.php (attribut action, vu dans le slide 83)
             avec la méthode POST : les données partent dans le corps de la requête (vu dans le slide 91) -->
        <form action="addPerson.php" method="POST">
            <!-- Les attributs name sont imposés par l'énoncé (TP6 slide 8) :
                 ce sont les clés qu'on lira dans $_POST (vu dans le slide 92) -->
            <label>Nom:</label>
            <input type="text" name="nom"><br>

            <label>Prénom:</label>
            <input type="text" name="prenom"><br>

            <label>Points:</label>
            <input type="text" name="points"><br>

            <!-- Bouton submit qui envoie le formulaire (vu dans le slide 82) -->
            <input type="submit" class="btn btn_bleu" value="Ajouter">
        </form>

        <!-- Bouton Annuler : un formulaire dont l'action ramène à index.php (vu dans le slide 83) -->
        <form action="index.php" method="GET">
            <input type="submit" class="btn btn_bleu" value="Annuler">
        </form>

    </div>
</body>
</html>
