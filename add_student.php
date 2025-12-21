<?php 
    function cleanSkills($string){
        $skillsArray = explode(",", $string);
        return $skillsArray;
    }
   if($_SERVER["REQUEST_METHOD"] == "POST"){
    
    
    
    try{
        $name = $_POST["name"];
        $email = $_POST["email"];
        $skills = $_POST["skills"];
        if(empty($name)|| empty($email) || empty($skills)){
        throw new Exception("please fill the form");}
        $skillsArray = cleanSkills($skills);
        $data = $name."|". $email. "|". implode(",", $skillsArray).PHP_EOL;
        file_put_contents("students.txt", $data, FILE_APPEND);

    }catch(Exception $err){
        echo $err-> getMessage();

    }

   }
?>

<html>
    <head>
</head>
<body>
    <form method= "POST">
    name: <input type="text" name="name">
    Email: <input type="email" name="email">
    Skills: <textarea type="text" name = "skills"></textarea> 
    <button type="submit"> Submit </button>
    </form>
</body>

</html>