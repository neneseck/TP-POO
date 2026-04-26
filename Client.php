<?php

require_once __DIR__ . '/Utilisateur.php';
require_once __DIR__ . '/Authentifiable.php';

class Client extends Utilisateur implements Authentifiable {

    private $typeClient;

    const TAUX_SIMPLE = 0.05;
    const TAUX_PREMIUM = 0.15;

    public function __construct($id, $nom, $email, $login, $motDePasse, $typeClient) {

        parent::__construct($id, $nom, $email, $login, $motDePasse);

        $this->typeClient = $typeClient;
    }

    // Méthodes de l’interface Authentifiable
    public function seConnecter() {
        echo "Client connecté<br>";
    }

    public function seDeconnecter() {
        echo "Client déconnecté<br>";
    }

    public function calculerReduction($montant) {

        if ($this->typeClient == "premium") {
            return $montant * self::TAUX_PREMIUM;
        }

        return $montant * self::TAUX_SIMPLE;
    }

    public function afficherInfos() {
        parent::afficherInfos();
        echo "Type client : " . $this->typeClient . "<br>";
    }

    public function afficherRole() {
        echo "Rôle : Client <br>";
    }

    public function afficher() {
        $this->afficherInfos();
        $this->afficherRole();
        echo "<hr>";
    }
}