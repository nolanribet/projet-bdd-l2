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
            "team" => (int) $learner['id_groupe'],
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
        - sessions (liste sessions)  #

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

    // Partie session

    $sqlSession = "SELECT s.id_session, s.id_enseignant FROM Groupe g JOIN Inscrire i ON g.id_groupe = i.id_groupe JOIN Session s ON i.id_session = s.id_session WHERE g.id_groupe ='$id_team'";
    $resSession = mysqli_query($bdd, $sqlSession);

    while($row = mysqli_fetch_assoc($resSession)) {

        $id_session = (int) $row['id_session'];

        $sqlSessionActivity = "SELECT a.id_activite, a.nom, a.syllabus, a.nb_credits, a.max_groupe FROM Session s JOIN Activite a ON s.id_activite = a.id_activite WHERE s.id_session = $id_session";
        $resSessionActivity = mysqli_query($bdd, $sqlSessionActivity);
        $sessionActivity = mysqli_fetch_assoc($resSessionActivity);

        $id_activite = (int) $sessionActivity['id_activite'];

        $sqlSessionPeriod = "SELECT p.titre, p.date_debut, p.date_fin, p.couleur FROM Activite a JOIN Periode p ON a.id_periode = p.id_periode WHERE a.id_activite = $id_activite";
        $resSessionPeriod = mysqli_query($bdd, $sqlSessionPeriod);
        $sessionPeriod = mysqli_fetch_assoc($resSessionPeriod);
    
        $sessions[] = [
            "id"        => $id_session,
            "trainerId" => (int) $row['id_enseignant'],
            "activity"  => [
                "id"       => (int) $id_activite,
                "name"     => $sessionActivity['nom'],
                "syllabus" => $sessionActivity['syllabus'],
                "coin"     => (int) $sessionActivity['nb_credits'],
                "maxTeams" => (int) $sessionActivity['max_groupe']
            ],
            "period"   => [
                    "title"     => $sessionPeriod['titre'],
                    "startDate" => $sessionPeriod['date_debut'],
                    "endDate"   => $sessionPeriod['date_fin'],
                    "color"     => $sessionPeriod['couleur']
                ]
        ];
    }

    // on retourne au bon format

    return [
            "id" => (int) $teams['id_groupe'],
            "name" => $teams['nom'],
            "coin" => (int) $teams['nb_credits'],
            "learners" => $learners,
            "sessions" => $sessions,
    ];
}



// ===== TRAINERS ======


function getTrainerData($bdd, $id_trainer) {
    // on récupère les infos en bdd

    $sqlTrainer = "SELECT * FROM Enseignant WHERE id_enseignant='$id_trainer'";
    $resTrainer = mysqli_query($bdd, $sqlTrainer);
    $trainer = mysqli_fetch_assoc($resTrainer);

    $sqlRoles = "SELECT r.nom FROM Enseignant e JOIN Prend p ON e.id_enseignant = p.id_enseignant JOIN Role r ON p.id_role = r.id_role WHERE e.id_enseignant = '$id_trainer'";
    $resRoles = mysqli_query($bdd, $sqlRoles);
    $trainersRoles = [];
    while($row = mysqli_fetch_assoc($resRoles)) {
        $trainersRoles[] = $row['nom'];
    }

    // Partie session

    $sqlSession = "SELECT * FROM Session s JOIN Enseignant e ON s.id_enseignant = e.id_enseignant WHERE e.id_enseignant='$id_trainer'";
    $resSession = mysqli_query($bdd, $sqlSession);
    $sessions = [];

    while($row = mysqli_fetch_assoc($resSession)) {
        $id_session = (int) $row['id_session'];

        $sqlSessionActivity = "SELECT a.id_activite, a.nom FROM Enseignant e JOIN Session s ON e.id_enseignant = s.id_enseignant JOIN Activite a ON s.id_activite = a.id_activite WHERE e.id_enseignant='$id_trainer'";
        $resSessionActivity = mysqli_query($bdd, $sqlSessionActivity);
        $sessionActivity = mysqli_fetch_assoc($resSessionActivity);

        $sessions[] = [
            "id" => $id_session,
            "date" => $row['date_heure'],
            "room" => [
                "building" => $row['batiment'],
                "number" => (int) $row['num_salle'],
            ],
            "activity" => [
                "id" => (int) $sessionActivity['id_activite'],
                "name" => $sessionActivity['nom'],
            ]      
        ];
    }

   // on retourne au bon format

    return [
            "id" => (int) $trainer['id_enseignant'],
            "firstName" => $trainer['prenom'],
            "lastName" => $trainer['nom'],
            "mail" => $trainer['email'],
            "roles" => [$trainersRoles],
            "sessions" => $sessions,
    ];

}


//------ACTIVITIES--------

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
    
    //activité + sa periode(p.)
    $sqlActivity = "SELECT a.id_activite, a.nom, a.syllabus, a.nb_credits,
                           p.titre, p.date_debut, p.date_fin, p.couleur
                    FROM Activite a
                    JOIN Periode p ON a.id_periode = p.id_periode
                    WHERE a.id_activite = $id_activite";

    $resActivity = mysqli_query($bdd, $sqlActivity);
    $activity = mysqli_fetch_assoc($resActivity);   //res

    //retourne au format tab assoc
    return [
        "id"        => $activity['id_activite'],
        "name"      => $activity['nom'],
        "syllabus"  => $activity['syllabus'],
        "maxTeams"  => $activity['max_groupe'],
        "coin"      => $activity['nb_credits'],
        "period"    => [
            "title"     => $activity['titre'],
            "startDate" => $activity['date_debut'],
            "endDate"   => $activity['date_fin'],
            "color"     => $activity['couleur']]
    ];
}

?>
