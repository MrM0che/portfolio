/*
 * Client.java                                         10/11/2025
 *
 * IUT de Rodez, 2025-2026, aucun copyright
 */
package application.model.reseau;

import application.Manager;
import application.model.fichier.GestionFichier;

import java.io.*;
import java.net.*;

/**
 * Classe Client permettant de se connecter à un serveur
 * et d’envoyer des données textuelles, binaires ou chiffrées.
 *
 * <p>
 *      Le client peut :
 * </p>
 * <ul>
 *     <li>établir une connexion TCP avec un serveur</li>
 *     <li>envoyer un fichier JSON en blocs de 1024 octets</li>
 *     <li>envoyer des objets en binaire via un ObjectOutputStream</li>
 *     <li>réaliser un échange cryptographique (Diffie-Hellman + chiffrement Hill)</li>
 *     <li>lire la réponse envoyée par le serveur</li>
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
public class Client {

    /** Port du serveur avec le quel le client doit se connecter */
    public static final int TAILLE_BLOCK = 1024;

    private final int port;

    /** Adresse IP du serveur ciblé */
    private InetAddress adresseServeur;

    /** Socket utilisée pour la connexion au serveur */
    private Socket socket;

    /** Gestion du fichier JSON à envoyer */
    private GestionFichier gestionFichier;

    /** chiffrement utilisé (Diffie-Hellman + chiffrement Hill) */
    private Cryptographie cryptographie;

    /**
     * Constructeur permettant d’initialiser un client avec l'adresse du serveur et le port.
     *
     * @param adresseServeur adresse IP du serveur sous forme textuelle.
     * @param port port du serveur.
     * @throws UnknownHostException si l’adresse IP n’est pas correcte.
     */
    public Client(String adresseServeur, int port) throws UnknownHostException {
        this.port = port;
        this.adresseServeur = InetAddress.getByName(adresseServeur);
        this.cryptographie = new Cryptographie();
    }

    /**
     * Établit la connexion au serveur avec un timeout de 1 seconde
     *
     * @throws IOException si la connexion échoue ou expire.
     */
    public void connect() throws IOException {
        try {
            this.socket = new Socket();

            SocketAddress socketAddress = new InetSocketAddress(this.adresseServeur.getHostAddress(), this.port);

            // Timeout de 1000 ms (= 1 seconde)
            this.socket.connect(socketAddress, 3000);

            System.out.println("Connecté au serveur " + adresseServeur.getHostAddress() + ":" + port);
        } catch (IOException e) {
            this.socket.close();
            throw new IOException("Impossible de se connecter au serveur (timeout 3s).", e);
        }
    }

    /**
     * Envoie un fichier JSON au serveur en blocs de 1024 bytes
     * @param fichier chemin du fichier JSON
     * @throws IOException en cas d'erreur d'envoi
     */
    public void envoieFichier(String fichier) throws IOException {

        gestionFichier = new GestionFichier(fichier);
        String messageCryptee = gestionFichier.read();
        envoieAvecAttente(cryptographie.cryptageHill(messageCryptee));
    }

    /**
     * Envoie un objet binaire au serveur
     *
     * @param aEnvoyer objet à transférer
     * @throws IOException si l’envoi échoue
     */
    public void envoieBinaire(Object aEnvoyer) throws IOException {
        ObjectOutputStream fouts = new ObjectOutputStream(socket.getOutputStream());
        fouts.writeObject(aEnvoyer);
        reponseServeur();
    }

    /**
     * Envoie un fichier JSON au serveur en blocs de 1024 bytes
     *
     * @param message message à envoyer
     * @throws IOException en cas d'erreur d'envoi
     */
    public void envoie(String message) throws IOException {
        byte[] envoi = message.getBytes();

        int offset = 0;

        OutputStream sortie = socket.getOutputStream();
        while (offset < envoi.length) {
            int longueur = Math.min(TAILLE_BLOCK, envoi.length - offset);
            sortie.write(envoi, offset, longueur);
            sortie.flush();
            offset += longueur;
        }
    }

    /**
     * Envoie un message en blocs et attend une réponse
     * du serveur après chaque bloc.
     *
     * @param message texte à envoyer
     * @throws IOException si l’envoi échoue
     */
    public void envoieAvecAttente(String message) throws IOException {
        byte[] envoi = message.getBytes();

        int offset = 0;

        OutputStream sortie = socket.getOutputStream();
        while (offset < envoi.length) {
            int longueur = Math.min(TAILLE_BLOCK, envoi.length - offset);
            sortie.write(envoi, offset, longueur);
            sortie.flush();
            offset += longueur;
            reponseServeur();
        }
    }

    /**
     * Lit la réponse du serveur (écho)
     */
    public String reponseServeur() {
        try {
            InputStream entree = socket.getInputStream();
            ByteArrayOutputStream buffer = new ByteArrayOutputStream();

            byte[] recu = new byte[TAILLE_BLOCK];
            int lu = entree.read(recu);

            buffer.write(recu, 0, lu);

            return buffer.toString();
        } catch (Exception e) {
            return "";
        }

    }

    /**
     * Réalise l’échange cryptographique complet :
     * <ul>
     *     <li>échange Diffie-Hellman</li>
     *     <li>génération d’une clé</li>
     *     <li>affichage de la matrice Hill</li>
     *     <li>chiffrement / déchiffrement d’un message de test</li>
     *     <li>envoi du fichier JSON chiffré</li>
     * </ul>
     *
     * @throws IOException si une erreur réseau survient.
     */
    public void echangeCrypto() throws IOException {

        cryptographie.diffieHellman();
        envoieAvecAttente("" + cryptographie.getPremier());
        envoie("" + cryptographie.getGenerateur());
        String gB = reponseServeur();
        String gA = "" + cryptographie.methodePourA();
        while (!cryptographie.methodePourGB(Integer.parseInt(gB))) {
            envoie("rater");
            gA = "" + cryptographie.methodePourA();
            gB = reponseServeur();
        }
        envoie(gA);
        cryptographie.afficherMatrice();

        envoieFichier(Manager.getInstance().getSerializor().getCustomPath() + "scenariosExporter.json");
        socket.shutdownOutput();
    }
    /**
     * Envoie un booléen indiquant s’il faut transférer des paramètres,
     * puis envoie éventuellement un objet binaire.
     *
     * @param aTransferer vrai si un objet doit être envoyé
     * @param aEnvoyer objet optionnel à envoyer
     * @throws IOException si une erreur survient
     */
    public void echangeBinaire(boolean aTransferer, Object aEnvoyer) throws IOException {
        envoieAvecAttente("" + aTransferer);
        if (aTransferer) {
            envoieBinaire(aEnvoyer);
        }
    }
}
