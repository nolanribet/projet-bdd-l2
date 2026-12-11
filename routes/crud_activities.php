<?php

function getActivity($bdd, $date, $coin, $name, $limit, $offset) {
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
        $row2["coin"] = (int) $row['nb_credits'];
        $row2["maxTeams"] = (int) $row['max_groupe'];
        $row2["period"] = [
            "title"     => $row['titre'],
            "startDate" => $row['date_debut'],
            "endDate"   => $row['date_fin'],
            "color"     => $row['couleur']];
        $ActivitiesData[] = $row2;
    }

    return $ActivitiesData;
}

function getActivityId($bdd, $id) {
    if (isset($id)) {
        $data = getActivityData($bdd, $id);
        if ($data) {  
            return $data;
        }
    }
}

function getAllActivitiesData($bdd) {
    // on récupère les infos en bdd

    $sqlActivities = "SELECT * FROM Activite AS a
    JOIN Periode p ON a.id_periode = p.id_periode";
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
}


function getActivityData($bdd, $id_activite) {
    //activité + sa periode
    $sqlActivity = "SELECT a.id_activite, a.nom, a.syllabus, a.nb_credits, a.max_groupe,
                           p.titre, p.date_debut, p.date_fin, p.couleur
                    FROM Activite a
                    JOIN Periode p ON a.id_periode = p.id_periode
                    WHERE a.id_activite = $id_activite";

    $resActivity = mysqli_query($bdd, $sqlActivity);
    $activity = mysqli_fetch_assoc($resActivity);

    //note de l'activité
    $sqlMark = "SELECT AVG(note) AS moyenne
                FROM Noter 
                WHERE id_activite = $id_activite";

    $resMark = mysqli_query($bdd, $sqlMark);
    $columnMark = mysqli_fetch_assoc($resMark);
    $mark = $columnMark['moyenne'];

    //competences demandées de l'étudiant
    $sqlSkills = "SELECT c.nom
                  FROM Enseigner e
                  JOIN Competence c ON e.id_competence = c.id_competence
                  WHERE e.id_activite = $id_activite";
    
    $resSkills = mysqli_query($bdd, $sqlSkills);
    $skills = [];
    while ($row = mysqli_fetch_assoc($resSkills)) { //ligne pas ligne
        $skills[] = $row['nom'];
    };

    return [
        "id"        => (int) $activity['id_activite'],
        "name"      => $activity['nom'],
        "syllabus"  => $activity['syllabus'],
        "maxTeams"  => (int) $activity['max_groupe'],
        "coin"      => (int) $activity['nb_credits'],
        "period"    => [
            "title"     => $activity['titre'],
            "startDate" => $activity['date_debut'],
            "endDate"   => $activity['date_fin'],
            "color"     => $activity['couleur']],
        "mark"      => (float) $mark,

        "sessions"   => //affiche sessions
            getAllActivitySessions($bdd, $id_activite), 
        "comments"  => //affiche les commentaires des etudiants sur l'activité
            getAllCommentData($bdd, $id_activite),

        "skills"    => $skills
    ];
}


// SESSION ACTIVITE

function getActivitySession ($bdd, $id_activity, $id_session) {
    if (isset($id_activity) && isset($id_session)) {
        $sqlSession = "SELECT * FROM Session WHERE id_session='$id_session'";
        $resSession = mysqli_query($bdd, $sqlSession);
        $session = mysqli_fetch_assoc($resSession);

        if ($session) {
            $sessionRoom = [];
            $sessionRoom["building"] = $session['batiment'];
            $sessionRoom["number"] = $session['num_salle'];
        }

        $sqlTrainers = "SELECT e.id_enseignant, e.prenom, e.nom FROM Session s JOIN Enseignant e ON s.id_enseignant = e.id_enseignant WHERE id_session='$id_session'";
        $resTrainers = mysqli_query($bdd, $sqlTrainers);
        $trainers = mysqli_fetch_assoc($resTrainers);
           
        // on retourne au bon format
        if ($session && $sessionRoom && $trainers) {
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
    }
}

function getAllActivitySessions($bdd, $id_activity) {
    if (isset($id_activity)) {
        $sqlSession = "SELECT * FROM Session WHERE id_activite='$id_activity'";
        $resSession = mysqli_query($bdd, $sqlSession);

        $sessions = [];

        while ($session = mysqli_fetch_assoc($resSession)) {
            $id_session = (int) $session['id_session'];

            $sessionRoom = [];
            $sessionRoom["building"] = $session['batiment'];
            $sessionRoom["number"] = $session['num_salle'];

            $sqlTrainers = "SELECT e.id_enseignant, e.prenom, e.nom 
                            FROM Session s 
                            JOIN Enseignant e ON s.id_enseignant = e.id_enseignant 
                            WHERE s.id_session='$id_session'";
            $resTrainers = mysqli_query($bdd, $sqlTrainers);
            $trainers = mysqli_fetch_assoc($resTrainers);

            // on ajoute au bon format dans la liste
            if ($sessionRoom && $trainers) {
                $sessions[] = [
                    "id" => $id_session,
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
        }

        return $sessions;
    }
}

function postActivitySession ($bdd, $id_activity, $id_session, $id_team) {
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
    $max = (int) mysqli_fetch_assoc($resMax)['max_groupe'];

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

    return ["status" => false];
}



function deleteActivitySession ($bdd, $id_activity, $id_session, $id_team) {
    // Pas de vérification supplémentaires comme des maximums ici

    // Si tout est bon on ajoute

    if (isset($id_activity) && isset($id_session) && isset($id_team)) {
        $sql = "DELETE FROM Inscrire WHERE id_groupe = '$id_team' AND id_session = '$id_session'";
        $res = mysqli_query($bdd, $sql);

        if ($res) {
            return ["status" => true];
        }
    }

    else ["status" => false];
}

?>