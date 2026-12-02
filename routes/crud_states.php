<?php

get("/states", function ($param) use ($bdd) { 
    $data = getStateData($bdd);

    if ($data) {  
        return $data;
    }

});

?>