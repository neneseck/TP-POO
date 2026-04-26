<?php

class Personne {

private $id;
private $nom;
private $email;

public function __construct($id,$nom,$email){
$this->id=$id;
$this->nom=$nom;
$this->email=$email;
}

public function afficherInfos(){
echo "ID : ".$this->id."<br>";
echo "Nom : ".$this->nom."<br>";
echo "Email : ".$this->email."<br>";
}

}

?>