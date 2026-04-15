import threading
from random import random
from PyQt6.QtCore import pyqtSignal, QObject, QEventLoop

from model.interfacejoueur import interface_joueur
from model.joueur_factory import joueur_factory_params
from model.joueur_factory import joueur_factory
from src.utiles.grille import grille
from utiles.enum_joueur import enum_joueur





class model_jeu(QObject):

    __signal_update_view = pyqtSignal(int, int, enum_joueur) #update la vue avec ligne,colonne
    __signal_view_updated = pyqtSignal() # indique que la vue à été mise à jour

    def __init__(self, type_J1: joueur_factory_params, type_J2: joueur_factory_params, nom_J1: str, nom_J2: str,
                 profondeur_bot1: int, profondeur_bot2: int, signalCallCoupJoueur : pyqtSignal, signalEndGame : pyqtSignal):
        """
        :param typeJ1: type du premier joueur
        :param typeJ2: type du second joueur
        :param nomJ1: nom du premier joueur
        :param nomJ2: nom du second joueur
        :param profondeur_bot1: profondeur de j1 si c'est un bot (valeur ignorée si il est humain)
        :param profondeur_bot2: profondeur de j2 si c'est un bot (valeur ignorée si il est humain)
        :param signalCallCoupJoueur: signal passer à joueur_humain demandant au controleur de donner le coup fait par un humain
        :param signalEndGame: signal indiquant au controleur que la partie est finie
        """
        super().__init__()

        #gestion des threads
        self.verrou_pause = threading.Event()
        self.user_response = None

        #gestion des signaux
        self.__signal_endgame = signalEndGame
        #self.__signal_view_updated.connect(self.__stop_loop)

        self.Qloop = QEventLoop() #boucle d'evenement PyQt afin de bloquer le programme en attendant un event

        #gestion des paramettres
        self.__grille = grille()

        #init joueurs
        factory = joueur_factory(profondeur_bot1)
        self.J1 = factory.createJoueur(type_J1, enum_joueur.JOUEUR_1)
        self.J1.name = nom_J1
        if type_J1 == joueur_factory_params.HUMAIN:
            self.J1.set_sig_recup_coup(signalCallCoupJoueur)

        factory.profondeurBots = profondeur_bot2
        self.J2 = factory.createJoueur(type_J2, enum_joueur.JOUEUR_2)
        self.J2.name = nom_J2
        if type_J2 == joueur_factory_params.HUMAIN:
            self.J2.set_sig_recup_coup(signalCallCoupJoueur)

        self.J1.model = self
        self.J2.model = self

        if random() > 0.5:
            self.__joueurActuel = self.J1
        else :
            self.__joueurActuel = self.J2



    @property
    def signalViewUpdated(self):
        return self.__signal_view_updated
    @property
    def signalUpdateView(self):
        return self.__signal_update_view

    @property
    def joueurActuel(self) -> interface_joueur:
        """Getter de joueur"""
        return self.__joueurActuel


    @property
    def grille(self):
        return self.__grille

    def start_game(self):
        """Enclanche la partie, la fait se dérouler et renvoie via un signal une string contenant un message
            designant le gagnant"""

        # premier coup
        coord_jeton = self.joueurActuel.jouerUnCoup()
        self.refresh_view(coord_jeton[0], coord_jeton[1],self.joueurActuel.idJoueur)
        print("firstMovePlayed : " + self.joueurActuel.idJoueur.value)

        while not self.__is_partie_finie(coord_jeton[0], coord_jeton[1]):
            print("old player : "+str(self.joueurActuel.idJoueur.value))
            self.prochain_joueur()
            print("new player : " + str(self.joueurActuel.idJoueur.value))
            coord_jeton = self.joueurActuel.jouerUnCoup()
            print("move of : " + str(self.joueurActuel.idJoueur.value))

            #MAJ de la vue
            self.refresh_view(coord_jeton[0], coord_jeton[1],self.joueurActuel.idJoueur)

        #fin de partie, obtention du message de fin et transmission au controleur
        if self.grille.tour < grille.MAX_TOUR :
            message = "Victoire de "+self.__get_nom_joueur_actuel()
        else : message = "Match nul"
        self.__signal_endgame.emit(message)


    def refresh_view(self,ligne : int,colonne : int, idJoueur : enum_joueur):
        """
        appel la methode d'actualisation de la vue du controlleur, déclanche une boucle d'evenement local figeant
        le model tant que l'actualisation de la vue n'est pas terminée
        """
        loop = QEventLoop()

        def __stop_loop():
            """methode locale : arrete une boucle d'evenement bloquant le model démaré par __stop_loop"""
            loop.quit()
            print('model loop stopped')

        self.signalViewUpdated.connect(__stop_loop)
        self.__signal_update_view.emit(ligne, colonne, idJoueur)
        print('signalViewUpdated connected to stop loop method')
        loop.exec()
        self.signalViewUpdated.disconnect(__stop_loop)
        print('refreched caller : loop crossed')



    def prochain_joueur(self):
        if self.joueurActuel == self.J1 :
            self.__joueurActuel = self.J2
        else:
            self.__joueurActuel = self.J1
            
    def __get_nom_joueur_actuel(self):
        return self.joueurActuel.name

    def __is_partie_finie(self, ligne, colonne):
        return self.grille.est_fini(ligne, colonne, self.__joueurActuel.idJoueur) or self.grille.tour == grille.MAX_TOUR



