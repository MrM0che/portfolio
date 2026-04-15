package application.model.reseau;

import java.math.BigInteger;
import java.util.HashMap;
import java.util.HashSet;

/**
 * Classe qui va s'occuper de chiffrer les transmissions grâce à un algorithme de cryptage par Hill
 * et réception de la matrice grâce à un échange de Diffie-Hellman
 * @author lukas chadourne, nathan capelle
 * @version 1.0
 */
public class Cryptographie {

    public final static String ALPHABET = "ABCDEFGHIJKLMNOPQRSTUVWXYZÉÈÊËÀÂÄÏÎÌÛÜÙÔÖÒÇabcdefghijklmnopqrstuvwxyz"
            + "éèêëàâäïîìûüùôöòç0123456789-!?.,()'\"/\\:_%=><+*[]{}~°;&\n ";

    //
    private int clePrivee;
    //matrice cryptée par Diffie-Hellma,
    private int[][] matrice;
    //message cryptée par Hill
    private String messageCryptee;
    //nombre premier choisi par le serveur et le client
    private int premier;
    //nombre générateur du nombre premier choisi par le serveur et le client
    private int generateur;

    public Cryptographie(){
        this.matrice = new int[2][2];
    }

    /**
     * Méthode permettant de tester le cryptage, utiliser les mêmes étapes lors des échanges réseaux
     * @param args unused
     */
    public static void main(String[] args) {
        Cryptographie cryptographie = new Cryptographie();
        cryptographie.diffieHellman();
        int tableau;
        do {
            tableau = cryptographie.methodePourA();
            cryptographie.clePrivee = (int) (Math.random()*1000)+1;
            System.out.println(1);
        } while (!cryptographie.methodePourGB(tableau));
        if(cryptographie.isInversible()) {
            cryptographie.cryptageHill("Ceci est un test qui fonctionne!");
            System.out.println(cryptographie.messageCryptee);
            System.out.println(cryptographie.decryptageHill(cryptographie.messageCryptee));
        } else {
            System.out.println("pas inversible");
        }
    }

    /**
     * Méthode qui va s'occuper de choisir le nombre premier et son générateur
     */
    public void diffieHellman(){
        BigInteger prime = new BigInteger((int)(Math.random()*9000 + 1000) + "");
        premier = prime.nextProbablePrime().intValue();
        do {
            generateur = (int) (Math.random()*(premier-1)+1);
        } while (!isGenerateur(generateur, premier));
    }

    /**
     * Permet de générer la matrice des cle prive et des generateur puissance cle prive modulo premier
     * @return matrice des generateur puissance cle prive modulo premier
     */
    public int methodePourA() {
        //Pour chaque case de la matrice, on donne sa clé
        this.clePrivee = (int) (Math.random()*1000);
        return puissance_Rapide(generateur, clePrivee, premier);
    }

    /**
     * Permet de calculer le g^ab commun pour les deux ordinateurs
     * @param gPuissanceB la cle g^b du point de vue de cette instance
     * @return true si la matrice créé est réversible, false sinon
     */
    public boolean methodePourGB(int gPuissanceB) {
        int gPuissanceAB = puissance_Rapide(gPuissanceB, clePrivee, premier);
        matrice[0][0] = modulo(gPuissanceAB * 50, ALPHABET.length());
        matrice[1][0] = modulo(gPuissanceAB * 23, ALPHABET.length());
        matrice[0][1] = modulo(gPuissanceAB + 504, ALPHABET.length());
        matrice[1][1] = modulo(gPuissanceAB - 326, ALPHABET.length());
        return isInversible();
    }

    public void afficherMatrice() {
        for(int i = 0; i < matrice.length; i++) {
            for(int j = 0; j < matrice[0].length; j++) {
                System.out.print(matrice[i][j] + " ");
            }
            System.out.println();
        }
    }

    /**
     * Méthode permettant de crypter un message grâce à la méthode de hill
     * @param message message à chiffrer
     * @throws IllegalArgumentException si un caractère du message n'est pas dans l'alphabet
     */
    public String cryptageHill(String message) {
        HashMap<String, Integer> classe = new HashMap<>();
        for (int i = 0; i < ALPHABET.length(); i++) {
            classe.put(""+ALPHABET.charAt(i), i);
        }
        /*Pour avoir la valeur numérique de chaque caractère*/
        if (message.length() % 2 != 0) {
            message += " ";
        }
        String[] messageNumerotee = new String[message.length()];
        for (int i = 0; i < message.length(); i++) {
            if (classe.containsKey("" + message.charAt(i))) {
                messageNumerotee[i] = "" + classe.get("" + message.charAt(i));
            } else {
                throw new IllegalArgumentException("Le caractère " + message.charAt(i) + "n'est pas compatible avec "
                        +"avec notre alphabet");
            }
        }
        String partieCryptee;
        String partieCryptee2;
        messageCryptee = "";
        for (int i = 0; i < messageNumerotee.length; i += 2){
            String partie = messageNumerotee[i];
            String partie2 = messageNumerotee[i+1];
            partieCryptee = "" + modulo(Integer.parseInt(partie) * matrice[0][0]
                    + Integer.parseInt(partie2) * matrice[0][1], ALPHABET.length());
            partieCryptee2 = "" + modulo(Integer.parseInt(partie) * matrice[1][0]
                    + Integer.parseInt(partie2) * matrice[1][1], ALPHABET.length());
            for (String key : classe.keySet()) {
                if (("" + classe.get(key)).equals(partieCryptee)) {
                    messageCryptee += key;
                }
            }
            for (String key : classe.keySet()) {
                if (("" + classe.get(key)).equals(partieCryptee2)) {
                    messageCryptee += key;
                }
            }
        }
        return messageCryptee;
    }

    /**
     * Méthode permettant de decrypter un message cryptée par chiffrement de hill
     * @param message message à décrypter
     * @return le message en clair
     * @throws IllegalArgumentException si un caractère du message n'est pas dans l'alphabet
     */
    public String decryptageHill(String message) {
        HashMap<String, Integer> classe = new HashMap<>();
        for (int i = 0; i < ALPHABET.length(); i++) {
            classe.put(""+ALPHABET.charAt(i), i);
        }
        /*Pour avoir la valeur numérique de chaque caractère*/
        String[] messageNumerotee = new String[message.length()];
        for (int i = 0; i < message.length(); i++) {
            if (classe.containsKey("" + message.charAt(i))) {
                messageNumerotee[i] = "" + classe.get("" + message.charAt(i));
            } else {
                throw new IllegalArgumentException("Le caractère " + message.charAt(i) + " n'est pas compatible avec "
                        +"avec notre alphabet a l'index : " + i );
            }
        }

        int[][] matriceInverse = inversionMatrice();

        String partieDecryptee;
        String partieDecryptee2;
        String messageDecryptee = "";
        for (int i = 0; i < messageNumerotee.length; i += 2) {
            String partie = messageNumerotee[i];
            String partie2 = messageNumerotee[i+1];
            partieDecryptee = "" + modulo(Integer.parseInt(partie) * matriceInverse[0][0]
                    + Integer.parseInt(partie2) * matriceInverse[0][1], ALPHABET.length());
            partieDecryptee2 = "" + modulo(Integer.parseInt(partie) * matriceInverse[1][0]
                    + Integer.parseInt(partie2) * matriceInverse[1][1], ALPHABET.length());
            for (String key : classe.keySet()) {
                if (("" + classe.get(key)).equals(partieDecryptee)) {
                    messageDecryptee += key;
                }
            }
            for (String key : classe.keySet()) {
                if (("" + classe.get(key)).equals(partieDecryptee2)) {
                    messageDecryptee += key;
                }
            }
        }
        return messageDecryptee;
    }

    /**
     * Méthode permettant d'inverser une matrice (pour le decryptage par méthode de hill)
     * @return la matrice inverse
     */
    private int[][] inversionMatrice() {
        int[][] matriceInverse = new int[2][2];
        int determinant = modulo(matrice[0][0] * matrice[1][1] -  matrice[0][1] * matrice[1][0], ALPHABET.length());
        BigInteger test = new BigInteger("" + determinant);
        /*Méthode permettant de trouver l'inverse du déterminant modulo taille de l'alphabet*/
        BigInteger test2 = test.modInverse(new BigInteger("" + ALPHABET.length()));
        matriceInverse[0][0] = modulo(matrice[1][1]*test2.intValue(), ALPHABET.length());
        matriceInverse[0][1] = modulo(-matrice[0][1]*test2.intValue(), ALPHABET.length());
        matriceInverse[1][0] = modulo(-matrice[1][0]*test2.intValue(), ALPHABET.length());
        matriceInverse[1][1] = modulo(matrice[0][0]*test2.intValue(), ALPHABET.length());
        return  matriceInverse;
    }

    /**
     * Permet de savoir si la matrice est inversible
     * @return true si la matrice est inversible, false sinon
     */
    private boolean isInversible() {
        int determinant = modulo(matrice[0][0] * matrice[1][1] -  matrice[0][1] * matrice[1][0], ALPHABET.length());
        BigInteger test = new BigInteger("" + determinant);
        BigInteger test2 = test.gcd(new BigInteger("" + ALPHABET.length()));
//        return determinant != 0;
        /*Il faut que l'inverse du déterminant soit inversible dans Z/longueur_del'alphabetZ */
        return test2.intValue() == 1;
    }

    private static int puissance_Rapide(int aExponencier, int puissance,int modulo){
        int resultat = 1;
        while (puissance > 0) {
            if (puissance % 2 == 1){
                resultat = (resultat * aExponencier) % modulo;
            }
            aExponencier = (aExponencier * aExponencier) % modulo;
            puissance = puissance / 2;
        }
        return resultat;
    }
    private static HashSet<Integer> decompositionFacteurPremier(int nombreAdecomposer) {
        HashSet<Integer> facteursPremier = new HashSet<>();
        BigInteger primeNumber = new BigInteger("" + 2);
        do {
            if(nombreAdecomposer % primeNumber.intValue() != 0){
                primeNumber = primeNumber.nextProbablePrime();
            } else {
                facteursPremier.add(primeNumber.intValue());
                nombreAdecomposer/=primeNumber.intValue();
            }
        } while (nombreAdecomposer > 1);
        return facteursPremier;
    }

    private static boolean isGenerateur(int nombreATester, int nombrePremier) {
        // Calcul de phi(p) = p-1 pour p premier
        int phi = nombrePremier - 1;
        // Décomposition de phi en facteurs premiers
        HashSet<Integer> facteursPremiers = decompositionFacteurPremier(phi);
        boolean result = true;
        // Pour que nombreATester soit un générateur, il faut que pour CHAQUE
        // facteur premier q de phi, on ait : nombreATester^(phi/q) mod p ≠ 1
        for (Integer facteur : facteursPremiers) {
            // Si on trouve un facteur qui donne 1, ce n'est PAS un générateur
            if (puissance_Rapide(nombreATester, phi / facteur, nombrePremier) == 1) {
                result = false;
            }
        }
        // Si aucun facteur n'a donné 1, c'est un générateur !
        return result;
    }

    private static int modulo (int aModuler, int modulo) {
        return (aModuler % modulo + modulo) % modulo;
    }

    public int getPremier() {
        return this.premier;
    }

    public void setPremier(int premier) {
        this.premier = premier;
    }

    public int getGenerateur() {
        return this.generateur;
    }

    public void setGenerateur(int generateur) {
        this.generateur = generateur;
    }
}
