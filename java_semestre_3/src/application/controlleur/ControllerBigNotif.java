package application.controlleur;

import javafx.fxml.FXML;
import javafx.scene.control.*;
import javafx.scene.text.Text;
import javafx.scene.text.TextFlow;
import javafx.stage.Stage;

import java.net.UnknownHostException;

public class ControllerBigNotif extends AbstractController {

    @FXML
    private Label PageLabel;

    @FXML
    private TextFlow textZone;

    @FXML
    private Button button;

    @FXML
    private ScrollPane textScrollPane;

    @FXML
    private TextField nomUtilisateur; //zone de saisie du nom



    private static final String DEFAULT_USER_NAME = "Anonyme"; //nom du joueur

    private String userName;


    private final String STYLE_PAGE_LABEL
            ="-fx-font-size: 48; -fx-font-weight: BOLD";

    private String FXML_LINK;
    private String PAGE_TITLE;



    public ControllerBigNotif(){
        super();
    }

    @Override
    public void initialize() throws UnknownHostException {
        addToTextZone("\n","center");//saut de ligne pour marge
        FXML_LINK = "Menu.fxml";
        PAGE_TITLE = "Menu Principal";
        userName = DEFAULT_USER_NAME;
    }

    @FXML
    void handleUserName() {
        System.out.println("HandleUserName");
        if(!nomUtilisateur.getText().isEmpty()){
            userName = nomUtilisateur.getText();
        }
    }



    /**
     * Change le texte du label servant de titre de la page
     * @param message titre à afficher
     */
    public void setLabelOnPage(String message){
        PageLabel.setText(message);
        PageLabel.setStyle(settings.getFontCSSSettings());
        /*override des settings courants*/
        PageLabel.setStyle(STYLE_PAGE_LABEL);
    }

    /**
     * Ajoute une ligne à la zone de texte de la page
     * @param message à ajouter (retour à la ligne automatique)
     * @param alignement attribut CSS liée à l'alignement de la ligne de texte
     */
    public void addToTextZone(String message,String alignement){

        Text text = new Text(message+"\n");
        text.setStyle(settings.getFontCSSSettings() + settings.getFontCSSColor() + "-fx-text-alignment:" +alignement+ ";");
        textZone.getChildren().add(text);

        /*agrandit la zone de texte afin de toujous pouvoir tout afficher*/
        double hauteurTextZone = textZone.getHeight();
        double hauteurText = text.getLayoutBounds().getHeight();
        textZone.setMinHeight(hauteurTextZone+hauteurText);
        textZone.setPrefHeight(hauteurTextZone+hauteurText);
        System.out.println("hauteurTextZone : " + hauteurTextZone + " hauteurText : " + hauteurText);

    }

    /**
     * Definie les proprétées du bouton de la BigNotif
     * Par defaut, celui ci revoie vers le menu principal
     * le texte du bouton est "Fermer et retourner au menu principale"
     * @param fxml la page à ouvrir lors du clic
     * @param titreFenetre titre à afficher sur la fenetre
     * @param texteBoutton texte à afficher sur le bouton
     */
    public void setButtonProperties(String fxml,String titreFenetre,String texteBoutton){

        if(!fxml.isEmpty()){
            FXML_LINK = fxml;
        }
        if(!titreFenetre.isEmpty()){
            PAGE_TITLE = titreFenetre;
        }
        if(!texteBoutton.isEmpty()){
            this.button.setText(texteBoutton);
        }
    }

    @FXML
    void handleClosePage() {
        if (nomUtilisateur.getText().trim().isEmpty() || nomUtilisateur.getText() == null){
            System.out.println("Le nom est vide");
            Alert alert = new Alert(Alert.AlertType.ERROR);
            alert.setTitle("Nom utilisateur");
            alert.setContentText("Le nom d'utilisateur est invalide veuillez saisir un nom valide.");
            alert.initOwner(stage);
            alert.show();
        } else {
            //openPageInMainWindow(FXML_LINK,PAGE_TITLE); fait dans l'event de fermeture
            this.stage.close();
        }

    }



    @Override
    public void prepare(Stage stage){
        super.prepare(stage);
        boolean isInstanceOfStageJeu; //check controleur de mainSateg instanceOf AbstractControllerJeu
        if(manager.getControlerOfMainStage() instanceof AbstractControllerJeu){
            isInstanceOfStageJeu=true;
        } else {
            isInstanceOfStageJeu = false;
        }
        stage.setOnHidden(event -> {
            System.out.println("BigNotifHidden : "+manager.getControlerOfMainStage().getClass().toString());

            if(isInstanceOfStageJeu){
                AbstractControllerJeu controleur = ((AbstractControllerJeu)manager.getControlerOfMainStage());
                System.out.println("BigNotif : instance of model valid");
                handleUserName();
                controleur.setModelPlayerName(userName);
                controleur.gameModel.saveScore();

            }
            openPageInMainWindow(FXML_LINK,PAGE_TITLE);
        });
    }

}
