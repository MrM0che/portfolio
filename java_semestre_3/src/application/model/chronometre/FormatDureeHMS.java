package application.model.chronometre;

import java.time.Duration;

public class FormatDureeHMS implements InterfaceFormatDuree {

    @Override
    public String formater(Duration duree) {

        long heures = duree.toHours();
        long minutes = duree.toMinutesPart();
        long secondes = duree.toSecondsPart();

        return String.format("%02d:%02d:%02d", heures, minutes, secondes);
    }
}
