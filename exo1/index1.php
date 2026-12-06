<?php

// Script PHP : balise <?php ...  ( le slide 58)
// Chaque instruction se termine par un point virgule ( le slide 59)

// Déclaration d'un tableau associatif : clé = nom, valeur = moyenne ( le slide 64)
$etudiantsNote = [
    "JOHN"   => 9,
    "BOB"    => 15.5,
    "RAYANE" => 7,
    "ROSIE"  => 13
];

// Déclaration d'une fonction avec paramètre et retour ( le slide 71)
// $note est une variable locale à la fonction ( les slides 73 et 75)
function estAdmissible($note)
{
    // Opérateur relationnel >= ( le slide 66)
    return $note >= 10;
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Etudiants-Note</title>
</head>
<body>
    <!-- Code HTML mélangé avec du PHP ( les slides 27 et 58) -->
    <table id="table1" border="1">
        <tr>
            <th>Etudiant</th>
            <th>Note</th>
        </tr>
        <?php
        // Boucle foreach sur un tableau associatif : clé => valeur ( le slide 69)
        foreach ($etudiantsNote as $nom => $note) {

            // Appel de la fonction estAdmissible ( le slide 71)
            // Condition if / else ( le slide 67)
            if (estAdmissible($note)) {
                $couleur = "rgb(136,248,136)"; // vert
            } else {
                $couleur = "rgb(251,173,173)"; // rouge
            }

            // Affichage avec echo et concaténation avec le point ( les slides 25 et 60)
            // $etudiantsNote est une variable globale accessible ici ( le slide 75)
            echo '<tr class="row">';
            echo '<td class="etud">' . $nom . '</td>';
            echo '<td class="note" style="background-color:' . $couleur . ';">' . $note . '</td>';
            echo '</tr>';
        }
        ?>
    </table>
</body>
</html>
