<?php
post("/activities/:activityId/marks", function ($param) use ($bdd) { 
    $id_activity = $param['activityId'];
    $learner_id = $_POST['learner_id'];
    $mark = $_POST['mark'];

    #Attention 3eme ligne indispensable, si un élève veut changer sa note
    $sql = "INSERT INTO `Noter` (`id_etudiant`, `id_activite`, `note`) 
    VALUES ( '". $learner_id."' ,". $id_activity .",". $mark .") 
    ON DUPLICATE KEY UPDATE `note` = VALUES(`note`);";
    
    $res=mysqli_query($bdd, $sql) ; 
	return $res ;
});

delete("/activities/:activityId/marks", function ($param) use ($bdd) {
    $id_activity = $param["activityId"];
    $learner_id =  read_delete()['learner_id'];

    $sql = "DELETE FROM Noter 
    WHERE `id_etudiant` = " . $learner_id .
    " AND `id_activite` = " . $id_activity . ";" ;

    $res=mysqli_query($bdd, $sql) ; 
	return $res ;
});

?>