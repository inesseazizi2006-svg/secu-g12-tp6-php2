<?php
    /*
     * formDelete.php : page de suppression (TP6 slide 9)
     * Commentaire sur plusieurs lignes (vu dans le slide 59)
     */

    // Début de la session, avant la balise html (vu dans le slide 125)
    session_start();

    $erreur = ""; // chaîne vide (vu dans le slide 60)

    // Lecture d'un éventuel message laissé par deletePerson.php
    // isset() (vu dans le slide 130), $_SESSION (vu dans le slide 125), if (vu dans le slide 67)
    if (isset($_SESSION['erreur'])) {
        $erreur = $_SESSION['erreur'];
        $_SESSION['erreur'] = ""; // on vide le message après lecture
    }
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Supprimer une personne</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container form_page">

        <h2>Supprimer une personne</h2>

        <?php
            // Condition + opérateur != (vu dans les slides 66 et 67)
            if ($erreur != "") {
                // echo + concaténation (vu dans les slides 25 et 60)
                echo "<p class=\"erreur\">" . $erreur . "</p>";
            }
        ?>

        <!-- Formulaire envoyé à deletePerson.php (attribut action, vu dans le slide 83)
             avec la méthode POST (vu dans le slide 91) -->
        <form action="deletePerson.php" method="POST">
            <!-- name="id" imposé par l'énoncé (TP6 slide 9) : clé lue dans $_POST (vu dans le slide 92) -->
            <label>ID:</label>
            <input type="text" name="id"><br>

            <input type="submit" class="btn btn_bleu" value="Supprimer">
        </form>

        <!-- Bouton Annuler : retour à index.php (attribut action, vu dans le slide 83) -->
        <form action="index.php" method="GET">
            <input type="submit" class="btn btn_bleu" value="Annuler">
        </form>

    </div>
</body>
</html>
