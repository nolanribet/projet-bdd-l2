<?php
include_once "bdd.php";
include_once "utility.php";

$bdd = db();

include_once "functions.php";
include_once "routes/crud_activities.php";
include_once "routes/crud_marks.php";
include_once "routes/crud_comments.php";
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

    return(putLearner($bdd, $id, $new_password));
});

put("/learners/:learnerId/state", function ($param) use ($bdd) {
    $id = $param["learnerId"];
    $_PUT = read_put();
    $new_state = $_PUT['state_id'];

    return (putLearnerId($bdd, $id, $new_state));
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





// TRAINERS

get("/trainers/:trainerId", function ($param) use ($bdd) { 
    $id = $param["trainerId"];
    return(getTrainerData($bdd, $id));
});








// get("/learners/:learnerId", function ($param) {
//     $learner_id = $param['learnerId'];
// });

// put("/learners/:learnerId", function () {
//     $_PUT = read_put();
//     $user_pwd = $_PUT['password'];
// });

header("HTTP/1.0 404");
