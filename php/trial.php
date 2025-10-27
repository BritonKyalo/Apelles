<?php
include('connect.php');
include('login.php');


echo <<<__END
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.1/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
    <title>Document</title>
    <script>
$(document).ready(function(){
    $('#login').on("click", function(e){
        e.preventDefault();
        var username=$('#email').val();
        var password=$('#password').val();

            if(username != '' && password != ''){
                $.ajax({
                    url:"login.php",
                    method:"POST",
                    data:{username,password},
                    success:function(data){
                        if(data=='no'){
                            alert('Wrong data');
                        }else{
                            $('#staticBackDrop').hide();
                            location.href="adminpanel.php";
                        }
                    }
                });
            }else{
                $('#login_msg').text("Both fields are required");
            }
    })
})
</script>
</head>
<body>
  <!-- Button trigger modal -->
<button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#staticBackdrop">
  Launch static backdrop modal
</button>

<!-- Modal -->
<div class="modal fade" id="staticBackdrop" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="staticBackdropLabel">Modal title</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <form  >
          <input type="text" name="email" placeholder="Email Address" id="email">
          <input type="password" name="password" placeholder="Password" id="password">
          <div class="modal-footer">  
            <button class="login  btn btn-primary" id='login'>Login</button>
          </div>
          <div id="login_msg"></div>
        </form>
      </div>  
    </div>
  </div>
</div>  
</body>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.1/dist/js/bootstrap.bundle.min.js"></script>
 

</html>

__END;

    <!-- Modal -->
                            <div class="modal fade" id="admin-login" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
                            <div class="modal-dialog">
                                <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title" id="staticBackdropLabel"></h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                </div>
                                <div class="modal-body">
                                    <h4 class="text-center fw-bolder mb-2">Admin</h4>
                                    <div id="login_msg"></div>
                                    <form   method="POST">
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

            $('#rent-car').on("click", function(e){
                e.preventDefault();

                var carName=$('#car-name').val();
                var date=$('#date').val();
                var time=$('#time').val();
                var duration=$('#duration').val();
                var money=$('#money').val();
                var phoneNumber=$('#phone-number').val();
                var userName=$('#user-name').val();

                    if(carName != '' || date != '' || time != '' || duration != '' || money != '' || phoneNumber != '' || userName != ''){
                        if(!isNumeric(phoneNumber)){
                            $('#login_msg').text("Phone number should be all numbers");
                        }else{
                            $('#form').reset(); 
                            $('#').hide();
                        }
                    }else{
                        $('#login_msg').text("All fields are required");
                    }
            })


            <div class="form card border-0 p-3 text-center">
                                                        <h4 class="text-center fw-bolder mb-2">RENT CAR</h4>
                                                        <p class="text-danger">$status</status>
                                                        
                                                        <form action="cars.php" method="POST" id="form">
                                                                <div>
                                                                    <input type="text" placeholder="car name" class="form-control form-control-md fw-bold text-center" name="car-name" id="car-name" autocomplete="off">
                                                                </div>

                                                            <div class="description">
                                                                <div>
                                                                     <label for="date">Pick-up Date</label>
                                                                    <input type="date"  class="form-control form-control-md fw-bold fw-bold text-center" name="date" autocomplete="off" id="date">
                                                                </div>
                                                                <div>
                                                                    <label for="time">Pick-up Time</label>
                                                                    <input type="time"  class="form-control form-control-md fw-bold text-center" name="time" autocomplete="off" id="time" value="12:00">
                                                                </div>                    
                                                            </div>
                                                            <div class="charges">
                                                                <div>
                                                                    <label for="duration">Duration</label>
                                                                    <input type="text" placeholder="2 days/2 hours"  class="form-control form-control-md fw-bold text-center" name="duration"  autocomplete="off" id="duration">
                                                                </div>
                                                                <div>
                                                                    <label for="money">Payment</label>                                        
                                                                    <input type="text"  placeholder="payment" class="form-control form-control-md fw-bold text-center" name="payment" autocomplete="off" id="money">
                                                                </div>
                                                            </div>
                                                            <div class="mb-3">
                                                                <input type="text" placeholder="254xxxxxxxxx" class="form-control form-control-md fw-bold text-center" name="phone-number" id="phone-number" autocomplete="off">
                                                            </div>
                                                            <div class="mb-3">
                                                                <input type="text" placeholder="your name..Kobe Jack" class="form-control form-control-md fw-bold text-center" name="user-name" id="user"  autocomplete="off">
                                                            </div>
                                                            <div class="button">
                                                                <button type="submit" class="py-2 rounded text-light fw-bold"  name="rent-car" id="rent-car">Rent Car</button>
                                                            </div>
                                                        </form>
                                                    </div>
