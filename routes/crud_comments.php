<?php

function getAllCommentData($bdd, $id_activity){
    $sql = "SELECT c.id_commentaire , c.date_heure , c.message, e.id_etudiant, e.prenom, e.nom 
    FROM `Commentaire` AS c 
    JOIN `Etudiant` AS e ON c.id_etudiant = e.id_etudiant 
    WHERE c.id_activite = '$id_activity';";

    $res=mysqli_query($bdd, $sql) ; 
    $data = [];

    // on retourne au bon format
    while($row = mysqli_fetch_assoc($res)) {
        $row2 = [];
        $row2['id'] = (int) $row['id_commentaire'];
        $row2["learner"] = [
            "id" => (int) $row['id_etudiant'],
            "firstName" => $row['prenom'],
            "lastName"   => $row['nom'],];
        $row2["date"] = $row['date_heure'];
        $row2["message"] = $row['message'];

        $data[] = $row2;
    }
    
    return $data ;
}

function postComment($bdd, $id_activity, $learner_id, $message){
    $sql = "INSERT INTO `Commentaire` (`message`, `id_etudiant`, `id_activite`) 
    VALUES ( '". $message ."' ,". $learner_id .",". $id_activity .");"; 
    $res=mysqli_query($bdd, $sql) ; 

	if ($res) {
        return ["success" => true];
    }
}

function deleteComment($bdd, $id_comment){
    $sql = "DELETE FROM Commentaire WHERE `id_commentaire` = " . $id_comment;
    $res=mysqli_query($bdd, $sql) ; 

    if ($res) {
        return ["success" => true];
    }
}
?>