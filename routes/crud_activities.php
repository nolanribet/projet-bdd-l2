<?php
get("/activities", function ($param) use ($bdd) { 
    
    $data = getActivitiesData($bdd);
    if ($data) {  
        return $data;
    }

});

?>