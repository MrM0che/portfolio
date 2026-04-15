import os

from PyQt6 import uic, QtWidgets
from PyQt6.QtWidgets import QWidget
from PyQt6.uic.Compiler.qtproxies import QtGui, QtCore


class controlleur_fin_de_partie(QtWidgets.QDialog):


    def __init__(self, parent , messageFin:str, callbackCloseAll):
        super().__init__(parent)

        self.tout_fermer = callbackCloseAll

        # chargement du fichier de la vue
        dossier_courant = os.path.dirname(__file__)
        chemin_ui = os.path.join(dossier_courant, "..", "vues", "endScreen.ui")
        chemin_ui = os.path.abspath(chemin_ui)
        uic.loadUi(chemin_ui, self)

        #paramettrage du texte
        self.messageVictoire.setText(messageFin)

        #paramettrage des boutons
        self.buttonBox.accepted.connect(self.__close_app) #un redemarage de la partie pourra etre appelé ici à l'avenir
        self.buttonBox.rejected.connect(self.__close_app)



    def __close_app(self):
        print("exit called")
        self.buttonBox.accepted.disconnect(self.__close_app)
        self.buttonBox.rejected.disconnect(self.__close_app)
        self.tout_fermer()
