from enum import Enum, auto

class enum_joueur(Enum):
    """Definie le joueur 1 et 2 avec leur jeuton en memoire"""
    JOUEUR_1 = 'X'
    JOUEUR_2 = 'O'

    def getPlayerNumber(joueur: enum_joueur) -> int:
        """Renvoie le nombre de l'autre joueur"""
        if joueur == enum_joueur.JOUEUR_1:
            return 1
        else:
            return 2


    def getOppositeEnum(joueur:enum_joueur)->enum_joueur:
        """Renvoie l'id de l'autre joueur"""
        if joueur == enum_joueur.JOUEUR_1:
            return enum_joueur.JOUEUR_2
        else:
            return enum_joueur.JOUEUR_1


