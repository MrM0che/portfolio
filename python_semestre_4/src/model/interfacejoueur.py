from abc import ABC,abstractmethod


from utiles.enum_joueur import enum_joueur
from typing import TYPE_CHECKING

#utile si les classes sont utilisé uniquement en tant que paramettre de methode afin d'eviter les dépendances circulaires
if TYPE_CHECKING:
    from controller.controlleurJeu import controlleur_jeu
    from model.modelJeu import model_jeu


class interface_joueur(ABC):

    def __init__(self, idJoueur:enum_joueur):
        self.__idJoueur = idJoueur
        self.__name = "Joueur_"+str(enum_joueur.getPlayerNumber(idJoueur))
        self.__model = None


    @property
    def name(self) -> str:
        return self.__name

    @name.setter
    def name(self, nom:str):
        if nom != "":
            self.__name = nom


    @property
    def model(self):
        return self.__model

    @model.setter
    def model(self, modelJeu:model_jeu):
        self.__model = modelJeu


    @property
    def idJoueur(self)->enum_joueur:
        return self.__idJoueur

    @abstractmethod
    def jouerUnCoup(self) -> list:
        """Jouer un coup dans grille et renvoyer la liste [ligne,colonne] du jeton placé"""
        pass
