## 📋 Description
Exercice pratique complet Symfony démontrant :
1. **Système de panier e-commerce avec promotions** (montant fixe & pourcentage)
2. **Système d'envoi d'emails multi-expéditeurs** (newsletter, inscription, erreurs)

## 🚀 Démo en ligne
- **Application** : http://localhost:8000 (si exécuté localement)
- **Profiler Symfony** : http://localhost:8000/_profiler

## 🎯 Fonctionnalités

### 📦 Partie 1 : Panier avec promotions
- ✅ Calcul de promotions (montant fixe et pourcentage)
- ✅ Services séparés (SOLID principles)
- ✅ Injection de dépendances avec autowiring
- ✅ Tests unitaires TDD (Test Driven Development)
- ✅ Architecture propre : Handler, Persister, Promotion services

### 📧 Partie 2 : Système d'envoi d'emails
- ✅ 3 types d'emails : Newsletter, Inscription, Erreurs système
- ✅ 3 expéditeurs différents configurés
- ✅ Utilisation de `#[MapRequestPayload]` avec Serializer
- ✅ Templates Twig avec Bootstrap 5
- ✅ Formulaire d'inscription fonctionnel

## 🗺️ Navigation de l'application

### 🌐 Pages principales
| Page | URL | Description |
|------|-----|-------------|
| **Accueil** | http://localhost:8000/ | Page d'accueil |
| **Newsletter** | http://localhost:8000/newsletter | Formulaire d'inscription newsletter |
| **Inscription** | http://localhost:8000/register-form | Formulaire d'inscription utilisateur |
| **Test Panier** | http://localhost:8000/cart/test | Test du système de promotions |
| **Simulation Erreur** | http://localhost:8000/simulate-error | Test d'envoi d'email d'erreur |

### 🔧 Outils de développement
| Outil | URL | Description |
|-------|-----|-------------|
| **Profiler Symfony** | http://localhost:8000/_profiler | Analyse complète de l'application |
| **Logs** | `tail -f var/log/dev.log` | Logs en temps réel |
| **Tests unitaires** | `./bin/phpunit tests/` | Exécution des tests |

## 📊 Routes disponibles

### 🔄 Routes GET
