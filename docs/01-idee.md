# Task 1 — Idée (08:00–09:30)

**Thématique :** « حل رقمي يحسن حياة الطلبة في الحرم الجامعي » — chaque équipe choisit un problème : transport, restaurant, bibliothèque, activités, ou trouver un stage.
**Problème choisi par hacknate :** trouver un stage.

## Problème
Chaque étudiant doit trouver un stage pour valider sa formation, mais les offres circulent dans des groupes WhatsApp et les CV papier se perdent. Aucun suivi : l'étudiant ne sait pas si sa candidature a été vue, les entreprises reçoivent des messages non structurés, et les deadlines passent sans rappel.

## Utilisateurs cibles
- **Étudiant** : cherche un stage, postule, suit ses candidatures.
- **Entreprise** : publie des offres, reçoit et trie les candidatures.
- **Administration de l'école** : supervise les offres et les placements.

## Solution proposée
**Stage Finder** — une plateforme où les entreprises publient leurs offres de stage, les étudiants postulent en un clic avec leur profil, et chaque candidature est suivie par statut : envoyée → vue → entretien → acceptée/refusée. L'étudiant voit ses deadlines, l'entreprise voit ses candidats par offre.

## Fonctionnalités du MVP
- [ ] Authentification (étudiant / entreprise)
- [ ] CRUD des offres de stage (titre, domaine, ville, durée, compétences, deadline)
- [ ] Profil étudiant (formation, compétences, lien CV)
- [ ] Candidature en un clic
- [ ] Suivi de statut des candidatures (envoyée / vue / entretien / acceptée / refusée)
- [ ] Recherche et filtres (domaine, ville)
- [ ] Tableau de bord étudiant : mes candidatures, deadlines proches
- [ ] Tableau de bord entreprise : candidatures par offre, changement de statut

## Hors périmètre
Pas de messagerie interne, pas de paiement, pas de matching IA en v1. Stack : Laravel + Blade + SQLite, démontrable hors ligne le jour du hackathon.
