<?php
    /*
     * dataJson.php : affichage du contenu du tableau en JSON (TP6 slide 10)
     * Commentaire sur plusieurs lignes (vu dans le slide 59)
     */

    // Début de la session, avant la balise html (vu dans le slide 125)
    session_start();

    // Récupération de $persons depuis la session (vu dans le slide 125)
    // isset() + ternaire (vu dans le slide 130) : tableau vide [] si la session n'existe pas encore (vu dans le slide 63)
    $persons = isset($_SESSION['persons']) ? $_SESSION['persons'] : [];

    // $lignes : nombre de personnes avec count() (vu dans le slide 65)
    $lignes = count($persons);

    // $points : total calculé avec une boucle foreach (vu dans le slide 69)
    $points = 0;
    foreach ($persons as $person) {
        $points = $points + $person['points']; // accès par clé (slide 64), addition (slide 66)
    }

    // Encodage JSON des 3 variables $persons, $lignes et $points (vu dans les slides 131 et 132)
    // On regroupe les variables dans un tableau associatif avec les clés data, lignes, points (vu dans le slide 132)
    $json = json_encode([
        "data"   => $persons,
        "lignes" => $lignes,
        "points" => $points
    ]);
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Console Tableau</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container form_page">

        <h2>Console Tableau</h2>

        <!-- Affichage du JSON avec echo (vu dans les slides 25 et 131) -->
        <p class="json"><?php echo $json; ?></p>

        <!-- Bouton Retour vers index.php (attribut action, vu dans le slide 83) -->
        <form action="index.php" method="GET">
            <input type="submit" class="btn btn_bleu" value="Retour">
        </form>

    </div>
</body>
</html>
