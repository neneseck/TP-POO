<?php

require_once __DIR__ . '/Utilisateur.php';

class Administrateur extends Utilisateur {

    public function seConnecter() {
        echo "Administrateur connecté <br>";
    }

    public function seDeconnecter() {
        echo "Administrateur déconnecté <br>";
    }

    public function supprimerUtilisateur() {
        echo "Utilisateur supprimé <br>";
    }

    public function afficherRole() {
        echo "Rôle : Administrateur <br>";
    }

    public function afficher() {
        $this->afficherInfos();
        $this->afficherRole();
        echo "<hr>";
    }
}