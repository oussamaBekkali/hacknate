---
marp: true
theme: default
paginate: true
style: |
  section { background: #F6EFE3; color: #1C1A16; font-family: system-ui, sans-serif; padding: 80px 112px; }
  h1 { font-size: 72px; text-transform: uppercase; color: #0B3D2E; line-height: 1.05; }
  h2 { font-size: 56px; text-transform: uppercase; color: #0B3D2E; }
  p, li { font-size: 30px; line-height: 1.5; }
  strong { color: #C8502E; }
  section.lead { background: #0B3D2E; color: #F6EFE3; }
  section.lead h1 { color: #F6EFE3; font-size: 110px; }
  table { font-size: 26px; }
---

<!-- _class: lead -->

# StageLink.

Équipe **hacknate** — SOLIWAYS Hackathon
15 avril 2027, SOLICODE Tanger

---

## Le problème

1. Les CV se perdent dans les groupes WhatsApp
2. Aucun suivi : envoyée ? vue ? refusée ?
3. Les deadlines passent sans rappel

---

## La solution

L'entreprise publie. L'étudiant postule en un clic. Tout est suivi.

**Envoyée → Vue → Entretien → Acceptée / Refusée**

---

## Conception DB

| Table | Rôle |
|---|---|
| users | étudiant / entreprise / admin |
| offers | offres de stage, deadline, statut |
| applications | candidatures + statut, unique par offre |

Laravel + Blade + SQLite

---

## Le mur des offres

Recherche et filtres par domaine et ville.
Détail de l'offre, candidature en un clic.
Espace étudiant : suivi visuel. Espace entreprise : tri des candidats.

Mockup : `docs/03-mockup/index.html` (données d'exemple)

---

## MVP — Task 5

- Authentification avec rôles
- CRUD des offres
- Candidature unique, suivi de statut
- Tableaux de bord étudiant et entreprise

Hors périmètre : messagerie, paiement, matching IA

---

<!-- _class: lead -->

# Merci.

Questions ?
