<?php

namespace App\OpenApi\Schemas;

use OpenApi\Attributes as OA;

#[OA\Schema(
    schema: 'CompanyDashboard',
    description: 'Summary returned by the company dashboard endpoint.',
    type: 'object',
    properties: [
        new OA\Property(property: 'counts', type: 'object', properties: [
            new OA\Property(property: 'projects', type: 'integer'),
            new OA\Property(property: 'applicationsPending', type: 'integer'),
            new OA\Property(property: 'unreadNotifications', type: 'integer'),
        ]),
        new OA\Property(property: 'permissions', type: 'object', additionalProperties: true),
        new OA\Property(property: 'tasks', type: 'array', items: new OA\Items(type: 'object', additionalProperties: true)),
        new OA\Property(property: 'projectStates', type: 'object', additionalProperties: new OA\AdditionalProperties(type: 'integer')),
        new OA\Property(property: 'recentProjects', type: 'array', items: new OA\Items(type: 'object', properties: [
            new OA\Property(property: 'id', type: 'integer'),
            new OA\Property(property: 'name', type: 'string'),
            new OA\Property(property: 'kind', type: 'string', enum: ['real', 'simulated']),
            new OA\Property(property: 'track', type: 'string', nullable: true),
            new OA\Property(property: 'state', type: 'string'),
            new OA\Property(property: 'deadline', type: 'object', nullable: true, properties: [
                new OA\Property(property: 'date', type: 'string', format: 'date'),
                new OA\Property(property: 'closed', type: 'boolean'),
            ]),
            new OA\Property(property: 'filled', type: 'integer'),
            new OA\Property(property: 'capacity', type: 'integer'),
        ])),
        new OA\Property(property: 'funnel', type: 'object', properties: [
            new OA\Property(property: 'total', type: 'integer'),
            new OA\Property(property: 'stages', type: 'object', additionalProperties: new OA\AdditionalProperties(type: 'integer')),
            new OA\Property(property: 'byProject', type: 'array', items: new OA\Items(type: 'object', properties: [
                new OA\Property(property: 'name', type: 'string'),
                new OA\Property(property: 'count', type: 'integer'),
            ])),
        ]),
    ],
)]
class CompanyDashboardSchema {}
