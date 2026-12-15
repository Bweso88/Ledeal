<?php

/*
 * The eight business divisions and their services.
 * Service tuples: [slug, icon, name FR, name EN, summary FR, summary EN, featured?]
 */

return [
    [
        'slug' => 'software-engineering', 'number' => 1, 'icon' => 'code_blocks', 'accent' => 'sky',
        'name' => ['fr' => 'Ingénierie logicielle & produits numériques', 'en' => 'Software Engineering & Digital Products'],
        'tagline' => ['fr' => 'Des produits robustes, conçus pour durer et évoluer.', 'en' => 'Robust products, built to last and evolve.'],
        'summary' => [
            'fr' => 'Applications web, mobiles, SaaS et logiciels d’entreprise conçus avec une architecture solide, des tests automatisés et une vraie culture produit.',
            'en' => 'Web, mobile, SaaS and enterprise software designed with sound architecture, automated testing and a genuine product culture.',
        ],
        'description' => [
            'fr' => 'Nos ingénieurs ne se contentent pas d’écrire du code : ils comprennent vos processus métier, conçoivent l’architecture, choisissent les technologies adaptées et orchestrent des workflows de développement assistés par l’IA. Chaque ligne générée ou écrite est revue, testée et maintenue par des ingénieurs responsables de la qualité en production.',
            'en' => 'Our engineers do more than write code: they understand your business processes, design the architecture, select the right technologies and orchestrate AI-assisted development workflows. Every line, written or generated, is reviewed, tested and maintained by engineers accountable for production quality.',
        ],
        'expertise' => [
            'fr' => ['Ingénierie full-stack', 'Architecture logicielle', 'Architecture de solutions', 'Ingénierie backend', 'Ingénierie frontend', 'Ingénierie mobile', 'Architecture de bases de données'],
            'en' => ['Full-Stack Engineering', 'Software Architecture', 'Solution Architecture', 'Backend Engineering', 'Frontend Engineering', 'Mobile Engineering', 'Database Architecture'],
        ],
        'services' => [
            ['custom-web-applications', 'web', 'Applications web sur mesure', 'Custom Web Application Development', 'Portails, plateformes métiers et back-offices performants, accessibles et sécurisés.', 'High-performance, accessible and secure portals, business platforms and back-offices.', true],
            ['mobile-applications', 'smartphone', 'Applications mobiles', 'Mobile Application Development', 'Applications iOS et Android natives ou cross-platform, pensées pour les usages réels.', 'Native or cross-platform iOS and Android apps designed for real-world usage.', true],
            ['enterprise-software', 'corporate_fare', 'Logiciels d’entreprise', 'Enterprise Software Engineering', 'Systèmes critiques intégrés à votre SI, avec traçabilité, rôles et conformité.', 'Mission-critical systems integrated with your IT, with traceability, roles and compliance.', false],
            ['saas-platforms', 'cloud_circle', 'Plateformes SaaS', 'SaaS Platform Development', 'Architecture multi-tenant, facturation, observabilité et montée en charge.', 'Multi-tenant architecture, billing, observability and scalability.', true],
            ['e-commerce', 'shopping_cart', 'Solutions e-commerce', 'E-commerce Solutions', 'Boutiques et marketplaces connectées aux paiements locaux et internationaux.', 'Stores and marketplaces connected to local and international payment providers.', false],
            ['api-development', 'api', 'Développement d’API', 'API Development', 'API REST et GraphQL documentées, versionnées, sécurisées et testées.', 'Documented, versioned, secured and tested REST and GraphQL APIs.', false],
            ['microservices', 'account_tree', 'Architecture microservices', 'Microservices Architecture', 'Découpage par domaines, communication événementielle et déploiements indépendants.', 'Domain-driven decomposition, event-driven communication and independent deployments.', false],
            ['legacy-modernization', 'restart_alt', 'Modernisation d’applications', 'Legacy Application Modernization', 'Migration progressive des systèmes historiques sans interrompre l’activité.', 'Progressive migration of legacy systems without disrupting operations.', false],
            ['product-engineering', 'deployed_code', 'Product engineering', 'Product Engineering', 'Du MVP à la plateforme à l’échelle, avec des métriques produit claires.', 'From MVP to platform at scale, guided by clear product metrics.', false],
        ],
    ],
    [
        'slug' => 'artificial-intelligence', 'number' => 2, 'icon' => 'neurology', 'accent' => 'vermilion',
        'name' => ['fr' => 'Intelligence artificielle & IA générative', 'en' => 'Artificial Intelligence & Generative AI'],
        'tagline' => ['fr' => 'Transformer les capacités de l’IA en applications métier utiles.', 'en' => 'Turning AI capabilities into useful business applications.'],
        'summary' => [
            'fr' => 'Assistants, agents, systèmes RAG et intégration de LLM, conçus pour résoudre des problèmes métier mesurables — bien au-delà d’un simple chatbot.',
            'en' => 'Assistants, agents, RAG systems and LLM integration designed to solve measurable business problems — far beyond a simple chatbot.',
        ],
        'description' => [
            'fr' => 'Nous concevons des systèmes d’IA intégrés à vos données, vos outils et vos processus. Chaque solution est évaluée, sécurisée et gouvernée : jeux de tests, garde-fous, traçabilité des sources et supervision humaine sur les décisions sensibles.',
            'en' => 'We design AI systems integrated with your data, tools and processes. Every solution is evaluated, secured and governed: test sets, guardrails, source traceability and human oversight on sensitive decisions.',
        ],
        'expertise' => [
            'fr' => ['Ingénierie IA', 'Ingénierie LLM', 'Architecture d’agents IA', 'Ingénierie RAG', 'Machine learning', 'Intégration IA', 'Évaluation et optimisation de l’IA', 'Gouvernance de l’IA'],
            'en' => ['AI Engineering', 'LLM Engineering', 'AI Agent Architecture', 'RAG Engineering', 'Machine Learning', 'AI Integration', 'AI Evaluation and Optimization', 'AI Governance'],
        ],
        'services' => [
            ['generative-ai-solutions', 'auto_awesome', 'Solutions d’IA générative', 'Generative AI Solutions', 'Génération, synthèse et transformation de contenus métier, sous contrôle.', 'Controlled generation, summarisation and transformation of business content.', true],
            ['custom-ai-assistants', 'support_agent', 'Assistants IA sur mesure', 'Custom AI Assistants', 'Assistants connectés à vos systèmes, avec rôles, mémoire et traçabilité.', 'Assistants connected to your systems, with roles, memory and traceability.', true],
            ['ai-chatbots', 'forum', 'Chatbots IA', 'AI Chatbots', 'Service client multilingue avec escalade vers un conseiller humain.', 'Multilingual customer service with escalation to a human advisor.', false],
            ['ai-agents', 'smart_toy', 'Développement d’agents IA', 'AI Agents Development', 'Agents capables de planifier, d’utiliser des outils et d’exécuter des tâches.', 'Agents that plan, use tools and carry out tasks.', true],
            ['multi-agent-systems', 'hub', 'Systèmes multi-agents', 'Multi-Agent Systems', 'Agents spécialisés coordonnés, avec revue et validation humaine.', 'Coordinated specialised agents, with review and human validation.', false],
            ['rag', 'travel_explore', 'Génération augmentée par la recherche (RAG)', 'Retrieval-Augmented Generation (RAG)', 'Réponses fondées sur vos documents, avec citations vérifiables.', 'Answers grounded in your documents, with verifiable citations.', true],
            ['knowledge-assistants', 'menu_book', 'Assistants de connaissances d’entreprise', 'Enterprise Knowledge Assistants', 'Le savoir de l’organisation accessible en langage naturel, selon les droits.', 'Organisational knowledge available in natural language, permission-aware.', false],
            ['llm-integration', 'integration_instructions', 'Intégration de LLM', 'Large Language Model Integration', 'Intégration des modèles de langage dans vos applications existantes.', 'Integrating language models into your existing applications.', false],
            ['ai-business-applications', 'insights', 'Applications métier augmentées par l’IA', 'AI-powered Business Applications', 'Des fonctionnalités IA au cœur de vos outils quotidiens.', 'AI features at the heart of your everyday tools.', false],
            ['ai-strategy', 'strategy', 'Stratégie et conseil IA', 'AI Strategy and Consulting', 'Identifier les cas d’usage à fort ROI et construire la feuille de route.', 'Identify high-ROI use cases and build the roadmap.', false],
            ['ai-workflow-orchestration', 'schema', 'Orchestration de workflows IA', 'AI Workflow Orchestration', 'Chaînes de traitement IA fiables, observables et rejouables.', 'Reliable, observable and replayable AI processing chains.', false],
        ],
    ],
    [
        'slug' => 'data-engineering', 'number' => 3, 'icon' => 'database', 'accent' => 'amber',
        'name' => ['fr' => 'Ingénierie des données & business intelligence', 'en' => 'Data Engineering & Business Intelligence'],
        'tagline' => ['fr' => 'Des données fiables pour des décisions éclairées.', 'en' => 'Reliable data for informed decisions.'],
        'summary' => [
            'fr' => 'Pipelines, entrepôts de données, tableaux de bord et analyses prédictives : la fondation indispensable de toute stratégie IA.',
            'en' => 'Pipelines, data warehouses, dashboards and predictive analytics: the essential foundation of any AI strategy.',
        ],
        'description' => [
            'fr' => 'Une IA n’est jamais meilleure que les données qui l’alimentent. Nous unifions vos sources, fiabilisons la qualité, documentons les définitions métier et mettons les indicateurs entre les mains des décideurs.',
            'en' => 'AI is never better than the data that feeds it. We unify your sources, ensure quality, document business definitions and put metrics in the hands of decision-makers.',
        ],
        'expertise' => [
            'fr' => ['Ingénierie des données', 'Architecture des données', 'Analytics engineering', 'Business intelligence', 'Data science', 'Ingénierie des bases de données'],
            'en' => ['Data Engineering', 'Data Architecture', 'Analytics Engineering', 'Business Intelligence', 'Data Science', 'Database Engineering'],
        ],
        'services' => [
            ['data-engineering-service', 'conversion_path', 'Ingénierie des données', 'Data Engineering', 'Conception et industrialisation de vos flux de données.', 'Designing and industrialising your data flows.', true],
            ['data-integration', 'merge', 'Intégration de données', 'Data Integration', 'Connexion des ERP, CRM, core banking et sources externes.', 'Connecting ERP, CRM, core banking and external sources.', false],
            ['etl-elt', 'swap_horiz', 'Pipelines ETL / ELT', 'ETL / ELT Pipelines', 'Chargements planifiés ou temps réel, testés et monitorés.', 'Scheduled or real-time loads, tested and monitored.', false],
            ['data-warehousing', 'warehouse', 'Entrepôts de données', 'Data Warehousing', 'Modélisation analytique et entrepôts cloud performants.', 'Analytical modelling and high-performance cloud warehouses.', false],
            ['business-intelligence', 'monitoring', 'Business intelligence', 'Business Intelligence', 'Indicateurs partagés et définitions métier uniques.', 'Shared metrics and single business definitions.', true],
            ['dashboards', 'dashboard', 'Tableaux de bord interactifs', 'Interactive Dashboards', 'Pilotage opérationnel et exécutif en temps réel.', 'Real-time operational and executive steering.', false],
            ['predictive-analytics', 'query_stats', 'Analyses prédictives', 'Predictive Analytics', 'Prévision de la demande, du risque et de l’attrition.', 'Forecasting demand, risk and churn.', true],
            ['data-quality', 'verified', 'Gestion de la qualité des données', 'Data Quality Management', 'Contrôles automatisés, alertes et correction à la source.', 'Automated checks, alerts and correction at the source.', false],
            ['data-governance', 'policy', 'Gouvernance des données', 'Data Governance', 'Catalogue, lignage, propriété et conformité des données.', 'Data catalogue, lineage, ownership and compliance.', false],
            ['data-visualization', 'bar_chart', 'Visualisation de données', 'Data Visualization', 'Des visualisations claires qui racontent ce qui compte.', 'Clear visualisations that tell what matters.', false],
        ],
    ],
    [
        'slug' => 'cybersecurity', 'number' => 4, 'icon' => 'shield_lock', 'accent' => 'emerald',
        'name' => ['fr' => 'Cybersécurité & confiance numérique', 'en' => 'Cybersecurity & Digital Trust'],
        'tagline' => ['fr' => 'La sécurité comme propriété de conception, pas comme option.', 'en' => 'Security as a design property, not an option.'],
        'summary' => [
            'fr' => 'Audits, architecture de sécurité, DevSecOps, gestion des identités et évaluation de la sécurité des systèmes d’IA.',
            'en' => 'Audits, security architecture, DevSecOps, identity management and security assessment of AI systems.',
        ],
        'description' => [
            'fr' => 'Banques, assurances, administrations : nos clients exigent un niveau de confiance élevé. Nous intégrons la sécurité dès la conception, l’automatisons dans les pipelines et la vérifions en continu — y compris face aux nouveaux risques introduits par l’IA générative.',
            'en' => 'Banks, insurers, public institutions: our clients demand a high level of trust. We embed security from design, automate it in pipelines and verify it continuously — including against the new risks introduced by generative AI.',
        ],
        'expertise' => [
            'fr' => ['Ingénierie cybersécurité', 'Sécurité applicative', 'Architecture de sécurité', 'DevSecOps', 'Gouvernance de la sécurité'],
            'en' => ['Cybersecurity Engineering', 'Application Security', 'Security Architecture', 'DevSecOps', 'Security Governance'],
        ],
        'services' => [
            ['application-security', 'security', 'Sécurité applicative', 'Application Security', 'Revue de code, tests d’intrusion applicatifs et remédiation.', 'Code review, application penetration testing and remediation.', true],
            ['security-audits', 'fact_check', 'Audits de cybersécurité', 'Cybersecurity Audits', 'Évaluation de la posture et plan d’action priorisé.', 'Posture assessment and prioritised action plan.', true],
            ['security-architecture', 'architecture', 'Architecture de sécurité', 'Security Architecture', 'Zero trust, segmentation et défense en profondeur.', 'Zero trust, segmentation and defence in depth.', false],
            ['secure-development', 'lock', 'Développement sécurisé', 'Secure Software Development', 'Pratiques OWASP intégrées à chaque sprint.', 'OWASP practices built into every sprint.', false],
            ['devsecops', 'sync_lock', 'DevSecOps', 'DevSecOps', 'Analyses SAST, DAST et dépendances automatisées en CI/CD.', 'Automated SAST, DAST and dependency scanning in CI/CD.', false],
            ['iam', 'badge', 'Gestion des identités et des accès', 'Identity and Access Management', 'SSO, MFA, gestion des rôles et des privilèges.', 'SSO, MFA, role and privilege management.', false],
            ['cloud-security', 'cloud_lock', 'Sécurité du cloud', 'Cloud Security', 'Configuration sécurisée et conformité des environnements cloud.', 'Secure configuration and compliance of cloud environments.', false],
            ['data-protection', 'encrypted', 'Protection des données', 'Data Protection', 'Chiffrement, minimisation et conformité réglementaire.', 'Encryption, minimisation and regulatory compliance.', false],
            ['security-monitoring', 'radar', 'Surveillance de la sécurité', 'Security Monitoring', 'Détection, alertes et réponse aux incidents.', 'Detection, alerting and incident response.', false],
            ['ai-security-assessment', 'gpp_maybe', 'Évaluation de la sécurité de l’IA', 'AI Security Assessment', 'Injection de prompt, fuite de données et robustesse des modèles.', 'Prompt injection, data leakage and model robustness.', true],
        ],
    ],
    [
        'slug' => 'cloud-devops', 'number' => 5, 'icon' => 'cloud', 'accent' => 'indigo',
        'name' => ['fr' => 'Cloud, DevOps & platform engineering', 'en' => 'Cloud, DevOps & Platform Engineering'],
        'tagline' => ['fr' => 'Des plateformes fiables, automatisées et observables.', 'en' => 'Reliable, automated and observable platforms.'],
        'summary' => [
            'fr' => 'Architecture cloud, migration, infrastructure as code, CI/CD, conteneurisation et haute disponibilité.',
            'en' => 'Cloud architecture, migration, infrastructure as code, CI/CD, containerisation and high availability.',
        ],
        'description' => [
            'fr' => 'Nous construisons des plateformes qui permettent à vos équipes de livrer souvent et sans risque : environnements reproductibles, déploiements automatisés, supervision et plans de reprise testés.',
            'en' => 'We build platforms that let your teams ship often and safely: reproducible environments, automated deployments, monitoring and tested recovery plans.',
        ],
        'expertise' => [
            'fr' => ['Ingénierie cloud', 'Ingénierie DevOps', 'Platform engineering', 'Site Reliability Engineering', 'Architecture cloud', 'Automatisation de l’infrastructure'],
            'en' => ['Cloud Engineering', 'DevOps Engineering', 'Platform Engineering', 'Site Reliability Engineering', 'Cloud Architecture', 'Infrastructure Automation'],
        ],
        'services' => [
            ['cloud-architecture', 'cloud', 'Architecture d’infrastructure cloud', 'Cloud Infrastructure Architecture', 'Architectures AWS, Azure ou GCP alignées sur vos contraintes.', 'AWS, Azure or GCP architectures aligned with your constraints.', true],
            ['cloud-migration', 'cloud_upload', 'Migration vers le cloud', 'Cloud Migration', 'Migration planifiée, par vagues, avec retour arrière maîtrisé.', 'Planned migration in waves, with controlled rollback.', false],
            ['infrastructure-automation', 'precision_manufacturing', 'Automatisation de l’infrastructure', 'Infrastructure Automation', 'Provisionnement et configuration entièrement automatisés.', 'Fully automated provisioning and configuration.', false],
            ['ci-cd', 'all_inclusive', 'Mise en place CI/CD', 'CI/CD Implementation', 'Pipelines de build, test et déploiement continus.', 'Continuous build, test and deployment pipelines.', true],
            ['containerization', 'inventory_2', 'Conteneurisation', 'Containerization', 'Docker et Kubernetes pour des déploiements portables.', 'Docker and Kubernetes for portable deployments.', false],
            ['infrastructure-as-code', 'terminal', 'Infrastructure as Code', 'Infrastructure as Code', 'Terraform et GitOps : l’infrastructure versionnée et revue.', 'Terraform and GitOps: versioned and reviewed infrastructure.', false],
            ['application-monitoring', 'monitor_heart', 'Supervision applicative', 'Application Monitoring', 'Logs, métriques et traces corrélés, alertes utiles.', 'Correlated logs, metrics and traces, actionable alerts.', false],
            ['high-availability', 'dns', 'Architecture haute disponibilité', 'High Availability Architecture', 'Redondance multi-zones et tolérance aux pannes.', 'Multi-zone redundancy and fault tolerance.', false],
            ['backup-disaster-recovery', 'backup', 'Sauvegarde et reprise après sinistre', 'Backup and Disaster Recovery', 'Objectifs RPO/RTO définis et testés régulièrement.', 'Defined RPO/RTO objectives, regularly tested.', false],
            ['managed-cloud', 'support', 'Infrastructure cloud managée', 'Managed Cloud Infrastructure', 'Exploitation, mises à jour et optimisation des coûts.', 'Operations, updates and cost optimisation.', false],
        ],
    ],
    [
        'slug' => 'intelligent-automation', 'number' => 6, 'icon' => 'bolt', 'accent' => 'sky',
        'name' => ['fr' => 'Automatisation intelligente & opérations numériques', 'en' => 'Intelligent Automation & Digital Operations'],
        'tagline' => ['fr' => 'Libérer vos équipes des tâches répétitives.', 'en' => 'Freeing your teams from repetitive work.'],
        'summary' => [
            'fr' => 'Automatisation des processus, traitement intelligent des documents, intégration multi-systèmes et reporting automatisé.',
            'en' => 'Process automation, intelligent document processing, multi-system integration and automated reporting.',
        ],
        'description' => [
            'fr' => 'Nous cartographions vos processus, identifions les étapes à automatiser et combinons API, règles métier et IA pour réduire les délais et les erreurs, tout en gardant l’humain dans la boucle pour les exceptions.',
            'en' => 'We map your processes, identify steps to automate and combine APIs, business rules and AI to reduce lead times and errors, while keeping humans in the loop for exceptions.',
        ],
        'expertise' => [
            'fr' => ['Ingénierie de l’automatisation', 'Automatisation par l’IA', 'Architecture de workflows', 'Ingénierie de l’intégration'],
            'en' => ['Automation Engineering', 'AI Automation', 'Workflow Architecture', 'Integration Engineering'],
        ],
        'services' => [
            ['business-process-automation', 'settings_suggest', 'Automatisation des processus métier', 'Business Process Automation', 'Workflows numériques de bout en bout, mesurés et traçables.', 'End-to-end digital workflows, measured and traceable.', true],
            ['ai-workflow-automation', 'auto_mode', 'Automatisation de workflows par l’IA', 'AI-powered Workflow Automation', 'Classification, extraction et routage intelligents.', 'Intelligent classification, extraction and routing.', true],
            ['intelligent-document-processing', 'document_scanner', 'Traitement intelligent des documents', 'Intelligent Document Processing', 'Factures, contrats, formulaires : extraction et validation.', 'Invoices, contracts, forms: extraction and validation.', true],
            ['api-automation', 'api', 'Automatisation par API', 'API-based Automation', 'Échanges automatisés entre vos applications.', 'Automated exchanges between your applications.', false],
            ['rpa', 'robot_2', 'Automatisation robotisée des processus', 'Robotic Process Automation', 'Robots logiciels pour les systèmes sans API.', 'Software robots for systems without APIs.', false],
            ['multi-system-integration', 'device_hub', 'Intégration multi-systèmes', 'Multi-System Integration', 'Un flux cohérent entre ERP, CRM et outils métiers.', 'A consistent flow across ERP, CRM and business tools.', false],
            ['automated-reporting', 'summarize', 'Reporting automatisé', 'Automated Reporting', 'Rapports réglementaires et de gestion générés automatiquement.', 'Automatically generated regulatory and management reports.', false],
            ['process-optimization', 'tune', 'Optimisation des processus opérationnels', 'Operational Process Optimization', 'Mesure, analyse des goulots et amélioration continue.', 'Measurement, bottleneck analysis and continuous improvement.', false],
        ],
    ],
    [
        'slug' => 'product-design', 'number' => 7, 'icon' => 'design_services', 'accent' => 'amber',
        'name' => ['fr' => 'Design de produits numériques & expérience', 'en' => 'Digital Product Design & Experience'],
        'tagline' => ['fr' => 'Des produits que les utilisateurs comprennent et adoptent.', 'en' => 'Products users understand and adopt.'],
        'summary' => [
            'fr' => 'Recherche utilisateur, stratégie produit, prototypage, design systems et accessibilité.',
            'en' => 'User research, product strategy, prototyping, design systems and accessibility.',
        ],
        'description' => [
            'fr' => 'L’adoption est la première mesure de la valeur d’un produit. Nous validons les besoins avant de construire, prototypons rapidement et concevons des interfaces inclusives — y compris pour les nouvelles interactions avec l’IA.',
            'en' => 'Adoption is the first measure of a product’s value. We validate needs before building, prototype quickly and design inclusive interfaces — including new AI interactions.',
        ],
        'expertise' => [
            'fr' => ['Design produit', 'Recherche UX', 'Product management', 'Product engineering', 'Design d’interaction'],
            'en' => ['Product Design', 'UX Research', 'Product Management', 'Product Engineering', 'Interaction Design'],
        ],
        'services' => [
            ['ux-ui-design', 'palette', 'Design UX/UI', 'UX/UI Design', 'Interfaces claires, cohérentes et orientées tâches.', 'Clear, consistent, task-oriented interfaces.', true],
            ['product-discovery', 'explore', 'Product discovery', 'Product Discovery', 'Valider le problème et la valeur avant d’investir.', 'Validate the problem and value before investing.', true],
            ['product-strategy', 'flag', 'Stratégie de produit numérique', 'Digital Product Strategy', 'Vision, positionnement et feuille de route produit.', 'Vision, positioning and product roadmap.', false],
            ['user-research', 'person_search', 'Recherche utilisateur', 'User Research', 'Entretiens, tests et analyse des comportements.', 'Interviews, testing and behaviour analysis.', false],
            ['prototyping', 'draw', 'Prototypage', 'Prototyping', 'Prototypes interactifs testés avec de vrais utilisateurs.', 'Interactive prototypes tested with real users.', false],
            ['design-systems', 'widgets', 'Design systems', 'Design Systems', 'Composants partagés entre design et code.', 'Components shared between design and code.', false],
            ['ux-optimization', 'trending_up', 'Optimisation de l’expérience utilisateur', 'User Experience Optimization', 'Analyse des parcours et amélioration de la conversion.', 'Journey analysis and conversion improvement.', false],
            ['accessibility', 'accessibility_new', 'Accessibilité et design inclusif', 'Accessibility and Inclusive Design', 'Conformité WCAG et usages en faible connectivité.', 'WCAG compliance and low-connectivity usage.', false],
        ],
    ],
    [
        'slug' => 'digital-transformation', 'number' => 8, 'icon' => 'trending_up', 'accent' => 'indigo',
        'name' => ['fr' => 'Transformation numérique & conseil technologique', 'en' => 'Digital Transformation & Technology Consulting'],
        'tagline' => ['fr' => 'Une feuille de route technologique au service de la stratégie.', 'en' => 'A technology roadmap serving your strategy.'],
        'summary' => [
            'fr' => 'Stratégie de transformation, architecture d’entreprise, audits technologiques, stratégie d’adoption de l’IA et pilotage de projets.',
            'en' => 'Transformation strategy, enterprise architecture, technology audits, AI adoption strategy and project management.',
        ],
        'description' => [
            'fr' => 'Nous aidons dirigeants et DSI à prendre les bonnes décisions technologiques : diagnostic de l’existant, priorisation des investissements, trajectoire réaliste et accompagnement jusqu’à la mise en œuvre.',
            'en' => 'We help executives and CIOs make the right technology decisions: assessment of the current state, investment prioritisation, a realistic trajectory and support through to implementation.',
        ],
        'expertise' => [
            'fr' => ['Architecture d’entreprise', 'Conseil en systèmes d’information', 'Transformation numérique', 'Stratégie technologique', 'Analyse métier'],
            'en' => ['Enterprise Architecture', 'IT Consulting', 'Digital Transformation', 'Technology Strategy', 'Business Analysis'],
        ],
        'services' => [
            ['transformation-strategy', 'rocket_launch', 'Stratégie de transformation numérique', 'Digital Transformation Strategy', 'Vision cible, priorités et indicateurs de succès.', 'Target vision, priorities and success metrics.', true],
            ['is-consulting', 'lan', 'Conseil en systèmes d’information', 'Information Systems Consulting', 'Urbanisation et rationalisation du SI.', 'IT landscape planning and rationalisation.', false],
            ['enterprise-architecture', 'account_tree', 'Architecture d’entreprise', 'Enterprise Architecture', 'Cartographie des capacités, applications et flux.', 'Mapping capabilities, applications and flows.', false],
            ['technology-audits', 'plagiarism', 'Audits technologiques', 'Technology Audits', 'Dette technique, risques et recommandations chiffrées.', 'Technical debt, risks and costed recommendations.', true],
            ['it-strategy', 'chess', 'Stratégie IT', 'IT Strategy', 'Alignement des investissements IT sur les objectifs métier.', 'Aligning IT investment with business goals.', false],
            ['business-process-optimization', 'route', 'Optimisation des processus métier', 'Business Process Optimization', 'Simplifier avant de digitaliser.', 'Simplify before you digitise.', false],
            ['digital-roadmaps', 'map', 'Feuilles de route numériques', 'Digital Roadmaps', 'Trajectoire pluriannuelle réaliste et financée.', 'Realistic, funded multi-year trajectory.', false],
            ['technology-advisory', 'tips_and_updates', 'Conseil technologique', 'Technology Advisory', 'Un regard indépendant sur vos choix structurants.', 'An independent view on structural decisions.', false],
            ['ai-adoption-strategy', 'psychology', 'Stratégie d’adoption de l’IA', 'AI Adoption Strategy', 'Cas d’usage, gouvernance, compétences et conduite du changement.', 'Use cases, governance, skills and change management.', true],
            ['it-project-management', 'event_note', 'Gestion de projets IT', 'IT Project Management', 'Pilotage, gestion des risques et reporting transparent.', 'Steering, risk management and transparent reporting.', false],
        ],
    ],
];
