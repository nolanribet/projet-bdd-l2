<?php
post("/activities/:activityId/comments", function ($param) use ($bdd) { 
    $id_activity = $param['activityId'];
    $learner_id = $_POST['learner_id'];
    $message = $_POST['message'];

    $sql = "INSERT INTO `Commentaire` (`message`, `id_etudiant`, `id_activite`) 
    VALUES ( '". $message ."' ,". $learner_id .",". $id_activity .");";
    
    $res=mysqli_query($bdd, $sql) ; 
	return $res ;
});

delete("/activities/:activityId/comments/:commentId", function ($param) use ($bdd) {
    $id_comment = $param["commentId"];

    $sql = "DELETE FROM Commentaire WHERE `id_commentaire` = " . $id_comment;

    $res=mysqli_query($bdd, $sql) ; 
	return $res ;
});
?>