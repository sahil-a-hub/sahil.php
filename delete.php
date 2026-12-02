<?php
include "db.php";
if (isset($_GET["id"])) {
    $sql=$conn->prepare("delete from menu where id = ?");
    $sql->bind_param("i",$_GET['id']);
    if ($sql->execute()) {
       header("Location:dashboard.php");
    }
}
?>