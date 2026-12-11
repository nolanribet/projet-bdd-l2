<?php
include_once "bdd.php";
include_once "utility.php";

$bdd = db();

// On inclus tous les fichiers de crudx²
include_once "routes/crud_comments.php";
include_once "routes/crud_activities.php";
include_once "routes/crud_marks.php";
include_once "routes/crud_learners.php";
include_once "routes/crud_states.php";
include_once "routes/crud_teams.php";
include_once "routes/crud_trainers.php";


// LEARNER

post("/learners", function () use ($bdd) { 
    $mail = $_POST['mail'];
    $password = $_POST['password'];

    return postLearner($bdd, $mail, $password);
});

get("/learners/:learnerId", function ($param) use ($bdd) { 
    $id = (int) $param["learnerId"];
    return(getLearnerData($bdd, $id));

});

put("/learners/:learnerId", function ($param) use ($bdd) {
    $id = (int) $param["learnerId"];
    $_PUT = read_put();
    $new_password = mysqli_real_escape_string($bdd, $_PUT['password']);

    return(putLearnerPassword($bdd, $id, $new_password));
});

put("/learners/:learnerId/state", function ($param) use ($bdd) {
    $id = $param["learnerId"];
    $_PUT = read_put();
    $new_state = $_PUT['state_id'];

    return (putLearnerState($bdd, $id, $new_state));
});


// STATE 

get("/states", function ($param) use ($bdd) { 
    return(getStates($bdd));
});


// TEAMS

get("/teams/:teamsId", function ($param) use ($bdd) {
    $team_id = $param["teamsId"];
    $data = getTeamsData($bdd, $team_id);

    if ($data) {  
        return $data;
    }
});


// ACTIVITE 

get("/activities", function ($param) use ($bdd) { 
    //On récupère les inforations de tri
    $date = $_GET["date"] ?? null;
    $coin = $_GET["coin"] ?? null;
    $name = $_GET["name"] ?? null;
    $limit = $_GET["limit"] ?? null;
    $offset = $_GET["offset"] ?? null;

    return(getActivity($bdd, $date, $coin, $name, $limit, $offset));
});

get("/activities/:activityId", function ($param) use ($bdd) { 
    $id = (int) $param["activityId"];

    return(getActivityId($bdd, $id));
});


get("/activities/:activityId/sessions/:sessionId", function ($param) use ($bdd) { 
    $id_activity = $param["activityId"];
    $id_session = $param["sessionId"];

    return(getActivitySession($bdd, $id_activity, $id_session));
});


post("/activities/:activityId/sessions/:sessionId", function ($param) use ($bdd) { 
    $id_activity = (int) $param["activityId"];
    $id_session = (int) $param["sessionId"];
    $id_team = (int) $_POST["team_id"];

    return(postActivitySession($bdd, $id_activity, $id_session, $id_team));
});

delete("/activities/:activityId/sessions/:sessionId", function ($param) use ($bdd) { 
    $id_activity = (int) $param["activityId"];
    $id_session = (int) $param["sessionId"];

    // On récupère les infos du coeur de la requête en passant par la fonction dans utility
    $_PUT = read_delete();
    $id_team = (int) $_PUT["team_id"];

    return(deleteActivitySession($bdd, $id_activity, $id_session, $id_team));
});


//COMMENTS

post("/activities/:activityId/comments", function ($param) use ($bdd) { 
    $id_activity = $param['activityId'];
    $learner_id = $_POST['learner_id'];
    $message = $_POST['message'];

    return postComment($bdd, $id_activity, $learner_id, $message);
});

delete("/activities/:activityId/comments/:commentId", function ($param) use ($bdd) {
    $id_comment = $param["commentId"];

    return deleteComment($bdd, $id_comment);
});


//MARK 

post("/activities/:activityId/marks", function ($param) use ($bdd) { 
    $id_activity = $param['activityId'];
    $learner_id = $_POST['learner_id'];
    $mark = $_POST['mark'];
    
    return postMark($bdd, $id_activity, $learner_id, $mark);
});

delete("/activities/:activityId/marks", function ($param) use ($bdd) {
    $id_activity = $param["activityId"];
    $learner_id =  read_delete()['learner_id'];

    return deleteMark($bdd, $id_activity, $learner_id);
});


// TRAINERS

get("/trainers/:trainerId", function ($param) use ($bdd) { 
    $id = $param["trainerId"];
    return(getTrainerData($bdd, $id));
});


header("HTTP/1.0 404");
