# le deal. — Site de l’agence

Agence d’ingénierie numérique, d’intelligence artificielle et d’innovation technologique.
*AI-native digital engineering & innovation agency — African roots, global ambitions.*

Application **Laravel 13** (PHP 8.3), **Tailwind CSS v4** (Vite), SQLite par défaut. Site bilingue **FR / EN** et administration intégrée.

## Démarrage

```bash
composer install
cp .env.example .env && php artisan key:generate
touch database/database.sqlite
php artisan migrate --seed      # crée le compte admin + tout le catalogue FR/EN
npm install && npm run build    # ou `npm run dev` pendant le développement
php artisan serve               # http://localhost:8000
```

Administration : `http://localhost:8000/admin` avec `ADMIN_EMAIL` / `ADMIN_PASSWORD` du fichier `.env`
(**changez le mot de passe par défaut avant toute mise en ligne**). Coordonnées publiques : `AGENCY_EMAIL`, `AGENCY_PHONE`.

Tests : `php artisan test`

## Pages publiques

| URL (`/fr/…` ou `/en/…`) | Contenu |
|---|---|
| `/` | Accueil : positionnement, « Au-delà du développement logiciel », 8 divisions, IA & systèmes intelligents (8 maquettes), rôle de l’ingénieur, méthode, secteurs, réalisations, insights |
| `/services`, `/services/{division}` | Catalogue des 8 divisions, services et expertises |
| `/ai-innovation` | 8 offres IA : problème → solution → technologies → valeur → démarche ; RAG, multi-agents |
| `/engineering` | 8 capacités d’ingénierie, propriétés d’architecture, diagrammes de référence, technologies |
| `/industries` | 9 secteurs cibles |
| `/portfolio`, `/insights`, `/about`, `/contact` | Études, articles, à propos, formulaire de contact |

SEO : balises title/description, canonical, `hreflang` FR/EN/x-default, Open Graph, JSON-LD (Organization, Service, Article), `/sitemap.xml`, `/robots.txt`.

## Architecture

```
app/
  Models/Concerns/HasTranslations.php   colonnes JSON {"fr": …, "en": …}, lecture selon la langue courante
  Models/                               Division, Service, Capability, Technology, Sector,
                                        CaseStudy, AiSolution, Article, ContactRequest
  Admin/Field.php, Admin/Resource.php   description déclarative des formulaires d’administration
  Admin/Resources/*Resource.php         une classe par entité gérée
  Http/Controllers/Admin/ResourceController.php   CRUD générique pour toutes les entités
  Http/Middleware/SetLocale.php         préfixe {locale} des URLs
config/admin.php                        liste des entités administrables
database/seeders/data/*.php             contenu initial FR/EN (divisions, services, offres…)
lang/{fr,en}/site.php                   textes de l’interface (mêmes clés dans les deux langues)
resources/views/components/visual/      diagrammes : architecture, agents, RAG, pipeline, cloud, sécurité
resources/views/components/mockup/      maquettes d’interfaces IA (marquées « démonstration conceptuelle »)
```

**Ajouter une entité administrable** : créer le modèle (hériter de `ContentModel`, déclarer `$translatable`),
la migration, une classe `app/Admin/Resources/XxxResource.php` qui liste ses champs, puis l’enregistrer dans `config/admin.php`.

Les champs traduisibles obligatoires doivent être remplis **en français et en anglais** : la validation le garantit, ce qui garde les deux versions cohérentes.

## Contenus à remplacer avant la mise en ligne

- **Réalisations** : 4 projets réels (`kind = project`) : Scolia, YOSEFA, Taxi Manager et KA-I CONGO, rédigés à partir des dépôts sources, sans métriques inventées. Ajoutez les captures ou chiffres validés par les clients via l’admin. Un projet de type `concept` resterait affiché comme « scénario illustratif ».
  Ajoutez vos réalisations réelles avec le type « Projet client » uniquement avec l’accord du client.
- Les maquettes IA sont des démonstrations conceptuelles, signalées sur le site.
