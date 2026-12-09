<?php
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
    if ($teams && $sessions && $learners) {
        return [
                "id" => (int) $teams['id_groupe'],
                "name" => $teams['nom'],
                "coin" => (int) $teams['nb_credits'],
                "learners" => $learners,
                "sessions" => $sessions,
        ];
    }
}
?>