<?php
session_start();

include('connect.php');
include('functions.php');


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
    <link rel="stylesheet" href="../css/index.css">
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
    <title>Apelles</title>
    <script>
        $(document).ready(function(){
            $('#login').on("click", function(e){
                e.preventDefault();
                var username=$('#email').val();
                var password=$('#password').val();
                alert("Helllo")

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
        })
    </script>
</head>
<body>
    <div class="content">
      <div class="header">
        <nav class="navbar navbar-expand-lg navbar-fixed py-2">
                    <div class="container-fluid">
                        <a class="navbar-brand" href="#"></a>
                        <button class="navbar-toggler bg-light" type="button" data-bs-toggle="collapse"     
                        data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false"
                        aria-label="Toggle navigation">
                            <span class="navbar-toggler-icon border-0"></span>
                        </button>
                        <div class="collapse show navbar-collapse justify-content-center align-center" id="navbarNav">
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
                                    <a class="nav-link fw-bold" href="#"  data-bs-toggle="modal" data-bs-target="#admin">
                                        admin
                                    </a>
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
                                    <form>
                                        <input type="text" name="email" placeholder="email" id="email" autocomplete="off" class="form-control d-block w-50 mx-auto mb-2 text-center border-0 outline-0">

                                        <input type="password" name="password" placeholder="Password" id="password" autocomplete="off" class="form-control d-block mx-auto mb-3 w-50 text-center border-0 outline-0">

                                        <div class="login">  
                                            <button type="submit" class="d-block py-1 px-2 rounded-pill w-25 mx-auto border-0 outline-0 fw-bold bg-primary" id='login'>LOGIN</button>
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
                    <div class='intro'>
                        <div class='intro-text'>
                            <h2 class='fw-bold text-center'><span>Looking</span> to <br>rent a car?</h2>
                            <p class='text-center'>Lorem ipsum dolor sit amet consectetur adipisicing elit<br> Porro possimus sequi laboriosam veritatis voluptates neque.</p>
                        </div>
                        <div class='intro-image'>
                            <img src='../images/huge6.jpg' class='rounded' alt='image'>
                        </div>
                    </div>
                </section>
        </div>
                <article>
                    <p class='text-center mb-1 text-uppercase fw-bold'>How It Works</p>
                    <h3 class='text-center fw-bold'>Rent With Easy Steps</h3>
                    <div class='rental-steps'>
                        <div class='instructions'>
                            <h2><i class='bi bi-truck-front'></i></h2>
                            <h5>Your Car of Choice</h5>
                            <p>Select the car you want to rent by clicking on the submit button.An empty form pops up for you to fill.Write the car name</p>
                        </div>
                        <div class='instructions'>
                            <h2><i class='bi bi-briefcase-fill'></i></h2>
                            <h5>Pick-Up Date</h5>
                            <p>The pick-up date is filled in the form that pops up.Enter  the day you will come for the car from the calendar that pops up.</p>
                        </div>
                        <div class='instructions'>
                            <h2><i class='bi bi-alarm-fill'></i></i></h2>
                            <h5>Duration</h5>
                            <p>There is a duration input in the form for you to indicate how long you want the car.For example,fill by writing 2 days or 2 hours</p>
                        </div>
                        <div class='instructions'>
                            <h2><i class='bi bi-cash-coin'></i></h2>
                            <h5>Payment</h5>
                            <p>You will input the amount to pay in the payment field then a M-Pesa prompt will pop up on your phone to  make payment</p>
                        </div>
                    </div>
                </article>
                <footer class='sizing'>
                    <div class='contact-platforms'>
                        <div class='more-info'>
                            <h2 class='text-center'><i class='bi bi-geo-alt'></i></h2>
                            <p class='fw-bolder'>TUK-Nairobi</p>
                            <p class='fw-bolder'>Vegas-Nakuru</p>
                        </div>
                        <div class='more-info'>
                            <h2 class='text-center'><i class='bi bi-door-closed'></i></h2>
                            <p class='fw-bolder'>Mon-Sat:8:00AM-5:00PM</p>
                            <p class='fw-bolder text-center'>Sun:Closed</p>
                        </div>
                        <div class='more-info'>
                            <h2 class='text-center'><i class='bi bi-telephone-inbound'></i></h2>
                            <p class='fw-bolder'>+254703193483</p>
                            <p class='fw-bolder'>+254706441031</p>
                        </div>
                        <div class='more-info'>
                            <h2 class='text-center'><i class='bi bi-envelope'></i></h2>
                            <p class='fw-bolder'><a href='apelles@gmail.com'>apelles@gmail.com</a></p>
                            <p class='fw-bolder'><a href='apelles@gmail.com'>apelles@gmail.com</a></p>
                        </div>                        
                    </div>
                    <p class='text-center fw-bold mb-4'>Copyright&copy;2022|Project</p>
                </footer>
    </div>
             <!-- JavaScript Bundle with Popper -->
        <script src='https://cdn.jsdelivr.net/npm/bootstrap@5.2.0/dist/js/bootstrap.bundle.min.js'
            integrity='sha384-A3rJD856KowSb7dwlZdYEkO39Gagi7vIsF0jrRAoQmDKKtQBHUuLZ9AsSv4jD4Xa' crossorigin='anonymous'>
        </script>
</body>
</html>
";