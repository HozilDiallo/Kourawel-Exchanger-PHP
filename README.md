# CAHIER DE CHARGE
## Plateforme de Transfert d'Argent International - Kourawel Exchanger

---

## 1. RÉSUMÉ EXÉCUTIF

**Nom du projet :** Kourawel Exchanger  
**Type :** Plateforme Web de Transfert d'Argent International (Remittance)  
**Objectif :** Fournir une solution de transfert d'argent sécurisée, rapide et accessible entre pays africains et autres zones géographiques

---

## 2. CONTEXTE ET OBJECTIFS

### 2.1 Contexte
Kourawel Exchanger est une plateforme numérique permettant aux utilisateurs d'effectuer des transferts d'argent internationaux de manière simple, sécurisée et à moindres frais.

### 2.2 Objectifs Principaux
- ✅ Faciliter les transferts d'argent internationaux
- ✅ Offrir des taux de change compétitifs et transparents
- ✅ Fournir plusieurs méthodes de paiement
- ✅ Assurer la sécurité des transactions
- ✅ Proposer une interface utilisateur intuitive
- ✅ Permettre la gestion administrative des transactions

---

## 3. DESCRIPTION GÉNÉRALE DE LA SOLUTION


---

## 4. FONCTIONNALITÉS DÉTAILLÉES

### 4.1 Module AUTHENTIFICATION

#### 4.1.1 Inscription Utilisateur
- **Fonctionnalité :** Création d'un compte utilisateur
- **Paramètres requis :**
  - Nom et Prénom
  - Email
  - Mot de passe (chiffré avec bcrypt)
  - Numéro de téléphone
  - Pays de résidence
  - Code pays
  - Acceptation des conditions générales
- **Processus :** 
  - Validation des données
  - Création du compte dans Supabase
  - Envoi d'email de confirmation
  - Attribution du rôle "user" par défaut

#### 4.1.2 Connexion
- **Méthode :** Email + Mot de passe
- **Authentification :** JWT (JSON Web Tokens)
- **Processus :**
  - Validation des identifiants
  - Génération du token JWT
  - Stockage sécurisé du token
  - Redirection vers le dashboard

#### 4.1.3 Mot de Passe Oublié
- **Flux :**
  - Saisie de l'email
  - Envoi d'un lien de réinitialisation
  - Vérification du lien
  - Création d'un nouveau mot de passe

#### 4.1.4 Vérification OTP
- **Processus :**
  - Génération d'un code OTP (One Time Password)
  - Envoi via SMS via Twilio
  - Validation du code saisi
  - Durée de validité limitée

#### 4.1.5 Gestion du Profil Utilisateur
- **Informations modifiables :**
  - Nom et Prénom
  - Pays de résidence
  - Numéro de téléphone
  - Photo de profil
  - Email (avec re-vérification)

### 4.2 Module TRANSFERT D'ARGENT

#### 4.2.1 Initiation d'un Transfert
- **Étapes :**
  1. Sélection du pays destinataire
  2. Saisie du numéro de téléphone du destinataire
  3. Saisie du nom du destinataire
  4. Choix du montant
  5. Sélection de la méthode de paiement
  6. Confirmation de la transaction

- **Données de la Transaction :**
  - ID utilisateur (expéditeur)
  - Pays de l'expéditeur
  - Pays du destinataire
  - Numéro de téléphone du destinataire
  - Montant en devise locale
  - Devise locale
  - Montant en USD
  - Frais de transaction
  - Méthode de paiement

#### 4.2.2 Méthodes de Paiement Supportées
1. **Mobile Money**
   - Fournisseurs : Orange Money, MTN Money, Vodafone Cash, etc.
   - Intégration avec APIs des fournisseurs

2. **Carte de Crédit**
   - Processus de paiement sécurisé
   - Intégration avec gateway de paiement

3. **Transfert Bancaire**
   - Coordonnées bancaires du destinataire
   - Numéro de compte
   - Code SWIFT/IBAN

#### 4.2.3 Taux de Change
- **Fonctionnalité :** Récupération des taux de change en temps réel
- **Stockage :** Base de données Supabase
- **Mise à jour :** Automatique via webhooks ou cron jobs
- **Format :** Devise locale → USD

#### 4.2.4 Calcul des Frais
- **Composantes :**
  - Frais de plateforme (%)
  - Frais de transfert (montant fixe ou %)
  - Frais du fournisseur de paiement
- **Transparence :** Affichage détaillé avant confirmation

#### 4.2.5 Statuts de Transaction
- `pending` : En attente de traitement
- `confirmed` : Confirmée par le système
- `completed` : Complétée avec succès
- `failed` : Échouée
- `cancelled` : Annulée par l'utilisateur

### 4.3 Module PAIEMENT

#### 4.3.1 Simulation API de Paiement
- **Fonctionnalité :** Simulation du traitement de paiement (pour développement)
- **Délai de simulation :** 1.5 secondes
- **Réponse :** Succès avec ID de transaction unique

#### 4.3.2 Traitement Réel des Paiements
- **Intégration :** APIs externes des fournisseurs
- **Validation :**
  - Vérification du montant
  - Vérification de la devise
  - Vérification du pays

#### 4.3.3 Webhooks de Notification
- **Source :** Supabase
- **Événements :**
  - Nouvelle transaction créée
  - Statut de transaction mis à jour
  - Confirmation de paiement
### 4.4 Module DASHBOARD UTILISATEUR

#### 4.4.1 Vue d'ensemble (Home)
- **Affichages :**
  - Solde ou dernières transactions
  - Taux de change actuels
  - Actions rapides (Nouveau transfert, Consulter l'historique)

#### 4.4.2 Historique des Transactions
- **Informations affichées :**
  - Date/Heure de la transaction
  - Destinataire (nom, pays)
  - Montant envoyé et reçu
  - Statut
  - Frais appliqués
- **Filtres :**
  - Par date
  - Par statut
  - Par montant
  - Par pays destinataire
- **Export :** Génération de rapports en PDF

#### 4.4.3 Profil Utilisateur
- **Affichages :**
  - Informations personnelles
  - Données de vérification
  - Méthodes de paiement enregistrées
- **Actions :**
  - Modification des informations
  - Réinitialisation du mot de passe
  - Suppression du compte

#### 4.4.4 Détail d'une Transaction
- **Informations :**
  - Identifiant unique de transaction
  - Données de l'expéditeur
  - Données du destinataire
  - Montants (devise locale et USD)
  - Frais détaillés
  - Statut et dates
  - Reçu/Justificatif

### 4.5 Module DASHBOARD ADMINISTRATEUR

#### 4.5.1 Gestion des Transactions
- **Vue :** Liste de toutes les transactions
- **Informations :**
  - ID transaction
  - Expéditeur
  - Destinataire
  - Montant
  - Statut
  - Date/Heure
- **Actions :**
  - Filtrage avancé
  - Recherche par ID/Email
  - Modification du statut
  - Validation/Confirmation des transactions
  - Génération de rapports

#### 4.5.2 Gestion des Utilisateurs
- **Fonctionnalités :**
  - Consultation de tous les utilisateurs
  - Recherche et filtrage
  - Visualisation des détails du profil
  - Changement de rôle (user/admin)
  - Suspension/Désactivation de compte
  - Historique d'activité

#### 4.5.3 Gestion des Taux de Change
- **Actions :**
  - Consultation des taux actuels
  - Mise à jour manuelle des taux
  - Historique des modifications
  - Import/Export des taux
  - Paramétrage des marges appliquées

#### 4.5.4 Gestion des Frais
- **Configuration :**
  - Frais de plateforme
  - Frais par méthode de paiement
  - Frais par corridor géographique
- **Visualisation :**
  - Frais perçus
  - Revenus générés

#### 4.5.5 Tableau de Bord (Analytics)
- **Métriques :**
  - Nombre de transactions
  - Volume total transféré
  - Montant moyen par transaction
  - Nombre d'utilisateurs actifs
  - Statut des transactions
  - Performance par corridor
- **Graphiques :** Charts.js pour la visualisation

#### 4.5.6 Gestion des Paramètres Système
- **Options configurables :**
  - Taux d'échange
  - Frais de transaction
  - Limites de transfert
  - Pays supportés
  - Fournisseurs de paiement actifs
  - Durée de validité des OTP
