from pyexpat import model

from PyQt6.QtCore import pyqtSignal, QEventLoop, QObject

from src.model.interfacejoueur import interface_joueur
from utiles.enum_joueur import enum_joueur
#from controller.controlleurJeu import controlleur_jeu  #ne pas activer, sinon dependance circulaire


class joueur_humain(interface_joueur):



    def __init__(self, idJoueur:enum_joueur):
        super().__init__(idJoueur)
        self.__coupUser = None
        self.__sig_demande_coup = None


        self.__loop = None



    def jouerUnCoup(self):
        ligne_joue = None
        while ligne_joue is None:
            self.__loop = QEventLoop()
            self.__sig_demande_coup.emit(self)
            self.__loop.exec()

            print('coupUser is : ',self.__coupUser)
            save_coup_user = self.__coupUser
            self.__coupUser = None

            ligne_joue = self.model.grille.ajout_jeton(save_coup_user, self.idJoueur) # si le move est impossible (ex ligne deja pleine) on recommence

        self.model.grille.affichage() #debug

        print('return move : ligne_joue is '+str(ligne_joue)+" col jouée is "+str(save_coup_user))
        return [ligne_joue,save_coup_user]



    def set_sig_recup_coup(self, signal : pyqtSignal):
        self.__sig_demande_coup = signal
        print('sigRecupCoupSet for joueur ', self.__sig_demande_coup)

    def set_coup_user(self, coupUser : int):
        self.__coupUser = coupUser
        self.__loop.quit()





