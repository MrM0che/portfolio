package application.model.jeu;

import application.Manager;
import application.model.InterfaceModel;
import application.model.chronometre.Chronometre;
import application.model.score.GestionScoreGlobal;
import application.model.score.Scorable;

/**
 * Abstract de modele de mode de Jeu
 */
public abstract class Jeu implements InterfaceModel, Scorable {
    /** accées direct par les modèle héritant de la classe Jeu avec protected */
    protected int nbErreurs;

    /**gestionaire {@link GestionScoreGlobal} des scores*/
    private GestionScoreGlobal scoreManager = Manager.getInstance().getScoreManager();

    /**Chronometre du modele, instanciation faite à l'instanciation de modele concret*/
    Chronometre chrono =  new Chronometre();

    /**nom du joueur, pour les scores*/
    String playerName;

    /**Nom du mode de jeu*/
    private String nom;
    /**Description du mode de jeu*/
    private String description;
    /**Objectifs de la partie*/
    private String objectif;

    /**
     * @return le nom du mode de jeu
     */
    public String getNom() {
        return this.nom;
    }

    /**
     * definie le nom du mode de jeu
     * @param nom
     */
    public void setNom(String nom) {
        this.nom = nom;
    }

    /**
     * @return la description du mode de jeu
     */
    public String getDescription() {
        return description;
    }

    /**
     * définie la description du mode de jeu
     * @param description
     */
    public void setDescription(String description) {
        this.description = description;
    }

    /**
     * @return l'objectif de la partie
     */
    public String getObjectif() {
        return objectif;
    }

    /**
     * definie l'objectif de la partie
     * @param objectif
     */
    public void setObjectif(String objectif) {
        this.objectif = objectif;
    }

    public abstract void comparer();

    /**
     * @return le nombre d'erreur commis par l'user
     */
    public int getNbErreurs() {
        return nbErreurs;
    }

    /**
     * @return l'instance de {@link GestionScoreGlobal} manipulant les scores
     */
    public GestionScoreGlobal getScoreManager() {
        return scoreManager;
    }

    /**
     * @return le {@link Chronometre} de ce modele
     */
    public Chronometre getChronometre(){return chrono;}

    /**
     * @return le nom du joueur de la partie
     */
    public String getPlayerName() {
        return playerName;
    }

    /**
     * definie le nom du joueur
     * @param playerName
     */
    public void setPlayerName(String playerName) {
        this.playerName = playerName;
        System.out.println("Jeu : playerName : " + playerName);
    }

    /**
     * fin de la partie, stop le chrono s'il n'est pas deja arrêté
     */
    public void finDePartie() {
        chrono.pause();
        /*saveScore appelé par la fermeture de l'écran de fin*/
    };


}
