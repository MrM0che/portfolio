package application.model.chronometre;

import java.time.Duration;
import java.time.Instant;

public class Chronometre {

    private Instant momentDepart;
    private Duration dureeEcoulee;      // Durée totale écoulée
    private boolean enMarche; // Indique si le chronomètre tourne

    private final InterfaceFormatDuree formatDuree;

    public Chronometre() {
        this.dureeEcoulee = Duration.ZERO;
        this.enMarche = false;
        this.formatDuree = new FormatDureeHMS();
    }

    public Chronometre(InterfaceFormatDuree formatDuree) {
        this.dureeEcoulee = Duration.ZERO;
        this.enMarche = false;
        this.formatDuree = formatDuree;
    }

    public void demarrer() {
        if (!enMarche) {
            enMarche = true;
            momentDepart = Instant.now().minus(dureeEcoulee);
        }
    }

    public void pause() {
        if (enMarche) {
            dureeEcoulee = Duration.between(momentDepart, Instant.now());
            enMarche = false;
        }
    }

    public void arreter() {
        enMarche = false;
        dureeEcoulee = Duration.ZERO;
    }

    public Duration getDureeEcoulee() {
        return enMarche ? Duration.between(momentDepart, Instant.now()) : dureeEcoulee;
    }

    public boolean isEnMarche() {
        return enMarche;
    }

    // Méthode pour formatage
    public String getDureeFormat() {
        return formatDuree.formater(getDureeEcoulee());
    }

    // Méthode pour formatage
    public static String getDureeFormat(Duration temps) {
        InterfaceFormatDuree format =  new FormatDureeHMS();
        return format.formater(temps);
    }
}
