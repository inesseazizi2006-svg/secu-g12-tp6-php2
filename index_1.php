<?php
    /*
     * index.php : page principale (TP6 slide 7 - Affichage initial)
     * Commentaire sur plusieurs lignes (vu dans le slide 59)
     */

    // On lance la session AVANT la balise html (vu dans le slide 125)
    // Elle permet de garder $persons d'une page à une autre (vu dans les slides 117 à 124)
    session_start();

    // Condition if/else (vu dans le slide 67)
    // isset() : contrôler l'état d'une variable (vu dans le slide 130)
    // $_SESSION : variable superglobale (vu dans les slides 76 et 125)
    if (isset($_SESSION['persons'])) {
        // La session existe déjà : on récupère le tableau stocké dans la session (vu dans le slide 125)
        $persons = $_SESSION['persons'];
    } else {
        // Première visite : on déclare le tableau $persons
        // C'est un tableau indexé (vu dans le slide 63) dont chaque case est
        // un tableau associatif avec les attributs nom, prenom, points (vu dans le slide 64)
        // Syntaxe courte [ ] (vu dans le slide 63 et le slide 132)
        $persons = [
            ['nom' => 'nom1', 'prenom' => 'prenom1', 'points' => 5],
            ['nom' => 'nom2', 'prenom' => 'prenom2', 'points' => 10],
            ['nom' => 'nom3', 'prenom' => 'prenom3', 'points' => 15]
        ];
        // On stocke le tableau dans la session (vu dans le slide 125)
        $_SESSION['persons'] = $persons;
    }

    // Nombre de lignes : fonction count() (vu dans le slide 65)
    $lignes = count($persons);

    // Total des points : boucle foreach (vu dans le slide 69)
    $points = 0; // variable de type entier (vu dans le slide 60)
    foreach ($persons as $person) {
        // Accès à un tableau associatif par sa clé (vu dans le slide 64)
        // Opérateur arithmétique + (vu dans le slide 66)
        $points = $points + $person['points'];
    }
?>
<!DOCTYPE html>
<!-- Un fichier PHP peut contenir du HTML mélangé avec du PHP (vu dans les slides 27 et 58) -->
<html>
<head>
    <meta charset="UTF-8">
    <title>TP6 - PHP (part 2)</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">

        <table>
            <tr>
                <th>N°</th>
                <th>Nom</th>
                <th>Prénom</th>
                <th>Points</th>
                <th>Select</th>
            </tr>
            <?php
                // PHP génère autant de lignes <tr> que de personnes dans $persons
                // (principe de la page générée dynamiquement, vu dans les slides 16 à 19 et 28)
                // Boucle foreach avec clé => valeur (vu dans le slide 69)
                foreach ($persons as $indice => $person) {
                    // Le numéro est calculé dynamiquement : indice + 1 (vu dans le slide 66)
                    $numero = $indice + 1;
                    // echo affiche du HTML, concaténation avec le point (.) (vu dans les slides 25, 26 et 60)
                    // Les variables entre guillemets doubles sont interprétées (vu dans le slide 61)
                    echo "<tr class=\"row\">";
                    echo "<td class=\"col_number\">$numero</td>";
                    echo "<td class=\"col_text\">" . $person['nom'] . "</td>";
                    echo "<td class=\"col_text\">" . $person['prenom'] . "</td>";
                    echo "<td class=\"col_number\">" . $person['points'] . "</td>";
                    echo "<td class=\"col_chkbox\"><input type=\"checkbox\"></td>";
                    echo "</tr>";
                }
            ?>
        </table>

        <!-- Espace résumant le contenu du tableau (TP6 slide 6 : id p1 et p3) -->
        <div class="resume">
            <!-- echo d'une variable au milieu du HTML (vu dans les slides 27 et 86) -->
            <p id="p1"><?php echo $lignes; ?> ligne(s)</p>
            <p id="p3">Total point(s)= <?php echo $points; ?></p>
        </div>

        <!-- Boutons de contrôle : chaque bouton est un formulaire dont l'attribut action
             indique la page à ouvrir (vu dans le slide 83) -->
        <div class="controles">
            <form action="dataJson.php" method="GET">
                <input type="submit" class="btn btn_console" value="Console Tableau">
            </form>
            <form action="formDelete.php" method="GET">
                <input type="submit" class="btn btn_supprimer" value="Supprimer">
            </form>
            <form action="formAdd.php" method="GET">
                <input type="submit" class="btn btn_ajouter" value="Ajouter">
            </form>
        </div>

    </div>
</body>
</html>
