<?php

function getLearnerData($bdd, $id_learner) {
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



post("/learners", function () use ($bdd) { 
    $mail = $_POST['mail'];
    $password = $_POST['password'];

    $sql = "SELECT id_etudiant, mot_de_passe FROM Etudiant WHERE email = '$mail'";
    $res = mysqli_query($bdd, $sql);

    $user = mysqli_fetch_assoc($res);

    if ($user && ($password === $user['mot_de_passe'])) {   // Remplacer password_verify une fois hash en place
        return getLearnerData($bdd, $user['id_etudiant']);
    }
});


get("/learners/:learnerId", function ($param) use ($bdd) { 
    $id = $param["learnerId"];
    $data = getLearnerData($bdd, $id);

    if ($data) {   // Remplacer password_verify une fois hash en place
        return $data;
    }

});



?>