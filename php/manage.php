<?php
session_start();

include("connect.php");


$id=$_POST['id'];
                
    if(isset($_POST['approve'])){
            

            $query2="UPDATE requests SET is_approved='1' WHERE id='$id'";
            mysqli_query($connect,$query2);

                $query3="SELECT carname FROM requests WHERE id='$id'";
                $nameResult=mysqli_query($connect,$query3);

                if($nameResult && mysqli_num_rows($nameResult)>0){
                    $vehicleName=strtolower(mysqli_fetch_assoc($nameResult)['carname']);

                        $queryCar="SELECT carname FROM cars WHERE carname='$vehicleName'";
                        $queryResult=mysqli_query($connect,$queryCar);

                        if($queryResult && mysqli_num_rows($queryResult)){
                            $databaseCarName=strtolower(mysqli_fetch_assoc($queryResult)['carname']);

                            if($vehicleName===$databaseCarName){
                                $queryCarUpdate="UPDATE cars SET is_approved='0' WHERE carname='$vehicleName'";
                                mysqli_query($connect,$queryCarUpdate);
                            }
                        
                        }

                        $querySUV="SELECT suvname FROM suvs WHERE suvname='$vehicleName'";
                        $queryResult=mysqli_query($connect,$querySUV);

                        if($queryResult && mysqli_num_rows($queryResult)){
                            $databaseSUVName=strtolower(mysqli_fetch_assoc($queryResult)['suvname']);
                            

                            if($vehicleName===$databaseSUVName){
                                $querySUVUpdate="UPDATE suvs SET is_approved='0' WHERE suvname='$vehicleName'";
                                mysqli_query($connect,$querySUVUpdate);
                            }               
                        }

                        $queryBus="SELECT busname FROM buses WHERE busname='$vehicleName'";
                        $queryResult=mysqli_query($connect,$queryBus);

                        if($queryResult && mysqli_num_rows($queryResult)){
                            $databaseBusName=strtolower(mysqli_fetch_assoc($queryResult)['busname']);

                            if($vehicleName===$databaseBusName){
                                $queryBusUpdate="UPDATE buses SET is_approved='0' WHERE busname='$vehicleName'";
                                mysqli_query($connect,$queryBusUpdate);
                            }               
                        }
                }

            header("Location:adminpanel.php");

    }   
    
    if(isset($_POST['decline'])){           
        $query="DELETE FROM requests WHERE id='$id'";
        mysqli_query($connect,$query);
        
        header("Location:adminpanel.php");
    }

    if(isset($_POST['Returned'])){
            
            $query1="DELETE FROM requests WHERE id='$id'";
            mysqli_query($connect,$query1);

            $query3="SELECT carname FROM requests WHERE id='$id'";
            $nameResult=mysqli_query($connect,$query3);

                if($nameResult && mysqli_num_rows($nameResult)>0){
                    $vehicleName=strtolower(mysqli_fetch_assoc($nameResult)['carname']);

                        $queryCar="SELECT carname FROM cars WHERE carname='$vehicleName'";
                        $queryResult=mysqli_query($connect,$queryCar);

                        if($queryResult && mysqli_num_rows($queryResult)){
                            $databaseCarName=strtolower(mysqli_fetch_assoc($queryResult)['carname']);

                            if($vehicleName===$databaseCarName){
                                $queryCarUpdate="UPDATE cars SET is_approved='1' WHERE carname='$vehicleName'";
                                mysqli_query($connect,$queryCarUpdate);
                            }
                        
                        }

                        $querySUV="SELECT suvname FROM suvs WHERE suvname='$vehicleName'";
                        $queryResult=mysqli_query($connect,$querySUV);

                        if($queryResult && mysqli_num_rows($queryResult)){
                           $databaseSUVName=strtolower(mysqli_fetch_assoc($queryResult)['suvname']);
                            
                            if($vehicleName===$databaseSUVName){
                                $querySUVUpdate="UPDATE suvs SET is_approved='1' WHERE suvname='$vehicleName'";
                                mysqli_query($connect,$querySUVUpdate);
                            }               
                        }

                        $queryBus="SELECT busname FROM buses WHERE busname='$vehicleName'";
                        $queryResult=mysqli_query($connect,$queryBus);

                        if($queryResult && mysqli_num_rows($queryResult)){
                            $databaseBusName=strtolower(mysqli_fetch_assoc($queryResult)['busname']);

                            if($vehicleName===$databaseBusName){
                                $queryBusUpdate="UPDATE buses SET is_approved='1' WHERE busname='$vehicleName'";
                                mysqli_query($connect,$queryBusUpdate);
                            }               
                        }
                }            
            header("Location:adminpanel.php");
    }
                //buses
    if(isset($_POST['add-bus'])){
        $query="UPDATE buses SET is_approved='1' WHERE id='$id'";
        mysqli_query($connect,$query);
        header("Location:buses.php");
    }

    if(isset($_POST['remove-bus'])){
        $query="UPDATE buses SET is_approved='0' WHERE id='$id'";
        mysqli_query($connect,$query);
        header("Location:buses.php");
    }

    if(isset($_POST['delete-bus'])){
        $query="DELETE FROM buses WHERE id='$id'";
        mysqli_query($connect,$query);
        header("Location:buses.php");
    }
                //cars
    if(isset($_POST['add-car'])){
        $query="UPDATE cars SET is_approved='1' WHERE id='$id'";
        mysqli_query($connect,$query);
        header("Location:cars.php");
    }

    if(isset($_POST['remove-car'])){
        $query="UPDATE cars SET is_approved='0' WHERE id='$id'";
        mysqli_query($connect,$query);
        header("Location:cars.php");
    }

    if(isset($_POST['delete-car'])){
        $query="DELETE FROM cars WHERE id='$id'";
        mysqli_query($connect,$query);
        header("Location:cars.php");
    }
            //SUVs
    if(isset($_POST['add-suv'])){
        $query="UPDATE suvs SET is_approved='1' WHERE id='$id'";
        mysqli_query($connect,$query);
        header("Location:SUVs.php");
    }
    if(isset($_POST['remove-suv'])){
        $query="UPDATE suvs SET is_approved='0' WHERE id='$id'";
        mysqli_query($connect,$query);
        header("Location:SUVs.php");
    }
    if(isset($_POST['delete-suv'])){
        $query="DELETE FROM suvs WHERE id='$id'";
        mysqli_query($connect,$query);
        header("Location:SUVs.php");
    }