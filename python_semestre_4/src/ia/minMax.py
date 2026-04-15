from random import random

from utiles.enum_joueur import enum_joueur


class MinMax:
    depth = 0
    SCORE_VICTOIRE = 10000
    SCORE_DEFAITE = -10000
    OFFSET_BORNE = 100000

    def __init__ (self,depth:int,idBot:enum_joueur):
        if depth > 42:
            depth = 42
        elif depth < 0:
            depth = 0
        self.depth = depth
        self.myId = idBot
        self.opponentId = enum_joueur.getOppositeEnum(self.myId)
        print("id : "+str(self.myId.value)+" opposant : "+str(self.opponentId.value))

    def calcul_coup(self, grille):
        coup = self.reflexion(grille)
        return coup


    def reflexion(self, grille):
        if self.depth == 0:
            colonne = int(random() * 7)
            while grille.ajout_jeton(colonne, self.myId) is None:
                grille.enlever_jeton(colonne)
                colonne = int(random() * 7)
            grille.enlever_jeton(colonne)
            return colonne
        colonnes_a_regarder = [3,2,4,1,5,0,6]
        values = [0] * 7
        alpha = -999999
        beta = 999999
        for i in colonnes_a_regarder :
            values[i] = self.__reflexion_plus(grille, self.depth - 1, i, self.myId, alpha, beta)
            if values[i] is not None:
                alpha = max(alpha, values[i])
        grille.vide()
        coup = 0
        coup_val = 2 * self.SCORE_DEFAITE
        print(values)
        for index, val in enumerate(values):
            if val is not None and val > coup_val or (val == coup_val and abs(3-index) < abs(3-coup)):
                coup = index
                coup_val = val
        return coup

    def __reflexion_plus(self, grille, actual_depth, colonne, ia, alpha, beta):
        colonnes_a_regarder = [3,2,4,1,5,0,6]

        # Si la grille est pleine (42 coup jouer) alors il y a match nul
        if grille.tour == 42:
            return 0

        # On joue un coup fictif afin de simuler le résultat
        ligne = grille.ajout_jeton(colonne, ia)

        # Si la colonne de la grille est pleine alors le coup est impossible
        if ligne is None:
            return None

        valeur_grille = grille.get_value()
        if valeur_grille is not None:
            if valeur_grille > 50000:
                value = valeur_grille - self.OFFSET_BORNE
                alpha = max(alpha, value)
            elif valeur_grille < -50000:
                value = valeur_grille + self.OFFSET_BORNE
                beta = min(beta, value)
            else:
                grille.enlever_jeton(colonne)
                return valeur_grille

            if alpha >= beta:
                grille.enlever_jeton(colonne)
                return valeur_grille - self.OFFSET_BORNE if valeur_grille > 50000 else valeur_grille + self.OFFSET_BORNE

        if grille.est_fini(ligne, colonne, ia):
            if ia == self.myId:
                grille.set_value(self.SCORE_VICTOIRE + actual_depth)
                grille.enlever_jeton(colonne)
                return self.SCORE_VICTOIRE + actual_depth
            else:
                grille.set_value(self.SCORE_DEFAITE - actual_depth)
                grille.enlever_jeton(colonne)
                return self.SCORE_DEFAITE - actual_depth


        # Quand on atteint la profondeur max, on appelle l'heuristique afin de calculer le score
        if actual_depth == 0:
            score = self.score_position(grille,self.myId)
            grille.set_value(score)
            grille.enlever_jeton(colonne)
            return score

        prochain_joueur = enum_joueur.getOppositeEnum(ia)

        # Si le prochain joueur est l'ia (ici nous), il faut récupérer le MAX
        if prochain_joueur == self.myId :
            value = -999999 # L'objectif est de maximiser donc on part de -infini
            for i in colonnes_a_regarder:
                new_value = self.__reflexion_plus(grille,actual_depth - 1, i, prochain_joueur, alpha, beta)
                if new_value is not None :
                    value = max(value, new_value)
                    if value >= beta:
                        grille.set_value(value + self.OFFSET_BORNE)
                        grille.enlever_jeton(colonne)
                        return value
                    alpha = max(alpha, value)
        else :
            # Le prochain joueur est l'adversaire
            value = 999999 # l'objectif est de minimiser donc on part de +infini
            for i in colonnes_a_regarder:
                new_value = self.__reflexion_plus(grille, actual_depth - 1, i, prochain_joueur, alpha, beta)
                if new_value is not None:
                    value = min(value, new_value)
                    if value <= alpha:
                        grille.set_value(value - self.OFFSET_BORNE)
                        grille.enlever_jeton(colonne)
                        return value
                    beta = min(beta, value)
        grille.set_value(value)
        grille.enlever_jeton(colonne)
        return value


    def evaluer_fenetre(self, fenetre, piece_act, piece_adv):
        score = 0

        nb_piece = fenetre.count(piece_act)
        nb_adv = fenetre.count(piece_adv)
        nb_vide = fenetre.count(".") #TODO voir pour char defaut

        # Attaque
        if nb_piece == 3 and nb_vide == 1:
            # si il y a 3 jeton aligné avec la possibilité d'ajouter un autre jeton pour en aligné 4
            # alors c'est un bon coup offensif que l'on va évaluer à 5
            score += 5
        elif nb_piece == 2 and nb_vide == 2:
            # si il y a 2 jeton aligné avec la possibilité d'ajouter 2 autres jetons pour en aligné 4
            # alors c'est un coup offensif correct que l'on va évaluer à 2
            score += 2

        # Défense
        if nb_adv == 3 and nb_vide == 1:
            # si l'adversaire a 3 jeton aligné avec la possibilité d'ajouter un autre jeton pour en aligné 4
            # alors la situation est mauvaise, et on considère qu'il vaut mieux défendre qu'attaquer
            score -= 100

        return score

    def score_position(self, grille, piece):
        score = 0

        piece_adv = enum_joueur.getOppositeEnum(piece).value
        piece_act = piece.value

        colonne_centre = [ligne[3] for ligne in grille.tableau]
        nb_centre_ia = colonne_centre.count(piece_act)
        nb_centre_adv = colonne_centre.count(piece_adv)
        score += (nb_centre_ia - nb_centre_adv) * 3

        for lignes_tab in grille.tableau:
            for c in range(grille.COLONNES_TABLEAU - 3):
                fenetre = lignes_tab[c:c + 4]
                score += self.evaluer_fenetre(fenetre, piece_act, piece_adv)

        for c in range(grille.COLONNES_TABLEAU):
            col_tab = [grille.tableau[r][c] for r in range(grille.LIGNES_TABLEAU)]
            for r in range(grille.LIGNES_TABLEAU - 3):
                fenetre = col_tab[r:r + 4]
                score += self.evaluer_fenetre(fenetre, piece_act, piece_adv)

        for r in range(grille.LIGNES_TABLEAU - 3):
            for c in range(grille.COLONNES_TABLEAU - 3):
                fenetre = [grille.tableau[r + i][c + i] for i in range(4)]
                score += self.evaluer_fenetre(fenetre, piece_act, piece_adv)

        for r in range(grille.LIGNES_TABLEAU - 3):
            for c in range(grille.COLONNES_TABLEAU - 3):
                fenetre = [grille.tableau[r + 3 - i][c + i] for i in range(4)]
                score += self.evaluer_fenetre(fenetre, piece_act, piece_adv)

        return score