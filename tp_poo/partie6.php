<?php
class Personne {
    public function __construct(
        public string $nom,
        public string $prenom,
        private string $dateNaissance,
        private string $villeNaissance,
        private string $cin
    ) {}

    protected function getAge(): int { // Passé en protected pour l'accès enfant
        $naissance = new DateTime($this->dateNaissance);
        $aujourdhui = new DateTime();
        return $naissance->diff($aujourdhui)->y;
    }

    public function __toString(): string {
        return "{$this->prenom} {$this->nom} ({$this->getAge()} ans)";
    }
}

class Etudiant extends Personne {
    private string $cne;

    public function __construct(
        string $nom,
        string $prenom,
        string $dateNaissance,
        string $villeNaissance,
        string $cin,
        string $cne
    ) {
        parent::__construct($nom, $prenom, $dateNaissance, $villeNaissance, $cin);
        $this->cne = $cne;
    }

    public function getCne(): string {
        return $this->cne;
    }

    public function __toString(): string {
        return parent::__toString() . " - CNE : " . $this->cne;
    }
}

$etudiants = [
    new Etudiant("Alami", "Youssef", "2003-02-10", "Marrakech", "EE111111", "G13000001"),
    new Etudiant("Bennani", "Salma", "2002-11-22", "Casablanca", "BK222222", "G13000002"),
    new Etudiant("Chraibi", "Omar", "2004-04-05", "Rabat", "A333333", "G13000003"),
    new Etudiant("Daoudi", "Khadija", "2003-08-19", "Fès", "CD444444", "G13000004"),
    new Etudiant("El Idrissi", "Mehdi", "2002-01-30", "Agadir", "J555555", "G13000005")
];

foreach ($etudiants as $e) {
    echo $e . PHP_EOL;
}
