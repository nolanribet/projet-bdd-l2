<?php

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


    // Exemple  autre fonction
    /*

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
        $row['niveau_competence'] = (int) $row['niveau_competence'];
        $learnerSkills[] = $row;
    }
    
    $sqlMarks = "SELECT n.id_activite, n.note FROM Noter n WHERE n.id_etudiant = '$id_learner'";
    $resMarks = mysqli_query($bdd, $sqlMarks);
    $learnerMarks = [];
    while($row = mysqli_fetch_assoc($resMarks)) {
        $row['id_activite'] = (int) $row['id_activite'];
        $row['note'] = (float) $row['note'];
        $learnerMarks[] = $row;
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
    */
}



get("/teams/:teamsId", function ($param) use ($bdd) {
    $team_id = $param["teamsId"];
    $data = getTeamsData($bdd, $team_id);

    if ($data) {  
        return $data;
    }
})

?>