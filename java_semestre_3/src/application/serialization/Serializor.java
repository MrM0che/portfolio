package application.serialization;

import application.Manager;
import application.model.score.GestionScoreGlobal;
import application.settings.Settings;
import application.utils.PopUp;

import java.io.*;

/**
 * Class contenant les methodes de serialisation des objets serialises de l'application
 */
public class Serializor implements Serializable {


    private static Serializor instance = new Serializor();

    /**
     * Numéro de version pour la classe. C'est une clé de hachage
     */
    private static final long serialVersionUID = 1L;

    public static final String DEFAULT_SAVE_PATH = ".\\save\\";
    private String customPath; //chemin personalisé choisi par l'user
    private String savePath; //chemin utilisé
    public static final String PATH_SAVE_CUSTOM_PATH = ".\\save\\saveMeta.bin";

    public static final String SAVE_SETTINGS_NAME = "saveSetting.bin";
    public static final String SAVE_SCORE_NAME = "saveScore.bin";

    private Manager manager;


    private Serializor() {
        super();

        customPath = DEFAULT_SAVE_PATH;
        savePath = customPath;
        System.out.println("Serializon init : usedPath : " + savePath);
    }

    public static Serializor getInstance() {return instance;}

    public void setManager(Manager manager) {
        System.out.println("Serializor : Manager set");
        this.manager = manager;
        loadCustomPath();
    }

    /**
     * serialise l'instance de {@link GestionScoreGlobal} afin de sauvegarder les paramètres
     * et serialise l'instance de {@link Settings} afin de sauvegarder les paramètres
     */
    public void serializeData() {
        serializeSettings();
        serializeScore();
        serializeCustomPath();
    }

    private void serializeCustomPath() {
        System.out.println("Save Metadata");
        File save = new File(PATH_SAVE_CUSTOM_PATH);

        try{
            if(!save.exists()){
                save.createNewFile();
            }
            ObjectOutputStream fouts = new ObjectOutputStream(new FileOutputStream(save));
            fouts.writeObject(customPath);
            fouts.close();
        }catch(FileNotFoundException e){
            System.out.println("File saveMeta not found");
            PopUp.showAlertError(
                    """
                            Une erreur à eu lieu lors de la sauvegarde des informations de sauvegarde
                            Utilisation du chemin de sauvegarde par defaut\n
                            """+e.getMessage()
                    ,"Erreur sauvegarde Metadata",manager.getMainStage()

            );
            manager.alertOnInit();
        } catch(IOException e){
            System.out.println("File saveSettings IOException");
            PopUp.showAlertError(
                    """
                            Une erreur à eu lieu lors de la sauvegarde des informations de sauvegarde
                            Utilisation du chemin de sauvegarde par defaut\n
                            """+e.getMessage()
                    ,"Erreur sauvegarde Metadata",manager.getMainStage()

            );
            manager.alertOnInit();
        }
    }


    private void serializeSettings() {
        String path = savePath+SAVE_SETTINGS_NAME;
        System.out.println("Save settings to : " + path);
        File save = new File(path);

        Settings settings = manager.getSettings();

        try{
            if(!save.exists()){
                save.createNewFile();
            }
            ObjectOutputStream fouts = new ObjectOutputStream(new FileOutputStream(save));
            fouts.writeObject(settings);
            fouts.close();
        }catch(FileNotFoundException e){
            System.out.println("File saveSettings not found");
            PopUp.showAlertError(
                    """
                            Une erreur à eu lieu lors de la sauvegarde des paramètres
                            Application des paramètres par défaut du système\n
                            """+e.getMessage()
                    ,"Erreur sauvegarde paramètres",manager.getMainStage()

            );
            manager.alertOnInit();
        } catch(IOException e){
            System.out.println("File saveSettings IOException");
            PopUp.showAlertError(
                    """
                            Une erreur à eu lieu lors de la sauvegarde des paramètres
                            Application des paramètres par défaut du système\n
                            """+e.getMessage()
                    ,"Erreur sauvegarde paramètres",manager.getMainStage()

            );
            manager.alertOnInit();
        }
    }


    private void serializeScore(){
        String path = savePath+SAVE_SCORE_NAME;
        System.out.println("Save score to : " + path);
        File save = new File(path);

        GestionScoreGlobal scoreGlobal = manager.getScoreManager();

        try{
            if(!save.exists()){
                save.createNewFile();
            }
            ObjectOutputStream fouts = new ObjectOutputStream(new FileOutputStream(save));
            fouts.writeObject(scoreGlobal);
            fouts.close();
        }catch(FileNotFoundException e){
            System.out.println("File saveScore not found");
            PopUp.showAlertError(
                    """
                            Une erreur à eu lieu lors de la sauvegarde des scores
                            Les nouveaux scores n'ont pas été enregistrées\n
                            """+e.getMessage()
                    ,"Erreur sauvegarde scores",manager.getMainStage()

            );
            manager.alertOnInit();
        } catch(IOException e){

            System.out.println("Save saveScore IOException");
            PopUp.showAlertError(
                    """
                            Une erreur à eu lieu lors de la sauvegarde des scores
                            Les nouveaux scores n'ont pas été enregistrées\n
                            """+e.getMessage()
                    ,"Erreur sauvegarde scores",manager.getMainStage()

            );
            manager.alertOnInit();
        }
    }

    /**
     * lit le fichier de sauvegarde liée aux parametres
     * et en tire une instance de settings, en cas d'erreur settings sera null
     * @return  une instance de settings etant celle sauvegarder, ou un null
     *
     */
    public Settings unserializeSettings(){
        String path = savePath+SAVE_SETTINGS_NAME;
        System.out.println("Load settings from : " + path);
        File save = new File(path);
        Settings stockedSettings;
        try{
            ObjectInputStream fins = new ObjectInputStream(new FileInputStream(save));
            stockedSettings = (Settings) fins.readObject();
            fins.close();
        }catch(IOException e){
            PopUp.showAlertError(
                    """
                            Une erreur à eu lieu lors du chargement des paramètres
                            Application des paramètres par défaut du système\n
                            """+e.getMessage()
                    ,"Erreur chargement paramètres",manager.getMainStage()

            );
            manager.alertOnInit();
            stockedSettings = null;
        } catch (Exception e){
            PopUp.showAlertError(
                    """
                            Une erreur à eu lieu lors du chargement des paramètres
                            Application des paramètres par défaut du système\n
                            """+e.getMessage()
                    ,"Erreur chargement paramètres",manager.getMainStage()

            );
            manager.alertOnInit();
            stockedSettings = null;
        }


        return stockedSettings;
    }



    /**
     * lit le fichier de sauvegarde liée aux score
     * et en tire une instance de GestionScoreGlobal, en cas d'erreur GestionScoreGlobal sera null

     * @return  une instance de GestionScoreGlobal etant celle sauvegardé, ou un null
     *
     */
    public GestionScoreGlobal unserializeScore(){
        String path = savePath+SAVE_SCORE_NAME;
        System.out.println("Load score from : " + path);
        File save = new File(path);
        GestionScoreGlobal stockedScore;
        try{
            ObjectInputStream fins = new ObjectInputStream(new FileInputStream(save));
            stockedScore = (GestionScoreGlobal) fins.readObject();
            fins.close();
        }catch(IOException e){
            PopUp.showAlertError(
                    """
                            Une erreur à eu lieu lors du chargement des scores
                            Les scores ont été réinitialisées\n
                            """+e.getMessage()
                    ,"Erreur chargement paramètres",manager.getMainStage()

            );
            manager.alertOnInit();

            stockedScore = null;
        } catch (Exception e){
            PopUp.showAlertError(
                    """
                            Une erreur à eu lieu lors du chargement des paramètres
                            Application des paramètres par défaut du système
                            """+e.getMessage()
                    ,"Erreur chargement paramètres",manager.getMainStage()

            );
            manager.alertOnInit();

            stockedScore = null;
        }

        return stockedScore;
    }

    /**
     * charge le chemin de sauvegarde de l'utilisateur
     * afin de pouvoir l'utiliser ou le modifier
     * cette methode doit etre appelé le plus tot possible
     */
    public void loadCustomPath(){
        String path = unserializeCustomPath(manager);
        if(path!=null){
            setCustomPath(path);
        }
    }

    private String unserializeCustomPath(Manager manager){
        System.out.println("Load metadata");
        File save = new File(PATH_SAVE_CUSTOM_PATH);
        String customPath;
        try{
            ObjectInputStream fins = new ObjectInputStream(new FileInputStream(save));
            customPath = (String) fins.readObject();
            fins.close();
        }catch(IOException e){
            PopUp.showAlertError(
                    """
                            Une erreur à eu lieu lors du chargement du chemin de sauvegarde
                            Le chemin par defaut est utilisé\n
                            """+e.getMessage()
                    ,"Erreur chargement chemin de sauvegarde",manager.getMainStage()

            );
            manager.alertOnInit();

            customPath = null;
        } catch (Exception e){
            PopUp.showAlertError(
                    """
                            Une erreur à eu lieu lors du chargement du chemin de sauvegarde
                            Le chemin par defaut est utilisé\n
                            """+e.getMessage()
                    ,"Erreur chargement chemin de sauvegarde",manager.getMainStage()

            );
            manager.alertOnInit();

            customPath = null;
        }

        return customPath;
    }


    public void setCustomPath(String customPath) {

        System.out.println("Set path : "+customPath);
        if(!customPath.isEmpty()){
            if(!customPath.endsWith("\\")){
                customPath = customPath+"\\";
            }
            this.customPath = customPath;
            this.savePath = this.customPath;
            System.out.println("Save path retained : "+this.savePath);
        }

    }

    public String getCustomPath() {
        return customPath;
    }


}
