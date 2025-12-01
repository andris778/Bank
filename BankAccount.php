<?php 
class BankAccount{
    public $owner;
    private $balance;

public function __construct($o, $b)
{
    $this->owner = $o;
    $this->balance = $b;
}
public function deposit($amount)
{
if($amount>0){
   $b = $b + $amount;
}
}
public function withdraw($amount)
{
   if($amount < $b && $amount>0){ 
 $b = $b - $amount;
   }
}
public function printInfo()
{
    echo "Owner: $this->owner<br>";
    echo "Balance: $this->balance €<br><br>";
}

}


?>