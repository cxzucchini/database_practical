<?php
$conn = mysqli_connect('localhost', 'root', '', 'skool');
if(!$conn){
    die("Connection lost");
}

$username=$_POST['username'];
$password=$_POST['password'];

$sql= "SELECT * FROM instructors WHERE username = '$username' AND password = '$password'";
$result= mysqli_query($conn, $sql);
if (mysqli_num_rows($result)>0){
    echo "Login Success!";
exit();

}else{
    echo "Login Failed!";


}
mysqli_close($conn);
?>