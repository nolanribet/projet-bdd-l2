<?php

get("/trainers/:trainerId", function ($param) use ($bdd) { 
    $id = $param["trainerId"];
    $data = getTrainerData($bdd, $id);

    if ($data) {  
        return $data;
    }

});

?>