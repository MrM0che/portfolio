from src.utiles.enum_joueur import enum_joueur


class grille:
    LIGNES_TABLEAU = 6
    COLONNES_TABLEAU = 7
    CARACTERE_DEFAUT = '.'
    MAX_TOUR = 42

    tableau = []

    def __init__(self):
        self.tableau = [[self.CARACTERE_DEFAUT for _ in range(self.COLONNES_TABLEAU)] for _ in range(self.LIGNES_TABLEAU)]
        self.__hauteurs = [5] * 7
        self.__tour = 0

        self.sauvegarde = {}


    def affichage(self):
        print(' ')
        for ligne in self.tableau:
            print(ligne)


    def getHauteur(self, colonne):
        return self.__hauteurs[colonne]
    
    @property
    def tour(self):
        return self.__tour

    def ajout_jeton(self, colonne:int, joueur:enum_joueur):
        """Place le jeton et retourne la ligne ou il a ete place"""
        if colonne > self.COLONNES_TABLEAU-1 or colonne < 0:
            return False

        ligne = self.__hauteurs[colonne]
        if ligne < 0:
            return None


        self.tableau[ligne][colonne] = joueur.value
        self.__hauteurs[colonne] -= 1
        self.__tour += 1

        return ligne

    def quatre_aligne(self,ligne,colonne, horizontal, vertical, jeton_pose):
        aligne = 1
        ligne_check = ligne + horizontal
        colonne_check = colonne + vertical

        while aligne < 4 and 0 <= ligne_check < self.LIGNES_TABLEAU and 0 <= colonne_check < self.COLONNES_TABLEAU:
            if self.tableau[ligne_check][colonne_check] == jeton_pose:
                aligne += 1
                ligne_check += horizontal
                colonne_check += vertical
            else:
                break

        ligne_check = ligne - horizontal
        colonne_check = colonne - vertical
        while aligne < 4 and 0 <= ligne_check < self.LIGNES_TABLEAU and 0 <= colonne_check < self.COLONNES_TABLEAU:
            if self.tableau[ligne_check][colonne_check] == jeton_pose:
                aligne += 1
                ligne_check -= horizontal
                colonne_check -= vertical
            else:
                break


        if aligne >= 4:
            return True
        else:
            return False

    def est_fini (self,ligne,colonne,joueur:enum_joueur):
        """Verifie si joueur a gagne en foction des cordonées d'un de ces jetons"""

        fini = self.quatre_aligne(ligne, colonne, -1, -1, joueur.value)
        if not fini:
            fini = self.quatre_aligne(ligne, colonne, -1, 0, joueur.value)
        if not fini:
            fini = self.quatre_aligne(ligne, colonne, 0, -1, joueur.value)
        if not fini:
            fini = self.quatre_aligne(ligne, colonne, -1, 1, joueur.value)

        return fini



    def enlever_jeton(self,colonne):
        if colonne >= self.COLONNES_TABLEAU or colonne < 0:
            return False

        self.__hauteurs[colonne] += 1
        ligne = self.__hauteurs[colonne]
        self.tableau[ligne][colonne] = self.CARACTERE_DEFAUT
        self.__tour -= 1
        return True

    def get_value(self):
        tuples = [0] * 6
        for index, sous_tableau in enumerate(self.tableau):
            tuples[index] = tuple(sous_tableau)
        tuple_chercher = tuple(tuples)
        return self.sauvegarde.get(tuple_chercher)

    def set_value(self,value):
        tuples = [0] * 6
        for index, ligne in enumerate(self.tableau):
            tuples[index] = tuple(ligne)
        tuple_chercher = tuple(tuples)
        self.sauvegarde[tuple_chercher] = value

    def vide(self):
        self.sauvegarde = {}