<?php
$con=mysqli_connect("localhost","root","","romato");
if(!$con)
{
    die('Connection failed');
}

if(isset($_POST['submit']))
{
    $a=$_POST['customer_name'];
    $b=$_POST['mobile_number'];
    $c=$_POST['customer_address'];
    $d=$_POST['customer_city'];
    $e=$_POST['customer_pincode'];
    $f=$_POST['odering_date'];
    $g=$_POST['snacks_food'];
    $h=$_POST['payment-method'];
    
    $sql="insert into customer_details(Customer_name,Phone_number,C_address,City,Pin_code,Odered_date,Food,Payment_method)values('$a','$b','$c','$d','$e','$f','$g','$h');";
    
    $r=mysqli_query($con,$sql);
    
    if(mysqli_query($con,$sql))
    {
        echo "ODER CONFIRMED";
    }
    
    else
    {
        echo "SOME ERROR IS OCCURED";
    }
    mysqli_close($con);
}
?>