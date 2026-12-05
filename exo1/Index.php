<?php

// Tableau associatif "etudiantsNote" : clé = nom, valeur = moyenne (vu dans le slide 64)
$etudiantsNote = array('JOHN' => 9, 'BOB' => 15.5, 'RAYANE' => 7, 'ROSIE' => 13);

// Déclaration d'une fonction avec paramètre et retour (vu dans le slide 71)
function estAdmissible($note) {
    // Opérateur relationnel >= (vu dans le slide 66)
    return $note >= 10;
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Etudiants-Note</title>
</head>
<body>
<!-- PHP mélangé avec du HTML (vu dans les slides 27 et 58) -->
<table id="table1" border="1">
    <tr>
        <th>Etudiant</th>
        <th>Note</th>
    </tr>
    <?php
    // Boucle foreach sur un tableau associatif clé=>valeur (vu dans le slide 69)
    foreach ($etudiantsNote as $nom => $note) {
        // Condition if / else (vu dans le slide 67) + appel de fonction (vu dans le slide 71)
        if (estAdmissible($note)) {
            $couleur = "rgb(136,248,136)"; // vert
        } else {
            $couleur = "rgb(251,173,173)"; // rouge
        }
        // echo avec guillemets doubles : interpolation des variables (vu dans le slides 60-61)
        // Concaténation avec le point (.) (vu dans le slide 60)
        echo "<tr class=\"row\">";
        echo "<td class=\"etud\">" . $nom . "</td>";
        echo "<td class=\"note\" style=\"background-color:$couleur;\">" . $note . "</td>";
        echo "</tr>";
    }
    ?>
</table>
</body>
</html>