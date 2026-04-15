<?php
require_once(__DIR__ . "/../methodes_BD/connexionPDO.php");
class StatistiqueDashboard
{
    private static ?StatistiqueDashboard $instance = null;
    private $pdo;
    private $nbMembre = 0;
    private $nbAdherent = 0;
    private $nbAdministrateur = 0;
    private $nbPersonne = 0;
    private $nbRestant = 0;
    private $nbChamp = 0;
    private $nbEnValidation = 0;
    private $nbValider = 0;

    private function __construct()
    {
        $this->pdo = connexionPDO::connectBD();
        $this->statistique();
    }

    /**
     * Méthode d'accès à l'instance unique (Singleton)
     */
    public static function getInstance(): StatistiqueDashboard
    {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    private function statistique(): void {
        try {
            $stmt = $this->pdo->prepare("SELECT idUser, nom, prenom, role FROM utilisateur");

            $stmt->execute();

            while ($row = $stmt->fetch()) {
                if ($row["role"] === 1) {
                    $this->nbAdherent++;
                } else if ($row["role"] === 2) {
                    $this->nbMembre++;
                } else if ($row["role"] === 3) {
                    $this->nbAdministrateur++;
                }
            }

            $stmt = $this->pdo->prepare("SELECT COUNT(utilisateur) FROM fichier WHERE validation=0;");

            $stmt->execute();

            $row = $stmt->fetch();
            $this->nbPersonne = $row["COUNT(utilisateur)"];

            $stmt = $this->pdo->prepare("SELECT COUNT(id) AS compteur FROM formulaire_champs WHERE type_champ='file';");

            $stmt->execute();

            $nbFichier = $stmt->fetch();
            $stmt = $this->pdo->prepare("SELECT COUNT(champ) AS nbFichier, SUM(validation) AS nbValider FROM fichier WHERE " . $_SESSION["user"]['idUser'] . " = utilisateur;");

            $stmt->execute();

            $nbEnvoyee = $stmt->fetch();

            $this->nbRestant = $nbFichier["compteur"] - $nbEnvoyee["nbFichier"];

            $this->nbEnValidation = $nbEnvoyee["nbFichier"] - $nbEnvoyee["nbValider"];

            $this->nbValider = $nbEnvoyee["nbValider"];

            $stmt = $this->pdo->prepare("SELECT COUNT(id) AS champs FROM formulaire_champs WHERE type_champ != 'file' AND id NOT IN(SELECT champ FROM champStandard);");

            $stmt->execute();

            $nbChamp = $stmt->fetch();

            $stmt = $this->pdo->prepare("SELECT COUNT(info) AS champRempli FROM infoComplementaire WHERE " . $_SESSION["user"]['idUser'] . " = utilisateur AND info != ''");

            $stmt->execute();

            $champRempli = $stmt->fetch();

            $this->nbChamp = $nbChamp["champs"] - $champRempli["champRempli"];

        } catch (PDOException $e) {
            echo $e->getMessage();
        }
    }

    public function getNbMembre(): int
    {
        return $this->nbMembre;
    }

    public function getNbAdherent(): int
    {
        return $this->nbAdherent;
    }

    public function getNbAdministrateur(): int
    {
        return $this->nbAdministrateur;
    }

    public function getTotalPersonne(): int
    {
        return $this->nbAdministrateur + $this->nbMembre + $this->nbAdherent;
    }

    public function getNbPersonneFichierNonValide(): int{
        return $this->nbPersonne;
    }

    public function getFichierRestant(): int{
        return $this->nbRestant;
    }

    public function getChampRestant(): int{
        return $this->nbChamp;
    }

    public function getFichierEnValidation(): int{
        return $this->nbEnValidation;
    }

    public function getFichierValider(): int{
        return $this->nbValider?:0;
    }

}