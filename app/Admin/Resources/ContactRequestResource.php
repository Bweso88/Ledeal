<?php

namespace App\Admin\Resources;

use App\Admin\Field;
use App\Admin\Resource;
use App\Models\ContactRequest;
use App\Models\Division;

class ContactRequestResource extends Resource
{
    public static string $model = ContactRequest::class;

    public static string $label = 'Demandes de contact';

    public static string $singular = 'demande';

    public static string $icon = 'mail';

    public static array $columns = ['name', 'email', 'company', 'status', 'created_at'];

    public static array $searchable = ['name', 'email', 'company'];

    public static bool $creatable = false;

    public function fields(): array
    {
        return [
            Field::select('status', ContactRequest::STATUSES)->label('Statut')->required(),
            Field::text('name')->label('Nom')->required(),
            Field::email('email')->label('E-mail')->required(),
            Field::text('company')->label('Organisation'),
            Field::text('organization_type')->label('Type d’organisation'),
            Field::belongsTo('division_id', Division::class)->label('Domaine d’intérêt'),
            Field::text('budget')->label('Budget'),
            Field::textarea('message')->label('Message')->required(),
        ];
    }
}
