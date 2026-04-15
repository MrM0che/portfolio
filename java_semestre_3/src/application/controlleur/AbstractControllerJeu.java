package application.controlleur;

import application.model.jeu.Jeu;
import application.model.chronometre.Chronometre;

/**
 * Variante heritant de {@link AbstractController} pour les modes de jeu
 */
public abstract class AbstractControllerJeu extends AbstractController {
    /**model de jeu heritant de {@link Jeu}*/
    Jeu gameModel = (Jeu) model;

    /**
     * @return le chronometre du model
     */
    public Chronometre getChronometre(){return gameModel.getChronometre();}

    /**
     * modifie le parametre du nom du joueur du modèle
     * @param name
     */
    public void setModelPlayerName(String name){
        gameModel.setPlayerName(name);
    }

    /**
     * Appels les fonctions communes à la fin de partie d'un mode de jeu
     * <ul>
     *     <li>l'arret du chrono du modele</li>
     *     <li>l'affichage de la vue de fin de partie</li>
     *     <li>l'appel à la fin de partie du modele</li>
     * </ul>
     */
    public void finirPartie(){
        gameModel.getChronometre().pause();
        afficherVueFinPartie();
        gameModel.finDePartie();
    }

    /**afficher la vue de fin de partie via BigNotif afin de récupérer le nom du joueur*/
    abstract public void afficherVueFinPartie();
}
