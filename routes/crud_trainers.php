<?php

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

    if ($trainer && $trainersRoles && $sessions) {
        return [
            "id" => (int) $trainer['id_enseignant'],
            "firstName" => $trainer['prenom'],
            "lastName" => $trainer['nom'],
            "mail" => $trainer['email'],
            "roles" => [$trainersRoles],
            "sessions" => $sessions,
        ];
    }
    
}

?>