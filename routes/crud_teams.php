<?php


get("/teams/:teamsId", function ($param) use ($bdd) {
    $team_id = $param["teamsId"];
    $data = getTeamsData($bdd, $team_id);

    if ($data) {  
        return [$data];
    }
})

?>