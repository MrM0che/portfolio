/*
 * Serveur.java                                       10/11/2025
 *
 * IUT de Rodez, 2025-2026, aucun copyright
 */
package application.model.reseau;

import application.Manager;
import application.model.fichier.GestionFichier;
import application.model.jeuUtils.InstanciateurScenario;
import application.model.score.GestionScoreGlobal;
import application.settings.Settings;

import java.net.ServerSocket;
import java.net.Socket;
import java.net.InetAddress;
import java.io.*;
import java.net.UnknownHostException;

/**
 * Classe Serveur est un singleton  qui permet de créer un serveur
 *
 * <ul>
 *    <li>écouter sur un port donné</li>
 *    <li>recevoir un fichier JSON envoyé par un client en blocs</li>
 *    <li>Reçoit un fichier JSON chiffré et le sauvegarde</li>
 * </ul>
 *
 * @author alexandre.laouat
 * @author lola.delperie
 * @author lukas.chadourne
 * @author nathan.capelle
 * @author toan.hery
 *
 * @since 10/11/2025
 */
public class Serveur {

    public static final int TAILLE_BLOCK = 1024;

    /** Port d’écoute du serveur*/
    private int port;

    /** Adresse IP sur laquelle le serveur écoute */
    private InetAddress adresse;

    /** Instance unique du serveur (pattern Singleton) */
    private static Serveur instance = null;

    /** Indique si le serveur est actuellement en cours d’exécution */
    private boolean enCours = false;

    /** Indique si le serveur a reçu le fichier correctement */
    private boolean isFichierRecu = false;

    /** Socket serveur pour accepter les connexions clients */
    private ServerSocket serverSocket;

    /** Gestion du fichier JSON reçu */
    private GestionFichier gestionFichier;

    /** Gestion du chiffrement/déchiffrement */
    private Cryptographie cryptographie;

    /** Socket client une fois connecté */
    private Socket client;

    /**
     * Singleton
     * Initialise le serveur sur une adresse IP donnée et un port par défaut (50500)
     *
     * @param adresse adresse IP sur laquelle écouter
     * @throws UnknownHostException si l’adresse IP est invalide
     */
    private Serveur(InetAddress adresse) throws UnknownHostException {
        this.port = 50500;
        this.adresse = adresse;
        this.cryptographie = new Cryptographie();
    }

    /**
     * Démarre le serveur et effectue plusieurs actions
     * <ul>
     *     <li>Lancement de la socket serveur</li>
     *     <li>Acceptation d’un client</li>
     *     <li>Réception d’un paramètre indiquant si les paramètres doivent être envoyés</li>
     *     <li>Réception et fusion du score</li>
     *     <li>Échange cryptographique (méthode type Diffie-Hellman + chiffrement Hill)</li>
     *     <li>Réception d’un fichier JSON chiffré puis sauvegarde</li>
     * </ul>
     *
     * @throws IOException si une erreur survient pendant l’exécution
     */
    public void start() throws IOException {
        if (enCours) {
            throw new IOException("Le serveur est déjà en cours d'exécution.");
        }

        enCours = true;
        isFichierRecu = false;

        try {
            // Création de la socket serveur
            serverSocket = new ServerSocket(this.port, 10, this.adresse);
            System.out.println("Serveur démarré sur " + adresse.getHostAddress() + ":" + port);
            System.out.println("En attente d’un client...");

            // Attente de la connexion d’un client
            client = serverSocket.accept();
            System.out.println("Client connecté : " + client.getInetAddress());

            // Réception d'un paramètre simple envoyé par le client
            String envoyerParam = recevoir();
            envoie("recu"); // confirmation au client

            if (envoyerParam.equals("true")) {
                // Récupération du fichier Settings
                Settings setting = (Settings) recevoirBinaire();
                Manager.getInstance().setSettings(setting);

                // Echo : renvoye d'un recu
                envoie("recu");
            }

            // récuperation du flux
            String envoyerScores = recevoir();
            envoie("recu");

            if (envoyerScores.equals("true")) {
                // récuperation du flux
                GestionScoreGlobal score = (GestionScoreGlobal) recevoirBinaire();
                Manager.getInstance().getScoreManager().fuseGestionScore(score);

                // Echo : renvoye d'un recu
                envoie("recu");
            }

            // Configuration du chiffrement
            String textString = recevoir();
            cryptographie.setPremier(Integer.parseInt(textString));
            envoie(textString);

            textString = recevoir();
            cryptographie.setGenerateur(Integer.parseInt(textString));

            // Échange pour le chiffrement
            do {
                // Echo : renvoye au client generateur puissance cle privé
                int gA = cryptographie.methodePourA();
                envoie("" + gA);

                textString = recevoir();
            } while (textString.equals("rater"));

            cryptographie.methodePourGB(Integer.parseInt(textString));
            cryptographie.afficherMatrice();

            /* récupération du message chiffrer suivi de déchiffrement */
            String messageDecryptee = cryptographie.decryptageHill(recevoirFinal());

            System.out.println(messageDecryptee);

            GestionFichier fichierImporter = new GestionFichier(Manager.getInstance().getSerializor().getCustomPath() + "scenariosImporter.json");
            fichierImporter.write("[]");
            fichierImporter.write(messageDecryptee);

            InstanciateurScenario.getInstance().chargerScenariosImporter();

            isFichierRecu = true;

            client.close();
            System.out.println("Connexion client fermée.");

        } catch (IOException e) {
            if (enCours) {
                throw new IOException("Erreur pendant l’exécution du serveur : " + e.getMessage(), e);
            } else {
                System.out.println("Serveur arrêté proprement.");
            }
        } catch (Exception e) {
            System.out.println("Problème : " + e.getMessage());
        } finally {
            if (serverSocket != null && !serverSocket.isClosed()) {
                serverSocket.close();
            }
            enCours = false;
        }
    }

    /**
     * Reçoit un objet Java via le flux binaire du client
     *
     * @return objet reçu
     * @throws Exception en cas d'erreur de lecture
     */
    private Object recevoirBinaire() throws Exception {
        InputStream entree = client.getInputStream();
        ObjectInputStream fins = new ObjectInputStream(entree);
        return fins.readObject();
    }

    /**
     * Reçoit une chaîne de caractères depuis le client
     *
     * @return chaîne reçue
     * @throws IOException en cas d'erreur de lecture
     */
    private String recevoir() throws IOException {
        InputStream entree = client.getInputStream();
        ByteArrayOutputStream buffer = new ByteArrayOutputStream();
        byte[] recu = new byte[TAILLE_BLOCK]; // taille des blocs
        int lu = entree.read(recu);
        buffer.write(recu, 0, lu);

        // Après avoir lu tous les bytes du client
        byte[] textBytes = buffer.toByteArray();
        String textString = new String(textBytes);
        return textString;
    }

    /**
     * Reçoit l'intégralité d'un message depuis le client (utilisé pour messages longs)
     *
     * @return message complet
     * @throws IOException en cas d'erreur de lecture
     */
    private String recevoirFinal() throws IOException {
        InputStream entree = client.getInputStream();
        ByteArrayOutputStream buffer = new ByteArrayOutputStream();
        byte[] recu = new byte[TAILLE_BLOCK]; // taille des blocs
        int lu;
        String message = "";
        while ((lu = entree.read(recu)) != -1) {
            buffer.write(recu, 0, lu);
            message += new String(buffer.toByteArray());
            envoie("suite");
        }
        return message;
    }

    /**
     * Envoie un String au serveur en blocs de 1024 bytes
     *
     * @param message message à envoyer
     * @throws IOException en cas d'erreur d'envoi
     */
    public void envoie(String message) throws IOException {
        byte[] envoi = message.getBytes();

        int offset = 0;

        OutputStream sortie = client.getOutputStream();
        while (offset < envoi.length) {
            int longueur = Math.min(TAILLE_BLOCK, envoi.length - offset);
            sortie.write(envoi, offset, longueur);
            sortie.flush();
            offset += longueur;
        }
    }

    /**
     * Arrête le serveur s'il est en cours d'exécution
     * Ferme la socket serveur et libère le port.
     */
    public void stop() {
        if (!enCours) {
            System.out.println("Le serveur n’est pas en cours d’exécution.");
            return;
        }
        try {
            enCours = false;
            if (serverSocket != null && !serverSocket.isClosed()) {
                serverSocket.close();
            }
            System.out.println("Serveur arrêté.");
        } catch (IOException e) {
            System.err.println("Erreur lors de l’arrêt du serveur : " + e.getMessage());
        }
    }

    /**
     * Retourne l’instance unique du serveur.
     * Si elle n’existe pas encore, on créer l'instance unique avec une adresse par défaut
     *
     * @return instance unique de la classe
     * @throws UnknownHostException si l'adresse par défaut est invalide
     */
    public static Serveur getInstance() throws UnknownHostException {
        if (instance == null) {
            instance = new Serveur(InetAddress.getByName("127.0.0.1"));
        }
        return instance;
    }

    /**
     * Retourne l’adresse IP du serveur sous forme de chaîne.
     *
     * @return adresse du serveur
     */
    public String getAdresse() {
        return adresse.toString();
    }

    /**
     * Modifie l’adresse IP sur laquelle le serveur écoutera
     *
     * @param adresse nouvelle adresse IP
     * @throws UnknownHostException si l’adresse est invalide
     */
    public void setAdresse(String adresse) throws UnknownHostException {
        this.adresse = InetAddress.getByName(adresse);
    }

    /**
     * Indique si le fichier a été reçu
     *
     * @return {@code true} si le fichier a été reçu
     *         {@code false} sinon
     * */
    public boolean isFichierRecu() {
        return isFichierRecu;
    }

    /**
     * Retourne le port sur lequel le serveur écoute
     *
     * @return numéro de port
     */
    public int getPort() {
        return this.port;
    }

    /**
     * Définit le port sur lequel le serveur doit écouter.
     *
     * @param port nouveau numéro de port
     */
    public void setPort(int port) {
        this.port = port;
    }
}