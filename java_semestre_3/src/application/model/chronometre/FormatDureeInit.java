package application.model.chronometre;

import java.time.Duration;

public class FormatDureeInit implements InterfaceFormatDuree {

    @Override
    public String formater(Duration duree) {

        long heures = duree.toHours();
        long minutes = duree.toMinutesPart();
        long secondes = duree.toSecondsPart();
        long millis = duree.toMillisPart();

        return String.format("%02d:%02d:%02d:%03d", heures, minutes, secondes, millis);
    }
}
