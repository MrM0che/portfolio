package application.model.fichier;

//import javax.json.*;
import java.io.*;
import java.nio.file.Files;
import java.nio.file.Path;
import java.util.ArrayList;

/**
 * Classe utilitaire pour la gestion d’un fichier JSON.
 * Permet de lire, écrire et vider un fichier JSON.
 */
public class GestionFichier {

    /**
     * Fichier JSON sur lequel on travaille
     */
    private final File fichier;

    private ArrayList<String> listeElementsJson;

    /**
     * Constructeur de la classe
     *
     * @param chemin Chemin du fichier JSON
     * @throws FileNotFoundException si le fichier n'existe pas et ne peut pas être créé
     */
    public GestionFichier(String chemin) throws FileNotFoundException {
        this.fichier = new File(chemin);
        this.listeElementsJson = new ArrayList<>();
        try {
            if (!fichier.exists()) {
                // Si le fichier n'existe pas, on le crée vide
                fichier.getParentFile().mkdirs();
                fichier.createNewFile();
                Files.writeString(fichier.toPath(), "[]"); // JSON vide par défaut
            }
        } catch (IOException e) {
            throw new FileNotFoundException("Impossible de créer le fichier JSON : " + chemin);
        }
    }

    /**
     * Vide complètement le fichier JSON.
     */
    public void viderFichier() {
        try (PrintWriter writer = new PrintWriter(fichier)) {
            writer.print("");
            System.out.println("Fichier vidé : " + fichier.getAbsolutePath());
        } catch (FileNotFoundException e) {
            System.err.println("Erreur : fichier introuvable " + fichier.getAbsolutePath());
        }
    }

    /**
     * Écrit le contenu JSON dans le fichier.
     *
     * @param contenu Contenu JSON à écrire
     * @throws IOException si une erreur survient à l'écriture
     */
    public void write(String contenu) throws IOException {
        Files.writeString(fichier.toPath(), contenu);
    }

    /**
     * Écrit le contenu JSON dans le fichier.
     *
     * @param contenu Contenu JSON à écrire
     * @throws IOException si une erreur survient à l'écriture
     */
    public void rewrite(String contenu) throws IOException {
        String contenu2 = "";
        for (String line : Files.readAllLines(fichier.toPath())) {
            contenu2 += line + "\n";
        }
        System.out.println(contenu2 + "     " + contenu2.length());
        if (contenu2.isEmpty()) {
            contenu2 = "[";
        } else if (contenu2.length() == 3) {
            contenu2 = contenu2.substring(0, contenu2.lastIndexOf(']'));
        } else {
            contenu2 = contenu2.substring(0, contenu2.lastIndexOf(']')) + ",\n";
        }
        contenu2 += contenu + "]";
        Files.writeString(fichier.toPath(), contenu2);
    }

    /**
     * Lit le contenu du fichier JSON sous forme de texte brut.
     *
     * @return contenu du fichier JSON
     * @throws IOException si la lecture échoue
     */
    public String read() throws IOException {
        return Files.readString(fichier.toPath());
    }

    /**
     * Retourne le chemin absolu du fichier JSON géré.
     */
    public Path getPath() {
        return fichier.toPath();
    }

    /**
     * Retourne le fichier JSON géré.
     */
    public File getFile() {
        return fichier;
    }
}
