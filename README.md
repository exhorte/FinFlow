# 💰 FinFlow
### Système de Gestion de Microfinance

![Laravel 12](https://img.shields.io/badge/Laravel-12.0-FF2D20?style=for-the-badge&logo=laravel)
![PHP 8.2](https://img.shields.io/badge/PHP-8.2-777BB4?style=for-the-badge&logo=php)
![Bootstrap 5.3](https://img.shields.io/badge/Bootstrap-5.3-7952B3?style=for-the-badge&logo=bootstrap)
![MySQL](https://img.shields.io/badge/MySQL-00758F?style=for-the-badge&logo=mysql)
![License MIT](https://img.shields.io/badge/License-MIT-4caf50?style=for-the-badge)
![Status](https://img.shields.io/badge/Status-En_développement-orange?style=for-the-badge)

---

**FinFlow** est une solution moderne de gestion de microfinance conçue pour automatiser le cycle de vie du crédit et le suivi des membres. Elle offre une plateforme centralisée pour les institutions financières souhaitant digitaliser leurs processus métier.

---

## 📊 Aperçu

<p align="center">
  <img src="screenshots/dash_admin.png" alt="Tableau de bord FinFlow" width="850"/>
  <br>
  <em>Figure 1 : Interface du Tableau de Bord Administrateur — Vue analytique en temps réel.</em>
</p>

---

## ✨ Fonctionnalités

| 🏦 Finance | 👥 Gestion | 📊 Analytics |
| :--- | :--- | :--- |
| ✅ Cycle de vie prêt (Demande → Soldé) | ✅ CRM Membres (CRUD + photo) | ✅ Dashboard temps réel (Chart.js 4.4.3) |
| ✅ Amortissement linéaire & dégressif | ✅ 3 rôles : Admin / Agent / Membre | ✅ Graphiques décaissements (6 mois) |
| ✅ Génération automatique d'échéancier | ✅ Catalogue produits configurable | ✅ Répartition des statuts (doughnut) |
| ✅ Calcul PAR-30 / PAR-60 / PAR-90 | ✅ Workflow d'approbation multi-étapes | ✅ Rapports portefeuille & impayés |
| ✅ Détection automatique des retards | ✅ Gestion utilisateurs & permissions | ✅ KPIs par agent de crédit |
| ✅ Reçus de remboursement imprimables | ✅ Traçabilité complète des transactions | ✅ Export et impression des rapports |

---

## 📸 Captures d'écran

### 🔐 Authentification
<p align="center">
  <img src="screenshots/login.png" width="800" alt="Login"/>
  <br><em>Page de connexion sécurisée</em>
</p>

### 🏠 Accueil
<p align="center">
  <img src="screenshots/home.png" width="800" alt="Home"/>
  <br><em>Page d'accueil publique FinFlow</em>
</p>

### 📊 Tableaux de Bord
<p align="center">
  <img src="screenshots/dash_admin.png" width="800" alt="Dash Admin"/>
  <br><em>Dashboard Administrateur — Vue portefeuille complète</em>
</p>
<p align="center">
  <img src="screenshots/dash_agent.png" width="800" alt="Dash Agent"/>
  <br><em>Dashboard Agent de Crédit — Suivi terrain</em>
</p>
<p align="center">
  <img src="screenshots/dash_membre.png" width="800" alt="Dash Membre"/>
  <br><em>Espace Membre — Consultation personnelle</em>
</p>

### 💼 Modules Métier
<p align="center">
  <img src="screenshots/product_page.png" width="800" alt="Produits"/>
  <br><em>Catalogue des Produits Financiers avec simulateur</em>
</p>
<p align="center">
  <img src="screenshots/user_page.png" width="800" alt="Users"/>
  <br><em>Gestion des Utilisateurs et Rôles</em>
</p>
<p align="center">
  <img src="screenshots/rapport_page.png" width="800" alt="Rapports"/>
  <br><em>Rapports et Indicateurs PAR</em>
</p>

---

## 🛠️ Stack Technique

| Catégorie | Technologie | Version |
| :--- | :--- | :--- |
| **Backend** | Laravel | ^12.0 |
| **Backend** | PHP | ^8.2 |
| **BDD** | MySQL / MariaDB | 8.x |
| **Frontend** | Bootstrap | 5.3.3 |
| **Frontend** | Bootstrap Icons | 1.11.3 |
| **Frontend** | Chart.js | 4.4.3 |
| **Build** | Vite | 7.x |
| **Dates** | Carbon (fr_FR) | Intégré |

---

## 🚀 Installation

### Prérequis
*   PHP >= 8.2
*   Composer
*   MySQL / MariaDB
*   Node.js >= 18.x

### Étapes

1. **Cloner le projet**
   ```bash
   git clone https://github.com/votre-username/FinFlow.git
   cd FinFlow
   ```

2. **Installer les dépendances**
   ```bash
   composer install
   npm install
   ```

3. **Configuration**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```
   *Editez le fichier `.env` avec vos informations de connexion à la base de données.*

4. **Base de données**
   ```bash
   php artisan migrate --seed
   php artisan storage:link
   ```

5. **Lancer l'application**
   ```bash
   php artisan serve
   # Dans un autre terminal
   npm run dev
   ```
   👉 Ouvrez : **http://localhost:8000**

---

## 🔑 Comptes de Test

| Rôle | Email | Mot de passe | Accès |
| :--- | :--- | :--- | :--- |
| 👑 **Administrateur** | `admin@finflow.com` | `password` | Accès total |
| 🧑‍💼 **Agent 1** | `agent1@finflow.com` | `password` | Membres + Prêts |
| 🧑‍💼 **Agent 2** | `agent2@finflow.com` | `password` | Membres + Prêts |
| 🧑‍💼 **Agent 3** | `agent3@finflow.com` | `password` | Membres + Prêts |
| 👤 **Membre** | `membre1@finflow.com` | `password` | Espace personnel |

> [!WARNING]
> Ces comptes sont destinés uniquement à l'environnement de développement. Changez tous les mots de passe en production.

---

## 👥 Rôles et Permissions

| Module | 👑 Admin | 🧑‍💼 Agent | 👤 Membre |
| :--- | :---: | :---: | :---: |
| Tableau de bord | ✅ Complet | ✅ KPIs généraux | ✅ Personnel |
| Membres | ✅ CRUD complet | ✅ Créer / Éditer | ❌ |
| Prêts — Demande | ✅ | ✅ | ❌ |
| Prêts — Approbation | ✅ Exclusif | ❌ | ❌ |
| Prêts — Décaissement | ✅ Exclusif | ❌ | ❌ |
| Remboursements | ✅ | ✅ Saisie | ❌ |
| Produits financiers | ✅ Exclusif | 👁️ Lecture | ❌ |
| Utilisateurs | ✅ Exclusif | ❌ | ❌ |
| Rapports | ✅ Exclusif | ❌ | ❌ |

---

## 🔄 Workflow du Cycle de Vie d'un Prêt

```text
  📝 Demande
      ↓
  🔍 En Instruction    (L'agent vérifie le dossier)
      ↓
  ✅ Approuvé          (L'administrateur valide + fixe le montant)
      ↓
  💸 Décaissé          (L'administrateur confirme + génère l'échéancier)
      ↓
  🔄 En Cours          (Remboursements mensuels par le membre)
      ↓
  ✔️  Soldé             (Toutes les échéances sont payées à 100%)
```

**États alternatifs :**
*   ❌ **Rejeté** : Option disponible avant le décaissement.
*   ⚠️ **En Retard** : Détecté automatiquement par le système chaque jour à 08h00.

---

## ⚙️ Commandes Artisan

| Commande | Description |
| :--- | :--- |
| `php artisan migrate --seed` | Initialise la BDD avec les données de test |
| `php artisan finflow:detecter-retards` | Scanne les échéances et bascule les prêts en retard |
| `php artisan schedule:run` | Exécute les tâches planifiées manuellement |
| `php artisan storage:link` | Crée le lien symbolique pour les uploads |
| `php artisan test` | Lance la suite de tests automatisés |

### ⏰ Planificateur (Scheduler)
Pour activer la détection automatique des retards en production, configurez cette tâche Cron sur votre serveur :
```bash
* * * * * cd /chemin/vers/FinFlow && php artisan schedule:run >> /dev/null 2>&1
```

---

## 📁 Structure du Projet

```text
FinFlow/
├── app/
│   ├── Console/Commands/      # Commandes personnalisées (DetecterRetards)
│   ├── Http/Controllers/      # Logique des modules (Membres, Prêts, etc.)
│   ├── Models/                # Schémas Eloquent (Pret, Echeance, Membre)
│   └── Services/              # Services financiers (LoanService)
├── database/
│   ├── migrations/            # Structure de la base de données
│   └── seeders/               # Données de test réalistes
├── resources/
│   ├── views/                 # Interfaces Blade (Bootstrap 5)
│   └── js/app.js              # Entrée Vite / Chart.js
├── routes/
│   ├── web.php                # Définition des accès et permissions
│   └── console.php            # Configuration du scheduler
└── tests/Feature/             # Tests automatisés du moteur de prêt
```

---

<p align="center">
  Développé par <strong>Exhorte BABOKA MBOUMBA</strong><br>
  <em>Étudiant L3 Génie Logiciel</em>
</p>
