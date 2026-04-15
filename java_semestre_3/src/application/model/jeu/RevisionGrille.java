package application.model.jeu;

import java.util.ArrayList;
import java.util.HashMap;
import java.util.Set;

public class RevisionGrille extends Jeu {

    public static final String GAME_KEY = "GAMERevisionGrille";

    /** Element contenue dans la grille de jeu */
    private final HashMap<String, String> grilleJeu;

    /** Liste des erreurs qui seront commises par le joueur */
    private ArrayList<String> listeErr;

    /**
     * Constructeur par défaut du mode de jeu Revision de la grille.
     */
    public RevisionGrille() {
        nbErreurs = 0;
        grilleJeu = new HashMap<>();
        listeErr = new ArrayList<>();
    }

    /**
     * Renvoie la liste des erreurs de l'utilisateur lors de sa précédente réponse
     * la liste est regénéré à l'appel de {@code comparer}
     * @return la liste des erreurs
     */
    public ArrayList<String> getListeErr() {
        return listeErr;
    }

    /**
     * remet la liste des erreurs à 0
     * vérifie les propositions de l'user et ajoute ces erreurs dans une nouvelle liste
     */
    @Override
    public void comparer() {

        listeErr = new ArrayList<>();

        Set<String> cle = grilleJeu.keySet();

        for (String key : cle) {
            if (!(key.equals(grilleJeu.get(key)))) {
                nbErreurs++;
                listeErr.add(key);
            }
        }
    }


    /**
     * Ajoute la proposition de l'utilisateur dans le map des réponses
     * @param nomEmplacement nom de l'emplacement ou l'utilisateur à placer le pictogramme,
     *            correspond à la bonne réponse de la proposition, si nom.equals(nomPicto)
     *            alors la réponse sera juste
     * @param nomPicto nom du pictogramme de l'utilisateur
     */
    public void ajouterReponseUtilisateur(String nomEmplacement, String nomPicto) {
        grilleJeu.put(nomEmplacement, nomPicto);
    }

    /**
     * Renvoie le map correspondant aux propositions de l'user sur la grille
     * @return le HashMap des propositions de l'user
     */
    public HashMap<String, String> getGrilleUtilisateur() {
        return grilleJeu;
    }

    /**
     * Supprime la réponse de l'utilisateur pour une case donnée.
     * @param nom le nom de la case de la grille
     */
    public void supprimerReponseUtilisateur(String nom) {
        grilleJeu.remove(nom);
    }

    @Override
    public void saveScore() {
        getScoreManager().newScore(GAME_KEY,nbErreurs,chrono.getDureeEcoulee(),playerName);

    }

}