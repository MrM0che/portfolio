package application.settings;

import javafx.geometry.Bounds;
import javafx.scene.Node;
import javafx.scene.Parent;
import javafx.scene.control.Button;
import javafx.scene.control.Control;
import javafx.scene.control.ScrollPane;
import javafx.scene.control.TabPane;
import javafx.scene.layout.GridPane;
import javafx.scene.text.Font;
import javafx.scene.text.FontPosture;
import javafx.scene.text.FontWeight;
import javafx.scene.text.Text;
import javafx.stage.Screen;
import javafx.stage.Stage;
import javafx.scene.control.Label;

import java.awt.*;
import java.awt.font.TextLayout;
import java.io.Serializable;
import java.net.URL;
import java.util.LinkedList;
import java.util.List;
import java.util.StringTokenizer;

/**
 * singleton ayant pour responsabilite l'application des parametres
 *
 * Indications pour les vues
 * <ul>
 *      <li>Les labels et les élement contenant "BIG" dans leurs id ont une taille de police triplée</li>
 * </ul>
 *
 */
public class Settings implements Serializable {

    //private Screen mainScreen ; //Objet représentant l'écran principale

    /*Valeurs Extremes qui ne peuvent pas etre dépassé par les users et les controlleurs*/

    public static final double MIN_FONT_SIZE=5;
    public static final double MAX_FONT_SIZE=20;

    private static final String DEFAULT_THEME = "/vue/clair.css"; /*path du fichier CSS du theme par defaut (clair) */
    private static final String DARK_MODE = "/vue/sombre.css"; /*path du CSS sombre*/

    /*valeurs par defaut à redéfinir éventuellement dans le main*/
    private static final String DEFAULT_FONT = "Arial";
    private static final String DEFAULT_FONT_NAME = "Arial";
    private static final String DEFAULT_FONT_WEIGHT = FontWeight.NORMAL.toString();
    private static final String DEFAULT_FONT_STYLE = FontPosture.REGULAR.toString();
    private static final double DEFAULT_FONT_SIZE = 12;
    private static final String DEFAULT_FONT_COLOR = "black";
;

    /*valeurs courrantes à appliquer aux pages*/

    private String currentTheme; // = DEFAULT_THEME; /* path du fichier CSS du theme courant */

    private String currentFont;         /*nom complet de la police*/
    private String currentFontName;     /*nom simple de la police (pas de poid ou style)*/
    private String currentFontWeight;   /*Poids de la police, Valeur présente dans FontWeight*/
    private String currentFontStyle;    /*Style de la police, Valeur présente dans FontStyle*/
    private double currentFontSize;     /*taille de la police du texte*/
    private String currentFontColor;


    private static final Settings instance = new Settings();

    private Settings() {
        /*
         * Applique les paramètres par défaut aux paramètres courants afin
         * d'éviter les null
         */
        resetCurrentSettings();
    }

    /**
     * Retourne l'instance unique de Settings, lors du premiere appel a cette methode
     * l'initialisation est effectué
     * @return instance unique de Settings
     */
    public static Settings getInstance() {
        return instance;
    }

    /**
     * Renvoie Un objet Screen representant l'écran principal de l'user
     * à ne pas confondre avec une fenetre ou un stage
     */
    public Screen getMainScreen() {
        return Screen.getPrimary();
    }

    /**
     * Definie la taille de la police à utiliser
     * dans le texte normal (i.e par les titres de page ou autre gros labels)<br>
     * Si les parametres sont invalides, la définition n'est pas effectué
     * @param size taille de la police à tester
     * @return true si le parametre à été défini
     *          false sinon
     */
    public boolean setCurrentFontSize(double size){
        if(isFontSizeValid(size)) {
            this.currentFontSize = size;
            return true;
        } else  {
            return false;
        }
    }

    /**
     * Cherche le nom de police passé en argument dans la classe Font
     * et l'applique en police courante si elle est trouvé
     * @param fontString nom complet de la police à utiliser
     * @return true si la police à été trouvé et définie
     *          false sinon
     */
    public boolean setCurrentFont(String fontString){
        if(fontString==null || fontString.isEmpty()){
            return false;
        }
        String[] font = getFontProperties(fontString);
        if(font.length!=3|| font[0].isEmpty()) {
            return false;
        }

        if(font[1]==null ||font[1].isEmpty()) {
            font[1] = DEFAULT_FONT_WEIGHT;
        }
        if(font[2]==null || font[2].isEmpty()) {
            font[2] = DEFAULT_FONT_STYLE;
        }

        /*init du font de test en fonction du poid et de la posture*/
        Font newFont = Font.font(font[0]
                ,FontWeight.findByName(font[1]),FontPosture.findByName(font[2])
                ,currentFontSize);

        if(newFont == null || newFont.equals(Font.getDefault())) {
            return false;
        } else {
            this.currentFont = fontString;
            this.currentFontName = font[0];
            this.currentFontWeight = font[1].toLowerCase();
            this.currentFontStyle = font[2].toLowerCase();
            return true;
        }
    }

    /**
     * Tente d'appliquer le theme choisi à l'application,
     * en si themePath est vide ou null, rien n'est fait,
     * si themePath ne corespond pas à un theme sélectioné
     * alors le theme par defaut est appliqué.
     *
     * @param themePath chemin vers le fichier CSS du theme
     * @return true si un theme à été appliqué, false sinon
     */
    public boolean setCurrentTheme(String themePath) {
        if (themePath == null || themePath.isEmpty()) {
            return false;
        }

        this.currentTheme = themePath;
        if (this.currentTheme.equals(DEFAULT_THEME)) {
            this.currentFontColor = DEFAULT_FONT_COLOR;
        } else {
            this.currentFontColor = "white";
        }
        return true;
    }

    /**
     * Applique les parametres courants au stage passé en argument
     * Si un des parametres courant est invalide alors c'est son équivalent par défaut qui est appliqué
     * @param stage le stage à configurer
     */
    public void applyCurrentSettings(Stage stage) {

        /*Taille de la fenetre*/
        if (!stage.isMaximized()) {
            /*définie la taille minimum comme celle du stage*/
            stage.setMinHeight(stage.getScene().getHeight());
            stage.setMinWidth(stage.getScene().getWidth());
            stage.sizeToScene();
        } else {
            /*force la taille de la fenetre a correspondre a celle de l'écran afin de regler le bug de fausse maximisation*/
            stage.setWidth(getMainScreen().getBounds().getWidth());
            stage.setHeight(getMainScreen().getBounds().getHeight());
        }


        /*Theme CSS*/
        if (stage.getScene() != null) {
            stage.getScene().getStylesheets().clear(); // supprime l'ancien thème

            URL cssUrl = getClass().getResource(getCurrentTheme());
            if (cssUrl != null) {
                stage.getScene().getStylesheets().add(String.valueOf(cssUrl));

                System.out.println("currentTheme : " + currentTheme);
            } else {
                System.err.println("Impossible de charger le CSS : " + getCurrentTheme());
            }
        }


        /*applique les parametres de police*/
        Parent root = stage.getScene().getRoot();
        applyFontRecursively(root);
    }

    private void applyFontRecursively(Node node) {
        String font = currentFontName;
        String weight = currentFontWeight;
        String style = currentFontStyle;
        double size = currentFontSize;
        String color = currentFontColor;

        // Si c’est un Label ou Text, on ajuste la police
        // mais que pour la premiere fois
        if (node.getId() != null && node.getId().contains("BIG")) {
            size *= 3;
        }

        if (node instanceof Text || node instanceof Control) {
            node.setStyle(getFontCSSSettings(font, weight, style, size)+getFontCSSColor(color));
        }

        // Si le nœud est un ScrollPane, on récupere son unique enfant
        if (node instanceof ScrollPane scrollPane) {
            applyFontRecursively(scrollPane.getContent());
        }

        // Si le nœud est un Parent, on applique récursivement à ses enfants
        if (node instanceof Parent parent) {
            for (Node child : parent.getChildrenUnmodifiable()) {
                applyFontRecursively(child);
            }
        }
    }

    /**
     * renvoie les arguments CSS liées aux settings courants, appliquées aux textes
     * @return une string pouvant etre appliqué à des {@link javafx.scene.text.Text} ou autre élement textuelle
     */
    public String getFontCSSSettings(){

        return getFontCSSSettings(this.currentFontName, this.currentFontWeight, this.currentFontStyle
                , this.currentFontSize);
    }

    /**
     * renvoie les arguments CSS avec les settings en paramettre
     * @param fontName nom de la police, doit etre definie dans {@link javafx.scene.text.Font}
     * @param fontWeight poids de la police, doit etre definie dans {@link javafx.scene.text.FontWeight}
     * @param fontStyle poids de la police, doit etre definie dans {@link javafx.scene.text.FontPosture}
     * @param size taille de la police
     * @return une string pouvant etre appliqué à des {@link javafx.scene.text.Text} ou autre élement textuelle
     */
    public String getFontCSSSettings(String fontName, String fontWeight, String fontStyle, double size) {

        String set = "-fx-font-family: '%s'; -fx-font-size: %.1fpx; -fx-font-weight: %s; -fx-font-style: %s;";
        return String.format(set, fontName, size, fontWeight, fontStyle);
    }

    public String getFontCSSColor() {
        return getFontCSSColor(this.currentFontColor);
    }

    public String getFontCSSColor(String color) {
        return String.format("-fx-fill: %s;", color);
    }

    /**
     * applique leur valeur par defaut aux parametres courants
     */
    public void resetCurrentSettings(){
        /*theme de couleur*/
        this.currentTheme = DEFAULT_THEME;

        /*Valeurs liées à la taille de la police*/
        this.currentFont = DEFAULT_FONT;
        this.currentFontName = DEFAULT_FONT;
        this.currentFontSize = DEFAULT_FONT_SIZE;
        this.currentFontWeight = DEFAULT_FONT_WEIGHT;
        this.currentFontStyle = DEFAULT_FONT_STYLE;
        this.currentFontColor = DEFAULT_FONT_COLOR;
    }

    public double getCurrentFontSize() {
        return this.currentFontSize;
    }

    /**
     * revoie le nom complet de la police
     * Ex : pour "Yu Gothic Bold" renvoie "Yu Gothic Bold"
     * @return currentFont
     */
    public String getCurrentFont() {
        return currentFont;
    }

    /**
     * Renvoi le nom de la police SANS son poid ni son style
     * Ex : pour "Yu Gothic Bold" renvoie "Yu Gothic"
     * @return currentFontName
     */
    public String getCurrentFontName() {
        return currentFontName;
    }

    /**
     * Renvoie le poid de la police sous forme de String
     * @return le poid courant
     */
    public String getCurrentFontWeight() {
        return currentFontWeight;
    }

    /**
     * Renvoie le style de la police sous forme de String
     * @return le style courant
     */
    public String getCurrentFontStyle() {
        return currentFontStyle;
    }


    /**
     * renvoie le chemin du theme courant
     * @return le chemin du theme courant
     */
    public String getCurrentTheme() {
        return currentTheme;
    }

    private static boolean isFontSizeValid(double fontSize) {
        return MIN_FONT_SIZE<=fontSize && fontSize<=MAX_FONT_SIZE;
    }

    /**
     * Analyse le nom complet de la police passé en argument
     * et sépare le nom des propriétés (poid, style)
     * @return  un tableau de 3 String contenant
     *          le nom, le poid et le style de la police
     */
    private String[] getFontProperties(String fontName){
        String[] fontProperties = new String[3];

        /*convertion des valeur d'ENUM du poid en String*/
        FontWeight[] allWeights = FontWeight.values();
        List<String> poidsList = new LinkedList<>();
        for(FontWeight weight : allWeights ){
            poidsList.add(weight.toString());
        }

        /*convertion des valeur d'ENUM de posture en String*/
        FontPosture[] allPosture = FontPosture.values();
        List<String> postureList = new LinkedList<>();
        for(FontPosture posture: allPosture ){
            postureList.add(posture.toString());
        }

        /*Permet de separer le nom en tokens*/
        fontProperties[0] = ""; //init pour éviter null
        fontProperties[1] = ""; //init pour éviter null
        fontProperties[2] = ""; //init pour éviter null
        StringTokenizer split = new StringTokenizer(fontName, " ");

        do {
            String element = split.nextToken();

            if(element.equalsIgnoreCase("SEMIBOLD")){
                /* Cas particulier :
                 * Dans une police "Semibold" est ecrit sans espace
                 * Or dans l'enum semibold est ecrit "SEMI_BOLD",
                 * il faut donc ajouter l'espace
                 */
                element="SEMI_BOLD";
            }
            if(poidsList.contains(element.toUpperCase())){
                fontProperties[1] = element;
            } else if(postureList.contains(element.toUpperCase())){
                fontProperties[2] = element;
            } else {
                fontProperties[0] = fontProperties[0]+element+" ";
            }
        }while(split.hasMoreTokens());
        fontProperties[0]=fontProperties[0].trim();
        return fontProperties;
    }
}
