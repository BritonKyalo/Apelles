<?php 

session_start();

include('connect.php');
include('functions.php');


 if(isset($_SESSION['email'])){

echo <<<__END
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.0/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-gH2yIJqKdNHPEq0n4Mqa/HGKIhSkIHeL5AyhkYV8i59U5AR6csBvApHHNl/vI1Bx" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.9.1/font/bootstrap-icons.css">
    <link rel="stylesheet" href="../css/adminpanel.css">
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
    <script>
        $(document).ready(function(){
                $('#add-car-btn').on("click", function(e){

                    e.preventDefault();
                    let vehicleType=$('#vehicle').val();
                    let vehicleName=$('#vehicle-name').val();
                    let seats=$('#seats').val();
                    let fuel=$('#fuel').val();
                    let chargesHourly=$('#charges-hourly').val();
                    let chargesDaily=$('#charges-daily').val();
                    let driveMode=$('#drivemode').val();
                    
                
                    if(vehicleType !='' && vehicleName !='' && seats !='' && fuel !='' && chargesHourly !='' &&    chargesDaily !='' && driveMode !='' && image !=''){
                            $.ajax({
                                url: "functions.php",
                                method: "POST",
                                data:
                                {vehicleType:vehicleType , vehicleName: vehicleName, seats:seats, fuel:fuel, chargesHourly:chargesHourly, chargesDaily:chargesDaily, driveMode:driveMode,image:image},
                                success: function(response){                               
                                if(response){
                                    $('#add_car').text(response);
                                    }else{
                                    window.location.href="adminpanel.php";

                                    }
                                }
                                });
                        }else{
                            $('#add_car').text("all fields are required");
                        }
                });
            });
    </script>
    <title>Admin</title>
</head>
<body>
    <div class="content" id="home">
        <header class="sizing">
            <nav class="navbar navbar-expand-lg navbar-fixed py-2">
                <div class="container-fluid">
                    <a class="navbar-brand text-light" href="#"></a>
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
                            <li class="nav-item  list-style-none">
                                <a class="nav-link fw-bold" href="addCar.php"  data-bs-toggle="modal" data-bs-target="#add-car">add car</a>
                            </li>
                                <div class="modal fade" id="add-car" tabindex="-1" aria-labelledby="add-car-model" aria-hidden="true">
                                    <div class="modal-dialog">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="text-center" id="add-car-model"></h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                            </div>
                                            <div class="modal-body">
                                                <div class="form card border-0 p-3">
                                                        <h4 class="text-center fw-bolder mb-2">ADD CAR</h4>
                                                        <p class="text-center fw-bold text-danger" id="add_car"></p>
                                                        <form enctype="multipart/form-data">
                                                            <div class="mb-3 w-50 mx-auto">
                                                                <select class="rounded  mx-auto d-block border-0 py-1" name="vehicle" id="vehicle">
                                                                    <option class="fw-bold">car</option>
                                                                    <option class="fw-bold">bus</option>
                                                                    <option class="fw-bold">suv</option>
                                                                </select>
                                                            </div>
                                                            <div>
                                                                <input type="text" placeholder="vehicle name" class="form-control form-control-md fw-bold" name="car-name" id="vehicle-name" autocomplete="off">
                                                            </div>
                                                            <div class="description">
                                                                <div>
                                                                    <input type="text" placeholder="seats" class="form-control form-control-md fw-bold fw-bold" name="seats" id="seats" autocomplete="off">
                                                                </div>
                                                                <div>
                                                                    <input type="text" placeholder="fuel" class="form-control form-control-md fw-bold" name="fuel" id="fuel" autocomplete="off">
                                                                </div>                    
                                                            </div>
                                                            <div class="charges">
                                                                <div>
                                                                    <input type="text" placeholder="hourly charges" class="form-control form-control-md fw-bold" name="charges-hourly" id="charges-hourly" autocomplete="off">
                                                                </div>
                                                                <div>
                                                                    <input type="text" placeholder="daily charges" id="charges-daily" class="form-control form-control-md fw-bold" name="charges-daily" autocomplete="off">
                                                                </div>
                                                            </div>
                                                            <div>
                                                                    <input type="text" placeholder="auto/manual" id="drivemode" class="form-control form-control-md fw-bold" name="drivemode" autocomplete="off">
                                                            </div>
                                                            <div class="image">
                                                                <input type="file" placeholder="image" name="car-image" id="image">
                                                            </div>
                                                            <div class="button">
                                                                <button type="submit" class="py-2 rounded text-light fw-bold"  name="add-car" id="add-car-btn">Submit</button>
                                                            </div>
                                                        </form>
                                                    </div>
                                            </div>                       
                                        </div>
                                    </div>
                                </div>

                            <li class="nav-item  list-style-none">
                                <a class="nav-link fw-bold" href="about.php">about</a>
                            </li>
                            <li class="nav-item  list-style-none">
                                <a class="nav-link fw-bold" href="logout.php">logout</a>
                            </li>                           
                        </ul>
                    </div>
                </div>
            </nav>
        </header>
        <section>
        <h3 class="text-center">Rental Requests</h3>
        <h4 class=" text-center">Pending</h4>
__END;

            $query1="SELECT * FROM requests WHERE is_approved='0' ORDER BY id DESC";
            $result1=mysqli_query($connect,$query1);

            if($result1 && mysqli_num_rows($result1)>0){
                $rows=mysqli_num_rows($result1);

echo <<<__END

            <table class="table table-responsive table-sm table-light table-striped">
                <thead>
                    <tr class="text-center">
                        <th>name</th>
                        <th>rental Period</th>
                        <th>pick up date</th>
                        <th>pick up time</th>
                        <th>duration</th>
                        <th>payment</th>
                        <th>phone number</th>
                        <th>username</th>
                        <th colspan="2" class-"text-center">options</th>
                    </tr>
                </thead>
                <tbody>
__END;

                for($i=0;$i<$rows;$i++){
                    mysqli_data_seek($result1,$i);
                    $id=mysqli_fetch_assoc($result1)['id'];

                    mysqli_data_seek($result1,$i);
                    $car=mysqli_fetch_assoc($result1)['carname'];

                    mysqli_data_seek($result1,$i);
                    $pickUpDate=mysqli_fetch_assoc($result1)['pickupdate'];

                    mysqli_data_seek($result1,$i);
                    $pickUpTime=mysqli_fetch_assoc($result1)['pickuptime'];

                    mysqli_data_seek($result1,$i);
                    $duration=mysqli_fetch_assoc($result1)['duration'];
                    
                    mysqli_data_seek($result1,$i);
                    $rentPeriod=mysqli_fetch_assoc($result1)['rentperiod'];

                    mysqli_data_seek($result1,$i);
                    $payment=mysqli_fetch_assoc($result1)['payment'];

                    mysqli_data_seek($result1,$i);
                    $phoneNumber=mysqli_fetch_assoc($result1)['phonenumber'];

                    mysqli_data_seek($result1,$i);
                    $userName=mysqli_fetch_assoc($result1)['username'];



echo <<<__END
            <tr class="text-center">
                <td class="text-capitalize">$car</td>
                <td class="text-capitalize">$rentPeriod</td>
                <td>$pickUpDate</td>
                <td>$pickUpTime</td>
                <td>$duration</td>
                <td>$payment</td>
                <td>$phoneNumber</td>
                <td class="text-capitalize">$userName</td>
                <td>
                    <div class="approve">
                        <form action="manage.php" method="POST">
                        <input type="hidden" name="id" value="$id">
                        <input type="hidden" name="approve" value="approve">
                        <input type="submit" value="Approve" name="approve" class="border-0 btn btn-outline-success fw-bold">
                        </form>
                    </div>
                </td>
                <td>
                    <div class="decline">
                        <form action="manage.php" method="POST">
                            <input type="hidden" name="id" value="$id">
                            <input type="hidden" name="decline" value="decline">
                            <input type="submit" value="Decline" name="decline" class="border-0 btn btn-outline-danger fw-bold">
                        </form>
                    </div>
                </td>
            </tr>
__END;
                }
echo <<<__END
       </tbody>
    </table>
__END;
            
         }else{
             echo "<p class='text-center'>None Pending</p>";
         }
                         

            echo "<h4 class='text-center'>Approved</h4>";
             $query2="SELECT * FROM requests WHERE is_approved='1' ORDER BY id DESC";
            $result2=mysqli_query($connect,$query2);

            if($result2 && mysqli_num_rows($result2)>0){
                $rows=mysqli_num_rows($result2);

echo <<<__END

            <table class="table table-responsive table-sm table-light table-striped">
                <thead>
                    <tr class="text-center">
                        <th>name</th>
                        <th>rental period</th>
                        <th>pick up date</th>
                        <th>pick up time</th>
                        <th>duration</th>
                        <th>payment</th>
                        <th>phone number</th>
                        <th>username</th>
                        <th colspan="2" class-"text-center">options</th>
                    </tr>
                </thead>
                <tbody>
__END;

                for($i=0;$i<$rows;$i++){
                    mysqli_data_seek($result2,$i);
                    $id=mysqli_fetch_assoc($result2)['id'];

                    mysqli_data_seek($result2,$i);
                    $car=mysqli_fetch_assoc($result2)['carname'];

                    mysqli_data_seek($result2,$i);
                    $pickUpDate=mysqli_fetch_assoc($result2)['pickupdate'];

                    mysqli_data_seek($result2,$i);
                    $pickUpTime=mysqli_fetch_assoc($result2)['pickuptime'];

                    mysqli_data_seek($result2,$i);
                    $duration=mysqli_fetch_assoc($result2)['duration'];   

                    mysqli_data_seek($result2,$i);
                    $payment=mysqli_fetch_assoc($result2)['payment'];

                    mysqli_data_seek($result2,$i);
                    $phoneNumber=mysqli_fetch_assoc($result2)['phonenumber'];

                    mysqli_data_seek($result2,$i);
                    $userName=mysqli_fetch_assoc($result2)['username'];



echo <<<__END
            <tr class="text-center">
                <td class="text-capitalize">$car</td>
                <td class="text-capitalize">$rentPeriod</td>
                <td>$pickUpDate</td>
                <td>$pickUpTime</td>
                <td>$duration</td>
                <td>$payment</td>
                <td>$phoneNumber</td>
                <td class="text-capitalize">$userName</td>
                <td>
                    <div class="decline">
                        <form action="manage.php" method="POST">
                            <input type="hidden" name="id" value="$id">
                            <input type="hidden" name="decline" value="decline">
                            <input type="submit" value="Returned" name="decline" class="border-0 btn btn-outline-info fw-bold">
                        </form>
                    </div>
                </td>
            </tr>
__END;
                }
echo <<<__END
       </tbody>
    </table>
__END;
            
        }else{
            echo "<p class='text-center'>None approved<p>";
        }


echo <<<__END
</section>
    </div> 
     <!-- JavaScript Bundle with Popper -->
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.0/dist/js/bootstrap.bundle.min.js"
            integrity="sha384-A3rJD856KowSb7dwlZdYEkO39Gagi7vIsF0jrRAoQmDKKtQBHUuLZ9AsSv4jD4Xa" crossorigin="anonymous">
        </script>   
  </body>
</html>
__END;
  
 }else{
      echo "<p class='fw-bold'>Unauthorised Access</p>";

}
