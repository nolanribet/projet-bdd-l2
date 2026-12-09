<?php
get("/activities", function ($param) use ($bdd) { 
    
    //On récupère les inforations de tri
    $date = $_GET["date"] ?? null;
    $coin = $_GET["coin"] ?? null;
    $name = $_GET["name"] ?? null;
    $limit = $_GET["limit"] ?? null;
    $offset = $_GET["offset"] ?? null;

    // on récupère les infos en bdd
    $sqlActivities = "SELECT * FROM Activite AS a
        JOIN Periode p ON a.id_periode = p.id_periode";
    //On ajoute les spécificités du tri
    if ($date != null){
        if ($date == "true"){
            $sqlActivities .= " ORDER BY p.date_debut ASC";
        }
        else{
            $sqlActivities .= " ORDER BY p.date_debut DESC";
        }
    }
    else if ($coin != null){
        if ($coin == "true"){
            $sqlActivities .= " ORDER BY a.nb_credits ASC";
        }
        else{
            $sqlActivities .= " ORDER BY a.nb_credits DESC";
        }
    }
    else if ($name != null){
        if ($name == "true"){
            $sqlActivities .= " ORDER BY a.nom ASC";
        }
        else{
            $sqlActivities .= " ORDER BY a.nom DESC";
        }
    }

    if ($limit != NULL){
        $sqlActivities .= " LIMIT " . (int)$limit;;
    }
  
    

    $resActivities = mysqli_query($bdd, $sqlActivities);
    $ActivitiesData = [];

    // on retourne au bon format
    while($row = mysqli_fetch_assoc($resActivities)) {
        $row2 = [];
        $row2['id'] = (int) $row['id_activite'];
        $row2["name"] = $row['nom'];
        $row2["syllabus"] = $row['syllabus'];
        $row2["coin"] = $row['nb_credits'];
        $row2["maxTeams"] = $row['max_groupe'];
        $row2["period"] = [
            "title"     => $row['titre'],
            "startDate" => $row['date_debut'],
            "endDate"   => $row['date_fin'],
            "color"     => $row['couleur']];
        $ActivitiesData[] = $row2;
    }
    return $ActivitiesData;
});

get("/activities/:activityId", function ($param) use ($bdd) { 
    $id = $param["activityId"];

    if (isset($id)) {
        $data = getActivitiesData($bdd, $id);
        if ($data) {  
            return $data;
        }
    }
});





// SESSION ACTIVITE

get("/activities/:activityId/sessions/:sessionId", function ($param) use ($bdd) { 
    $id_activity = $param["activityId"];
    $id_session = $param["sessionId"];

    if (isset($id_activity) && isset($id_session)) {
        $sqlSession = "SELECT * FROM Session WHERE id_session='$id_session'";
        $resSession = mysqli_query($bdd, $sqlSession);
        $session = mysqli_fetch_assoc($resSession);

        $sessionRoom = [];
        $sessionRoom["building"] = $session['batiment'];
        $sessionRoom["number"] = $session['num_salle'];
        

        $sqlTrainers = "SELECT e.id_enseignant, e.prenom, e.nom FROM Session s JOIN Enseignant e ON s.id_enseignant = e.id_enseignant WHERE id_session='$id_session'";
        $resTrainers = mysqli_query($bdd, $sqlTrainers);
        $trainers = mysqli_fetch_assoc($resTrainers);

        // on retourne au bon format

        return [
                "id" => (int) $session['id_session'],  //
                "date" => $session['date_heure'],  
                "trainer" => [
                "id" => (int) $trainers["id_enseignant"],
                "firstName" => $trainers["prenom"],
                "lastName" => $trainers["nom"]
                ],
                "room" => [
                    "building" => $sessionRoom["building"],
                    "number" => (int) $sessionRoom["number"]
                ]
        ];
    }
});


post("/activities/:activityId/sessions/:sessionId", function ($param) use ($bdd) { 
    $id_activity = (int) $param["activityId"];
    $id_session = (int) $param["sessionId"];
    $id_team = (int) $_POST["team_id"];

    // Vérifier que le groupe est pas déjà inscrit à l'activité
    $sqlDejaInscrit = "SELECT * FROM Inscrire WHERE id_groupe = '$id_team' AND id_session = '$id_session'";
    $resDejaInscrit = mysqli_query($bdd, $sqlDejaInscrit);
    if(mysqli_num_rows($resDejaInscrit) > 0) {
        return ["status" => false]; // On fait un return avec un tableau associatif et pas juste un false parce que quand on a une réponse positive a la fin on 
    }                               // return un tableau associatif statut => true donc on fait pareil pour false

    // Vérifier que le nombre max de groupe de l'activité est pas déjà atteint
    $sqlNbInscrit = "SELECT COUNT(*) FROM Inscrire WHERE id_session = '$id_session'";
    $resNbInscrit = mysqli_query($bdd, $sqlNbInscrit);
    $rowNbInscrit = mysqli_fetch_assoc($resNbInscrit);
    $nbInscrit = (int) $rowNbInscrit['COUNT(*)'];
    
    $sqlMax = "SELECT max_groupe FROM Activite WHERE id_activite = '$id_activity'";
    $resMax = mysqli_query($bdd, $sqlMax);
    $max = (int) mysqli_fetch_assoc($resMax);

    if ($nbInscrit >= $max) {
        return ["status" => false];
    }

    // Si tout est bon on ajoute

    if (isset($id_activity) && isset($id_session) && isset($id_team)) {
        $sql = "INSERT INTO Inscrire (id_groupe, id_session) VALUES ('$id_team','$id_session')";
        $res = mysqli_query($bdd, $sql);
        if ($res) {
            return ["status" => true]; // On retourne le tableau associatif statut => true comme dans le swagger d'exemple 
        }
    }
});

delete("/activities/:activityId/sessions/:sessionId", function ($param) use ($bdd) { 
    $id_activity = (int) $param["activityId"];
    $id_session = (int) $param["sessionId"];

    // On récupère les infos du coeur de la requête en passant par la fonction dans utility
    $_PUT = read_delete();
    $id_team = (int) $_PUT["team_id"];

    // Pas de vérification supplémentaires comme des maximums ici

    // Si tout est bon on ajoute

    if (isset($id_activity) && isset($id_session) && isset($id_team)) {
        $sql = "DELETE FROM Inscrire WHERE id_groupe = '$id_team' AND id_session = '$id_session'";
        $res = mysqli_query($bdd, $sql);

        if ($res) {
            return ["status" => true];
        }
    }
});


?>