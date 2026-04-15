package application.model.reseau;

import java.net.*;
import java.util.*;

public class ListNets {

    private static ListNets instance = null;

    private final ArrayList<String> liste;

    private ListNets() {
        this.liste = new ArrayList<>();
    }

    public static ListNets getInstance() {
        if (instance == null) {
            instance = new ListNets();
        }
        return instance;
    }

    public void collectNetworkInterfaces() throws SocketException {
        this.liste.clear(); // on vide la liste avant de rafraîchir
        Enumeration<NetworkInterface> nets = NetworkInterface.getNetworkInterfaces();
        for (NetworkInterface netint : Collections.list(nets)) {
            displayInterfaceInformation(netint);
        }
    }

    private void displayInterfaceInformation(NetworkInterface netint) throws SocketException {
        Enumeration<InetAddress> inetAddresses = netint.getInetAddresses();
        for (InetAddress inetAddress : Collections.list(inetAddresses)) {
            if (inetAddress instanceof Inet4Address) {
                this.liste.add(inetAddress.getHostAddress());
            }
        }
    }

    public ArrayList<String> getListe() {
        return new ArrayList<>(this.liste); // renvoie une copie pour éviter les modifications externes
    }
}
