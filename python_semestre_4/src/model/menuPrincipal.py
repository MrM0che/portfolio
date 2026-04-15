import sys
import os
from PyQt6 import uic
from PyQt6.QtWidgets import QMainWindow

# Assure-toi que cet import fonctionne selon ta structure de dossiers
from model.joueur_factory import joueur_factory_params


class MenuPrincipal(QMainWindow):
    def __init__(self, callback_lancement):
        """
        :param callback_lancement: La fonction à appeler quand on clique sur 'Lancer'
                                   (cette fonction viendra du main.py)
        """
        super().__init__()
        self.callback_lancement = callback_lancement

        # --- Chargement du XML ---
        dossier_courant = os.path.dirname(__file__)
        # Adapte le chemin ici selon ta structure réelle
        chemin_ui = os.path.join(dossier_courant, "..", "vues", "MenuPrincipal.ui")
        chemin_ui = os.path.abspath(chemin_ui)

        try:
            uic.loadUi(chemin_ui, self)
        except FileNotFoundError:
            print(f"ERREUR : Fichier UI introuvable à : {chemin_ui}")
            sys.exit(1)

        # Connexion du bouton
        self.lancerPartie.clicked.connect(self.traiter_clic)

    def traiter_clic(self):
        """Récupère les données, les convertit et appelle le Main"""

        # --- JOUEUR 1 ---
        txt_j1 = self.choixAffrontement.currentText()
        prof_j1 = self.spinBox.value() if txt_j1 == "Robot" else 0

        # Conversion String -> Enum
        type_j1 = joueur_factory_params.HUMAIN if txt_j1 == "Humain" else joueur_factory_params.BOT

        #nom J1
        nom_J1 = self.firstPlayerNameInput.text()
        if nom_J1 == "": nom_J1 = "J1"

        # --- JOUEUR 2 ---
        txt_j2 = self.choixAffrontement_2.currentText()
        prof_j2 = self.spinBox_2.value() if txt_j2 == "Robot" else 0

        type_j2 = joueur_factory_params.HUMAIN if txt_j2 == "Humain" else joueur_factory_params.BOT

        # nom J2
        nom_J2 = self.secondPlayerNameInput.text()
        if nom_J2 == "": nom_J2 = "J2"

        # On déclenche la fonction reçue depuis le Main
        self.callback_lancement(type_j1, type_j2, prof_j1, prof_j2,nom_J1, nom_J2)