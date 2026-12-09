<?php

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