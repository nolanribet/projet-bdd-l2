<?php

// LEARNERS

function getLearnerData($bdd, $id_learner) {
    // on récupère les infos en bdd
    $sqlLearner = "SELECT * FROM Etudiant WHERE id_etudiant='$id_learner'";
    $resLearner = mysqli_query($bdd, $sqlLearner);
    $learner = mysqli_fetch_assoc($resLearner);

    $sqlState = "SELECT s.id_statut, s.nom, s.couleur, s.icone FROM Etudiant e JOIN Statut s ON e.id_statut = s.id_statut WHERE id_etudiant='$id_learner'";
    $resState = mysqli_query($bdd, $sqlState);
    $learnerState = mysqli_fetch_assoc($resState);


    $sqlSkills = "SELECT c.nom, nc.niveau_competence, nc.couleur, nc.icone FROM Maitrise m JOIN Competence c ON m.id_competence = c.id_competence JOIN Niveau_competence nc ON m.niveau_competence = nc.niveau_competence WHERE id_etudiant = '$id_learner'";
    $resSkills = mysqli_query($bdd, $sqlSkills);
    $learnerSkills = [];
    while($row = mysqli_fetch_assoc($resSkills)) {
        $row2 = [];
        $row2['name'] = $row['nom'];
        $row2['level'] = (int) $row['niveau_competence'];
        $row2['color'] = $row['couleur'];
        $row2['icon'] = $row['icone'];
        $learnerSkills[] = $row2;
    }
    
    $sqlMarks = "SELECT n.id_activite, n.note FROM Noter n WHERE n.id_etudiant = '$id_learner'";
    $resMarks = mysqli_query($bdd, $sqlMarks);
    $learnerMarks = [];
    while($row = mysqli_fetch_assoc($resMarks)) {
        $row2 = [];
        $row2['activityId'] = (int) $row['id_activite'];
        $row2['mark'] = (float) $row['note'];
        $learnerMarks[] = $row2;
    }

    // on retourne au bon format

    return [
            "id" => (int) $learner['id_etudiant'],
            "firstName" => $learner['prenom'],
            "lastName" => $learner['nom'],
            "email" => $learner['email'],
            "team" => $learner['id_groupe'],
            "state" => [
                    "id" => (int) $learnerState['id_statut'],
                    "title" => $learnerState['nom'],
                    "color" => $learnerState['couleur'],
                    "icon" => $learnerState['icone'],
            ],
            "skills" => $learnerSkills,
            "marks" => $learnerMarks
    ];

}



//------ TEAMS --------

function getTeamsData($bdd, $id_team) {
    // on récupère les infos en bdd

    /* 
    team :  
        - id  #
        - name   # 
        - coin (crédits)   #
        - learners (liste étudiants)  #
        - sessions (liste sessions)

     */

    $sqlTeams = "SELECT * FROM Groupe WHERE id_groupe ='$id_team'";
    $resTeams = mysqli_query($bdd, $sqlTeams);
    $teams = mysqli_fetch_assoc($resTeams);

    $sqlLearners = "SELECT id_etudiant FROM Etudiant WHERE id_groupe ='$id_team'";
    $resLearners = mysqli_query($bdd, $sqlLearners);
    $learners = [];
    while($row = mysqli_fetch_assoc($resLearners)) {
        $learners[] = getLearnerData($bdd, $row['id_etudiant']);
    }

    // ------- AJOUTER SESSION QUAND CRUD FAIT


    // on retourne au bon format

    return [
            "id" => (int) $teams['id_groupe'],
            "name" => $teams['nom'],
            "coin" => $teams['nb_credits'],
            "learners" => $learners,
            "sessions" => ""  //  ----------- AJOUTER SESSIONS
    ];

}



// ===== TRAINERS ======


function getTrainerData($bdd, $id_trainer) {
    // on récupère les infos en bdd

    $sqlTrainer = "SELECT * FROM Enseignant WHERE id_enseignant='$id_trainer'";
    $resTrainer = mysqli_query($bdd, $sqlTrainer);
    $trainer = mysqli_fetch_assoc($resTrainer);

    $sqlRoles = "SELECT r.nom FROM Enseignant e JOIN Prend p ON e.id_enseignant = p.id_enseignant JOIN Role r ON p.id_role = r.id_role WHERE id_enseignant = '$id_trainer'";
    $resRoles = mysqli_query($bdd, $sqlRoles);
    $trainersRoles = [];
    while($row = mysqli_fetch_assoc($resRoles)) {
        $row['niveau_competence'] = (int) $row['niveau_competence'];
        $trainersRoles[] = $row;
    }
    
    // ----- Rajouter session une fois le crud

    // on retourne au bon format

    return [
            "id" => (int) $trainer['id_etudiant'],
            "firstName" => $trainer['prenom'],
            "lastName" => $trainer['nom'],
            "email" => $trainer['email'],
            "roles" => $learnerRoles,
            "marks" => ""
    ];

}


//-------- STATES -------

function getStateData($bdd) {
    // on récupère les infos en bdd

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

    return $StateData;

}
?>
