<?php
include "connect.php";
if (isset($_POST['update'])){
    $REGISTER=$_POST['REGISTER'];
    $MANAGER=$_POST['MANAGER'];


    $sql="UPDATE madrid SET ='$REGISTER='$REGISTER',MANAGER='$MANAGER' WHERE REGISTER='$REGISTER'";
    if($conn->query($sql)=== TRUE){
  header("Location:select.php");
    exit();
    }
    else{
    echo"<p style='color:red;text-arign:center;'>Error updating: " .$conn->error . "</p>";
    }}

    if(isset($_GET['REGISTER'])){
    $REGISTER=$_GET['REGISTER'];
    $sql="SELECT *FROM madrid WHERE REGISTER='$REGISTER'";
    $result=$conn->query($sql);
    $row=$result->fetch_assoc();
}
    ?>
    <!DOCTYPE html>
    <html>
    <head>
    <title></title>
</head>
    <body>

    <h2 style ="text-align:center;">update madrid </h2>

    <?php if (!empty ($row)){ ?>

        <form method="POST" action=" ">
     
        <label>REGISTER:</label>

        <input type="text"name="REGISTER"value="<?php echo $row['REGISTER'];?>"><br><br>

        <label>REGISTER</label>

       <input type="text"name="REGISTER"value="<?php echo $row['REGISTER'];?>"><br><br>

       <label>SECURITY</label>

       <input type="text"name="SECURITY"value="<?php echo $row['SECURITY'];?>"><br><br>

       <button type="submit"name="update">update</button>

       </form>

       <?php } else{ ?>

<p style ="text-align:center;"> No madrid to edit.</p>

    <?php } ?>

</body>

</html>