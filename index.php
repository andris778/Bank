<?php 

require "BankAccount.php";

$janis = new BankAccount("Jānis", 11,25);
$peter = new BankAccount("Peter", 7,25);

echo $janis->printInfo();
echo $peter->printInfo();

?>