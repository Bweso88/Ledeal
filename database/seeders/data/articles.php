<?php

return [
    [
        'slug' => 'engineer-role-ai-era', 'category' => 'engineering', 'reading_time' => 6, 'days_ago' => 3,
        'title' => ['fr' => 'Le rôle de l’ingénieur évolue : il ne disparaît pas', 'en' => 'The engineer’s role is evolving, not disappearing'],
        'excerpt' => ['fr' => 'L’IA accélère l’implémentation. L’expertise d’ingénierie garantit que le résultat est fiable, sécurisé et aligné sur les objectifs métier.', 'en' => 'AI accelerates implementation. Engineering expertise ensures the result is reliable, secure and aligned with business goals.'],
        'body' => [
            'fr' => "Les assistants de code génèrent aujourd’hui des fonctions entières en quelques secondes. Faut-il en conclure que les développeurs deviennent inutiles ? Notre conviction est inverse : **la valeur se déplace**.\n\n## Ce que l’IA accélère\n\n- l’écriture de code standard et des tests de base ;\n- l’exploration de bibliothèques et d’API ;\n- la documentation et la migration de code.\n\n## Ce qui reste une responsabilité d’ingénieur\n\n- comprendre un besoin métier ambigu et le traduire en exigences ;\n- concevoir une architecture qui tiendra dix ans ;\n- revoir et valider le code généré, notamment sa sécurité ;\n- garantir la performance, la qualité et l’exploitabilité en production ;\n- **assumer les décisions techniques**.\n\n## Notre modèle\n\nNous combinons expertise humaine, IA, méthodes d’ingénierie et compréhension métier. L’IA est un multiplicateur ; l’ingénieur reste responsable du résultat.",
            'en' => "Coding assistants now generate entire functions in seconds. Does that make developers obsolete? We believe the opposite: **value is shifting**.\n\n## What AI accelerates\n\n- writing boilerplate code and basic tests;\n- exploring libraries and APIs;\n- documentation and code migration.\n\n## What remains an engineering responsibility\n\n- understanding an ambiguous business need and turning it into requirements;\n- designing an architecture that will last ten years;\n- reviewing and validating generated code, especially its security;\n- guaranteeing performance, quality and operability in production;\n- **taking ownership of technical decisions**.\n\n## Our model\n\nWe combine human expertise, AI, engineering methods and business understanding. AI is a multiplier; the engineer remains accountable for the result.",
        ],
    ],
    [
        'slug' => 'rag-five-architecture-decisions', 'category' => 'ai', 'reading_time' => 8, 'days_ago' => 12,
        'title' => ['fr' => 'RAG en entreprise : cinq décisions d’architecture qui font la différence', 'en' => 'Enterprise RAG: five architecture decisions that make the difference'],
        'excerpt' => ['fr' => 'Découpage, recherche hybride, droits d’accès, évaluation, fraîcheur : ce qui sépare une démo d’un système en production.', 'en' => 'Chunking, hybrid search, access rights, evaluation, freshness: what separates a demo from a production system.'],
        'body' => [
            'fr' => "Un prototype RAG se construit en une journée. Un système fiable, utilisé chaque jour par des centaines de collaborateurs, demande des choix d’architecture précis.\n\n1. **Le découpage des documents** : respecter la structure (titres, articles, tableaux) plutôt que couper tous les N caractères.\n2. **La recherche hybride** : combiner recherche vectorielle et lexicale, puis re-classer.\n3. **Les droits d’accès** : filtrer avant la génération, jamais après.\n4. **L’évaluation** : un jeu de questions de référence, mesuré à chaque changement.\n5. **La fraîcheur** : un pipeline d’ingestion incrémental et la suppression des documents obsolètes.\n\nChacune de ces décisions relève de l’ingénierie, pas du choix du modèle.",
            'en' => "A RAG prototype can be built in a day. A reliable system used daily by hundreds of people requires precise architecture choices.\n\n1. **Document chunking**: respect structure (headings, articles, tables) rather than cutting every N characters.\n2. **Hybrid search**: combine vector and keyword search, then re-rank.\n3. **Access rights**: filter before generation, never after.\n4. **Evaluation**: a reference question set, measured on every change.\n5. **Freshness**: an incremental ingestion pipeline and removal of outdated documents.\n\nEach of these decisions is an engineering matter, not a model choice.",
        ],
    ],
    [
        'slug' => 'ai-governance-starter', 'category' => 'security', 'reading_time' => 5, 'days_ago' => 25,
        'title' => ['fr' => 'Gouvernance de l’IA : par où commencer ?', 'en' => 'AI governance: where to start?'],
        'excerpt' => ['fr' => 'Registre des usages, classification des risques, garde-fous techniques : un cadre pragmatique pour les institutions financières et publiques.', 'en' => 'Use-case register, risk classification, technical guardrails: a pragmatic framework for financial and public institutions.'],
        'body' => [
            'fr' => "La gouvernance de l’IA n’est pas un frein : c’est la condition pour passer de l’expérimentation à la production.\n\n## Trois premières étapes\n\n- **Inventorier** les usages existants, y compris les outils grand public utilisés par les équipes.\n- **Classer** chaque usage selon son niveau de risque : données manipulées, impact des erreurs, autonomie.\n- **Contrôler** : garde-fous techniques, supervision humaine proportionnée, journalisation et tests réguliers.\n\nLes référentiels comme le NIST AI RMF ou l’OWASP Top 10 for LLM offrent une base solide à adapter à votre contexte réglementaire.",
            'en' => "AI governance is not a brake: it is the prerequisite for moving from experimentation to production.\n\n## Three first steps\n\n- **Inventory** existing uses, including consumer tools used by teams.\n- **Classify** each use by risk level: data handled, impact of errors, autonomy.\n- **Control**: technical guardrails, proportionate human oversight, logging and regular testing.\n\nFrameworks such as the NIST AI RMF or the OWASP Top 10 for LLM provide a solid base to adapt to your regulatory context.",
        ],
    ],
];
