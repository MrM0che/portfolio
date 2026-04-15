package application.controlleur;

import application.model.chronometre.Chronometre;
import application.model.jeu.QCM;
import application.model.jeu.RevisionGrille;
import application.model.jeu.ScenarioAleatoire;
import application.model.jeuUtils.InstanciateurScenario;
import application.model.jeuUtils.Scenario;
import application.model.score.GestionScore;
import application.model.score.GestionScoreGlobal;
import application.utils.Tuple;
import javafx.event.ActionEvent;
import javafx.fxml.FXML;
import javafx.geometry.Insets;
import javafx.geometry.Pos;
import javafx.scene.control.Label;
import javafx.scene.layout.GridPane;

import java.time.Duration;

public class ControllerMenuScore extends AbstractController {
    @FXML
    private Label nameUserQCMMS;

    @FXML
    private GridPane grilleDesScores;

    @FXML
    private Label nameUserQCMMT;

    @FXML
    private Label nameUserRevisionGrilleMS;

    @FXML
    private Label nameUserRevisionGrilleMT;

    @FXML
    private Label nameUserScenarioAleatoireMS;

    @FXML
    private Label nameUserScenarioAleatoireMT;

    @FXML
    private Label scoreQCMMS;

    @FXML
    private Label scoreQCMMT;

    @FXML
    private Label scoreRevisionGrilleMS;

    @FXML
    private Label scoreRevisionGrilleMT;

    @FXML
    private Label scoreScenarioAleatoireMS;

    @FXML
    private Label scoreScenarioAleatoireMT;

    @FXML
    private Label tempsQCMMS;

    @FXML
    private Label tempsQCMMT;

    @FXML
    private Label tempsRevisionGrilleMS;

    @FXML
    private Label tempsRevisionGrilleMT;

    @FXML
    private Label tempsScenarioAleatoireMS;

    @FXML
    private Label tempsScenarioAleatoireMT;

    private GestionScoreGlobal  gestionScore = manager.getScoreManager();

    @FXML
    public void initialize(){
        appliquerStatsQCM();
        appliquerStatsRevisionGrille();
        appliquerStatsScenarioAleatoire();
        appliquerStatsScenarioFixe();
    }

    private void appliquerStatsQCM() {
        String cle = QCM.GAME_KEY;
        System.out.println("Menu score -> has key : "+gestionScore.hasScore(cle)+"\ncle = " + cle);
        if (gestionScore.hasScore(cle)) {
            GestionScore qcm = gestionScore.getScore(cle);
            Tuple<Integer, Duration, String> meilleurScore = qcm.getBestScoreTuple();
            nameUserQCMMS.setText(meilleurScore.getThirdObject());
            scoreQCMMS.setText(meilleurScore.getFirstObject().toString());
            tempsQCMMS.setText(Chronometre.getDureeFormat(meilleurScore.getSecondObject()));

            Tuple<Integer, Duration, String> meilleurTemps = qcm.getBestChronoTuple();
            nameUserQCMMT.setText(meilleurTemps.getThirdObject());
            scoreQCMMT.setText(meilleurTemps.getFirstObject().toString());
            tempsQCMMT.setText(Chronometre.getDureeFormat(meilleurTemps.getSecondObject()));
        }
    }

    private void appliquerStatsRevisionGrille() {
        String cle = RevisionGrille.GAME_KEY;
        if (gestionScore.hasScore(cle)) {
            GestionScore revisionGrille = gestionScore.getScore(cle);
            Tuple<Integer, Duration, String> meilleurScore = revisionGrille.getBestScoreTuple();
            nameUserRevisionGrilleMS.setText(meilleurScore.getThirdObject());
            scoreRevisionGrilleMS.setText(meilleurScore.getFirstObject().toString());
            tempsRevisionGrilleMS.setText(Chronometre.getDureeFormat(meilleurScore.getSecondObject()));

            Tuple<Integer, Duration, String> meilleurTemps = revisionGrille.getBestChronoTuple();
            nameUserRevisionGrilleMT.setText(meilleurTemps.getThirdObject());
            scoreRevisionGrilleMT.setText(meilleurTemps.getFirstObject().toString());
            tempsRevisionGrilleMT.setText(Chronometre.getDureeFormat(meilleurTemps.getSecondObject()));
        }
    }

    private void appliquerStatsScenarioAleatoire() {
        String cle = ScenarioAleatoire.GAME_KEY;
        if (gestionScore.hasScore(cle)) {
            GestionScore scenarioAleatoire = gestionScore.getScore(cle);
            Tuple<Integer, Duration, String> meilleurScore = scenarioAleatoire.getBestScoreTuple();
            nameUserScenarioAleatoireMS.setText(meilleurScore.getThirdObject());
            scoreScenarioAleatoireMS.setText(meilleurScore.getFirstObject().toString());
            tempsScenarioAleatoireMS.setText(Chronometre.getDureeFormat(meilleurScore.getSecondObject()));


            Tuple<Integer, Duration, String> meilleurTemps = scenarioAleatoire.getBestChronoTuple();
            nameUserScenarioAleatoireMT.setText(meilleurTemps.getThirdObject());
            scoreScenarioAleatoireMT.setText(meilleurTemps.getFirstObject().toString());
            tempsScenarioAleatoireMT.setText(Chronometre.getDureeFormat(meilleurTemps.getSecondObject()));
        }
    }

    private void appliquerStatsScenarioFixe(){
        InstanciateurScenario scenario = InstanciateurScenario.getInstance();

        for(int i = 0; i < scenario.getScenarios().size(); i++){
            Scenario scenar =  scenario.getScenarios().get(i);
            if (gestionScore.hasScore(scenar.getCle())) {

                GestionScore scenarioFixe = gestionScore.getScore(scenar.getCle());
                grilleDesScores.addRow(i + 5);
                Label nomScenar = new Label(scenar.getNom());
                nomScenar.setPrefWidth(246);
                nomScenar.setAlignment(Pos.CENTER);
                grilleDesScores.add(nomScenar, 0, i + 5);

                Tuple<Integer, Duration, String> meilleurScore = scenarioFixe.getBestScoreTuple();

                Label temps = new Label("temps :");
                Label score = new Label("nombre erreurs :");
                temps.setPrefWidth(81);
                score.setPrefWidth(180);
                GridPane.setMargin(temps, new Insets(50,0,50,0));
                GridPane.setMargin(score, new Insets(100,0,35,0));
                temps.setAlignment(Pos.CENTER);
                score.setAlignment(Pos.CENTER);

                grilleDesScores.add(temps, 1, i + 5);
                grilleDesScores.add(score, 1, i + 5);

                Label nameUserMS = new Label(meilleurScore.getThirdObject());
                nameUserMS.setPrefWidth(250);
                nameUserMS.setMaxWidth(Double.MAX_VALUE);
                nameUserMS.setAlignment(Pos.CENTER);
                GridPane.setMargin(nameUserMS, new Insets(0,0,75,0));
                grilleDesScores.add(nameUserMS, 1, i + 5);

                Label scoreMS = new Label(meilleurScore.getFirstObject().toString());
                scoreMS.setPrefWidth(162);
                scoreMS.setAlignment(Pos.CENTER_RIGHT);
                GridPane.setMargin(scoreMS, new Insets(100,0,35,70));
                grilleDesScores.add(scoreMS, 1, i + 5);

                Label tempsMS = new Label(Chronometre.getDureeFormat(meilleurScore.getSecondObject()));
                tempsMS.setPrefWidth(162);
                tempsMS.setAlignment(Pos.CENTER_RIGHT);
                GridPane.setMargin(tempsMS, new Insets(0,0,0,70));
                grilleDesScores.add(tempsMS, 1, i + 5);


                Tuple<Integer, Duration, String> meilleurTemps = scenarioFixe.getBestChronoTuple();

                Label temps2 = new Label("temps :");
                Label score2 = new Label("nombre erreurs :");
                temps2.setPrefWidth(81);
                score2.setPrefWidth(180);
                GridPane.setMargin(temps2, new Insets(50,0,50,0));
                GridPane.setMargin(score2, new Insets(100,0,35,0));
                temps2.setAlignment(Pos.CENTER);
                score2.setAlignment(Pos.CENTER);

                grilleDesScores.add(temps2, 2, i + 5);
                grilleDesScores.add(score2, 2, i + 5);

                Label nameUserMT = new Label(meilleurTemps.getThirdObject());
                nameUserMT.setPrefWidth(250);
                nameUserMT.setMaxWidth(Double.MAX_VALUE);
                nameUserMT.setAlignment(Pos.CENTER);
                GridPane.setMargin(nameUserMT, new Insets(0,0,75,0));
                grilleDesScores.add(nameUserMT, 2, i + 5);

                Label scoreMT = new Label(meilleurTemps.getFirstObject().toString());
                scoreMT.setPrefWidth(162);
                scoreMT.setAlignment(Pos.CENTER_RIGHT);
                GridPane.setMargin(scoreMT, new Insets(100,0,35,70));
                grilleDesScores.add(scoreMT, 2, i + 5);

                Label tempsMT = new Label(Chronometre.getDureeFormat(meilleurTemps.getSecondObject()));
                tempsMT.setPrefWidth(162);
                tempsMT.setAlignment(Pos.CENTER_RIGHT);
                GridPane.setMargin(tempsMT, new Insets(0,0,0,70));
                grilleDesScores.add(tempsMT, 2, i + 5);
            }
        }
    }

    @FXML
    void handleRetour(ActionEvent event) {
        isPrepared();
        manager.closeStage(this.stage);
    }
}
