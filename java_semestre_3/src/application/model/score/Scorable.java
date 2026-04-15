package application.model.score;

/**
 * Interface liée à la sauvegarde des scores
 */
public interface Scorable {

    /**
     * methode appelant newScore (voir {@link GestionScoreGlobal})
     */
    void saveScore();

}
