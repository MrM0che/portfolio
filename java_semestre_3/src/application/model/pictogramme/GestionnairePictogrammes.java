/*
 * GestionnairePictogramme.java                           26/10/2025
 *
 * IUT de Rodez, 2025-2026, aucun copyright
 */
package application.model.pictogramme;

import javafx.scene.control.Button;
import javafx.scene.image.ImageView;

import java.util.ArrayList;
import java.util.List;

/**
 * Permet de gerer la liste des picogrammes avec une {@link java.util.ArrayList}
 *
 *
 * @author Alexandre LAOUAT
 *         Lola      DELPERIE
 *         Lukas     CHADOURNE
 *         Nathan    CAPELLE
 *         Toan      HERY
 *
 * @since 26/10/2025
 */
public class GestionnairePictogrammes {

    /** Liste des pictogrammes */
    private static final List<Pictogramme> listePictogrammes = new ArrayList<>();


    /*Instanciation du singleton*/
    private static GestionnairePictogrammes instance = new GestionnairePictogrammes();

    /**
     * Initialise la liste des pictogrammes avec une nouvelle liste.
     * Remplace le contenu sans changer la référence.
     *
     * @throws IllegalArgumentException si la liste est {@code null}
     */
    private GestionnairePictogrammes() {
        ArrayList<Pictogramme> nouvelleListe = InstanciateurPictogramme.instanciateurPictogramme();
        if (nouvelleListe == null) {
            throw new IllegalArgumentException("La liste de pictogrammes ne peut pas être nulle");
        }
        listePictogrammes.clear();
        listePictogrammes.addAll(nouvelleListe);
    }

    public static GestionnairePictogrammes getInstance() {
        return instance;
    }

    /**
     * Ajoute un pictogramme à la liste statique des pictogrammes.
     * <p>
     *      Cette méthode vérifie que le pictogramme n'est pas {@code null}
     *      et qu'il n'est pas déjà présent dans la liste avant de l'ajouter.
     * </p>
     *
     * @param pictogramme le pictogramme a ajouté à la liste.
     */
    public void addPictogramme(Pictogramme pictogramme) {
        if (pictogramme != null && !listePictogrammes.contains(pictogramme)) {
            listePictogrammes.add(pictogramme);
        }
    }

    public void parDefaut() {
        for (Pictogramme p : listePictogrammes) {
            Button bouton = p.getBouton();
            bouton.setPrefWidth(0);
            bouton.setPrefHeight(0);
            bouton.setStyle("");
            bouton.setText("");
            if (bouton.getGraphic() instanceof ImageView imageView) {
                imageView.setFitWidth(64);   // largeur
                imageView.setFitHeight(64);  // hauteur
            }
        }
    }

    /**
     * Supprime un pictogramme de la liste statique des pictogrammes.
     * <p>
     *      Si le pictogramme passé en paramètre n'existe pas dans la liste,
     *      la méthode ne fait rien. Aucune exception n'est levée.
     * </p>
     *
     * @param pictogramme le pictogramme à retirer de la liste
     */
    public void removePictogramme(Pictogramme pictogramme) {
        listePictogrammes.remove(pictogramme);
    }

    /**
     * Getter Liste de pictogramme
     *
     * @return liste des différents pictogrammes
     */
    public ArrayList<Pictogramme> getListePictogrammes() {
        return new ArrayList<>(listePictogrammes);
    }

    /**
     * Recherche un pictogramme dans la liste à partir de son nom.
     * <p>
     *      Si aucun pictogramme correspondant n'est trouvé la
     *      méthode retourne {@code null}.
     * </p>
     *
     * @param nom le nom du pictogramme recherché
     * @return le pictogramme correspondant au nom
     *         {@code null} s'il n'existe pas
     */
    public Pictogramme getPictogrammeParNom(String nom) {
        if (nom == null || nom.isEmpty()) return null;
        for (Pictogramme p : listePictogrammes) {
            if (p.getNom().equalsIgnoreCase(nom)) {
                return p;
            }
        }
        return null;
    }

    public void activerTooltip() {
        for (Pictogramme p : listePictogrammes) {
            p.getBouton().setTooltip(p.getTooltip());
        }
    }

    public void desactiverTooltip() {
        for (Pictogramme p : listePictogrammes) {
            p.getBouton().setTooltip(null);
        }
    }
}
