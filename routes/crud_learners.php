<?php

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
    if ($learner && $learnerSkills && $learnerState && $learnerMarks) {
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
}

function postLearner($bdd, $mail, $password) {
    $sql = "SELECT id_etudiant, mot_de_passe FROM Etudiant WHERE email = '$mail'";
    $res = mysqli_query($bdd, $sql);

    $user = mysqli_fetch_assoc($res);

    if ($user && ($password === $user['mot_de_passe'])) {  // On ne mets pas de password_hash
        return getLearnerData($bdd, $user['id_etudiant']);
    }
}

function putLearner($bdd, $id, $new_password) {
    if(isset($new_password)) {
        $sql = "UPDATE Etudiant SET mot_de_passe = '$new_password' WHERE id_etudiant = '$id'";
        $res = mysqli_query($bdd, $sql);
        if ($res) {
            return True;
        }
    }
}

function putLearnerId ($bdd, $id, $new_state) {
    if (isset($new_state)) {
        $sql = "UPDATE Etudiant SET id_statut = '$new_state' WHERE id_etudiant = '$id'";
        $res = mysqli_query($bdd, $sql);
        if ($res) {
            return True;
        }
    }
}

?>