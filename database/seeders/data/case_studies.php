<?php

/*
 * IMPORTANT: these are illustrative CONCEPT scenarios (kind = concept), not client references.
 * They are labelled as such on the website. Replace them with real, client-approved projects (kind = project).
 */
return [
    [
        'slug' => 'concept-banking-knowledge-assistant', 'sector' => 'banking', 'division' => 'artificial-intelligence', 'visual' => 'knowledge', 'featured' => true,
        'techs' => ['claude', 'pgvector', 'laravel', 'keycloak'],
        'client' => ['fr' => 'Scénario type : banque commerciale régionale', 'en' => 'Typical scenario: regional commercial bank'],
        'title' => ['fr' => 'Assistant de connaissances pour les conseillers bancaires', 'en' => 'Knowledge assistant for bank advisors'],
        'summary' => ['fr' => 'Comment un système RAG gouverné peut donner aux conseillers un accès immédiat aux procédures et produits.', 'en' => 'How a governed RAG system can give advisors instant access to procedures and products.'],
        'challenge' => ['fr' => 'Des centaines de procédures et notes de produits mises à jour régulièrement ; les conseillers sollicitent le siège pour chaque question.', 'en' => 'Hundreds of procedures and product notes updated regularly; advisors call head office for every question.'],
        'solution' => ['fr' => 'Indexation des documents validés par la conformité, recherche hybride filtrée par habilitations, réponses citant les sources, journal d’audit et jeu de questions de référence pour l’évaluation continue.', 'en' => 'Indexing compliance-approved documents, hybrid search filtered by permissions, answers citing sources, audit log and a reference question set for continuous evaluation.'],
        'outcome' => ['fr' => 'Objectifs mesurés dans ce type de projet : temps de réponse aux clients, volume d’appels vers le siège, taux de réponses validées.', 'en' => 'Metrics tracked in this kind of project: customer response time, call volume to head office, rate of validated answers.'],
        'metrics' => ['fr' => ['Sources citées pour chaque réponse', 'Droits d’accès respectés', 'Évaluation continue'], 'en' => ['Sources cited for every answer', 'Access rights enforced', 'Continuous evaluation']],
    ],
    [
        'slug' => 'concept-insurance-claims-automation', 'sector' => 'insurance', 'division' => 'intelligent-automation', 'visual' => 'document', 'featured' => true,
        'techs' => ['claude', 'temporal', 'python', 'postgresql'],
        'client' => ['fr' => 'Scénario type : assureur dommages', 'en' => 'Typical scenario: property & casualty insurer'],
        'title' => ['fr' => 'Automatisation de la déclaration et du tri des sinistres', 'en' => 'Automating claims intake and triage'],
        'summary' => ['fr' => 'Une architecture d’automatisation intelligente pour traiter les déclarations de sinistre et leurs pièces justificatives.', 'en' => 'An intelligent automation architecture to process claims and supporting documents.'],
        'challenge' => ['fr' => 'Déclarations reçues par e-mail, WhatsApp et agence ; pièces jointes hétérogènes ; tri manuel long.', 'en' => 'Claims received via email, WhatsApp and branches; heterogeneous attachments; slow manual triage.'],
        'solution' => ['fr' => 'Collecte multicanale, extraction des informations par IA avec score de confiance, contrôle de couverture via l’API du système de gestion, routage vers le bon gestionnaire et validation humaine des cas incertains.', 'en' => 'Multichannel intake, AI extraction with confidence scores, coverage check via the policy system API, routing to the right handler and human validation of uncertain cases.'],
        'outcome' => ['fr' => 'Indicateurs suivis : délai de prise en charge, taux de dossiers complets, charge de saisie.', 'en' => 'Tracked metrics: time to acknowledgement, rate of complete files, data-entry workload.'],
        'metrics' => ['fr' => ['Humain dans la boucle', 'Piste d’audit complète', 'Multicanal'], 'en' => ['Human in the loop', 'Full audit trail', 'Multichannel']],
    ],
    [
        'slug' => 'concept-public-services-platform', 'sector' => 'government', 'division' => 'software-engineering', 'visual' => 'architecture', 'featured' => true,
        'techs' => ['laravel', 'react', 'kubernetes', 'keycloak', 'kafka'],
        'client' => ['fr' => 'Scénario type : administration publique', 'en' => 'Typical scenario: public administration'],
        'title' => ['fr' => 'Plateforme de services publics en ligne interopérable', 'en' => 'Interoperable online public services platform'],
        'summary' => ['fr' => 'Une architecture de référence pour dématérialiser des démarches administratives à l’échelle nationale.', 'en' => 'A reference architecture to digitise administrative procedures at national scale.'],
        'challenge' => ['fr' => 'Démarches papier, systèmes cloisonnés entre administrations, exigences fortes de sécurité et de souveraineté.', 'en' => 'Paper-based procedures, siloed systems between agencies, strong security and sovereignty requirements.'],
        'solution' => ['fr' => 'Portail citoyen accessible et mobile-first, identité numérique unique, bus d’échanges inter-administrations, hébergement souverain conteneurisé et supervision 24/7.', 'en' => 'Accessible, mobile-first citizen portal, single digital identity, inter-agency exchange bus, containerised sovereign hosting and 24/7 monitoring.'],
        'outcome' => ['fr' => 'Indicateurs suivis : démarches dématérialisées, délais de traitement, disponibilité du service.', 'en' => 'Tracked metrics: digitised procedures, processing times, service availability.'],
        'metrics' => ['fr' => ['Accessibilité WCAG', 'Hébergement souverain', 'Haute disponibilité'], 'en' => ['WCAG accessibility', 'Sovereign hosting', 'High availability']],
    ],
    [
        'slug' => 'concept-health-data-platform', 'sector' => 'healthcare', 'division' => 'data-engineering', 'visual' => 'pipeline', 'featured' => false,
        'techs' => ['dbt', 'airbyte', 'postgresql', 'metabase'],
        'client' => ['fr' => 'Scénario type : réseau de cliniques', 'en' => 'Typical scenario: clinic network'],
        'title' => ['fr' => 'Plateforme de données pour le pilotage d’un réseau de soins', 'en' => 'Data platform to steer a healthcare network'],
        'summary' => ['fr' => 'Centraliser les données d’activité de plusieurs établissements pour piloter capacité et stocks.', 'en' => 'Centralising activity data across facilities to manage capacity and stock.'],
        'challenge' => ['fr' => 'Chaque établissement a son propre logiciel ; les directions consolident à la main chaque mois.', 'en' => 'Each facility runs its own software; management consolidates by hand every month.'],
        'solution' => ['fr' => 'Pipelines ELT pseudonymisés, entrepôt de données, indicateurs partagés et prévision des besoins en médicaments.', 'en' => 'Pseudonymised ELT pipelines, data warehouse, shared metrics and medicine demand forecasting.'],
        'outcome' => ['fr' => 'Indicateurs suivis : fraîcheur des données, ruptures de stock, taux d’occupation.', 'en' => 'Tracked metrics: data freshness, stock-outs, occupancy rate.'],
        'metrics' => ['fr' => ['Données pseudonymisées', 'Mise à jour quotidienne', 'Prévisions'], 'en' => ['Pseudonymised data', 'Daily refresh', 'Forecasting']],
    ],
];
