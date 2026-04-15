from typing import TYPE_CHECKING

from model.interfacejoueur import interface_joueur
from ia.minMax import MinMax
from utiles.enum_joueur import enum_joueur
if TYPE_CHECKING:
    from controller.controlleurJeu import controlleur_jeu


class joueur_bot(interface_joueur):


    def __init__(self, idJoueur: enum_joueur, profondeur : int):
        super().__init__(idJoueur)
        self.intelligence = MinMax(profondeur,self.idJoueur)

    def jouerUnCoup(self):
        colonne_joue = self.intelligence.calcul_coup(self.model.grille)
        ligne_joue = self.model.grille.ajout_jeton(colonne_joue, self.idJoueur)
        self.model.grille.affichage()  # debug
        return [ligne_joue,colonne_joue]

