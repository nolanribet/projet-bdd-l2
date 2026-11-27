<?php


post("/learners", function () use ($bdd) { 
    $mail = $_POST['mail'];
    $password = $_POST['password'];

    $sql = "SELECT id_etudiant, mot_de_passe FROM Etudiant WHERE email = '$mail'";
    $res = mysqli_query($bdd, $sql);

    $user = mysqli_fetch_assoc($res);

    if ($user && ($password === $user['mot_de_passe'])) {   // Remplacer password_verify une fois hash en place
        return getLearnerData($bdd, $user['id_etudiant']);
    }
});


get("/learners/:learnerId", function ($param) use ($bdd) { 
    $id = $param["learnerId"];
    $data = getLearnerData($bdd, $id);

    if ($data) {  
        return $data;
    }

});



?>