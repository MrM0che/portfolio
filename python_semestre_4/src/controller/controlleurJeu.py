import os

from PyQt6.QtCore import QEventLoop, pyqtSignal, QThread
from PyQt6.QtWidgets import  QMainWindow, QTableWidgetItem, QHeaderView
from PyQt6.QtGui import QColor
from PyQt6 import uic

from model.joueur_humain import joueur_humain
from src.model.modelJeu import model_jeu
from utiles.enum_joueur import enum_joueur

from model.joueur_factory import joueur_factory_params


class controlleur_jeu(QMainWindow):

    #definition des signaux PyQt6
    signal_set_coup = pyqtSignal(int) # creation du signalpermettant à __clic_button de casser la Qloop de recupere_coup_joueur
    signal_recup_coup = pyqtSignal(joueur_humain) #signal permettant au model d'appeler recupere coup joueur
    signal_gameModelDone = pyqtSignal(str) #signal permettant au model d'indiquer au controlleur que la partie est finie en passant un message de fin


    def __init__(self, type_J1:joueur_factory_params, type_J2:joueur_factory_params, profondeur_bot1:int, profondeur_bot2:int, nom_J1:str, nom_J2:str):
        """instancie le controlleur
            La profondeur de bot1 est ignorée si j1 est humain,
            de meme pour la profondeur de bot2"""
        super().__init__()



        #connexion des signaux PyQt6 avant initialisation du model
        self.__callback_fin_partie = None #appel la fin de partie dans le main : doit etre definie ulterieurement
        self.signal_recup_coup.connect(self.recupere_coup_joueur) # transmet la methode d'appel pour obtenir le coup du joueur
        self.signal_gameModelDone.connect(self.endgame) # permet au model d'appeler la methode de fin de partie de ce controleur


        self.__model = model_jeu(type_J1, type_J2, nom_J1, nom_J2, profondeur_bot1, profondeur_bot2
                                 ,self.signal_recup_coup,self.signal_gameModelDone)

        # chargement du fichier de la vue
        dossier_courant = os.path.dirname(__file__)
        chemin_ui = os.path.join(dossier_courant, "..", "vues", "vueGrille.ui")
        chemin_ui = os.path.abspath(chemin_ui)
        uic.loadUi(chemin_ui, self)

        # resize de la grille
        self.grilleVue = self.gridView
        self.gridView.horizontalHeader().setSectionResizeMode(QHeaderView.ResizeMode.Stretch)
        self.gridView.verticalHeader().setSectionResizeMode(QHeaderView.ResizeMode.Stretch)

        # ajout de cellules colloriables dans la grille pour l'affichage des couleurs
        rows = self.gridView.rowCount()
        cols = self.gridView.columnCount()
        for r in range(rows):
            for c in range(cols):
                item = QTableWidgetItem()
                self.gridView.setItem(r, c, item)

        # ajout des appels vers la fonction clic_button pour pouvoir placer un jeton
        self.btn1.clicked.connect(self.__clic_button)
        self.btn2.clicked.connect(self.__clic_button)
        self.btn3.clicked.connect(self.__clic_button)
        self.btn4.clicked.connect(self.__clic_button)
        self.btn5.clicked.connect(self.__clic_button)
        self.btn6.clicked.connect(self.__clic_button)
        self.btn7.clicked.connect(self.__clic_button)

        # Setup du Threading standard
        self.threadModel = QThread()

        # connexion des signaux PyQt6 apres initialisation du model
        self.model.signalUpdateView.connect(self.actualiserVue) #setup du signal utilisé par le model pour appelé la vue
        self.__sig_view_updated = self.model.signalViewUpdated #signal indiquant que la vie à ete mise à jour

        # deplacement du model dans le thread dédié
        self.model.moveToThread(self.threadModel)
        self.threadModel.started.connect(self.model.start_game) #setup du signal de démarage








    @property
    def model(self):
        return self.__model

    @property
    def callback_fin_partie(self):
        return self.__callback_fin_partie

    @callback_fin_partie.setter
    def callback_fin_partie(self,methode_fin_partie):
        self.__callback_fin_partie = methode_fin_partie


    def game(self):
        """appel de debut de la partie"""
        print("Debut de partie appelé")
        self.threadModel.start() #appel de la methode game du model


    def endgame(self, message : str):
        """met fin à la partie, doit etre appelé par le model"""
        print("end game called : "+message)
        self.callback_fin_partie(self ,message)

    def actualiserVue(self,ligne : int, colonne : int,joueur : enum_joueur):
        print('update View called')
        if joueur == enum_joueur.JOUEUR_1:
            self.__color_grid(ligne, colonne, "jaune")
        else :
            self.__color_grid(ligne, colonne, "rouge")

        self.__sig_view_updated.emit()
        print('update view done')

    def __clic_button(self):
        """Recupere le numéro de la colonne choisi et l'envoie dans la boucle de récupération"""
        button_name = self.sender().objectName()
        print("button clicked : ",button_name)

        # par convention les boutons ont pour nom 'btnX' avec X le numero de la colonne.
        column_index = int(button_name[3])-1 #le premier bouteon est btn1, il faut décaller de -1
        self.signal_set_coup.emit(column_index) #appel la methode reception coup dans recupere_coup joueur en lui passant le numero de la colonne comme argument




    def recupere_coup_joueur(self, appelant : joueur_humain):
        """
                Cette méthode bloque l'exécution du code ICI,
                mais laisse l'interface réactive.
                Elle retourne la colonne choisie par le joueur quand il a cliqué.
                """
        print("recupere coup joueur called")
        loop = QEventLoop()  # declaration de la boucle

        coup_choisi = None  # definition de la variable de retour

        def reception_coup(colonne: int):  # fonction privée qui trigger la fin de la boucle
            nonlocal coup_choisi #non local force l'interpretter à chercher la variable dans le block encapsulant
            coup_choisi = colonne #sauvegarde de colonne dans le bloc de recupere_coup_joueur
            print('reception_coup called with ' , coup_choisi)
            loop.quit()  # termine la boucle

        self.signal_set_coup.connect(reception_coup)  # associe le signal à la methode reception_coup pour lui transmettre les appels
        loop.exec()  # demare la boucle, l'interface tourne mais le controlleur et le modèle sont en attente

        self.signal_set_coup.disconnect(reception_coup)  # deconnecte le signal
        print("loop : coup choisi is : ",coup_choisi)
        appelant.set_coup_user(coup_choisi)



    def __color_grid(self, ligne, colonne, couleur):
        """
          couleur: peut être 'red', 'yellow', ou 'white' (pour vide)
          """
        item = self.grilleVue.item(ligne, colonne)

        if couleur == 'rouge':
            item.setBackground(QColor("red"))
        elif couleur == 'jaune':
            item.setBackground(QColor("yellow"))
        else:  # Vide
            item.setBackground(QColor("white"))  # Ou transparent






