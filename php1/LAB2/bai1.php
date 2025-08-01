<?php
class Person {
    public $name;
    public $age;
    public $address;

    public function setName($name) {
        $this->name = $name;
    }
    public function setAge($age) {
        $this->age = $age;
    }
    public function setAddress($address) {
        $this->address = $address;
    }
    public function getInfo() {
        return "Name: " . $this->name . "<br>" .
               "Age: " . $this->age . "<br>" .
               "Address: " . $this->address;
    }
    public function canVote() {
        if ($this->age >= 18) {
            return true;
        } else {
            return false;
        }
    }
}
$person = new Person();
$person->setName("lâm");
$person->setAge(age: 11);
$person->setAddress("ha nam");

echo $person->getInfo() . "<br>";
if ($person->canVote()) {
    echo "dc vote.";
} else {
    echo "khong cho vote.";
}
?>
