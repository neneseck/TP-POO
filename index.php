<?php

require_once 'Client.php';
require_once 'Employe.php';
require_once 'Administrateur.php';



function afficherUtilisateur(Affichable $u){
$u->afficher();
}


$client = new Client(
1,
"Fatou",
"fatou@gmail.com",
"fatou01",
"1234",
"premium"
);

$employe = new Employe(
2,
"Ali",
"ali@gmail.com",
"ali01",
"5678",
250000
);

$admin = new Administrateur(
3,
"Moussa",
"moussa@gmail.com",
"admin01",
"0000"
);




$client->afficher();
$client->seConnecter();

echo $client->calculerReduction(100000);


$employe->afficher();
echo $employe->calculerSalaireAnnuel();


$admin->afficher();
$admin->supprimerUtilisateur();



afficherUtilisateur($client);
afficherUtilisateur($employe);
afficherUtilisateur($admin);







?>