<?php 
session_start();

include('connect.php');
require_once "devcoder.php";

(new DotEnv(__DIR__ . '/.env'))->load();
  

if(isset($_POST['rentCar'])){

    if(empty($_POST['carName']) || empty($_POST['pickUpDate']) || empty($_POST['time']) || empty($_POST['duration'] )    ||  empty($_POST['period']) || empty($_POST['phoneNumber']) || empty($_POST['userName'])){
        echo "all fields are required";
    }else{
                if($_POST['pickUpDate']>=date('Y-m-d')){

                if(validatePhoneNumber($_POST['phoneNumber'])){
                    if(checkifNumeric($_POST['duration'])){
                        $carName=$_POST['carName']; 
                        $carName=strtolower($carName);

                        $pickUpDate=$_POST['pickUpDate'];
                        $time=$_POST['time'];
                        $duration=$_POST['duration'];

                        $period=$_POST['period'];
                        $period=strtolower($period);

                        $phoneNumber=$_POST['phoneNumber'];
                        $userName=$_POST['userName'];

                        if($period==='hours(s)' || $period==='hours'){
                            $query1="SELECT chargesHourly FROM cars WHERE carname='$carName'";
                            $result=mysqli_query($connect,$query1);
                            if($result && mysqli_num_rows($result)){
                                foreach($result as $row){
                                    $chargesHourly=$row['chargesHourly'];
                                    $payment=$chargesHourly * $duration;
                                    
                                    $query2="INSERT INTO requests (carname,pickupdate,pickuptime,duration,rentperiod,payment,phonenumber,username)VALUES('$carName','$pickUpDate','$time','$duration','$period','$payment','$phoneNumber','$userName')";

                                    mysqli_query($connect,$query2);

                                    stkSimulate($phoneNumber, $payment);
                                }
                            }
                        }else{
                            $query1="SELECT chargesDaily FROM cars WHERE carname='$carName'";
                            $result=mysqli_query($connect,$query1);
                            if($result && mysqli_num_rows($result)){
                                foreach($result as $row){
                                $chargesDaily=$row['chargesDaily'];
                                $payment=$chargesDaily * $duration;
                                
                                $query2="INSERT INTO requests (carname,pickupdate,pickuptime,duration,rentperiod,payment,phonenumber,username)VALUES('$carName','$pickUpDate','$time','$duration','$period','$payment','$phoneNumber','$userName')";

                                mysqli_query($connect,$query2);

                                // stkSimulate($phoneNumber, $payment);
                                }
                            }
                            
                    }                        
                    }else{
                        echo "duration should be in numerals";
                    }
                }else{
                    echo "invalid phone number";
                }   
            }else{
                echo "the pick up date has already passed";
            }        
    }
   
}

if(isset($_POST['rentBus'])){

    if(empty($_POST['busName']) || empty($_POST['pickUpDate']) || empty($_POST['time']) || empty($_POST['duration'] )    ||  empty($_POST['period']) || empty($_POST['phoneNumber']) || empty($_POST['userName'])){
        echo "all fields are required";
    }else{
                if($_POST['pickUpDate']>=date('Y-m-d')){

                if(validatePhoneNumber($_POST['phoneNumber'])){
                    if(checkifNumeric($_POST['duration'])){
                        $busName=$_POST['busName']; 
                        $carName=strtolower($busName);

                        $pickUpDate=$_POST['pickUpDate'];
                        $time=$_POST['time'];
                        $duration=$_POST['duration'];

                        $period=$_POST['period'];
                        $period=strtolower($period);

                        $phoneNumber=$_POST['phoneNumber'];
                        $userName=$_POST['userName'];

                        if($period==='hours(s)' || $period==='hours'){
                            $query1="SELECT chargesHourly FROM buses WHERE busname='$busName'";
                            $result=mysqli_query($connect,$query1);
                            if($result && mysqli_num_rows($result)){
                                foreach($result as $row){
                                    $chargesHourly=$row['chargesHourly'];
                                    $payment=$chargesHourly * $duration;
                                    
                                    $query2="INSERT INTO requests (carname,pickupdate,pickuptime,duration,rentperiod,payment,phonenumber,username)VALUES('$busName','$pickUpDate','$time','$duration','$period','$payment','$phoneNumber','$userName')";

                                    mysqli_query($connect,$query2);

                                    // stkSimulate($phoneNumber, $payment);
                                }
                            }
                        }else{
                            $query1="SELECT chargesDaily FROM buses WHERE busname='$busName'";
                            $result=mysqli_query($connect,$query1);
                            if($result && mysqli_num_rows($result)){
                                foreach($result as $row){
                                $chargesDaily=$row['chargesDaily'];
                                $payment=$chargesDaily * $duration;
                                
                                $query2="INSERT INTO requests (carname,pickupdate,pickuptime,duration,rentperiod,payment,phonenumber,username)VALUES('$busName','$pickUpDate','$time','$duration','$period','$payment','$phoneNumber','$userName')";

                                mysqli_query($connect,$query2);

                                // stkSimulate($phoneNumber, $payment);
                                }
                            }
                            
                    }                        
                    }else{
                        echo "duration should be in numerals";
                    }
                }else{
                    echo "invalid phone number";
                }   
            }else{
                echo "the pick up date has already passed";
            }        
    }
   
}

                       

if(isset($_POST['rentSUV'])){

    if(empty($_POST['suvName']) || empty($_POST['pickUpDate']) || empty($_POST['time']) || empty($_POST['duration'] )    ||  empty($_POST['period']) || empty($_POST['phoneNumber']) || empty($_POST['userName'])){
        echo "all fields are required";
    }else{
                if($_POST['pickUpDate']>=date('Y-m-d')){

                if(validatePhoneNumber($_POST['phoneNumber'])){
                    if(checkifNumeric($_POST['duration'])){
                        $suvName=$_POST['suvName']; 
                        $suvName=strtolower($suvName);

                        $pickUpDate=$_POST['pickUpDate'];
                        $time=$_POST['time'];
                        $duration=$_POST['duration'];

                        $period=$_POST['period'];
                        $period=strtolower($period);

                        $phoneNumber=$_POST['phoneNumber'];
                        $userName=$_POST['userName'];

                        if($period==='hours(s)' || $period==='hours'){
                            $query1="SELECT chargesHourly FROM suvs WHERE suvname='$suvName'";
                            $result=mysqli_query($connect,$query1);
                            if($result && mysqli_num_rows($result)){
                                foreach($result as $row){
                                    $chargesHourly=$row['chargesHourly'];
                                    $payment=$chargesHourly * $duration;
                                    
                                    $query2="INSERT INTO requests (carname,pickupdate,pickuptime,duration,rentperiod,payment,phonenumber,username)VALUES('$suvName','$pickUpDate','$time','$duration','$period','$payment','$phoneNumber','$userName')";

                                    mysqli_query($connect,$query2);

                                    // stkSimulate($phoneNumber, $payment);
                                }
                            }
                        }else{
                            $query1="SELECT chargesDaily FROM suvs WHERE suvname='$suvName'";
                            $result=mysqli_query($connect,$query1);
                            if($result && mysqli_num_rows($result)){
                                foreach($result as $row){
                                $chargesDaily=$row['chargesDaily'];
                                $payment=$chargesDaily * $duration;
                                
                                $query2="INSERT INTO requests (carname,pickupdate,pickuptime,duration,rentperiod,payment,phonenumber,username)VALUES('$suvName','$pickUpDate','$time','$duration','$period','$payment','$phoneNumber','$userName')";

                                mysqli_query($connect,$query2);

                                // stkSimulate($phoneNumber, $payment);
                                }
                            }
                            
                    }                        
                    }else{
                        echo "duration should be in numerals";
                    }
                }else{
                    echo "invalid phone number";
                }   
            }else{
                echo "the pick up date has already passed";
            }        
    }
   
}
function validatePhoneNumber($phoneNumber){
    if(strlen($phoneNumber)===12  && substr($phoneNumber,0,3)==='254' && is_numeric($phoneNumber)){
        return true;
    }else{
        return false;
    }
}
function CheckIfNumeric($variable){
   if(is_numeric($variable)){
       return true;
   }else{
       return false;
   }
}
function getAccessToken()
    {
        $url = 'https://sandbox.safaricom.co.ke/oauth/v1/generate?grant_type=client_credentials';

        $ch = curl_init($url);
        curl_setopt_array(
            $ch,
            array(
                CURLOPT_HTTPHEADER => [
                    'Authorization: Basic ' . base64_encode(getenv('MPESA_CONSUMER_KEY') . ':' . getenv('MPESA_CONSUMER_SECRET'))
                ],
                CURLOPT_SSL_VERIFYPEER => false,
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_HEADER => false, 
            )
        );
        $response = curl_exec($ch);
        curl_close($ch);
        $response = json_decode($response, true);
        return $response['access_token'];
    }

    /**
     * simulate lipa na mpesa express
     */
    function stkSimulate($phone_number, $amount)
    {
        $response=stkPay($phone_number, $amount);
        return $response;
    }

    /**
     * receive lipa na mpesa express request data
     */
    function stkPay($phone_number, $amount)
    {
        $timestamp = date('YmdHis');
        $password = base64_encode(getenv('MPESA_STK_SHORTCODE') . getenv('MPESA_PASS_KEY') . $timestamp);

        $curl_post_data = array(
            'BusinessShortCode' =>getenv('MPESA_STK_SHORTCODE'),
            'Password' => $password,
            'Timestamp' => $timestamp,
            'TransactionType' => 'CustomerPayBillOnline',
            'Amount' => $amount,
            'PartyA' => $phone_number,
            'PartyB' => getenv('MPESA_STK_SHORTCODE'),
            'PhoneNumber' => $phone_number,
            'CallBackURL' => getenv('MPESA_TEST_URL') . '/transactions.php',
            'AccountReference' => 'CompanyXLTD',
            'TransactionDesc' => 'Payment of X',
        );

        $url = '/stkpush/v1/processrequest';

        $response = makeHttp($url, $curl_post_data);
        return $response;
    }

    /**
     * compiles a daraja api request body and sends the request to the api
     * @param mixed $url
     * @param mixed $body
     */
    function makeHttp($url, $body)
    {
        // $url = 'https://mpesa-reflector.herokuapp.com' . $url;
        $url = 'https://sandbox.safaricom.co.ke/mpesa' . $url;
        $my_access_token = getAccessToken();
        $ch = curl_init();
        curl_setopt_array(
            $ch,
            array(
                CURLOPT_URL => $url,
                CURLOPT_HTTPHEADER => [
                    'Authorization: Bearer ' . $my_access_token,
                    'Content-Type: application/json'
                ],
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_POST => true,
                CURLOPT_POSTFIELDS => json_encode($body)
            )
        );
        $curl_response = curl_exec($ch);
        curl_close($ch);
        $response = json_decode($curl_response, true);
        return $response;
    }