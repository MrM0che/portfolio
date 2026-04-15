
from enum import Enum, auto
from typing import TYPE_CHECKING

from model.joueur_bot import joueur_bot
from model.joueur_humain import joueur_humain


if TYPE_CHECKING:
    from utiles.enum_joueur import enum_joueur


class joueur_factory():
    def __init__(self,profondeurBots:int):
        self.profondeurBots = profondeurBots
        pass

    @property
    def profondeurBot(self):
        return self.profondeurBots

    @profondeurBot.setter
    def profondeurBot(self,value:int):
        self.profondeurBots = value

    def createJoueur(self, type : joueur_factory_params, idJoueur:enum_joueur) -> joueur_bot | joueur_humain:

        match type:
            case joueur_factory_params.HUMAIN :
                return joueur_humain(idJoueur)
            case joueur_factory_params.BOT :
                return joueur_bot(idJoueur, self.profondeurBots)
        raise Exception("aucun type de joueur n'as ete crée")


class joueur_factory_params(Enum):
    HUMAIN = "humain"
    BOT = "bot"

