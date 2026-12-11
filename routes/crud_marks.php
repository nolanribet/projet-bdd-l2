<?php

function postMark($bdd, $id_activity, $learner_id, $mark){
    $sql = "INSERT INTO `Noter` (`id_etudiant`, `id_activite`, `note`) 
    VALUES ( '" . $learner_id . "' ," . $id_activity .",". $mark .") 
    ON DUPLICATE KEY UPDATE `note` = VALUES(`note`);"; # Ligne indispensable, si un élève veut changer sa note
    
    $res=mysqli_query($bdd, $sql) ; 
	
    if ($res) {
        return ["success" => true];
    }
}

function deleteMark($bdd, $id_activity, $learner_id){
    $sql = "DELETE FROM Noter 
    WHERE `id_etudiant` = " . $learner_id .
    " AND `id_activite` = " . $id_activity . ";" ;

    $res=mysqli_query($bdd, $sql) ; 
	
    if ($res) {
        return ["success" => true];
    }
}

?>