# Task 2 — Conception DB

## Schéma
```mermaid
erDiagram
    users ||--o{ offers : "publie (entreprise)"
    users ||--o{ applications : "postule (étudiant)"
    offers ||--o{ applications : "reçoit"
    users {
        bigint id PK
        string name
        string email UK
        string password
        enum role "student | company | admin"
        string formation "étudiant"
        string skills "étudiant"
        string cv_url "étudiant"
        string company_name "entreprise"
        string city
        timestamps created_at_updated_at
    }
    offers {
        bigint id PK
        bigint company_id FK "users.id"
        string title
        text description
        string domain "dev, design, marketing..."
        string city
        string duration "ex: 2 mois"
        string skills_required
        date deadline
        enum status "open | closed"
        timestamps created_at_updated_at
    }
    applications {
        bigint id PK
        bigint offer_id FK "offers.id"
        bigint student_id FK "users.id"
        enum status "sent | seen | interview | accepted | refused"
        text message "optionnel"
        timestamps created_at_updated_at
    }
```

## Tables
| Table | Champs principaux | Relations |
|---|---|---|
| users | id, name, email, password, role (student/company/admin), formation, skills, cv_url, company_name, city | publie des offers (entreprise), postule via applications (étudiant) |
| offers | id, company_id, title, description, domain, city, duration, skills_required, deadline, status (open/closed) | appartient à une entreprise, reçoit des applications |
| applications | id, offer_id, student_id, status (sent/seen/interview/accepted/refused), message | lie un étudiant à une offre ; unique (offer_id, student_id) |

## Règles métier
- Un étudiant ne peut postuler qu'une fois par offre : contrainte unique `(offer_id, student_id)`.
- Seule l'entreprise propriétaire d'une offre peut changer le statut de ses candidatures.
- Une offre `closed` ou dont la deadline est passée n'accepte plus de candidatures.
- Le rôle `admin` supervise offres et placements (lecture).

## Choix techniques
Laravel + Blade + SQLite : zéro configuration, démontrable hors ligne le jour du hackathon, migrations versionnées dans le repo. Une seule table `users` avec `role` plutôt que des tables séparées étudiant/entreprise : auth Laravel native, moins de jointures, suffisant pour le MVP. Les compétences sont stockées en texte libre en v1 (pas de table pivot skills) pour aller vite ; normalisation possible après le hackathon.
