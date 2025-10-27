<?php

session_start();
include('connect.php');



echo <<<__END


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.0/dist/css/bootstrap.min.css" rel="stylesheet"
    integrity="sha384-gH2yIJqKdNHPEq0n4Mqa/HGKIhSkIHeL5AyhkYV8i59U5AR6csBvApHHNl/vI1Bx" crossorigin="anonymous">
    <link rel="stylesheet" href="../css/fleet.css?v=<?php echo time();?>">
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
    <script>
        $(document).ready(function(){
            $('#login').on("click", function(e){
                e.preventDefault();
                var username=$('#email').val();
                var password=$('#password').val();

                    if(username != '' && password != ''){
                        $.ajax({
                            url: "functions.php",
                            method: "POST",
                            data:
                            {username: username, password: password},
                            success: function(response){
                                
                               if(response){
                                   $('#login_msg').text("Wrong email or password");
                                }else{
                                    window.location.href="adminpanel.php";
                                }
                            }
                            });
                    }else{
                        $('#login_msg').text("Both fields are required");
                    }
            });                      
        });
        $(document).ready(function(){
        $('.rent-bus-btn').on("click", function(e){

                e.preventDefault();
                let busName=$('.bus-name').val();
                let pickUpDate=$('.date').val();
                let time=$('.time').val();
                let duration=$('.duration').val();
                let period=$('.period').val();
                let phoneNumber=$('.phone-number').val();
                let userName=$('.user-name').val();

                  
            
                            $.ajax({
                                url: "rentvehicle.php",
                                method: "POST",
                                data:
                                {rentBus:'rent-bus',busName: busName, pickUpDate: pickUpDate, time:time, duration:duration, period:period, phoneNumber:phoneNumber, userName:userName},
                                success: function(response){                               
                                if(response){
                                    $('#rent_msg').text(response);
                                    }else{
                                    window.location.href="buses.php";

                                    }
                                }
                                });
                       
                    
            });

        });
    </script>
    <title>Fleet</title>
</head>
<body>
    <div class="content">
        <nav class="navbar navbar-expand-lg navbar-fixed py-2">
            <div class="container-fluid">
                <a class="navbar-brand" href="#"></a>
                <button class="navbar-toggler bg-light" type="button" data-bs-toggle="collapse"     
                        data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false"
                        aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse justify-content-center align-center" id="navbarNav">
                    <ul class="navbar-nav">
                        <li class="nav-item list-style-none">
                            <a class="nav-link fw-bold" aria-current="page" href="index.php">home</a>
                        </li>
                        <li class="nav-item dropdown">
                                <a class="nav-link dropdown-toggle fw-bold mb-0" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                    rentals
                                </a>
                                <ul class="dropdown-menu list-unstyled border-0 mt-0">
                                    <li class="list-style-none"><a class="dropdown-item fw-bold" href="cars.php">cars</a></li>
                                    <li class="list-style-none"><a class="dropdown-item fw-bold" href="SUVs.php">suvs</a></li>
                                    <li class="list-style-none"><a class="dropdown-item fw-bold" href="buses.php">buses</a></li>
                                </ul>
                        </li>
__END;
                           if(isset($_SESSION['email'])){
 echo <<<__END
                                <li class="nav-item  list-style-none">
                                    <a class="nav-link fw-bold" href="adminpanel.php">admin</a>
                                </li>
                                <li class="nav-item  list-style-none">
                                    <a class="nav-link fw-bold" href="about.php">about</a>
                                </li>
                                <li class="nav-item  list-style-none">
                                    <a class="nav-link fw-bold" href="logout.php">logout</a>
                                </li>    
__END; 
                           }else{
echo <<<__END
                                <li class="nav-item  list-style-none">
                                    <a class="nav-link fw-bold" data-bs-toggle="modal" data-bs-target="#admin">admin</a>
                                </li>
                                <li class="nav-item  list-style-none">
                                    <a class="nav-link fw-bold" href="about.php">about</a>
                                </li>

                                <!-- Modal -->
                            <div class="modal fade" id="admin" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
                            <div class="modal-dialog">
                                <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title" id="staticBackdropLabel"></h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                </div>
                                <div class="modal-body">
                                    <h4 class="text-center fw-bolder mb-2">Admin</h4>
                                    <p id="login_msg" class="text-center fw-bold text-danger"></p>
                                    <form   method="POST">
                                        <input type="text" name="email" placeholder="email" id="email" autocomplete="off" class="form-control d-block w-50 mx-auto mb-2 text-center border-0 outline-0">

                                        <input type="password" name="password" placeholder="Password" id="password" autocomplete="off" class="form-control d-block mx-auto mb-3 w-50 text-center border-0 outline-0">

                                        <div>  
                                            <button type="button" class="d-block py-1 px-2 rounded-pill w-25 mx-auto border-0 outline-0 fw-bold bg-primary" id='login'>LOGIN</button>
                                        </div>                                    
                                    </form>
                                </div>  
                                </div>
                            </div>
                            </div>  

__END; 
                           }
                                          

echo "                      
                    </ul>
                </div>
            </div>
        </nav>
        <section>
            <h4 class='text-center fw-bold'>FIND YOUR PERFECT BUS</h4>
            <div class='services'>";

            if(!isset($_SESSION['email'])){

                $query="SELECT * FROM buses WHERE is_approved='1'";
                $result=mysqli_query($connect,$query);

                if($result && mysqli_num_rows($result)>0){
                    $rows=mysqli_num_rows($result);

                    for($i=0;$i<$rows;$i++){

                        mysqli_data_seek($result,$i);
                        $id=mysqli_fetch_assoc($result)['id'];

                        mysqli_data_seek($result,$i);
                        $image=mysqli_fetch_assoc($result)['image'];

                        mysqli_data_seek($result,$i);
                        $seats=mysqli_fetch_assoc($result)['seats'];

                        mysqli_data_seek($result,$i);
                        $fuel=mysqli_fetch_assoc($result)['fuel'];
                        $fuel=strtoupper($fuel[0]).substr($fuel,1);

                        mysqli_data_seek($result,$i);
                        $driveMode=mysqli_fetch_assoc($result)['drivemode'];
                        $driveMode=strtoupper($driveMode[0]).substr($driveMode,1);

                        mysqli_data_seek($result,$i);
                        $busName=mysqli_fetch_assoc($result)['busname'];
                        $busName=strtoupper($busName[0]).substr($busName,1);

                        mysqli_data_seek($result,$i);
                        $chargesHourly=mysqli_fetch_assoc($result)['chargeshourly'];

                        mysqli_data_seek($result,$i);
                        $chargesDaily=mysqli_fetch_assoc($result)['chargesdaily'];


echo <<<__END
                    <div class="car">
                        <div class="car-image mb-2">
                            <img src="../images/$image" alt="car">
                        </div>
                        <h4 class="text-capitalize mb-2 fw-bold" id="vehicle-name">$busName</h4>
                        <div class="car-details">
                            <div>
                                <p><i class="bi bi-car-front"></i></p>
                                <p class="fw-light">$seats Seater &nbsp; &nbsp;<span>|</span>&nbsp; &nbsp;</p>
                            </div>
                            <div>
                                <p><i class="bi bi-fuel-pump"></i></p>
                                <p class="fw-light">$fuel &nbsp; &nbsp;<span>|</span>&nbsp; &nbsp;</p>
                            </div>
                            <div>
                                <p><i class="bi bi-gear"></i></p>
                                <p class="fw-light">$driveMode</p>
                            </div>
                        </div>
                        <h6 class="fw-light"><span class="fw-bold text-primary">Ksh.$chargesHourly</span> Per Hour &nbsp;| &nbsp; <span class="fw-bold text-primary">Ksh.$chargesDaily</span> Per Day</h6>
                        <div class="button btn">
                            <a href="#"  data-bs-toggle="modal" data-bs-target="#rent-bus" id="rent-btn">
                                Hire  Now
                            </a>
                        </div>
                    </div>
__END;                    
                }
echo <<<__END
                <!-- Modal -->
                    <div class="modal fade" id="rent-bus" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                    <div class="modal-dialog">
                        <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="exampleModalLabel"></h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                                                    <div class="form card border-0 p-3 text-center">
                                                        <h4 class="text-center fw-bolder mb-2">RENT BUS</h4>
                                                        <p class="text-danger" id="rent_msg"></p>
                                                        <form>
                                                            <div>
                                                                <select class="form-select">
__END;
                        $query2="SELECT busname FROM buses WHERE is_approved='1'";
                        $result2=mysqli_query($connect,$query2);
                                    if($result2 && mysqli_num_rows($result2)>0){
                                        $rows=mysqli_num_rows($result2);

                                        for($i=0;$i<$rows;$i++){
                                                $bus=mysqli_fetch_assoc($result2)['busname'];

                                                echo "<option class='text-capitalize bus-name'>".$bus."</option>";
                                        }
                                    }
                                                               
echo        "                                                                    
                                </select>
                                                            </div>
                                                            <div class='description'>
                                                                <div>
                                                                     <label for='date'>Pick-up Date</label>
                                                                    <input type='date'  class='date form-control form-control-md fw-bold fw-bold text-center' name='date' autocomplete='off'>
                                                                </div>
                                                                <div>
                                                                    <label for='time'>Pick-up Time</label>
                                                                    <input type='time'  class='time form-control form-control-md fw-bold text-center' name='time' autocomplete='off' value='12:00'>
                                                                </div>                    
                                                            </div>
                                                            <div class='charges'>
                                                                <div>
                                                                    <label for='duration'>Period</label>
                                                                    <select class='period form-select'>
                                                                        <option>Day(s)</option>
                                                                        <option>Hour(s)</option>
                                                                    </select>
                                                                </div>
                                                                <div>
                                                                    <label for='duration'>Duration</label>                                        
                                                                    <input type='number' class='duration form-control form-control-md fw-bold text-center' name='payment' autocomplete='off' id='duration'>
                                                                </div>
                                                            </div>
                                                            <div class='mb-3'>
                                                                <input type='text' placeholder='254xxxxxxxxx' class='phone-number form-control form-control-md fw-bold text-center' name='phone-number' autocomplete='off'>
                                                            </div>
                                                            <div class='mb-3'>
                                                                <input type='text' placeholder='your name' class='user-name form-control form-control-md fw-bold text-center' name='user-name' autocomplete='off'>
                                                            </div>
                                                            <div class='button'>
                                                                <button type='button' class='rent-bus-btn py-2 rounded text-light fw-bold'  name='rent-bus-btn' >Submit</button>
                                                            </div>
                                                        </form>
                                                    </div>
                            
                        </div>
                        
                        </div>
                    </div>
                    </div>";      
            }
        }else{

            $query="SELECT * FROM buses";
            $result=mysqli_query($connect,$query);

            if($result && mysqli_num_rows($result)>0){
                $rows=mysqli_num_rows($result);

                for($i=0;$i<$rows;$i++){

                    mysqli_data_seek($result,$i);
                    $id=mysqli_fetch_assoc($result)['id'];

                    mysqli_data_seek($result,$i);
                    $image=mysqli_fetch_assoc($result)['image'];

                    mysqli_data_seek($result,$i);
                    $seats=mysqli_fetch_assoc($result)['seats'];

                    mysqli_data_seek($result,$i);
                    $fuel=mysqli_fetch_assoc($result)['fuel'];
                    $fuel=strtoupper($fuel[0]).substr($fuel,1);

                    mysqli_data_seek($result,$i);
                    $driveMode=mysqli_fetch_assoc($result)['drivemode'];
                    $driveMode=strtoupper($driveMode[0]).substr($driveMode,1);

                    mysqli_data_seek($result,$i);
                    $busName=mysqli_fetch_assoc($result)['busname'];
                    $busName=strtoupper($busName[0]).substr($busName,1);

                    mysqli_data_seek($result,$i);
                    $chargesHourly=mysqli_fetch_assoc($result)['chargeshourly'];

                    mysqli_data_seek($result,$i);
                    $chargesDaily=mysqli_fetch_assoc($result)['chargesdaily'];


echo <<<__END
                <div class="car">
                    <div class="car-image mb-2">
                        <img src="../images/$image" alt="car">
                    </div>
                    <h4 class="text-capitalize fw-bold mb-2" id="vehicle-name">$busName</h4>
                    <div class="car-details">
                        <div>
                            <p><i class="bi bi-car-front"></i></p>
                            <p class="fw-light">$seats Seater &nbsp; &nbsp;<span>|</span>&nbsp; &nbsp;</p>
                        </div>
                        <div>
                            <p><i class="bi bi-fuel-pump"></i></p>
                            <p class="fw-light">$fuel &nbsp; &nbsp;<span>|</span>&nbsp; &nbsp;</p>
                        </div>
                        <div>
                            <p><i class="bi bi-gear"></i></p>
                            <p class="fw-light">$driveMode</p>
                        </div>
                    </div>
                    <h6 class="fw-light"><span class="fw-bold text-primary">Ksh.$chargesHourly</span> Per Hour &nbsp;| &nbsp; <span class="fw-bold text-primary">Ksh.$chargesDaily</span> Per Day</h6>
__END;                 



                            $checkStatus1="SELECT * FROM buses WHERE is_approved='1' AND id='$id'";
                            $result1=mysqli_query($connect,$checkStatus1);

                            $checkStatus2="SELECT * FROM buses WHERE is_approved='0' AND id='$id'";
                            $result2=mysqli_query($connect,$checkStatus2);

                                if($result1 && mysqli_num_rows($result1)>0){
echo <<<__END
                                    <div class="options">
                                        <div class="btn-form">
                                            <form action="manage.php" method="POST">
                                                <input type="hidden" name="id" value="$id">
                                                <input type='hidden' name='remove' value='remove'>
                                                <button type="submit" name="remove-bus" class="py-1 px-3 rounded-pill removeBtn">Remove</button>                              
                                            </form>
                                        </div>
                                        <div class="btn-form">
                                            <form action="manage.php" method="POST">
                                                <input type="hidden" name="id" value="$id">
                                                <input type='hidden' name='delete' value='delete'>
                                                <button type="submit" name="delete-bus" class="py-1 px-3 rounded-pill deleteBtn">Delete</button>                              
                                            </form>
                                        </div>
                                    </div>
__END;                   

                                }
                            
                                if($result2 && mysqli_num_rows($result2)>0){

echo <<<__END
                                        <div class="options">
                                            <div class="btn-form">
                                                <form action="manage.php" method="POST">
                                                <input type="hidden" name="id" value="$id">
                                                <input type='hidden' name='add' value='add'>
                                                <button type="submit" name="add-bus" class="py-1 px-4 rounded-pill addBtn">Add</button>                              
                                            </form>
                                            </div>
                                            <div class="btn-form">
                                                <form action="manage.php" method="POST">
                                                <input type="hidden" name="id" value="$id">
                                                <input type='hidden' name='delete' value='delete'>
                                                <button type="submit" name="delete-bus" class="py-1 px-3 rounded-pill deleteBtn">Delete</button>                              
                                            </form>
                                            </div>
                                        </div>
__END;  
                                }
        echo    "</div>";
                }
            }
         }


echo "            
       </section>     
    </div>
          <!-- JavaScript Bundle with Popper -->
        <script src='https://cdn.jsdelivr.net/npm/bootstrap@5.2.0/dist/js/bootstrap.bundle.min.js'
            integrity='sha384-A3rJD856KowSb7dwlZdYEkO39Gagi7vIsF0jrRAoQmDKKtQBHUuLZ9AsSv4jD4Xa' crossorigin='anonymous'>
        </script>
</body>
</html>";
