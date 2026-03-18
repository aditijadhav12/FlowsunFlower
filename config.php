<?php
$conn= mysqli_connect('localhost','root','','flower_shop',4306);
if(mysqli_connect_error())
{
    echo "canont connect";
}
else{
    echo "connect";
}
?>