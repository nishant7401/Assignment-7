<?php
class BankAccount {
    private $accountNumber;
    private $accountHolder;
    private $balance;
    private $pin;
    private $transactions = [];

    public function __construct($accountNumber, $accountHolder, $pin) {
        $this->accountNumber = $accountNumber;
        $this->accountHolder = $accountHolder;
        $this->pin = $pin;
        $this->balance = 0;
    }

    public function deposit($amount) {
        if ($amount > 0) {
            $this->balance += $amount;
            $this->transactions[] = "Deposited: Rs $amount";
        }
    }

    public function withdraw($amount, $pin) {
        if ($pin === $this->pin && $amount <= $this->balance) {
            $this->balance -= $amount;
            $this->transactions[] = "Withdrawn: Rs $amount";
        } else {
            $this->transactions[] = "Failed Withdrawal Attempt";
        }
    }

    public function getBalance($pin) {
        if ($pin === $this->pin) {
            return $this->balance;
        }
        return "Invalid PIN";
    }

    public function changePin($oldPin, $newPin) {
        if ($oldPin === $this->pin) {
            $this->pin = $newPin;
            $this->transactions[] = "PIN changed successfully";
        }
    }

    public function getTransactionHistory() {
        return $this->transactions;
    }
}

$account = new BankAccount("ACC1001", "Nikesh Thapa", 1234);
$account->deposit(6000);
$account->withdraw(2000, 1234);
$account->deposit(7000);
$account->withdraw(1000, 1111);
$account->changePin(1234, 4321);

echo "<h3>Transaction History</h3>";
foreach ($account->getTransactionHistory() as $tx) {
    echo $tx . "<br>";
}
echo "<br>Current Balance: Rs " . $account->getBalance(4321);
?>
