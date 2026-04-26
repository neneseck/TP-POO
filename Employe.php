<?php

require_once __DIR__ . '/Utilisateur.php';

class Employe extends Utilisateur {

    private $salaire;

    public function __construct(
        $id,
        $nom,
        $email,
        $login,
        $motDePasse,
        $salaire
    ) {
        parent::__construct(
            $id,
            $nom,
            $email,
            $login,
            $motDePasse
        );

        $this->salaire = $salaire;
    }

    // Méthodes obligatoires de Authentifiable (héritées)
    public function seConnecter() {
        echo "Employé connecté<br>";
    }

    public function seDeconnecter() {
        echo "Employé déconnecté<br>";
    }

    public function calculerSalaireAnnuel() {
        return $this->salaire * 12;
    }

    public function afficherRole() {
        echo "Rôle : Employé <br>";
    }

    public function afficher() {
        $this->afficherInfos();
        echo "Salaire mensuel : " . $this->salaire . "<br>";
        $this->afficherRole();
        echo "<hr>";
    }
}