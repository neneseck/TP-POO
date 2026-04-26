<?php

require_once 'Personne.php';
require_once 'Authentifiable.php';
require_once(__DIR__ . '/Affichable.php');

abstract class Utilisateur extends Personne
implements Authentifiable, Affichable{

protected $login;
protected $motDePasse;

public static $nombreUtilisateurs=0;

public function __construct($id,$nom,$email,$login,$motDePasse){

parent::__construct($id,$nom,$email);

$this->login=$login;
$this->motDePasse=$motDePasse;

self::$nombreUtilisateurs++;
}

public function seConnecter(){
echo "Connexion réussie <br>";
}

abstract public function afficherRole();

abstract public function afficher();

}
?>