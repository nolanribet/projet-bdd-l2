<?php

function getStates($bdd) {
    $sqlState = "SELECT * FROM Statut ";
    $resState = mysqli_query($bdd, $sqlState);
    
    $StateData = [];

    // on retourne au bon format
    while($row = mysqli_fetch_assoc($resState)) {
        $row2 = [];
        $row2['id'] = (int) $row['id_statut'];
        $row2["title"] = $row['nom'];
        $row2["color"] = $row['couleur'];
        $row2["icon"] = $row['icone'];
        $StateData[] = $row2;
    }

    if ($StateData) {
        return $StateData;
    }
}

?>