package application.controlleur;

import application.Manager;
import application.model.jeuUtils.InstanciateurScenario;
import application.model.jeuUtils.Scenario;
import application.model.reseau.Client;
import application.model.fichier.GestionFichier;
import application.model.reseau.ListNets;
import application.model.reseau.Serveur;
import application.settings.Settings;
import application.utils.PopUp;
import javafx.animation.PauseTransition;
import javafx.concurrent.Task;
import javafx.event.ActionEvent;
import javafx.fxml.FXML;
import javafx.scene.control.*;
import javafx.scene.layout.VBox;
import javafx.stage.DirectoryChooser;
import javafx.stage.FileChooser;
import javafx.stage.Stage;
import javafx.util.Duration;

import java.io.File;
import java.io.FileNotFoundException;
import java.io.IOException;
import java.net.UnknownHostException;
import java.util.ArrayList;

/**
 * Controleur de {@link Settings}, la vue settings s'occupe aussi des l'import/Export reseau
 * et donc ce controleur est aussi celui de {@link Client} et {@link Serveur}
 */
public class ControllerSettings extends AbstractController {


    @FXML
    private MenuButton fontName;

    @FXML
    private MenuButton themeSelector;

    @FXML
    private Button closeSettings;

    @FXML
    private TextField fontSize;

    /*Items de vue pour la partie reseau */
    @FXML
    private ComboBox<String> comboIps;

    @FXML
    private TextField ipServeur;

    @FXML
    private Button btnServeur;

    @FXML
    private Label etatServeur;

    @FXML
    private TextField IpServeurText;

    @FXML
    private TextField portServeur;

    @FXML
    private TextField portServeurByClient;

    @FXML
    private Button connexionServeurViaClient;

    @FXML
    private VBox scenarioExporter;

    @FXML
    private CheckBox transfereParametres;

    @FXML
    private CheckBox transfereScores;

    @FXML
    private TextField cheminFichier;

    /*
     * Settings modifiées par l'utilisateur, ces valeurs sont celles affichées par loadView()
     * Néanmoins elles ne sont transmises à settings que via handleValidateSettings
     */
    private String bufferTheme;
    private String bufferFontString; //nom de la police avec son poid et son style
    private double bufferFontSize;

    /*Settings courrants à l'ouverture de la page*/
    private String backupTheme; //chemin du theme utilisée à l'ouverture de la page
    private double backupFontSize;
    private String backupFontString;



    private boolean isServeurStart = false;


    private Serveur serveur = Serveur.getInstance();

    private ListNets listenets = ListNets.getInstance();

    public ControllerSettings() throws UnknownHostException, FileNotFoundException {
    }

    @Override
    public void initialize() throws UnknownHostException {
        btnServeur.setDisable(true);
        cheminFichier.setText(manager.getSerializor().getCustomPath());
        chargerScenario();
        trouverIps();
        settingsBackup();
        setBufferToCurrent();
        loadView();

        // Configuration des listeners pour le blocage mutuel
        setupIpSelectionListeners();
    }

    private void chargerScenario() {
        ArrayList<Scenario> listeScenario = InstanciateurScenario.getInstance().getScenariosExport();
        for (Scenario scenario : listeScenario) {
            CheckBox newCheckBox = new CheckBox();
            newCheckBox.setText(scenario.getNom());
            scenarioExporter.getChildren().add(newCheckBox);
        }
    }

    /*
     * Configure les listeners pour le blocage mutuel entre ComboBox et TextField
     */
    private void setupIpSelectionListeners() {
        // Listener sur le TextField - bloque la ComboBox quand on saisit manuellement
        IpServeurText.textProperty().addListener((observable, oldValue, newValue) -> {
            if (newValue != null && !newValue.trim().isEmpty()) {
                comboIps.setDisable(true);
                btnServeur.setDisable(false);
            } else {
                comboIps.setDisable(false);
                // Active le bouton seulement si la ComboBox a une sélection valide
                btnServeur.setDisable(comboIps.getSelectionModel().getSelectedIndex() <= 0);
            }
        });

        // Listener sur la ComboBox - bloque le TextField quand on sélectionne dans la liste
        comboIps.getSelectionModel().selectedIndexProperty().addListener((observable, oldValue, newValue) -> {
            if (newValue != null && newValue.intValue() > 0) {
                IpServeurText.setDisable(true);
                btnServeur.setDisable(false);
            } else {
                IpServeurText.setDisable(false);
                // Active le bouton seulement si le TextField contient quelque chose
                btnServeur.setDisable(IpServeurText.getText().trim().isEmpty());
            }
        });
    }

    @FXML
    void handleCancelSettings(ActionEvent event) {
        isPrepared();
        setBufferToCurrent();
        loadView();
    }

    @FXML
    void handleDefaultSettings(ActionEvent event) {
        isPrepared();
        if(askConfirmation("Confirmation","Etes vous sur de vouloir restaurer les paramètres par défaut")){
            settings.resetCurrentSettings();
            manager.reapplySettings(stage);
            setBufferToCurrent();
            loadView();
        }
    }

    @FXML
    void handleValidateSettings(ActionEvent event) {
        isPrepared();

        if(askConfirmation("Confirmation","Etes vous sur de vouloir changer?")){
            /*lecture des champs de saisis*/
            readFontSizeInput();

            /*remplacer les currents settings par les buffer settings */
            StringBuilder errorList= new StringBuilder();
            //regroupe plusieurs messages d'erreur pour l'affichage dans une notif
            if(!settings.setCurrentFont(bufferFontString)){
                errorList.append("La police choisi est invalide\n");
            }
            if(!settings.setCurrentFontSize(bufferFontSize)){
                errorList.append("La taille choisi est invalide\n"
                        +"Taille minimum : "+ Settings.MIN_FONT_SIZE +"\n"
                        +"Taille maximum : "+ Settings.MAX_FONT_SIZE+"\n");
            }
            if(!settings.setCurrentTheme(bufferTheme)){
                errorList.append("La police sélectionner ne peut pas etre appliqué");
            }
            if (!errorList.isEmpty()) {
                Alert alert = PopUp.showAlertError(errorList.toString(),
                        "Changement Paramètre invalide, annulation des changements",stage);

                PauseTransition delay = new PauseTransition(Duration.seconds(3));
                delay.setOnFinished(e -> alert.hide());
                delay.play();

                /*restauration des anciens parametres*/
                loadBackupToSettings();

            } else {
                /*si bon parametres alors application aux pages*/
                manager.reapplySettings(manager.getMainStage());
                manager.reapplySettings(stage);
            }
            setBufferToCurrent();
            loadView();
        } /*else do nothing*/
    }

    @FXML
    void handleThemeChoice(ActionEvent event) {
        isPrepared();
        System.out.println("Setting theme");
        MenuItem item = (MenuItem) event.getSource();

        StringBuilder sb = new StringBuilder("/vue/");

        if ("darkMode".equals(item.getId())) {
            sb.append("sombre");
        } else if ("lightMode".equals(item.getId())) {
            sb.append("clair");
        }
        sb.append(".css");
        bufferTheme = sb.toString();
        loadView();
    }

    @FXML
    void handlerCloseSettings(ActionEvent event) {
        isPrepared();
        if (askConfirmation("Voulez vous quittez ?"
                , "êtes vous sûres de vouloir quitter les paramètres :" +
                        "\nLes paramètres ne seront pas modifier.")) {
            manager.closeStage(this.stage);
        }
    }

    @FXML
    void handleFontChoice(ActionEvent event) {
        isPrepared();
        MenuItem style = (MenuItem) event.getSource();
        bufferFontString = style.getText();
        loadView();
    }

    /*remplace les valeurs buffer par leurs équivalents courrants*/
    private void setBufferToCurrent() {
        bufferTheme         = settings.getCurrentTheme();
        bufferFontSize      = settings.getCurrentFontSize();
        bufferFontString    = settings.getCurrentFont();
    }

    /*charge les parametres courant dans les buffers*/
    private void settingsBackup(){
        backupTheme         = settings.getCurrentTheme();
        backupFontSize      = settings.getCurrentFontSize();
        backupFontString    = settings.getCurrentFont();
    }

    /*Applique les buffers dans settings, pour le retour en arriere*/
    private void loadBackupToSettings() {
        settings.setCurrentTheme(backupTheme);
        settings.setCurrentFont(backupFontString);
        settings.setCurrentFontSize(backupFontSize);
    }

    /*maj de la vue*/
    private void loadView() {
        /*Affichage des parametres buffer dans les champs de la vue*/
        fontName.setText(bufferFontString);
        fontSize.setText(Double.toString(bufferFontSize));

        themeSelector.setText(bufferTheme.replace("src","")
                .replace("/vue/","")
                .replace(".css",""));
    }

    /*interprete le double liée à la taille de la police*/
    private void readFontSizeInput() {
        String input = fontSize.getText();
        /*regex pour un nombre flottant avec 1 ou 2 chiffre entier et 0 ou 1 chiffre flottant*/
        if(input.matches("^[0-9]{1,2}(\\.[0-9]){0,1}$")){
            bufferFontSize = Double.parseDouble(input);
        } else {
            fontSize.setText(Double.toString(bufferFontSize));
        }
    }

    @FXML
    void connexionClient(ActionEvent event) throws IOException {
        boolean connexionServeur = true;
        if(isServeurStart){
            PopUp.showAlertError("Un serveur est déjà en cours d'exécution sur cet ordinateur.\n" +
                            "Si vous souhaitez exporter des données, veuillez d'abord éteindre le serveur."
                    ,"Serveur actif",stage);
        } else if (!hasSomethingToExport()) {
            PopUp.showAlertError("Veuillez séléctionner au moins un élément à exporter"
                    ,"Envoie vide",stage);
        } else {
            setScenarioExporter();
            System.out.println("Connexion via client");

            // Validation du port
            int port = 0;
            try {
                port = Integer.parseInt(portServeurByClient.getText());
                if (port <= 6500 || port >= 65000) {
                    PopUp.showAlertError("Le port saisie (" + portServeurByClient.getText() +
                                    ") n'est pas valide pour cet ordinateur.\n\n" +
                                    "Veuillez vérifier le port et utilisé un port de préférence entre 6500 et 65000."
                            ,"Port invalide",stage);
                    connexionServeur = false;
                }
            } catch (NumberFormatException e) {
                PopUp.showAlertError("Le port saisie n'est pas un nombre valide.","Port invalide",stage);

                connexionServeur = false;
            }

            // Validation de l'adresse IP
            String adresseServeur = ipServeur.getText().trim();
            if (adresseServeur.isEmpty()) {
                PopUp.showAlertError("Veuillez saisir l'adresse IP du serveur.","Adresse manquante",stage);

                connexionServeur = false;
            }

            if (connexionServeur) {
                closeSettings.setDisable(true);
                btnServeur.setDisable(true);
                connexionServeurViaClient.setDisable(true);
                // Créer et lancer la tâche de connexion client
                Task<Boolean> tacheClient = creerTacheClient(adresseServeur, port);
                new Thread(tacheClient).start();
            }
        }
    }

    private void setScenarioExporter() {
        InstanciateurScenario instanceScenario = InstanciateurScenario.getInstance();
        instanceScenario.viderScenarioExport();
        for (var node : scenarioExporter.getChildren()) {
            if (node instanceof CheckBox checkBox) {
                if (checkBox.isSelected()) {
                    instanceScenario.ajouterScenarioExport(checkBox.getText());
                }
            }
        }
        instanceScenario.creerFichierExport();
    }

    /*renvoie vrai si une des checkBox liée à l'export est cochée*/
    private boolean hasSomethingToExport() {
        boolean result = false;
        for (var node : scenarioExporter.getChildren()) {
            if (node instanceof CheckBox checkBox) {
                if (checkBox.isSelected()) {
                    result = true;
                }
            }
        }
        if(transfereParametres.isSelected()){
            result = true;
        }
        if(transfereScores.isSelected()){
            result = true;
        }
        return result;
    }

    /**
     * Crée une tâche de connexion client pour l'envoi crypté de données
     * @param adresseServeur l'adresse IP du serveur
     * @param port le port de connexion
     * @return la tâche configurée
     */
    private Task<Boolean> creerTacheClient(String adresseServeur, int port) {
        return new Task<>() {
            @Override
            protected Boolean call() throws Exception {
                Client client = new Client(adresseServeur, port);
                client.connect();
                client.echangeBinaire(transfereParametres.isSelected(), manager.getSettings());
                client.echangeBinaire(transfereScores.isSelected(), manager.getScoreManager());
                client.echangeCrypto();
                return null;
            }

            @Override
            protected void succeeded() {
                super.succeeded();
                // Succès
                PopUp.showAlertInfo("Les données ont bien été exportées de manière sécurisée."
                                        ,"Succès",stage);
                closeSettings.setDisable(false);
                btnServeur.setDisable(false);
                connexionServeurViaClient.setDisable(false);
            }

            @Override
            protected void cancelled() {
                super.cancelled();

                closeSettings.setDisable(false);
                btnServeur.setDisable(false);
                connexionServeurViaClient.setDisable(false);


                PopUp.showAlertWarning("La connexion au serveur a été annulée."
                        ,"Opération annulée",stage);
            }

            @Override
            protected void failed() {
                super.failed();
                closeSettings.setDisable(false);
                btnServeur.setDisable(false);
                connexionServeurViaClient.setDisable(false);
                Throwable exception = getException();

                Alert alert = new Alert(Alert.AlertType.ERROR);
                alert.setTitle("Erreur de connexion");

                String message = "ERREUR : Le serveur n'a pas été trouvé ou l'IP n'est pas valide.";
                if (exception != null) {
                    message += "\n\nDétails : " + exception.getMessage();
                }

                alert.setContentText(message);
                alert.initOwner(stage);
                alert.show();
            }
        };
    }

    /**
     * Trouve et remplit la liste des adresses IP disponibles
     */
    private void trouverIps() throws UnknownHostException {
        serveur.setAdresse("");

        comboIps.getItems().clear();

        // Ajout de l'option par défaut en première position
        comboIps.getItems().add("Choisir l'adresse de cet ordinateur");

        System.out.println("choix ips");
        for(String ip : listenets.getListe()){
            if (!ip.equals("127.0.0.1")){
                comboIps.getItems().add(ip);
            }
        }

        // Sélectionne l'option par défaut (index 0)
        comboIps.getSelectionModel().select(0);

        // Le bouton reste désactivé jusqu'à ce qu'une vraie IP soit choisie
        btnServeur.setDisable(true);
    }

    /**
     * Valide si l'adresse IP saisie manuellement est correcte
     */
    private boolean validerIpManuelle(String ip) {
        if (ip == null || ip.trim().isEmpty()) {
            return false;
        }

        // Vérifie si l'IP est dans la liste des IPs valides de la machine
        try {
            return listenets.getListe().contains(ip.trim());
        } catch (Exception e) {
            return false;
        }
    }

    /**
     * Gère la connexion au serveur
     */
    @FXML
    void connexionServeur(ActionEvent event) throws IOException {

        boolean isErreurIpOrPort = false;

        if(!portServeur.getText().isEmpty() && 6500 < Integer.parseInt(portServeur.getText()) && Integer.parseInt(portServeur.getText()) < 65000){
            serveur.setPort(Integer.parseInt(portServeur.getText()));
        } else {

            PopUp.showAlertError("Le port saisie (" + portServeur.getText()
                    + ") n'est pas valide pour cet ordinateur.\n\n" +
                    "Veuillez vérifier le port et utilisé un port de préférence entre 6500 et 65000."
                    ,"Port invalide",stage);
            isErreurIpOrPort = true;
        }

        // Détermine quelle adresse IP utiliser
        String adresseSelectionnee = null;
        if (!IpServeurText.getText().trim().isEmpty()) {
            // Utilisation de l'adresse manuelle
            String ipManuelle = IpServeurText.getText().trim();

            if (!validerIpManuelle(ipManuelle)) {

                PopUp.showAlertError("L'adresse IP saisie (" + ipManuelle + ") n'est pas valide pour cet ordinateur.\n\n" +
                        "Veuillez vérifier l'adresse ou utiliser la liste déroulante."
                        ,"Adresse IP invalide",stage);
                isErreurIpOrPort = true;
            }

            adresseSelectionnee = ipManuelle;

        } else if (comboIps.getSelectionModel().getSelectedIndex() > 0) {
            // Utilisation de l'adresse depuis la ComboBox
            adresseSelectionnee = comboIps.getSelectionModel().getSelectedItem();

        } else {
            // Aucune adresse sélectionnée

            PopUp.showAlertError("Veuillez choisir une adresse IP dans la liste\n" +
                    "ou saisir une adresse manuellement."
                    ,"Aucune adresse sélectionnée",stage);
            isErreurIpOrPort = true;
        }

        if (!isErreurIpOrPort) {
            // Configuration du serveur
            serveur.setAdresse(adresseSelectionnee);

            // Démarrage ou arrêt du serveur
            if (!isServeurStart) {
                Task<Serveur> tache = getInstanceServeur();
                new Thread(tache).start();

                btnServeur.setText("Déconnecter le serveur");
                etatServeur.setText("Allumé sur " + serveur.getAdresse() + ":" + serveur.getPort());

                // Bloque les deux champs pendant que le serveur tourne
                comboIps.setDisable(true);
                IpServeurText.setDisable(true);
                portServeur.setDisable(true);
                closeSettings.setDisable(true);
                connexionServeurViaClient.setDisable(true);


                isServeurStart = true;

            } else {
                // Arrêt du serveur
                serveur.stop();

                btnServeur.setText("Connexion du serveur");
                etatServeur.setText("État du serveur : éteint");

                comboIps.setDisable(false);
                comboIps.getSelectionModel().select(0);
                IpServeurText.setDisable(false);
                IpServeurText.setText("");
                portServeur.setDisable(false);
                closeSettings.setDisable(false);
                connexionServeurViaClient.setDisable(false);

                isServeurStart = false;
            }
        }
    }

    /**
     * Réinitialise la sélection IP (bouton optionnel à ajouter dans votre interface)
     */
    @FXML
    void reinitialiserSelectionIp(ActionEvent event) {
        if (!isServeurStart) {
            IpServeurText.clear();
            comboIps.getSelectionModel().select(0);
            comboIps.setDisable(false);
            IpServeurText.setDisable(false);
            btnServeur.setDisable(true);
        }
    }

    /**
     * Crée une nouvelle tâche de connexion
     */
    private Task<Serveur> getInstanceServeur() {
        return new Task<>() {
            @Override
            protected Serveur call() throws Exception {
                serveur.start();
                return null;
            }

            @Override
            protected void cancelled() {
                super.cancelled();
                serveur.stop();
            }

            @Override
            protected void succeeded() {
                super.succeeded();
                if(serveur.isFichierRecu()) {
                    manager.reapplySettings(manager.getMainStage());
                    manager.reapplySettings(stage);
                    btnServeur.setText("Connexion du serveur");
                    etatServeur.setText("État du serveur : éteint");

                    comboIps.setDisable(false);
                    comboIps.getSelectionModel().select(0);
                    IpServeurText.setDisable(false);
                    IpServeurText.setText("");
                    closeSettings.setDisable(false);
                    connexionServeurViaClient.setDisable(false);
                    portServeur.setDisable(false);

                    isServeurStart = false;

                    PopUp.showAlertInfo("Les données ont bien été reçu."
                            ,"Information serveur",stage);
                }
            }
        };
    }

    @Override
    public void prepare(Stage stage) {
        setStage(stage);
        this.stage.setOnHidden(event -> {
            serveur.stop();
        });
        if (manager.getControlerOfMainStage() instanceof AbstractControllerJeu controlleurJeu) {
            // quand la fenetre est fermé on execute
            this.stage.setOnHidden(event -> {
                serveur.stop();
                controlleurJeu.getChronometre().demarrer();
            });
        }
        prepared=true;
    }

    @FXML
    public void choisirEmplacementSauv() {
        DirectoryChooser directoryChooser = new DirectoryChooser();

        // Définir le répertoire initial si le chemin actuel existe
        File currentDir = new File(manager.getSerializor().getCustomPath());
        if (currentDir.exists() && currentDir.isDirectory()) {
            directoryChooser.setInitialDirectory(currentDir);
        }
        File directory = directoryChooser.showDialog(this.stage);
        manager.getSerializor().setCustomPath(directory.getPath());
        InstanciateurScenario.getInstance().newGestionFichier();
        cheminFichier.setText(directory.getAbsolutePath());
    }
}