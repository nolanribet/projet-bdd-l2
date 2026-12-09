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

// get("/learners/:learnerId", function ($param) {
//     $learner_id = $param['learnerId'];
// });

// put("/learners/:learnerId", function () {
//     $_PUT = read_put();
//     $user_pwd = $_PUT['password'];
// });

header("HTTP/1.0 404");
