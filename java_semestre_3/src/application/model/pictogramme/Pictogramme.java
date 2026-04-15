/*
 * Pictogramme.java                           25/10/2025
 *
 * IUT de Rodez, 2025-2026, aucun copyright
 */

package application.model.pictogramme;

import javafx.scene.control.Button;
import javafx.scene.control.ContentDisplay;
import javafx.scene.control.Tooltip;
import javafx.scene.image.Image;
import javafx.scene.image.ImageView;
import javafx.util.Duration;

import java.net.URL;

/**
 * Représentation des images de l'application via des pictogrammes
 * qui sont définis par :
 * <ul>
 *     <li>Nom</li>
 *     <li>Description</li>
 *     <li>Image</li>
 *     <li>Bouton</li>
 * </ul>
 *
 * @author Alexandre LAOUAT
 *         Lola      DELPERIE
 *         Lukas     CHADOURNE
 *         Nathan    CAPELLE
 *         Toan      HERY
 *
 * @since 25/10/2025
 */
public class Pictogramme {

    /** Nom du pictogramme (en camel Case) */
    private final String nom;

    /** Nom du pictogramme (sans camel Case) */
    private final String nomNoCamelCase;

    /** Description du pictogramme */
    private String description;

    /** L'image liée à l'image */
    private final Image image;

    /** Bouton lié au pictogramme */
    private final Button bouton;

    private final Tooltip tooltip;

    /**
     * Constructeur de la classe Pictogramme
     *
     * @param nom du pictogramme
     * @param description du pictogramme
     * @param imagePath le chemin de référence de l'image
     */
    public Pictogramme(String nom, String description, String nomDef, URL imagePath) {
        this.nom = nom;
        this.description = description;
        this.nomNoCamelCase = nomDef;
        isValide(imagePath);
        this.image = new Image(imagePath.toExternalForm());
        this.bouton = new Button();

        this.bouton.setId(this.nom);
        ImageView imageView = new ImageView(this.image);
        imageView.setFitWidth(64);
        imageView.setFitHeight(64);
        imageView.setPreserveRatio(true);
        this.bouton.setGraphic(imageView);
        this.bouton.setContentDisplay(ContentDisplay.TOP);

        tooltip = new Tooltip(nomDef + " : " + this.description);
        tooltip.setStyle("-fx-font-size: 15");

        tooltip.setShowDelay(Duration.millis(200));       // délai avant affichage (par défaut 1000 ms)
        tooltip.setShowDuration(Duration.seconds(60));    // durée d'affichage (par défaut 5 s)
        tooltip.setHideDelay(Duration.millis(200));       // délai avant disparition

        tooltip.setWrapText(true);
        tooltip.setMaxWidth(200); // largeur max en pixels
    }

    /**
     * Getter d'image
     *
     * @return image du pictogramme
     */
    public Image getImage() {
        return image;
    }

    public String getNomNoCamelCase() {
        return nomNoCamelCase;
    }

    /**
     * Getter du nom
     *
     * @return nom du pictogramme
     */
    public String getNom() {
        return nom;
    }

    /**
     * Getter description
     *
     * @return description du pictogramme
     */
    public String getDescription() {
        return description;
    }

    /**
     * Getter Bouton
     *
     * @return button du pictogramme
     */
    public Button getBouton() {
        return bouton;
    }


    public Tooltip getTooltip() {
        return tooltip;
    }



    /**
     * Valide si les arguments pour instancier un pictogramme sont valides.
     *
     * @param imagePath le lien de du pictogramme
     * @throws IllegalArgumentException si le nom est vide
     *                                  si la description est vide
     *                                  si le chemin de l'image est vide
     */
    private void isValide(URL imagePath) {
        if (this.nom.isEmpty()) {
            throw new IllegalArgumentException("Le nom est vide");
        }

        if (this.description.isEmpty()){
            throw new IllegalArgumentException("La description est vide");
        }

        if (imagePath.toExternalForm().isEmpty()) {
            throw new IllegalArgumentException("le chemin vers l'image est vide");
        }
    }
}
