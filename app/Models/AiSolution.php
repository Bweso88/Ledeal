<?php

namespace App\Models;

class AiSolution extends ContentModel
{
    /** Each value maps to a Blade mockup in resources/views/components/mockups. */
    public const MOCKUPS = [
        'chat' => 'Customer assistant',
        'document' => 'Document processing',
        'knowledge' => 'Knowledge search (RAG)',
        'analytics' => 'Analytics insight',
        'workflow' => 'Automated workflow',
        'decision' => 'Decision support',
        'app' => 'AI in a mobile app',
        'agents' => 'Multi-agent system',
    ];

    protected array $translatable = ['title', 'problem', 'steps', 'outcome'];
}
