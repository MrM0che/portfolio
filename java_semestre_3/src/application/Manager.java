/*
 * Manager.java                           03/11/2025
 *
 * IUT de Rodez, 2025-2026, aucun copyright
 */
package application;

import application.controlleur.AbstractController;
import application.controlleur.InterfaceController;
import application.model.score.GestionScoreGlobal;
import application.serialization.Serializor;
import application.settings.Settings;
import application.model.pictogramme.GestionnairePictogrammes;
import javafx.fxml.FXMLLoader;
import javafx.scene.Parent;
import javafx.scene.Scene;
import javafx.stage.Modality;
import javafx.stage.Stage;

import java.io.IOException;

/**
 * La classe {@code Manager} est un singleton responsable de la gestion
 * des fenêtres, des scènes et des autres singletons de l'application.
 * <br>
 * Elle permet de :
 * <ul>
 *     <li>Charger et afficher des vues FXML dans différents fenetre.</li>
 *     <li>Maintenir une référence a la scene principal de l'application.</li>
 *     <li>
 *         Appliquer les paramètres courants à chaque scène ouverte
 *         (via {@link Settings}).
 *     </li>
 *     <li>
 *         Effectuer certains appels de fonction et/ou d'objets lors de l'initialisation
 *         Notamment sur {@link Serializor}
 *     </li>
 * </ul>
 *
 * @author alexandre.laouat
 * @author lola.delperie
 * @author lukas.chadourne
 * @author nathan.capelle
 * @author toan.hery
 *
 * @since 03/11/2025
 */
public class Manager {

    /* Instance unique du singleton Manager. */
    private static final Manager manager = new Manager();

    /* Paramètres globaux de l'application. */
    private Settings settings;

    /* Chemin relatif vers le dossier contenant les fichiers FXML. */
    private final String pathToFXML = "/vue/";

    /** Chargeur de la page FXML à ouvrir. */
    private FXMLLoader pageLoader;

    /** fenetre principal de l'application actuellement. */
    private Stage mainStage;

    /** Controleur associé à la scène actuellement affichée dans la fenetre principal. */
    private InterfaceController controlerOfMainStage;

    /*Instance de gestion des scores*/
    private GestionScoreGlobal scoreManager;

    /*indique si une popup est appelé lors de l'ouverture, utilisé par Serializor*/
    private boolean alertOnInit;

    private Serializor serializor;




    /**
     * Constructeur privé pour le pattern Singleton.
     * Initialise la référence vers les paramètres {@link Settings}.
     */
    private Manager(){
        /*preparation de l'instance serializor*/
        serializor =  Serializor.getInstance();
        serializor.setManager(this);

        alertOnInit = false;
        /*tentative de chargement des instances serialisées*/
        Settings bufferSettings = serializor.unserializeSettings();

        GestionScoreGlobal bufferScore = serializor.unserializeScore();

        if(bufferSettings == null){
            System.out.println("buffer settings is null");
            settings = Settings.getInstance(); //appel une instance neuve de settings
        } else {
            System.out.println("settings LOADED");
            settings = bufferSettings;
        }

        if(bufferScore == null){
            System.out.println("buffer score is null");
            scoreManager = GestionScoreGlobal.getInstance(); //appel une instance neuve de settings
        } else {
            System.out.println("Gestion score LOADED");
            scoreManager = bufferScore;
        }
    }




    /**
     * Retourne l'instance unique du {@code Manager}.
     *
     * @return instance unique du Manager
     */
    public static Manager getInstance() {
        return manager;
    }

    /**
     *
     * @return l'instance singleton de Serializor
     */
    public Serializor getSerializor() {
        return serializor;
    }

    /**
     * Définit la fenetre principal de l'application.
     *
     * @param mainStage la fenetre principal
     */
    public void setMainStage(Stage mainStage) {
        settings.applyCurrentSettings(mainStage);
        this.mainStage = mainStage;
    }

    /**
     * Retourne la fenetre principal de l'application.
     *
     * @return la fenetre principal
     */
    public Stage getMainStage() {
        return mainStage;
    }

    /**
     * retourne l'instance de settings à utiliser
     */
    public Settings getSettings() {
        return settings;
    }

    /**
     * retourne l'instance de GestionScoreGlobale à utiliser
     */
    public GestionScoreGlobal getScoreManager() {
        return scoreManager;
    }

    /**
     * utiliser uniquement dans le réseau pour apliqué les paramètres importés
     * @param settings le nouvel objet Settings
     */
    public void setSettings(Settings settings) {
        this.settings = settings;
    }

    /**
     * Retourne le controleur associé à la scène actuellement affichée
     * dans la fenetre principal.
     *
     * @return le controleur du stage principal
     */
    public InterfaceController getControlerOfMainStage() {
        return controlerOfMainStage;
    }

    /**
     * indique au manager qu'une popup est ouverte lors de l'ouverture
     * ce qui permet certaines action de prévention d'erreur
     * à appeler avant demare, sinon l'information ne fait rien
     */
    public void alertOnInit() {
        this.alertOnInit = true;
    }

    /**
     * retourne l'etat d'alertOnInit afin de savoir si une popup à été ouverte lors de l'initialisation
     * @return true si alertOnInit est vrai
     *          false sinon
     */
    public boolean getAlertOnInit() {
        return alertOnInit;
    }

    /**
     * Démarre l'application en lançant la classe {@link application.AppLauncher}.
     */
    public void demarre() {
        AppLauncher.launch(AppLauncher.class);
    }



    /**
     * Ouvre une nouvelle scène dans la fenetre principal de l'application.
     *
     * @param nomVue nom du fichier FXML (sans chemin)
     * @param titre  titre de la fenêtre
     */
    public void openInMainStage(String nomVue, String titre) {
        GestionnairePictogrammes.getInstance().parDefaut();
        pageLoader = new FXMLLoader(getClass().getResource(pathToFXML + nomVue));
        controlerOfMainStage = pageLoader.getController();

        loadPage(titre, mainStage);
    }

    /**
     * Ouvre une nouvelle scène dans une nouvelle fenêtre.
     * <p>
     *      La fenêtre créée bloque les autres fenêtres tant qu’elle est ouverte.
     * </p>
     *
     * @param nomVue nom du fichier FXML (sans chemin)
     * @param titre  titre de la fenêtre
     */
    public void openInNewStage(String nomVue, String titre) {
        openInNewStage(nomVue,titre,false);
    }

    /**
     * Ouvre une nouvelle scène dans une nouvelle fenêtre.
     * et la maximise si indiquée.
     * <p>
     *      La fenêtre créée bloque les autres fenêtres tant qu’elle est ouverte.
     * </p>
     *
     * @param nomVue nom du fichier FXML (sans chemin)
     * @param titre  titre de la fenêtre
     * @param maximized boolean indiquant si la fenetre doit etre maximisée
     */
    public void openInNewStage(String nomVue,String titre,boolean maximized ){
        pageLoader = new FXMLLoader(getClass().getResource(pathToFXML+nomVue));
        Stage newStage = new Stage();
        newStage.setAlwaysOnTop(true);
        newStage.setMaximized(maximized);
        /*applique la modalité APPLICATION_MODAL qui bloque les autres fenetres*/
        newStage.initModality(Modality.APPLICATION_MODAL);
        loadPage(titre,newStage);
    }





    /**
     * Ouvre une nouvelle scène dans une nouvelle fenetre et definie le controleur passé en argument.
     * Le controleur doit correspondre a la scene ouverte
     * <p>
     *      La fenêtre créée bloque les autres fenêtres tant qu’elle est ouverte.
     * </p>
     *
     * @param nomVue nom du fichier FXML (sans chemin)
     * @param titre titre de la fenêtre
     */
    public <T extends AbstractController> T openControledWinow(String nomVue, String titre) {
        pageLoader = new FXMLLoader(getClass().getResource(pathToFXML+nomVue));
        Stage stage = new Stage();
        stage.setAlwaysOnTop(true);


        /*applique la modalité APPLICATION_MODAL qui bloque les autres fenetres*/
        stage.initModality(Modality.APPLICATION_MODAL);
        loadPage(titre, stage);

        return pageLoader.getController();

    }



    /**
     * Charge et affiche une scène dans le stage spécifié.
     * <p>
     *      Cette méthode instancie le contrôleur associé au FXML et lui
     *      assigne le stage courant via
     *      {@link InterfaceController#setStage(Stage)}.
     * </p>
     * @param titre titre de la fenêtre
     * @param stage stage dans lequel afficher la scène
     * @throws RuntimeException si le chargement du fichier FXML échoue
     */
    private void loadPage(String titre, Stage stage) {
        Parent root;
        try {
            /*
             * charge le FXML et instancie le controler associé
             * il est impossible d'instancier le controler via le FXML
             *      ET d'instancier le controleur avec un argument en meme temps
             *
             * il est possible d'instancier un controlleur avec un argument puis de l'associer via
             *      pageLoader.setController() MAIS UNIQUEMENT avant pageLoader.load()
             *
             * DONC on initialise sans argument (pageLaoder.load())
             *      puis on appel une methode apres l'initialisation
             *
             */
            root = pageLoader.load();
        } catch (IOException e) {
            throw new RuntimeException(e);
        }
        Scene  scene = new Scene(root);
        /*Stocker le contrôleur dans une variable type InterfaceController permet d'appeler setStage()*/
        InterfaceController control = pageLoader.getController();
        control.prepare(stage);

        /*garder le controler du stage principale en mémoire*/
        if(stage.equals(mainStage)){
            controlerOfMainStage = control;
        }

        /*application des Paramètres au stage*/
        stage.setTitle(titre);
        stage.setScene(scene);
        this.settings.applyCurrentSettings(stage);

        stage.show();


    }

    /**
     * Ferme la fenêtre passée en paramètre uniquement si elle
     * n'est pas la fenetre principal de l'application.
     *
     * @param stage la fenetre à fermer
     */
    public void closeStage(Stage stage){
        if (!stage.equals(mainStage)){
            stage.close();
        }
    }

    /**
     * Réapplique les paramètres courants à un stage et à sa scène associée.
     * <p>
     *      Cette méthode peut être utilisée après une modification
     *      des préférences utilisateur.
     * </p>
     *
     * @param stage dont les paramètres doivent être réappliqués
     */
    public void reapplySettings(Stage stage){
        settings.applyCurrentSettings(stage);
    }
}
