<?php
require_once(dirname(__DIR__)."/methodes_BD/connexionPDO.php");

class FormulaireRepository {

    private static ?FormulaireRepository $instance = null;
    private $pdo;

    private function __construct() {
        $this->pdo = connexionPDO::connectBD();
    }

    /**
     * Méthode d'accès à l'instance unique (Singleton)
     */
    public static function getInstance(): FormulaireRepository {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    public function openGroupe($field_id) {
        $_SESSION['groupe'] = $field_id;
    }

    public function deleteGroupe($field_id) {
        $this->pdo->beginTransaction();
        try {
            $sql = "CALL updateBeforeGroup(:id);";
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute([':id' => $field_id]);
            $sql = "DELETE FROM groupe WHERE idGroupe = :id";
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute([':id' => $field_id]);
            $this->pdo->commit();
        } catch (PDOException $e) {
            $this->pdo->rollBack();
            throw new Exception("Erreur lors de la suppression du groupe : ".$e->getMessage());
        }
    }

    /**
     * Ajoute un nouveau champ dans la base de données
     * Empêche d'ajouter une fin de groupe si aucun groupe n'est ouvert.
     */
    public function ajouterChamp(string $type, string $label, string $placeholder): void {
        if (empty($label)) {
            throw new Exception("le titre ne peut pas être vide");
        }
        // si le label est rempli OU si c'est une fin de groupe valide
        if ($type === 'groupeD') {
            $this->pdo->beginTransaction();
            try {
                if (isset($_SESSION["groupe"])) {
                    $sql = "INSERT INTO groupe (titre, texte, groupe, ordre) 
                    VALUES (:label, :placeholder, :groupe, ordre(:idGroupe) + 1)";

                    $groupe = $_SESSION["groupe"];

                    $stmt = $this->pdo->prepare($sql);
                    $stmt->bindParam(':label', $label);
                    $stmt->bindParam(':placeholder', $placeholder);
                    $stmt->bindParam(':groupe', $groupe);
                    $stmt->bindParam(':idGroupe', $groupe);
                    $stmt->execute();
                    $_SESSION["groupe"] = $this->pdo->lastInsertId();
                }else {
                    $sql = "INSERT INTO groupe (titre, texte, ordre) 
                        VALUES (:label, :placeholder, ordreGeneral() + 1)";

                    $stmt = $this->pdo->prepare($sql);
                    $stmt->bindParam(':label', $label);
                    $stmt->bindParam(':placeholder', $placeholder);
                    $stmt->execute();
                    $_SESSION["groupe"] = $this->pdo->lastInsertId();
                }
                $this->pdo->commit();
            }  catch (PDOException $e) {
                $this->pdo->rollBack();
                throw new Exception("Erreur lors de l'ajout du groupe : ".$e->getMessage());
            }
        } else if ($type === 'groupeF' && isset($_SESSION["groupe"])) {
            $sql = "SELECT groupe FROM groupe WHERE idGroupe = :idGroupe";

            $stmt = $this->pdo->prepare($sql);
            $stmt->bindParam(':idGroupe', $_SESSION['groupe']);
            $stmt->execute();
            $row = $stmt->fetch();
            $_SESSION['groupe'] = $row['groupe'];
        } else if ($type !== 'groupeF') {

            $this->pdo->beginTransaction();
            try {
                if (isset($_SESSION["groupe"])) {
                    $groupe = $_SESSION["groupe"];
                } else {
                    $sql = "INSERT INTO groupe (titre, ordre) 
                        VALUES ('', ordreGeneral()+1)";

                    $stmt = $this->pdo->prepare($sql);
                    $stmt->execute();
                    $groupe = $this->pdo->lastInsertId();
                }
                if ($type != 'radio' && $type != 'checkbox' && $type != 'select') {
                    $sql = "INSERT INTO formulaire_champs (type_champ, label, placeholder_text, ordre, groupe) 
                        VALUES (:type, :label, :placeholder, ordre(:idGroupe) + 1, :groupe)";

                    $stmt = $this->pdo->prepare($sql);
                    $stmt->execute([
                        ':type' => $type,
                        ':label' => $label,
                        ':placeholder' => $placeholder,
                        ':idGroupe' => $groupe,
                        ':groupe' => $groupe
                    ]);
                } else {
                    $sql = "INSERT INTO formulaire_champs (type_champ, label, ordre, groupe) 
                        VALUES (:type, :label, ordre(:idGroupe) + 1, :groupe)";

                    $stmt = $this->pdo->prepare($sql);
                    $stmt->execute([
                        ':type' => $type,
                        ':label' => $label,
                        ':idGroupe' => $groupe,
                        ':groupe' => $groupe
                    ]);
                    $idChamp = $this->pdo->lastInsertId();
                    $options = explode(";", $placeholder);
                    $sql = "INSERT INTO options (label, valeur, champ) VALUES (:label, :valeur, :champ)";
                    foreach ($options as $id => $option) {
                        $stmt = $this->pdo->prepare($sql);
                        $stmt->execute([
                            ':label' => $option,
                            ':valeur' => $id,
                            ':champ' => $idChamp
                        ]);
                    }
                }
                $this->pdo->commit();
            }  catch (PDOException $e) {
                $this->pdo->rollBack();
                throw new Exception("Erreur lors de l'ajout du champ : ".$e->getMessage());
            }
        }
    }

    /**
     * Supprime un champ par son ID.
     * Si on supprime un Début de Groupe, on cherche et supprime sa Fin.
     */
    public function supprimerChamp(int $idToDelete): void {
        $this->pdo->beginTransaction();
        try {
            $sql = "DELETE FROM formulaire_champs WHERE id = :id";
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute([':id' => $idToDelete]);
            $this->pdo->commit();
        } catch (PDOException $e) {
            $this->pdo->rollBack();
            throw new Exception("Erreur lors de la suppression du champ : ".$e->getMessage());
        }
    }

    /**
     * Récupère tous les champs
     */
    public function getChamps($idUser = null) {
        if ($idUser == null) {
            $stmt = $this->pdo->prepare("SELECT g.idGroupe, g.titre, g.texte, g.image, g.ordre as ordreGroupe, g.groupe, 
                                         f.id, f.type_champ, f.label, f.ordre as ordreChamp, f.placeholder_text, 
                                         f.obligatoire, s.active FROM groupe g LEFT JOIN formulaire_champs f ON g.idGroupe = f.groupe 
                                         LEFT JOIN champStandard s ON s.champ = f.id
                                         ORDER BY g.groupe, g.ordre");
        } else {
            $stmt = $this->pdo->prepare("SELECT g.idGroupe, g.titre, g.texte, g.image, g.ordre as ordreGroupe, g.groupe, 
                                         f.id, f.type_champ, f.label, f.ordre as ordreChamp, f.placeholder_text, 
                                         f.obligatoire, i.info, s.active, fi.fichier FROM groupe g LEFT JOIN formulaire_champs f ON g.idGroupe = f.groupe 
                                         LEFT JOIN infoComplementaire i ON i.champ = f.id AND i.utilisateur = :userI
                                         LEFT JOIN fichier fi ON fi.champ = f.id AND fi.utilisateur = :userF
                                         LEFT JOIN champStandard s ON s.champ = f.id  ORDER BY g.groupe, g.ordre;");
            $stmt->bindParam(':userI', $idUser);
            $stmt->bindParam(':userF', $idUser);
        }
        $stmt->execute();
        $champs = array();
        $id = array();
        while ($row = $stmt->fetch()) {
            if ($row['titre'] == "") {
                $champs[$row['ordreGroupe']] = array();
                $champs[$row['ordreGroupe']]["container"] = false;
                $champs[$row['ordreGroupe']]['id'] = $row['id'];
                $champs[$row['ordreGroupe']]['type'] = $row['type_champ'];
                $champs[$row['ordreGroupe']]['label'] = $row['label'];
                $champs[$row['ordreGroupe']]['placeholder'] = $row['placeholder_text'];
                $champs[$row['ordreGroupe']]['obligatoire'] = $row['obligatoire'] == 1 ?: false;
                if (!isset($row['info']) || $row['info'] == null) {
                    $champs[$row['ordreGroupe']]['info'] = $row['fichier'] ?? "";
                } else {
                    $champs[$row['ordreGroupe']]['info'] = $row['info'];
                }
            } else {
                $champ = array();
                $id[$row['idGroupe']] = $row['ordreGroupe'];
                $champ["container"] = false;
                $champ["id"] = $row['id'];
                $champ["type"] = $row['type_champ'];
                $champ["label"] = $row['label'];
                $champ["placeholder"] = $row['placeholder_text'];
                $champ["obligatoire"] = $row['obligatoire'] == 1 ?: false;
                if (!isset($row['info']) || $row['info'] == null) {
                    $champ['info'] = $row['fichier'] ?? "";
                } else {
                    $champ['info'] = $row['info'];
                }
                if (isset($row['active']) && $row['active'] != null) {
                    $champ['active'] = $row['active'];
                }
                if ($row['groupe'] != null) {
                    if (!isset($champs[$id[$row['groupe']]][$row['ordreGroupe']])) {
                        $champs[$id[$row["groupe"]]][$row['ordreGroupe']] = array();
                        $champs[$id[$row["groupe"]]][$row['ordreGroupe']]['id'] = $row['idGroupe'];
                        $champs[$id[$row["groupe"]]][$row['ordreGroupe']]['titre'] = $row['titre'];
                        $champs[$id[$row["groupe"]]][$row['ordreGroupe']]['texte'] = $row['texte'];
                        $champs[$id[$row["groupe"]]][$row['ordreGroupe']]['image'] = $row['image'];
                        $champs[$id[$row["groupe"]]][$row['ordreGroupe']]["container"] = true;
                    }
                    $champs[$id[$row["groupe"]]][$row['ordreGroupe']][$row['ordreChamp']] = $champ;
                } else {
                    if (!isset($champs[$row["ordreGroupe"]])) {
                        $champs[$row["ordreGroupe"]] = array();
                        $champs[$row['ordreGroupe']]['id'] = $row['idGroupe'];
                        $champs[$row['ordreGroupe']]['titre'] = $row['titre'];
                        $champs[$row['ordreGroupe']]['texte'] = $row['texte'];
                        $champs[$row['ordreGroupe']]['image'] = $row['image'];
                        $champs[$row['ordreGroupe']]["container"] = true;
                    }
                    $champs[$row['ordreGroupe']][$row['ordreChamp']] = $champ;
                }
            }
        }
        return $champs;
    }

    function affichageGroupe($champs, bool $editeur = false) {
        ksort($champs);
        $objetChamp = ChampFactory::creer("groupeD");
        $id = $champs["id"];
        $titre = $champs["titre"];
        $texte = $champs["texte"]?:"";
        $image = $champs["image"]?:"";
        if ($editeur) {
        ?>
        <div class="groupe-overlay">
            <div class="groupe-btn-pos">

                <form method="POST" action="Editeur.php" class="d-inline">
                    <input type="hidden" name="action" value="delete_groupe">
                    <input type="hidden" name="field_id" value="<?php echo $id; ?>">
                    <button type="submit" class="btn btn-sm text-danger p-0 border-0 bg-transparent">
                        <i class="fa-solid fa-xmark fa-lg"></i>
                    </button>
                </form>
            </div>
        </div>

        <?php
        }
        echo $objetChamp->renderHtml(0, $texte, $titre, 0,$image);
        ?>
        <br>
        <?php
        if ($editeur) {
        ?>
        <div>
            <form method="POST" action="Editeur.php" class="d-inline" enctype="multipart/form-data">
                <input type="hidden" name="action" value="addImage">
                <input type="hidden" name="field_id" value="<?php echo $id; ?>">
                <input type="file" name="fichier" accept="image/png, image/jpeg, image/img">
                <button type="submit" class="btn colorReversed">
                    valider image
                </button>
            </form>
        </div>
        <br>

        <?php
            }


        foreach ($champs AS $key => $field) {
            if (isset($field["id"]) && $field["id"] != null && $key != "id" && $key != "titre" && $key != "texte" && $key != "image" && $key != "container") {
                if ($field["container"]) {
                    $this->affichageGroupe($field,$editeur);
                } else {
                    $objetChamp = ChampFactory::creer($field['type']);

                    $id = $field['id'];
                    $placeholder = $field['placeholder_text'] ?? '';
                    $label = $field['label'];
                    $obligatoire = $field['obligatoire'];
                    $info = "";
                    $standard = false;
                    $active = !isset($field["active"]) || $field["active"] == null ? 0 : $field["active"];
                    if ($id == 1) {
                        if (!$editeur) {
                            $info = $_SESSION["modifUser"]["nom"];
                        }
                        $standard = true;
                    } else if ($id == 2) {
                        if (!$editeur) {
                            $info = $_SESSION["modifUser"]["prenom"];
                        }
                        $standard = true;
                    } else if ($id == 3) {
                        if (!$editeur) {
                            $info = $_SESSION["modifUser"]["mail"];
                        }
                        $standard = true;
                    } else {
                        if (!$editeur) {
                            $info = $field['info'];
                        }
                    }
                ?>
                    <div class="position-relative p-3 rounded mb-2 shadow-sm champ-card colorStandard colorOutline">
                        <?php
                            if ($editeur) {
                        ?>
                        <div class="champ-btn-pos">
                                <?php
                                if ($standard) {
                                ?>
                                <form method="POST" action="Editeur.php" class="d-inline">
                                    <input type="hidden" name="action" value="update_standard">
                                    <input type="hidden" name="field_id" value="<?= $id ?>">
                                    <button class="btn colorReversed" name="active" type="submit" value="<?php echo $active ?>">
                                        activé
                                    </button>
                                </form>
                                <?php
                                } else {
                                    if ($field["type"] != "checkbox") {
                                ?>
                                    <form method="POST" action="Editeur.php" class="d-inline">
                                        <input type="hidden" name="action" value="update_field">
                                        <input type="hidden" name="field_id" value="<?= $id ?>">
                                        <button class="btn colorReversed" name="obligatoire" type="submit" value="<?php echo $obligatoire ?>">
                                            obligatoire
                                        </button>
                                    </form>
                                <?php } ?>
                                <form method="POST" action="Editeur.php" class="d-inline">
                                    <input type="hidden" name="action" value="delete_field">
                                    <input type="hidden" name="field_id" value="<?= $id ?>">
                                    <button type="submit" class="btn btn-sm text-danger p-0  bg-transparent">
                                        <i class="fa-solid fa-xmark  colorBackground"></i>
                                    </button>
                                </form>
                                <?php
                                }
                                ?>
                        </div>

                    <?php
                        }
                        try {
                            echo $objetChamp->renderHtml($id, $placeholder, $label, $obligatoire, $info, $active);
                        } catch (PDOException $e) {
                            echo "impossible de charger le champ";
                        }
                    ?>
                    </div>
            <?php
                }
            }
        }
        $id = $champs["id"];
        if (!isset($_SESSION["groupe"]) || $_SESSION["groupe"] != $id) {
            $objetChamp = ChampFactory::creer("groupeF");
            if ($editeur) {
            ?>
            <div class="d-flex justify-content-between align-items-center border-top border-secondary border-opacity-25 mt-3 pt-2 mb-1">
                <span class="fst-italic text-secondary small">
                    Fin du groupe
                </span>

                <form method="POST" action="Editeur.php" class="d-inline">
                    <input type="hidden" name="action" value="delete_fin_groupe">
                    <input type="hidden" name="field_id" value="<?php echo $id; ?>">
                    <button type="submit" class="btn btn-sm btn-link text-danger text-decoration-none p-0 px-2" title="Supprimer la fin">
                        <i class="fa-solid fa-xmark"></i>
                    </button>
                </form>
            </div>

            <?php
            }
            echo $objetChamp->renderHtml(0, "", "", 0, "");
        } else {
            echo "</div></div>";
        }
    }

    public function updateChamp(bool $obligatoire, $id) {
        $sql = "UPDATE formulaire_champs SET obligatoire = :obligatoire WHERE id = :id";

        $obligatoire = $obligatoire? 1 : 0;

        $stmt = $this->pdo->prepare($sql);
        $stmt->bindParam(':obligatoire', $obligatoire);
        $stmt->bindParam(':id', $id);
        $stmt->execute();
    }

    public function updateChampS(bool $active, $id) {
        $sql = "UPDATE champStandard SET active = :active WHERE idChampS = :id";

        $active = $active? 1 : 0;

        $stmt = $this->pdo->prepare($sql);
        $stmt->bindParam(':active', $active);
        $stmt->bindParam(':id', $id);
        $stmt->execute();
    }

    public function addImageG(int $idGroupe, $fichier) {
        if (!empty($fichier["name"])) {
            $type = substr($fichier["name"], strpos($fichier["name"], "."));
            $nomFichier = "../images/formulaire/" . $idGroupe . $type;
            move_uploaded_file($fichier["tmp_name"], $nomFichier);
        } else {
            $nomFichier = "";
        }
        $sql = "UPDATE groupe SET image = :image WHERE idGroupe = :id";

        $stmt = $this->pdo->prepare($sql);
        $stmt->bindParam(':image', $nomFichier);
        $stmt->bindParam(':id', $idGroupe);
        $stmt->execute();
    }
}
?>