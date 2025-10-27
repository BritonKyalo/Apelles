<?php
include('connect.php');

if(isset($_POST['username'])){
    include('connect.php');
    $email=$_POST['username'];
    $password=$_POST['password'];
    $query="SELECT * FROM admin where email='$email' AND password='$password'";

    $result=mysqli_query($connect,$query);

    if($result && mysqli_num_rows($result)>0){
         $returnedData=mysqli_fetch_assoc($result);
        
        if($returnedData['email']==$email && $returnedData['password']==$password){
            session_start();
            $_SESSION['password']=$returnedData['password'];
            $_SESSION['email']=$returnedData['email'];

        }
    }else{
            $status=array("You don't have an account");
             echo json_encode($status);
        }

}

    if(isset($_POST['vehicleType'])){

            $vehicle=$_POST['vehicleType'];
            $vehicleName=$_POST['vehicleName'];
            $vehicleName=strtolower($vehicleName);
            $seats=$_POST['seats'];
            $fuel=$_POST['fuel'];
            $chargesHourly=$_POST['chargesHourly'];
            $chargesDaily=$_POST['chargesDaily'];
            $driveMode=$_POST['driveMode'];
            $image=$_POST['image'];

            // $fileName=$_FILES['image']['name'];
            // $fileTempPath=$_FILES['image']['tmp_name'];
            // $fileType=$_FILES['image']['type'];
            // $fileError=$_FILES['image']['error'];

            $fileExt=explode(".",$image);
            $fileActualExt=strtolower(end($fileExt));

            $allowedExt=['jpg','jpeg','png','pdf','gif'];

            if(in_array($fileActualExt,$allowedExt)){

                $fileNewName=uniqid(" ",true).".".$fileActualExt;
                $fileDestination="../images/".$fileNewName;

                for($index=0;$index < strlen($fileDestination);$index++){
                    if($fileDestination[$index]==='\\'){
                        $fileDestination[$index]='/';
                    }
                }
                
                move_uploaded_file($image,$fileDestination);
                
                

                $vehicle=strtolower($vehicle);

                if($vehicle==='car'){
                    // $query="INSERT INTO cars (carname,seats,fuel,chargeshourly,chargesdaily,drivemode,
                    //         image)VALUES('$vehicleName','$seats','$fuel','$chargesHourly','$chargesDaily','$driveMode','$fileDestination')"; 
                            
                    echo $fileNewName."<br>";
                    echo $fileDestination;
                }
                // if($vehicle==='suv'){
                //     $query="INSERT INTO suvs (carname,seats,fuel,chargeshourly,chargesdaily,drivemode,
                //             image)VALUES('$vehicleName','$seats','$fuel','$chargesHourly','$chargesDaily','$driveMode','$fileDestination')";                                    
                // }
                // if($vehicle==='bus'){
                //     $query="INSERT INTO buses (carname,seats,fuel,chargeshourly,chargesdaily,drivemode,
                //             image)VALUES('$vehicleName','$seats','$fuel','$chargesHourly','$chargesDaily','$driveMode','$fileDestination')";                                    
                // }

                // mysqli_query($connect,$query);
                
            }else{

                echo "unsupported image format";
            }
    }
function checkEmailValidity($email){
    $explodedEmail=explode("@",$email);
    $emailExtension=strtolower(end($explodedEmail));
    $extensionsArray=array("yahoo.com","gmail.com","outlook.com",);
    if(in_array($emailExtension,$extensionsArray)){
        return " ";
    }else{
        return "Email is not valid<br>";
    }
}

function checkpasswordValidation($variable){
    if( !preg_match("/[a-z]/", $variable)||
		!preg_match("/[A-Z]/", $variable)||
		!preg_match("/[0-9]/", $variable)||
        !preg_match("/[!@#$%&^*(){}?]/",$variable)){
		return 'password must contain numbers,symbols,uppercase and lowercase letters<br>';}
	else{
		return '';}
 }

 function checkPasswordLength($varName){
    if(strlen($varName)<8){
        return "Short password<br>";
    }else{
            return " ";
        }
}
function checkStringLength($string){
    $stringLength;
    if(preg_match("/[a-zA-Z]/",$string)){
            $stringLength=strlen($string);
            return $stringLength;
     }else{
            $stringLength=0;
            return $stringLength;
     }

}


function checkUserName($variable){
    if(preg_match("/[a-zA-Z]/",$variable)){
             return "";
    }else{
            return "your name should be only alphabets";
       
    }
}
