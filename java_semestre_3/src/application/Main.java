package application;

import application.model.reseau.ListNets;
import application.serialization.Serializor;
import javafx.application.Platform;

import java.net.SocketException;

public class Main {
    public static void main(String[] args) throws SocketException {

        Platform.startup(()->{
            /*
             * Cet appel permet l'initialisation du singleton avec le toolkit JavaFX
             * sans cela l'application crash en car d'erreur sur serialisation
             * Néanmoins les autres opérations doivent être faites sur le thread principale
             * et pas le thread javaFx
             */
            Manager.getInstance();
        });
        ListNets listenets = ListNets.getInstance();
        listenets.collectNetworkInterfaces();

        /*Initialisation des singletons*/
        Serializor serializor = Serializor.getInstance();
        Manager manager = Manager.getInstance();

        manager.demarre();



    }
}