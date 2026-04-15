# SAE-A.01 — Développement d'une application MinMax

Ce projet utilise plusieurs dépendances nécessaires à son fonctionnement, elles sont indiquées dans `requirements.txt`. Nous avons mis en place une procédure d'installation rapide décrite ci-dessous

### Lancement rapide (recommandé)

1. Double-cliquer sur `installer.bat` — installe tout automatiquement
2. Double-cliquer sur `run.bat` — lance le programme

> Python doit être installé sur le PC. Si ce n'est pas le cas : https://www.python.org/downloads/  
> ⚠️ Cocher **"Add Python to PATH"** lors de l'installation.

---

### Installation manuelle

Si vous préférez gérer l'installation vous-même :

**Prérequis :** Python 3.10 ou supérieur

```bash
pip install PyQt6==6.10.2
```

Ou pour installer toutes les dépendances exactes :

```bash
pip install -r requirements.txt
```

Puis lancer le programme :

```bash
python src/main.py
```

#### Dépendances

| Package | Version |
|---|---|
| PyQt6 | 6.10.2 |
| PyQt6-Qt6 | 6.10.2 |
| PyQt6-sip | 13.11.1 |
| print | 1.3.0 |