import sys
from PyQt6.QtWidgets import QApplication

# Tes imports
from controller.controlleurJeu import controlleur_jeu
from controller.controlleurFinDePartie import controlleur_fin_de_partie
from model.menuPrincipal import MenuPrincipal  # On importe la classe qu'on vient de créer


class Main:
    def __init__(self):
        self.app = QApplication(sys.argv)
        self.menu = None
        self.jeu_ctrl = None
        self.fin_ctrl = None
        print("init-done")

    def run(self):
        """Démarre l'application et le menu"""
        print("method run called")

        # On crée le menu en lui donnant notre fonction 'lancer_jeu'
        self.menu = MenuPrincipal(self.lancer_jeu)
        self.menu.show()
        print("Menu Showed")

        # Boucle principale PyQt
        sys.exit(self.app.exec())

    def lancer_jeu(self, type_j1, type_j2, prof_j1, prof_j2,nom_J1,nom_J2):
        """
        Cette méthode est passée au Menu. Le Menu l'appelle quand l'utilisateur est prêt.
        """
        print(f"Lancement : J1={type_j1}({prof_j1}) vs J2={type_j2}({prof_j2})")

        # 1. On ferme le menu
        if self.menu:
            self.menu.close()

        # 2. On instancie le contrôleur du jeu
        self.jeu_ctrl = controlleur_jeu(type_j1, type_j2, prof_j1, prof_j2,nom_J1,nom_J2)
        self.jeu_ctrl.callback_fin_partie = self.lancer_fin_de_partie
        print("ctrl instanciated")

        # 3. On affiche la fenêtre de jeu
        # (Adapte selon si controlleur_jeu est une Window ou contient une Window)
        self.jeu_ctrl.show()
        print("Game Window Showed")

        # 4. On lance la logique du jeu
        self.jeu_ctrl.game()
        print("Game Logic Started")

    def lancer_fin_de_partie(self, vueParent, message:str):
        print("Lancer fin")

        # fermeture de la fenetre de jeu
        #if self.jeu_ctrl:
            #self.jeu_ctrl.close()

        self.fin_ctrl = controlleur_fin_de_partie(vueParent, message, self.tout_fermer)
        print("ctrl de fin instanciated")

        self.fin_ctrl.show()
        print("Game Window Showed")

    def tout_fermer(self):
        if self.menu:
            self.menu.close()
        if self.jeu_ctrl:
            self.jeu_ctrl.close()
        if self.fin_ctrl:
            self.fin_ctrl.close()




if __name__ == "__main__":
    print("main execution")
    app_orchestrator = Main()
    app_orchestrator.run()