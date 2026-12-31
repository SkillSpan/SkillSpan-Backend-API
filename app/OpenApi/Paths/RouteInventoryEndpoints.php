<?php

namespace App\OpenApi\Paths;

use OpenApi\Attributes as OA;

/**
 * Registered API routes that have not yet received a detailed OpenAPI schema.
 * These entries keep Swagger's route inventory complete without inventing
 * request bodies or response shapes. Replace each with a typed annotation
 * in the appropriate endpoint class as its contract is specified.
 */
#[OA\Schema(
    schema: 'RecommendationEventResponse',
    required: ['data'],
    properties: [
        new OA\Property(
            property: 'data',
            required: ['id', 'status'],
            properties: [
                new OA\Property(property: 'id', description: 'Recommendation event ID.', type: 'integer', example: 30),
                new OA\Property(property: 'status', description: 'Recommendation status.', type: 'string', example: 'generated'),
                new OA\Property(property: 'rating', description: 'Recorded rating, included for rating events.', type: 'integer', maximum: 5, minimum: 1, nullable: true, example: 4),
            ],
            type: 'object',
        ),
    ],
    type: 'object',
)]
class RouteInventoryEndpoints
{
    #[OA\Delete(
        path: '/v1/company/profile/logo',
        operationId: 'routeInventory0001',
        parameters: [new OA\Parameter(ref: '#/components/parameters/AcceptLanguage')],
        tags: ['Company'],
        summary: 'Delete company profile logo',
        description: 'Delete company profile logo. The response schema below shows the fields returned on success.',
        security: [['cookieAuth' => []], ['bearerAuth' => []]],
        responses: [
            new OA\Response(response: 200, description: 'Successful response.', content: new OA\JsonContent(properties: [new OA\Property(property: 'success', type: 'boolean', example: true), new OA\Property(property: 'message', type: 'string'), new OA\Property(property: 'data', type: 'object', properties: [new OA\Property(property: 'logo', type: 'object', additionalProperties: true), new OA\Property(property: 'logo_url', type: 'string'), new OA\Property(property: 'profile', type: 'object', additionalProperties: true)])])),
            new OA\Response(response: 401, description: 'Unauthenticated.', content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse')),
            new OA\Response(response: 403, description: 'Access denied or account inactive.', content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse')),
        ],
    )]
    public function endpoint0001(): void {}

    #[OA\Delete(
        path: '/v1/learner/professional-record/share-links/{link}',
        operationId: 'routeInventory0002',
        tags: ['Learner'],
        summary: 'Revoke share link learner professional record share links',
        description: 'Revoke share link learner professional record share links. The response schema below shows the fields returned on success.',
        security: [['cookieAuth' => []], ['bearerAuth' => []]],
        parameters: [
            new OA\Parameter(ref: '#/components/parameters/AcceptLanguage'),
            new OA\Parameter(name: 'link', in: 'path', required: true, schema: new OA\Schema(type: 'string')),
        ],
        responses: [
            new OA\Response(response: 200, description: 'Successful response.', content: new OA\JsonContent(properties: [new OA\Property(property: 'success', type: 'boolean', example: true), new OA\Property(property: 'message', type: 'string'), new OA\Property(property: 'data', type: 'object', properties: [new OA\Property(property: 'share_link', type: 'string')]), new OA\Property(property: 'request_id', type: 'string')])),
            new OA\Response(response: 401, description: 'Unauthenticated.', content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse')),
            new OA\Response(response: 403, description: 'Access denied or account inactive.', content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse')),
            new OA\Response(response: 404, description: 'Resource not found.', content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse')),
        ],
    )]
    public function endpoint0002(): void {}

    #[OA\Delete(
        path: '/v1/profile/avatar',
        operationId: 'routeInventory0003',
        parameters: [new OA\Parameter(ref: '#/components/parameters/AcceptLanguage')],
        tags: ['Learner Profile'],
        summary: 'Delete profile avatar',
        description: 'Delete profile avatar. The response schema below shows the fields returned on success.',
        security: [['cookieAuth' => []], ['bearerAuth' => []]],
        responses: [
            new OA\Response(response: 200, description: 'Successful response.', content: new OA\JsonContent(properties: [new OA\Property(property: 'success', type: 'boolean', example: true), new OA\Property(property: 'message', type: 'string', example: 'Profile photo removed.'), new OA\Property(property: 'data', type: 'object', additionalProperties: true)])),
            new OA\Response(response: 401, description: 'Unauthenticated.', content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse')),
            new OA\Response(response: 403, description: 'Access denied or account inactive.', content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse')),
        ],
    )]
    public function endpoint0003(): void {}

    #[OA\Delete(
        path: '/v1/projects/{project}/team/assignments/{application}',
        operationId: 'routeInventory0004',
        tags: ['Projects'],
        summary: 'Delete projects team assignments',
        description: 'Delete projects team assignments. The response schema below shows the fields returned on success.',
        security: [['cookieAuth' => []], ['bearerAuth' => []]],
        parameters: [
            new OA\Parameter(ref: '#/components/parameters/AcceptLanguage'),
            new OA\Parameter(name: 'project', in: 'path', required: true, schema: new OA\Schema(type: 'string')),
            new OA\Parameter(name: 'application', in: 'path', required: true, schema: new OA\Schema(type: 'string')),
        ],
        responses: [
            new OA\Response(response: 200, description: 'Successful response.', content: new OA\JsonContent(properties: [new OA\Property(property: 'data', type: 'object', additionalProperties: true)])),
            new OA\Response(response: 401, description: 'Unauthenticated.', content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse')),
            new OA\Response(response: 403, description: 'Access denied or account inactive.', content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse')),
            new OA\Response(response: 404, description: 'Resource not found.', content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse')),
        ],
    )]
    public function endpoint0004(): void {}

    #[OA\Delete(
        path: '/v1/talent/lists/{list}',
        operationId: 'routeInventory0005',
        tags: ['Talent Discovery'],
        summary: 'Destroy list talent lists',
        description: 'Destroy list talent lists. The response schema below shows the fields returned on success.',
        security: [['cookieAuth' => []], ['bearerAuth' => []]],
        parameters: [
            new OA\Parameter(ref: '#/components/parameters/AcceptLanguage'),
            new OA\Parameter(name: 'list', in: 'path', required: true, schema: new OA\Schema(type: 'string')),
        ],
        responses: [
            new OA\Response(response: 200, description: 'Successful response.', content: new OA\JsonContent(properties: [new OA\Property(property: 'success', type: 'boolean', example: true), new OA\Property(property: 'message', type: 'string', example: 'Talent list deleted successfully.'), new OA\Property(property: 'data', type: 'object', properties: [new OA\Property(property: 'id', type: 'integer'), new OA\Property(property: 'deleted', type: 'boolean')]), new OA\Property(property: 'request_id', type: 'string')])),
            new OA\Response(response: 401, description: 'Unauthenticated.', content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse')),
            new OA\Response(response: 403, description: 'Access denied or account inactive.', content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse')),
            new OA\Response(response: 404, description: 'Resource not found.', content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse')),
        ],
    )]
    public function endpoint0005(): void {}

    #[OA\Delete(
        path: '/v1/talent/lists/{list}/candidates/{student}',
        operationId: 'routeInventory0006',
        tags: ['Talent Discovery'],
        summary: 'Destroy list candidate talent lists candidates',
        description: 'Destroy list candidate talent lists candidates. The response schema below shows the fields returned on success.',
        security: [['cookieAuth' => []], ['bearerAuth' => []]],
        parameters: [
            new OA\Parameter(ref: '#/components/parameters/AcceptLanguage'),
            new OA\Parameter(name: 'list', in: 'path', required: true, schema: new OA\Schema(type: 'string')),
            new OA\Parameter(name: 'student', in: 'path', required: true, schema: new OA\Schema(type: 'string')),
        ],
        responses: [
            new OA\Response(response: 200, description: 'Successful response.', content: new OA\JsonContent(properties: [new OA\Property(property: 'success', type: 'boolean', example: true), new OA\Property(property: 'message', type: 'string', example: 'Candidate removed from the list.'), new OA\Property(property: 'data', type: 'object', properties: [new OA\Property(property: 'student_id', type: 'string'), new OA\Property(property: 'removed', type: 'boolean')]), new OA\Property(property: 'request_id', type: 'string')])),
            new OA\Response(response: 401, description: 'Unauthenticated.', content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse')),
            new OA\Response(response: 403, description: 'Access denied or account inactive.', content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse')),
            new OA\Response(response: 404, description: 'Resource not found.', content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse')),
        ],
    )]
    public function endpoint0006(): void {}

    #[OA\Get(
        path: '/v1/_pulse/{token}',
        operationId: 'routeInventory0007',
        tags: ['_Pulse'],
        summary: 'Get _pulse',
        description: 'Get _pulse. The response schema below shows the fields returned on success.',
        parameters: [
            new OA\Parameter(ref: '#/components/parameters/AcceptLanguage'),
            new OA\Parameter(name: 'token', in: 'path', required: true, schema: new OA\Schema(type: 'string')),
        ],
        responses: [
            new OA\Response(response: 200, description: 'Successful response.', content: new OA\JsonContent(properties: [new OA\Property(property: 'success', type: 'boolean', example: true), new OA\Property(property: 'data', type: 'object', properties: [new OA\Property(property: 'database', type: 'object', additionalProperties: true), new OA\Property(property: 'app', type: 'object', additionalProperties: true), new OA\Property(property: 'server', type: 'object', additionalProperties: true)])])),
            new OA\Response(response: 404, description: 'Resource not found.', content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse')),
        ],
    )]
    public function endpoint0007(): void {}

    #[OA\Get(
        path: '/v1/admin/evaluation-exceptions',
        operationId: 'routeInventory0008',
        tags: ['Admin'],
        summary: 'Exceptions admin evaluation exceptions',
        description: 'Exceptions admin evaluation exceptions. The response schema below shows the fields returned on success.',
        security: [['cookieAuth' => []], ['bearerAuth' => []]],
        parameters: [
            new OA\Parameter(ref: '#/components/parameters/AcceptLanguage'),
            new OA\Parameter(name: 'type', in: 'query', required: false, schema: new OA\Schema(type: 'string')),
        ],
        responses: [
            new OA\Response(response: 200, description: 'Successful response.', content: new OA\JsonContent(properties: [new OA\Property(property: 'success', type: 'boolean', example: true), new OA\Property(property: 'message', type: 'string'), new OA\Property(property: 'data', type: 'object', properties: [new OA\Property(property: 'exceptions', type: 'string')]), new OA\Property(property: 'request_id', type: 'string')])),
            new OA\Response(response: 401, description: 'Unauthenticated.', content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse')),
            new OA\Response(response: 403, description: 'Access denied or account inactive.', content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse')),
        ],
    )]
    public function endpoint0008(): void {}

    #[OA\Get(
        path: '/v1/admin/learning-activities/pending',
        operationId: 'routeInventory0009',
        tags: ['Admin'],
        summary: 'Pending admin learning activities pending',
        description: 'Pending admin learning activities pending. The response schema below shows the fields returned on success.',
        security: [['cookieAuth' => []], ['bearerAuth' => []]],
        parameters: [
            new OA\Parameter(ref: '#/components/parameters/AcceptLanguage'),
            new OA\Parameter(name: 'page', in: 'query', required: false, schema: new OA\Schema(type: 'integer')),
        ],
        responses: [
            new OA\Response(response: 200, description: 'Successful response.', content: new OA\JsonContent(properties: [new OA\Property(property: 'data', type: 'object', additionalProperties: true)])),
            new OA\Response(response: 401, description: 'Unauthenticated.', content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse')),
            new OA\Response(response: 403, description: 'Access denied or account inactive.', content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse')),
        ],
    )]
    public function endpoint0009(): void {}

    #[OA\Get(
        path: '/v1/admin/learning-resources',
        operationId: 'routeInventory0010',
        tags: ['Admin'],
        summary: 'List admin learning resources',
        description: 'List admin learning resources. The response schema below shows the fields returned on success.',
        security: [['cookieAuth' => []], ['bearerAuth' => []]],
        parameters: [
            new OA\Parameter(ref: '#/components/parameters/AcceptLanguage'),
            new OA\Parameter(name: 'page', in: 'query', required: false, schema: new OA\Schema(type: 'integer')),
        ],
        responses: [
            new OA\Response(response: 200, description: 'Successful response.', content: new OA\JsonContent(properties: [new OA\Property(property: 'data', type: 'object', additionalProperties: true)])),
            new OA\Response(response: 401, description: 'Unauthenticated.', content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse')),
            new OA\Response(response: 403, description: 'Access denied or account inactive.', content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse')),
        ],
    )]
    public function endpoint0010(): void {}

    #[OA\Get(
        path: '/v1/admin/moderation-cases',
        operationId: 'routeInventory0011',
        tags: ['Admin'],
        summary: 'List admin moderation cases',
        description: 'List admin moderation cases. The response schema below shows the fields returned on success.',
        security: [['cookieAuth' => []], ['bearerAuth' => []]],
        parameters: [
            new OA\Parameter(ref: '#/components/parameters/AcceptLanguage'),
            new OA\Parameter(name: 'status', in: 'query', required: false, schema: new OA\Schema(type: 'string')),
        ],
        responses: [
            new OA\Response(response: 200, description: 'Successful response.', content: new OA\JsonContent(properties: [new OA\Property(property: 'success', type: 'boolean', example: true), new OA\Property(property: 'message', type: 'string'), new OA\Property(property: 'data', type: 'object', properties: [new OA\Property(property: 'cases', type: 'string')]), new OA\Property(property: 'request_id', type: 'string')])),
            new OA\Response(response: 401, description: 'Unauthenticated.', content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse')),
            new OA\Response(response: 403, description: 'Access denied or account inactive.', content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse')),
        ],
    )]
    public function endpoint0011(): void {}

    #[OA\Get(
        path: '/v1/admin/rubrics',
        operationId: 'routeInventory0012',
        parameters: [new OA\Parameter(ref: '#/components/parameters/AcceptLanguage')],
        tags: ['Admin'],
        summary: 'List admin rubrics',
        description: 'List admin rubrics. The response schema below shows the fields returned on success.',
        security: [['cookieAuth' => []], ['bearerAuth' => []]],
        responses: [
            new OA\Response(response: 200, description: 'Successful response.', content: new OA\JsonContent(properties: [new OA\Property(property: 'success', type: 'boolean', example: true), new OA\Property(property: 'message', type: 'string'), new OA\Property(property: 'data', type: 'object', properties: [new OA\Property(property: 'rubrics', type: 'string')]), new OA\Property(property: 'request_id', type: 'string')])),
            new OA\Response(response: 401, description: 'Unauthenticated.', content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse')),
            new OA\Response(response: 403, description: 'Access denied or account inactive.', content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse')),
        ],
    )]
    public function endpoint0012(): void {}

    #[OA\Get(
        path: '/v1/applications/{application}',
        operationId: 'routeInventory0013',
        tags: ['Applications'],
        summary: 'Get applications',
        description: 'Get applications. The response schema below shows the fields returned on success.',
        security: [['cookieAuth' => []], ['bearerAuth' => []]],
        parameters: [
            new OA\Parameter(ref: '#/components/parameters/AcceptLanguage'),
            new OA\Parameter(name: 'application', in: 'path', required: true, schema: new OA\Schema(type: 'string')),
        ],
        responses: [
            new OA\Response(response: 200, description: 'Successful response.', content: new OA\JsonContent(properties: [new OA\Property(property: 'data', type: 'object', additionalProperties: true)])),
            new OA\Response(response: 401, description: 'Unauthenticated.', content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse')),
            new OA\Response(response: 403, description: 'Access denied or account inactive.', content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse')),
            new OA\Response(response: 404, description: 'Resource not found.', content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse')),
        ],
    )]
    public function endpoint0013(): void {}

    #[OA\Get(
        path: '/v1/company/analytics/funnel',
        operationId: 'routeInventory0014',
        parameters: [new OA\Parameter(ref: '#/components/parameters/AcceptLanguage')],
        tags: ['Company'],
        summary: 'Funnel company analytics funnel',
        description: 'Funnel company analytics funnel. The response schema below shows the fields returned on success.',
        security: [['cookieAuth' => []], ['bearerAuth' => []]],
        responses: [
            new OA\Response(response: 200, description: 'Successful response.', content: new OA\JsonContent(properties: [new OA\Property(property: 'success', type: 'boolean', example: true), new OA\Property(property: 'message', type: 'string', example: 'Talent funnel retrieved successfully.'), new OA\Property(property: 'data', type: 'object', additionalProperties: true), new OA\Property(property: 'request_id', type: 'string')])),
            new OA\Response(response: 401, description: 'Unauthenticated.', content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse')),
            new OA\Response(response: 403, description: 'Access denied or account inactive.', content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse')),
        ],
    )]
    public function endpoint0014(): void {}

    #[OA\Get(
        path: '/v1/company/dashboard',
        operationId: 'routeInventory0015',
        parameters: [new OA\Parameter(ref: '#/components/parameters/AcceptLanguage')],
        tags: ['Company'],
        summary: 'Get company dashboard',
        description: 'Get company dashboard. The response schema below shows the fields returned on success.',
        security: [['cookieAuth' => []], ['bearerAuth' => []]],
        responses: [
            new OA\Response(response: 200, description: 'Company dashboard summary.', content: new OA\JsonContent(properties: [new OA\Property(property: 'success', type: 'boolean', example: true), new OA\Property(property: 'message', type: 'string', example: 'Company dashboard retrieved successfully.'), new OA\Property(property: 'data', ref: '#/components/schemas/CompanyDashboard')])),
            new OA\Response(response: 401, description: 'Unauthenticated.', content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse')),
            new OA\Response(response: 403, description: 'Access denied or account inactive.', content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse')),
        ],
    )]
    public function endpoint0015(): void {}

    #[OA\Get(
        path: '/v1/company/profile/documents/{document}',
        operationId: 'routeInventory0016',
        tags: ['Company'],
        summary: 'Download company profile documents',
        description: 'Download company profile documents. The response schema below shows the fields returned on success.',
        security: [['cookieAuth' => []], ['bearerAuth' => []]],
        parameters: [
            new OA\Parameter(ref: '#/components/parameters/AcceptLanguage'),
            new OA\Parameter(name: 'document', in: 'path', required: true, schema: new OA\Schema(type: 'string')),
        ],
        responses: [
            new OA\Response(response: 200, description: 'Successful response.', content: new OA\MediaType(mediaType: 'application/octet-stream', schema: new OA\Schema(type: 'string', format: 'binary'))),
            new OA\Response(response: 401, description: 'Unauthenticated.', content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse')),
            new OA\Response(response: 403, description: 'Access denied or account inactive.', content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse')),
            new OA\Response(response: 404, description: 'Resource not found.', content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse')),
        ],
    )]
    public function endpoint0016(): void {}

    #[OA\Get(
        path: '/v1/company/projects',
        operationId: 'routeInventory0017',
        tags: ['Company'],
        summary: 'List company projects',
        description: 'List company projects. The response schema below shows the fields returned on success.',
        security: [['cookieAuth' => []], ['bearerAuth' => []]],
        parameters: [
            new OA\Parameter(ref: '#/components/parameters/AcceptLanguage'),
            new OA\Parameter(name: 'career_role_id', in: 'query', required: false, schema: new OA\Schema(type: 'integer')),
            new OA\Parameter(name: 'per_page', in: 'query', required: false, schema: new OA\Schema(type: 'integer')),
            new OA\Parameter(name: 'q', in: 'query', required: false, schema: new OA\Schema(type: 'string')),
            new OA\Parameter(name: 'sort', in: 'query', required: false, schema: new OA\Schema(type: 'string')),
            new OA\Parameter(name: 'status', in: 'query', required: false, schema: new OA\Schema(type: 'string')),
            new OA\Parameter(name: 'type', in: 'query', required: false, schema: new OA\Schema(type: 'string')),
            new OA\Parameter(name: 'page', in: 'query', required: false, schema: new OA\Schema(type: 'integer')),
        ],
        responses: [
            new OA\Response(response: 200, description: 'Successful response.', content: new OA\JsonContent(properties: [new OA\Property(property: 'success', type: 'boolean', example: true), new OA\Property(property: 'message', type: 'string', example: 'Company projects retrieved successfully.'), new OA\Property(property: 'data', type: 'array', items: new OA\Items(type: 'object', additionalProperties: true)), new OA\Property(property: 'meta', type: 'object', properties: [new OA\Property(property: 'current_page', type: 'integer'), new OA\Property(property: 'last_page', type: 'integer'), new OA\Property(property: 'per_page', type: 'integer'), new OA\Property(property: 'total', type: 'integer')]), new OA\Property(property: 'stats', type: 'object', additionalProperties: true), new OA\Property(property: 'filters', type: 'object', additionalProperties: true), new OA\Property(property: 'request_id', type: 'string')])),
            new OA\Response(response: 401, description: 'Unauthenticated.', content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse')),
            new OA\Response(response: 403, description: 'Access denied or account inactive.', content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse')),
        ],
    )]
    public function endpoint0017(): void {}

    #[OA\Get(
        path: '/v1/company/projects/{project}',
        operationId: 'routeInventory0018',
        tags: ['Company'],
        summary: 'Get company projects',
        description: 'Get company projects. The response schema below shows the fields returned on success.',
        security: [['cookieAuth' => []], ['bearerAuth' => []]],
        parameters: [
            new OA\Parameter(ref: '#/components/parameters/AcceptLanguage'),
            new OA\Parameter(name: 'project', in: 'path', required: true, schema: new OA\Schema(type: 'string')),
        ],
        responses: [
            new OA\Response(response: 200, description: 'Successful response.', content: new OA\JsonContent(properties: [new OA\Property(property: 'success', type: 'boolean', example: true), new OA\Property(property: 'message', type: 'string', example: 'Project retrieved successfully.'), new OA\Property(property: 'data', type: 'object', additionalProperties: true), new OA\Property(property: 'request_id', type: 'string')])),
            new OA\Response(response: 401, description: 'Unauthenticated.', content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse')),
            new OA\Response(response: 403, description: 'Access denied or account inactive.', content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse')),
            new OA\Response(response: 404, description: 'Resource not found.', content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse')),
        ],
    )]
    public function endpoint0018(): void {}

    #[OA\Get(
        path: '/v1/evaluations/tasks',
        operationId: 'routeInventory0019',
        parameters: [new OA\Parameter(ref: '#/components/parameters/AcceptLanguage')],
        tags: ['Evaluations'],
        summary: 'Tasks evaluations tasks',
        description: 'Tasks evaluations tasks. The response schema below shows the fields returned on success.',
        security: [['cookieAuth' => []], ['bearerAuth' => []]],
        responses: [
            new OA\Response(response: 200, description: 'Successful response.', content: new OA\JsonContent(properties: [new OA\Property(property: 'success', type: 'boolean', example: true), new OA\Property(property: 'message', type: 'string'), new OA\Property(property: 'data', type: 'object', properties: [new OA\Property(property: 'tasks', type: 'string')]), new OA\Property(property: 'request_id', type: 'string')])),
            new OA\Response(response: 401, description: 'Unauthenticated.', content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse')),
            new OA\Response(response: 403, description: 'Access denied or account inactive.', content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse')),
        ],
    )]
    public function endpoint0019(): void {}

    #[OA\Get(
        path: '/v1/evaluations/{evaluation}',
        operationId: 'routeInventory0020',
        tags: ['Evaluations'],
        summary: 'Get evaluations',
        description: 'Get evaluations. The response schema below shows the fields returned on success.',
        security: [['cookieAuth' => []], ['bearerAuth' => []]],
        parameters: [
            new OA\Parameter(ref: '#/components/parameters/AcceptLanguage'),
            new OA\Parameter(name: 'evaluation', in: 'path', required: true, schema: new OA\Schema(type: 'string')),
        ],
        responses: [
            new OA\Response(response: 200, description: 'Successful response.', content: new OA\JsonContent(properties: [new OA\Property(property: 'success', type: 'boolean', example: true), new OA\Property(property: 'message', type: 'string'), new OA\Property(property: 'data', type: 'object', properties: [new OA\Property(property: 'evaluation', type: 'object', additionalProperties: true)]), new OA\Property(property: 'request_id', type: 'string')])),
            new OA\Response(response: 401, description: 'Unauthenticated.', content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse')),
            new OA\Response(response: 403, description: 'Access denied or account inactive.', content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse')),
            new OA\Response(response: 404, description: 'Resource not found.', content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse')),
        ],
    )]
    public function endpoint0020(): void {}

    #[OA\Get(
        path: '/v1/evaluations/{evaluation}/disputes',
        operationId: 'routeInventory0021',
        tags: ['Evaluations'],
        summary: 'List evaluations disputes',
        description: 'List evaluations disputes. The response schema below shows the fields returned on success.',
        security: [['cookieAuth' => []], ['bearerAuth' => []]],
        parameters: [
            new OA\Parameter(ref: '#/components/parameters/AcceptLanguage'),
            new OA\Parameter(name: 'evaluation', in: 'path', required: true, schema: new OA\Schema(type: 'string')),
        ],
        responses: [
            new OA\Response(response: 200, description: 'Successful response.', content: new OA\JsonContent(properties: [new OA\Property(property: 'success', type: 'boolean', example: true), new OA\Property(property: 'message', type: 'string'), new OA\Property(property: 'data', type: 'object', properties: [new OA\Property(property: 'disputes', type: 'string')]), new OA\Property(property: 'request_id', type: 'string')])),
            new OA\Response(response: 401, description: 'Unauthenticated.', content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse')),
            new OA\Response(response: 403, description: 'Access denied or account inactive.', content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse')),
            new OA\Response(response: 404, description: 'Resource not found.', content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse')),
        ],
    )]
    public function endpoint0021(): void {}

    #[OA\Get(
        path: '/v1/learner/disputes',
        operationId: 'routeInventory0022',
        parameters: [new OA\Parameter(ref: '#/components/parameters/AcceptLanguage')],
        tags: ['Learner'],
        summary: 'Mine learner disputes',
        description: 'Mine learner disputes. The response schema below shows the fields returned on success.',
        security: [['cookieAuth' => []], ['bearerAuth' => []]],
        responses: [
            new OA\Response(response: 200, description: 'Successful response.', content: new OA\JsonContent(properties: [new OA\Property(property: 'success', type: 'boolean', example: true), new OA\Property(property: 'message', type: 'string'), new OA\Property(property: 'data', type: 'object', properties: [new OA\Property(property: 'disputes', type: 'string')]), new OA\Property(property: 'request_id', type: 'string')])),
            new OA\Response(response: 401, description: 'Unauthenticated.', content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse')),
            new OA\Response(response: 403, description: 'Access denied or account inactive.', content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse')),
        ],
    )]
    public function endpoint0022(): void {}

    #[OA\Get(
        path: '/v1/learner/evaluations',
        operationId: 'routeInventory0023',
        parameters: [new OA\Parameter(ref: '#/components/parameters/AcceptLanguage')],
        tags: ['Learner'],
        summary: 'Results learner evaluations',
        description: 'Results learner evaluations. The response schema below shows the fields returned on success.',
        security: [['cookieAuth' => []], ['bearerAuth' => []]],
        responses: [
            new OA\Response(response: 200, description: 'Successful response.', content: new OA\JsonContent(properties: [new OA\Property(property: 'success', type: 'boolean', example: true), new OA\Property(property: 'message', type: 'string'), new OA\Property(property: 'data', type: 'object', properties: [new OA\Property(property: 'results', type: 'string')]), new OA\Property(property: 'request_id', type: 'string')])),
            new OA\Response(response: 401, description: 'Unauthenticated.', content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse')),
            new OA\Response(response: 403, description: 'Access denied or account inactive.', content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse')),
        ],
    )]
    public function endpoint0023(): void {}

    #[OA\Get(
        path: '/v1/learner/messages',
        operationId: 'routeInventory0024',
        tags: ['Learner'],
        summary: 'List learner messages',
        description: 'List learner messages. The response schema below shows the fields returned on success.',
        security: [['cookieAuth' => []], ['bearerAuth' => []]],
        parameters: [
            new OA\Parameter(ref: '#/components/parameters/AcceptLanguage'),
            new OA\Parameter(name: 'per_page', in: 'query', required: false, schema: new OA\Schema(type: 'integer')),
        ],
        responses: [
            new OA\Response(response: 200, description: 'Successful response.', content: new OA\JsonContent(properties: [new OA\Property(property: 'success', type: 'boolean', example: true), new OA\Property(property: 'message', type: 'string', example: 'Messages retrieved successfully.'), new OA\Property(property: 'data', type: 'array', items: new OA\Items(type: 'object', additionalProperties: true)), new OA\Property(property: 'meta', type: 'object', properties: [new OA\Property(property: 'current_page', type: 'integer'), new OA\Property(property: 'last_page', type: 'integer'), new OA\Property(property: 'per_page', type: 'integer'), new OA\Property(property: 'total', type: 'integer')])])),
            new OA\Response(response: 401, description: 'Unauthenticated.', content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse')),
            new OA\Response(response: 403, description: 'Access denied or account inactive.', content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse')),
        ],
    )]
    public function endpoint0024(): void {}

    #[OA\Get(
        path: '/v1/learner/professional-record',
        operationId: 'routeInventory0025',
        parameters: [new OA\Parameter(ref: '#/components/parameters/AcceptLanguage')],
        tags: ['Learner'],
        summary: 'Get learner professional record',
        description: 'Get learner professional record. The response schema below shows the fields returned on success.',
        security: [['cookieAuth' => []], ['bearerAuth' => []]],
        responses: [
            new OA\Response(response: 200, description: 'Successful response.', content: new OA\JsonContent(properties: [new OA\Property(property: 'success', type: 'boolean', example: true), new OA\Property(property: 'message', type: 'string'), new OA\Property(property: 'data', type: 'object', properties: [new OA\Property(property: 'record', type: 'object', additionalProperties: true)]), new OA\Property(property: 'request_id', type: 'string')])),
            new OA\Response(response: 401, description: 'Unauthenticated.', content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse')),
            new OA\Response(response: 403, description: 'Access denied or account inactive.', content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse')),
        ],
    )]
    public function endpoint0025(): void {}

    #[OA\Get(
        path: '/v1/learner/professional-record/export',
        operationId: 'routeInventory0026',
        tags: ['Learner'],
        summary: 'Export learner professional record export',
        description: 'Export learner professional record export. The response schema below shows the fields returned on success.',
        security: [['cookieAuth' => []], ['bearerAuth' => []]],
        parameters: [
            new OA\Parameter(ref: '#/components/parameters/AcceptLanguage'),
            new OA\Parameter(name: 'format', in: 'query', required: false, schema: new OA\Schema(type: 'string')),
            new OA\Parameter(name: 'sections', in: 'query', required: false, schema: new OA\Schema(type: 'string')),
        ],
        responses: [
            new OA\Response(response: 200, description: 'Successful response.', content: new OA\MediaType(mediaType: 'text/html', schema: new OA\Schema(type: 'string', format: 'binary'))),
            new OA\Response(response: 401, description: 'Unauthenticated.', content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse')),
            new OA\Response(response: 403, description: 'Access denied or account inactive.', content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse')),
        ],
    )]
    public function endpoint0026(): void {}

    #[OA\Get(
        path: '/v1/learner/professional-record/share-links',
        operationId: 'routeInventory0027',
        parameters: [new OA\Parameter(ref: '#/components/parameters/AcceptLanguage')],
        tags: ['Learner'],
        summary: 'Share links learner professional record share links',
        description: 'Share links learner professional record share links. The response schema below shows the fields returned on success.',
        security: [['cookieAuth' => []], ['bearerAuth' => []]],
        responses: [
            new OA\Response(response: 200, description: 'Successful response.', content: new OA\JsonContent(properties: [new OA\Property(property: 'success', type: 'boolean', example: true), new OA\Property(property: 'message', type: 'string'), new OA\Property(property: 'data', type: 'object', properties: [new OA\Property(property: 'share_links', type: 'string')]), new OA\Property(property: 'request_id', type: 'string')])),
            new OA\Response(response: 401, description: 'Unauthenticated.', content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse')),
            new OA\Response(response: 403, description: 'Access denied or account inactive.', content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse')),
        ],
    )]
    public function endpoint0027(): void {}

    #[OA\Get(
        path: '/v1/profile/avatar',
        operationId: 'routeInventory0028',
        parameters: [new OA\Parameter(ref: '#/components/parameters/AcceptLanguage')],
        tags: ['Learner Profile'],
        summary: 'Avatar profile avatar',
        description: 'Avatar profile avatar. The response schema below shows the fields returned on success.',
        security: [['cookieAuth' => []], ['bearerAuth' => []]],
        responses: [
            new OA\Response(response: 200, description: 'Successful response.', content: new OA\MediaType(mediaType: 'application/octet-stream', schema: new OA\Schema(type: 'string', format: 'binary'))),
            new OA\Response(response: 401, description: 'Unauthenticated.', content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse')),
            new OA\Response(response: 403, description: 'Access denied or account inactive.', content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse')),
        ],
    )]
    public function endpoint0028(): void {}

    #[OA\Get(
        path: '/v1/profile/me',
        operationId: 'routeInventory0029',
        parameters: [new OA\Parameter(ref: '#/components/parameters/AcceptLanguage')],
        tags: ['Learner Profile'],
        summary: 'Get profile me',
        description: 'Get profile me. The response schema below shows the fields returned on success.',
        security: [['cookieAuth' => []], ['bearerAuth' => []]],
        responses: [
            new OA\Response(response: 200, description: 'Learner profile.', content: new OA\JsonContent(properties: [new OA\Property(property: 'success', type: 'boolean', example: true), new OA\Property(property: 'message', type: 'string', example: 'Profile retrieved successfully.'), new OA\Property(property: 'data', ref: '#/components/schemas/StudentProfile')])),
            new OA\Response(response: 401, description: 'Unauthenticated.', content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse')),
            new OA\Response(response: 403, description: 'Access denied or account inactive.', content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse')),
        ],
    )]
    public function endpoint0029(): void {}

    #[OA\Get(
        path: '/v1/profile/me/contact-preferences',
        operationId: 'routeInventory0030',
        parameters: [new OA\Parameter(ref: '#/components/parameters/AcceptLanguage')],
        tags: ['Learner Profile'],
        summary: 'Preferences profile me contact preferences',
        description: 'Preferences profile me contact preferences. The response schema below shows the fields returned on success.',
        security: [['cookieAuth' => []], ['bearerAuth' => []]],
        responses: [
            new OA\Response(response: 200, description: 'Successful response.', content: new OA\JsonContent(properties: [new OA\Property(property: 'data', type: 'object', additionalProperties: true)])),
            new OA\Response(response: 401, description: 'Unauthenticated.', content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse')),
            new OA\Response(response: 403, description: 'Access denied or account inactive.', content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse')),
        ],
    )]
    public function endpoint0030(): void {}

    #[OA\Get(
        path: '/v1/profile/me/talent-visibility',
        operationId: 'routeInventory0031',
        parameters: [new OA\Parameter(ref: '#/components/parameters/AcceptLanguage')],
        tags: ['Learner Profile'],
        summary: 'Visibility profile me talent visibility',
        description: 'Visibility profile me talent visibility. The response schema below shows the fields returned on success.',
        security: [['cookieAuth' => []], ['bearerAuth' => []]],
        responses: [
            new OA\Response(response: 200, description: 'Successful response.', content: new OA\JsonContent(properties: [new OA\Property(property: 'data', type: 'object', additionalProperties: true)])),
            new OA\Response(response: 401, description: 'Unauthenticated.', content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse')),
            new OA\Response(response: 403, description: 'Access denied or account inactive.', content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse')),
        ],
    )]
    public function endpoint0031(): void {}

    #[OA\Get(
        path: '/v1/projects/{project}/evaluations',
        operationId: 'routeInventory0032',
        tags: ['Projects'],
        summary: 'Project projects evaluations',
        description: 'Project projects evaluations. The response schema below shows the fields returned on success.',
        security: [['cookieAuth' => []], ['bearerAuth' => []]],
        parameters: [
            new OA\Parameter(ref: '#/components/parameters/AcceptLanguage'),
            new OA\Parameter(name: 'project', in: 'path', required: true, schema: new OA\Schema(type: 'string')),
        ],
        responses: [
            new OA\Response(response: 200, description: 'Successful response.', content: new OA\JsonContent(properties: [new OA\Property(property: 'success', type: 'boolean', example: true), new OA\Property(property: 'message', type: 'string'), new OA\Property(property: 'data', type: 'object', properties: [new OA\Property(property: 'evaluations', type: 'string')]), new OA\Property(property: 'request_id', type: 'string')])),
            new OA\Response(response: 401, description: 'Unauthenticated.', content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse')),
            new OA\Response(response: 403, description: 'Access denied or account inactive.', content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse')),
            new OA\Response(response: 404, description: 'Resource not found.', content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse')),
        ],
    )]
    public function endpoint0032(): void {}

    #[OA\Get(
        path: '/v1/projects/{project}/extension-requests',
        operationId: 'routeInventory0033',
        tags: ['Projects'],
        summary: 'Index extensions projects extension requests',
        description: 'Index extensions projects extension requests. The response schema below shows the fields returned on success.',
        security: [['cookieAuth' => []], ['bearerAuth' => []]],
        parameters: [
            new OA\Parameter(ref: '#/components/parameters/AcceptLanguage'),
            new OA\Parameter(name: 'project', in: 'path', required: true, schema: new OA\Schema(type: 'string')),
        ],
        responses: [
            new OA\Response(response: 200, description: 'Successful response.', content: new OA\JsonContent(properties: [new OA\Property(property: 'success', type: 'boolean', example: true), new OA\Property(property: 'message', type: 'string'), new OA\Property(property: 'data', type: 'object', properties: [new OA\Property(property: 'extension_requests', type: 'string')]), new OA\Property(property: 'request_id', type: 'string')])),
            new OA\Response(response: 401, description: 'Unauthenticated.', content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse')),
            new OA\Response(response: 403, description: 'Access denied or account inactive.', content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse')),
            new OA\Response(response: 404, description: 'Resource not found.', content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse')),
        ],
    )]
    public function endpoint0033(): void {}

    #[OA\Get(
        path: '/v1/projects/{project}/milestones',
        operationId: 'routeInventory0034',
        tags: ['Projects'],
        summary: 'Milestones projects milestones',
        description: 'Milestones projects milestones. The response schema below shows the fields returned on success.',
        security: [['cookieAuth' => []], ['bearerAuth' => []]],
        parameters: [
            new OA\Parameter(ref: '#/components/parameters/AcceptLanguage'),
            new OA\Parameter(name: 'project', in: 'path', required: true, schema: new OA\Schema(type: 'string')),
        ],
        responses: [
            new OA\Response(response: 200, description: 'Successful response.', content: new OA\JsonContent(properties: [new OA\Property(property: 'success', type: 'boolean', example: true), new OA\Property(property: 'message', type: 'string'), new OA\Property(property: 'data', type: 'object', properties: [new OA\Property(property: 'milestones', type: 'string')]), new OA\Property(property: 'request_id', type: 'string')])),
            new OA\Response(response: 401, description: 'Unauthenticated.', content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse')),
            new OA\Response(response: 403, description: 'Access denied or account inactive.', content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse')),
            new OA\Response(response: 404, description: 'Resource not found.', content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse')),
        ],
    )]
    public function endpoint0034(): void {}

    #[OA\Get(
        path: '/v1/projects/{project}/self-reflection',
        operationId: 'routeInventory0035',
        tags: ['Projects'],
        summary: 'Get projects self reflection',
        description: 'Get projects self reflection. The response schema below shows the fields returned on success.',
        security: [['cookieAuth' => []], ['bearerAuth' => []]],
        parameters: [
            new OA\Parameter(ref: '#/components/parameters/AcceptLanguage'),
            new OA\Parameter(name: 'project', in: 'path', required: true, schema: new OA\Schema(type: 'string')),
        ],
        responses: [
            new OA\Response(response: 200, description: 'Successful response.', content: new OA\JsonContent(properties: [new OA\Property(property: 'success', type: 'boolean', example: true), new OA\Property(property: 'message', type: 'string'), new OA\Property(property: 'data', type: 'object', properties: [new OA\Property(property: 'self_reflection', type: 'string')]), new OA\Property(property: 'request_id', type: 'string')])),
            new OA\Response(response: 401, description: 'Unauthenticated.', content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse')),
            new OA\Response(response: 403, description: 'Access denied or account inactive.', content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse')),
            new OA\Response(response: 404, description: 'Resource not found.', content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse')),
        ],
    )]
    public function endpoint0035(): void {}

    #[OA\Get(
        path: '/v1/projects/{project}/submissions',
        operationId: 'routeInventory0036',
        tags: ['Projects'],
        summary: 'List projects submissions',
        description: 'List projects submissions. The response schema below shows the fields returned on success.',
        security: [['cookieAuth' => []], ['bearerAuth' => []]],
        parameters: [
            new OA\Parameter(ref: '#/components/parameters/AcceptLanguage'),
            new OA\Parameter(name: 'project', in: 'path', required: true, schema: new OA\Schema(type: 'string')),
            new OA\Parameter(name: 'milestone_id', in: 'query', required: false, schema: new OA\Schema(type: 'string')),
            new OA\Parameter(name: 'mine', in: 'query', required: false, schema: new OA\Schema(type: 'string')),
        ],
        responses: [
            new OA\Response(response: 200, description: 'Successful response.', content: new OA\JsonContent(properties: [new OA\Property(property: 'success', type: 'boolean', example: true), new OA\Property(property: 'message', type: 'string'), new OA\Property(property: 'data', type: 'object', properties: [new OA\Property(property: 'submissions', type: 'string')]), new OA\Property(property: 'request_id', type: 'string')])),
            new OA\Response(response: 401, description: 'Unauthenticated.', content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse')),
            new OA\Response(response: 403, description: 'Access denied or account inactive.', content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse')),
            new OA\Response(response: 404, description: 'Resource not found.', content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse')),
        ],
    )]
    public function endpoint0036(): void {}

    #[OA\Get(
        path: '/v1/projects/{project}/team',
        operationId: 'routeInventory0037',
        tags: ['Projects'],
        summary: 'Get projects team',
        description: 'Get projects team. The response schema below shows the fields returned on success.',
        security: [['cookieAuth' => []], ['bearerAuth' => []]],
        parameters: [
            new OA\Parameter(ref: '#/components/parameters/AcceptLanguage'),
            new OA\Parameter(name: 'project', in: 'path', required: true, schema: new OA\Schema(type: 'string')),
        ],
        responses: [
            new OA\Response(response: 200, description: 'Successful response.', content: new OA\JsonContent(properties: [new OA\Property(property: 'success', type: 'boolean', example: true), new OA\Property(property: 'message', type: 'string', example: 'Project team retrieved successfully.'), new OA\Property(property: 'data', type: 'object', additionalProperties: true), new OA\Property(property: 'request_id', type: 'string')])),
            new OA\Response(response: 401, description: 'Unauthenticated.', content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse')),
            new OA\Response(response: 403, description: 'Access denied or account inactive.', content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse')),
            new OA\Response(response: 404, description: 'Resource not found.', content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse')),
        ],
    )]
    public function endpoint0037(): void {}

    #[OA\Get(
        path: '/v1/projects/{project}/workspace',
        operationId: 'routeInventory0038',
        tags: ['Projects'],
        summary: 'Workspace projects workspace',
        description: 'Workspace projects workspace. The response schema below shows the fields returned on success.',
        security: [['cookieAuth' => []], ['bearerAuth' => []]],
        parameters: [
            new OA\Parameter(ref: '#/components/parameters/AcceptLanguage'),
            new OA\Parameter(name: 'project', in: 'path', required: true, schema: new OA\Schema(type: 'string')),
        ],
        responses: [
            new OA\Response(response: 200, description: 'Successful response.', content: new OA\JsonContent(properties: [new OA\Property(property: 'success', type: 'boolean', example: true), new OA\Property(property: 'message', type: 'string'), new OA\Property(property: 'data', type: 'object', additionalProperties: true), new OA\Property(property: 'request_id', type: 'string')])),
            new OA\Response(response: 401, description: 'Unauthenticated.', content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse')),
            new OA\Response(response: 403, description: 'Access denied or account inactive.', content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse')),
            new OA\Response(response: 404, description: 'Resource not found.', content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse')),
        ],
    )]
    public function endpoint0038(): void {}

    #[OA\Get(
        path: '/v1/r/{token}',
        operationId: 'routeInventory0039',
        tags: ['R'],
        summary: 'Public record',
        description: 'Public record. The response schema below shows the fields returned on success.',
        parameters: [
            new OA\Parameter(ref: '#/components/parameters/AcceptLanguage'),
            new OA\Parameter(name: 'token', in: 'path', required: true, schema: new OA\Schema(type: 'string')),
        ],
        responses: [
            new OA\Response(response: 200, description: 'Successful response.', content: new OA\JsonContent(properties: [new OA\Property(property: 'success', type: 'boolean', example: true), new OA\Property(property: 'message', type: 'string'), new OA\Property(property: 'data', type: 'object', properties: [new OA\Property(property: 'record', type: 'object', additionalProperties: true)]), new OA\Property(property: 'request_id', type: 'string')])),
            new OA\Response(response: 404, description: 'Resource not found.', content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse')),
        ],
    )]
    public function endpoint0039(): void {}

    #[OA\Get(
        path: '/v1/recommendations/hidden',
        operationId: 'routeInventory0040',
        tags: ['Recommendations'],
        summary: 'List hidden recommendations',
        description: 'Returns hidden cards, including the learner\'s latest rating or null for each recommendation.',
        security: [['cookieAuth' => []], ['bearerAuth' => []]],
        parameters: [
            new OA\Parameter(ref: '#/components/parameters/AcceptLanguage'),
            new OA\Parameter(name: 'per_page', in: 'query', required: false, schema: new OA\Schema(type: 'integer')),
            new OA\Parameter(name: 'page', in: 'query', required: false, schema: new OA\Schema(type: 'integer')),
        ],
        responses: [
            new OA\Response(response: 200, description: 'Hidden recommendations retrieved.', content: new OA\JsonContent(properties: [new OA\Property(property: 'data', type: 'array', items: new OA\Items(ref: '#/components/schemas/TypedRecommendationCard'))])),
            new OA\Response(response: 401, description: 'Unauthenticated.', content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse')),
            new OA\Response(response: 403, description: 'Access denied or account inactive.', content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse')),
        ],
    )]
    public function endpoint0040(): void {}

    #[OA\Get(
        path: '/v1/recommendations/saved',
        operationId: 'routeInventory0041',
        tags: ['Recommendations'],
        summary: 'List saved recommendations',
        description: 'Returns saved cards, including the learner\'s latest rating or null for each recommendation.',
        security: [['cookieAuth' => []], ['bearerAuth' => []]],
        parameters: [
            new OA\Parameter(ref: '#/components/parameters/AcceptLanguage'),
            new OA\Parameter(name: 'per_page', in: 'query', required: false, schema: new OA\Schema(type: 'integer')),
            new OA\Parameter(name: 'page', in: 'query', required: false, schema: new OA\Schema(type: 'integer')),
        ],
        responses: [
            new OA\Response(response: 200, description: 'Saved recommendations retrieved.', content: new OA\JsonContent(properties: [new OA\Property(property: 'data', type: 'array', items: new OA\Items(ref: '#/components/schemas/TypedRecommendationCard'))])),
            new OA\Response(response: 401, description: 'Unauthenticated.', content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse')),
            new OA\Response(response: 403, description: 'Access denied or account inactive.', content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse')),
        ],
    )]
    public function endpoint0041(): void {}

    #[OA\Get(
        path: '/v1/recommendations/{recommendation}/explanation',
        operationId: 'routeInventory0042',
        tags: ['Recommendations'],
        summary: 'Explanation recommendations explanation',
        description: 'Explanation recommendations explanation. The response schema below shows the fields returned on success.',
        security: [['cookieAuth' => []], ['bearerAuth' => []]],
        parameters: [
            new OA\Parameter(ref: '#/components/parameters/AcceptLanguage'),
            new OA\Parameter(name: 'recommendation', in: 'path', required: true, schema: new OA\Schema(type: 'string')),
        ],
        responses: [
            new OA\Response(response: 200, description: 'Successful response.', content: new OA\JsonContent(properties: [new OA\Property(property: 'data', type: 'object', properties: [new OA\Property(property: 'matched_skills', type: 'string'), new OA\Property(property: 'gaps', type: 'string'), new OA\Property(property: 'goal_relevance', type: 'string'), new OA\Property(property: 'limiting_factors', type: 'string'), new OA\Property(property: 'score_components', type: 'string'), new OA\Property(property: 'unmet_requirements', type: 'string'), new OA\Property(property: 'expected_growth', type: 'object', additionalProperties: true), new OA\Property(property: 'algorithm_version', type: 'string'), new OA\Property(property: 'config_version', type: 'string'), new OA\Property(property: 'calculated_at', type: 'string'), new OA\Property(property: 'configuration', type: 'string')])])),
            new OA\Response(response: 401, description: 'Unauthenticated.', content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse')),
            new OA\Response(response: 403, description: 'Access denied or account inactive.', content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse')),
            new OA\Response(response: 404, description: 'Resource not found.', content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse')),
        ],
    )]
    public function endpoint0042(): void {}

    #[OA\Get(
        path: '/v1/roadmap-actions/{action}/resources',
        operationId: 'routeInventory0043',
        tags: ['Roadmap Actions'],
        summary: 'List roadmap actions resources',
        description: 'List roadmap actions resources. The response schema below shows the fields returned on success.',
        security: [['cookieAuth' => []], ['bearerAuth' => []]],
        parameters: [
            new OA\Parameter(ref: '#/components/parameters/AcceptLanguage'),
            new OA\Parameter(name: 'action', in: 'path', required: true, schema: new OA\Schema(type: 'string')),
        ],
        responses: [
            new OA\Response(response: 200, description: 'Successful response.', content: new OA\JsonContent(properties: [new OA\Property(property: 'data', type: 'object', properties: [new OA\Property(property: 'resources', type: 'string'), new OA\Property(property: 'activity', type: 'string')])])),
            new OA\Response(response: 401, description: 'Unauthenticated.', content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse')),
            new OA\Response(response: 403, description: 'Access denied or account inactive.', content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse')),
            new OA\Response(response: 404, description: 'Resource not found.', content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse')),
        ],
    )]
    public function endpoint0043(): void {}

    #[OA\Get(
        path: '/v1/rubrics',
        operationId: 'routeInventory0044',
        parameters: [new OA\Parameter(ref: '#/components/parameters/AcceptLanguage')],
        tags: ['Rubrics'],
        summary: 'List rubrics',
        description: 'List rubrics. The response schema below shows the fields returned on success.',
        security: [['cookieAuth' => []], ['bearerAuth' => []]],
        responses: [
            new OA\Response(response: 200, description: 'Successful response.', content: new OA\JsonContent(properties: [new OA\Property(property: 'success', type: 'boolean', example: true), new OA\Property(property: 'message', type: 'string', example: 'Rubrics retrieved successfully.'), new OA\Property(property: 'data', type: 'object', additionalProperties: true), new OA\Property(property: 'request_id', type: 'string')])),
            new OA\Response(response: 401, description: 'Unauthenticated.', content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse')),
            new OA\Response(response: 403, description: 'Access denied or account inactive.', content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse')),
        ],
    )]
    public function endpoint0044(): void {}

    #[OA\Get(
        path: '/v1/submissions/{submission}',
        operationId: 'routeInventory0045',
        tags: ['Submissions'],
        summary: 'Get submissions',
        description: 'Get submissions. The response schema below shows the fields returned on success.',
        security: [['cookieAuth' => []], ['bearerAuth' => []]],
        parameters: [
            new OA\Parameter(ref: '#/components/parameters/AcceptLanguage'),
            new OA\Parameter(name: 'submission', in: 'path', required: true, schema: new OA\Schema(type: 'string')),
        ],
        responses: [
            new OA\Response(response: 200, description: 'Successful response.', content: new OA\JsonContent(properties: [new OA\Property(property: 'success', type: 'boolean', example: true), new OA\Property(property: 'message', type: 'string'), new OA\Property(property: 'data', type: 'object', properties: [new OA\Property(property: 'submission', type: 'string')]), new OA\Property(property: 'request_id', type: 'string')])),
            new OA\Response(response: 401, description: 'Unauthenticated.', content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse')),
            new OA\Response(response: 403, description: 'Access denied or account inactive.', content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse')),
            new OA\Response(response: 404, description: 'Resource not found.', content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse')),
        ],
    )]
    public function endpoint0045(): void {}

    #[OA\Get(
        path: '/v1/submissions/{submission}/file',
        operationId: 'routeInventory0046',
        tags: ['Submissions'],
        summary: 'File submissions file',
        description: 'File submissions file. The response schema below shows the fields returned on success.',
        security: [['cookieAuth' => []], ['bearerAuth' => []]],
        parameters: [
            new OA\Parameter(ref: '#/components/parameters/AcceptLanguage'),
            new OA\Parameter(name: 'submission', in: 'path', required: true, schema: new OA\Schema(type: 'string')),
        ],
        responses: [
            new OA\Response(response: 200, description: 'Successful response.', content: new OA\MediaType(mediaType: 'application/octet-stream', schema: new OA\Schema(type: 'string', format: 'binary'))),
            new OA\Response(response: 401, description: 'Unauthenticated.', content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse')),
            new OA\Response(response: 403, description: 'Access denied or account inactive.', content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse')),
            new OA\Response(response: 404, description: 'Resource not found.', content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse')),
        ],
    )]
    public function endpoint0046(): void {}

    #[OA\Get(
        path: '/v1/submissions/{submission}/first-pass-check',
        operationId: 'routeInventory0047',
        tags: ['Submissions'],
        summary: 'First pass submissions first pass check',
        description: 'First pass submissions first pass check. The response schema below shows the fields returned on success.',
        security: [['cookieAuth' => []], ['bearerAuth' => []]],
        parameters: [
            new OA\Parameter(ref: '#/components/parameters/AcceptLanguage'),
            new OA\Parameter(name: 'submission', in: 'path', required: true, schema: new OA\Schema(type: 'string')),
        ],
        responses: [
            new OA\Response(response: 200, description: 'Successful response.', content: new OA\JsonContent(properties: [new OA\Property(property: 'success', type: 'boolean', example: true), new OA\Property(property: 'message', type: 'string'), new OA\Property(property: 'data', type: 'object', properties: [new OA\Property(property: 'first_pass_check', type: 'string')]), new OA\Property(property: 'request_id', type: 'string')])),
            new OA\Response(response: 401, description: 'Unauthenticated.', content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse')),
            new OA\Response(response: 403, description: 'Access denied or account inactive.', content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse')),
            new OA\Response(response: 404, description: 'Resource not found.', content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse')),
        ],
    )]
    public function endpoint0047(): void {}

    #[OA\Get(
        path: '/v1/support/avatar/{user}',
        operationId: 'routeInventory0048',
        tags: ['Support'],
        summary: 'Avatar support avatar',
        description: 'Avatar support avatar. The response schema below shows the fields returned on success.',
        security: [['cookieAuth' => []], ['bearerAuth' => []]],
        parameters: [
            new OA\Parameter(ref: '#/components/parameters/AcceptLanguage'),
            new OA\Parameter(name: 'user', in: 'path', required: true, schema: new OA\Schema(type: 'string')),
        ],
        responses: [
            new OA\Response(response: 200, description: 'Successful response.', content: new OA\MediaType(mediaType: 'application/octet-stream', schema: new OA\Schema(type: 'string', format: 'binary'))),
            new OA\Response(response: 401, description: 'Unauthenticated.', content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse')),
            new OA\Response(response: 403, description: 'Access denied or account inactive.', content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse')),
            new OA\Response(response: 404, description: 'Resource not found.', content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse')),
        ],
    )]
    public function endpoint0048(): void {}

    #[OA\Get(
        path: '/v1/support/requests',
        operationId: 'routeInventory0049',
        tags: ['Support'],
        summary: 'List support requests',
        description: 'List support requests. The response schema below shows the fields returned on success.',
        security: [['cookieAuth' => []], ['bearerAuth' => []]],
        parameters: [
            new OA\Parameter(ref: '#/components/parameters/AcceptLanguage'),
            new OA\Parameter(name: 'per_page', in: 'query', required: false, schema: new OA\Schema(type: 'integer')),
            new OA\Parameter(name: 'page', in: 'query', required: false, schema: new OA\Schema(type: 'integer')),
        ],
        responses: [
            new OA\Response(response: 200, description: 'Successful response.', content: new OA\JsonContent(properties: [new OA\Property(property: 'data', type: 'object', additionalProperties: true)])),
            new OA\Response(response: 401, description: 'Unauthenticated.', content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse')),
            new OA\Response(response: 403, description: 'Access denied or account inactive.', content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse')),
        ],
    )]
    public function endpoint0049(): void {}

    #[OA\Get(
        path: '/v1/support/requests/{supportRequest}',
        operationId: 'routeInventory0050',
        tags: ['Support'],
        summary: 'Get support requests',
        description: 'Get support requests. The response schema below shows the fields returned on success.',
        security: [['cookieAuth' => []], ['bearerAuth' => []]],
        parameters: [
            new OA\Parameter(ref: '#/components/parameters/AcceptLanguage'),
            new OA\Parameter(name: 'supportRequest', in: 'path', required: true, schema: new OA\Schema(type: 'string')),
        ],
        responses: [
            new OA\Response(response: 200, description: 'Successful response.', content: new OA\JsonContent(properties: [new OA\Property(property: 'data', type: 'object', additionalProperties: true)])),
            new OA\Response(response: 401, description: 'Unauthenticated.', content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse')),
            new OA\Response(response: 403, description: 'Access denied or account inactive.', content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse')),
            new OA\Response(response: 404, description: 'Resource not found.', content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse')),
        ],
    )]
    public function endpoint0050(): void {}

    #[OA\Get(
        path: '/v1/talent/candidates/{student}/notes',
        operationId: 'routeInventory0051',
        tags: ['Talent Discovery'],
        summary: 'Index notes talent candidates notes',
        description: 'Index notes talent candidates notes. The response schema below shows the fields returned on success.',
        security: [['cookieAuth' => []], ['bearerAuth' => []]],
        parameters: [
            new OA\Parameter(ref: '#/components/parameters/AcceptLanguage'),
            new OA\Parameter(name: 'student', in: 'path', required: true, schema: new OA\Schema(type: 'string')),
            new OA\Parameter(name: 'per_page', in: 'query', required: false, schema: new OA\Schema(type: 'integer')),
        ],
        responses: [
            new OA\Response(response: 200, description: 'Successful response.', content: new OA\JsonContent(properties: [new OA\Property(property: 'success', type: 'boolean', example: true), new OA\Property(property: 'message', type: 'string', example: 'Candidate notes retrieved successfully.'), new OA\Property(property: 'data', type: 'array', items: new OA\Items(type: 'object', additionalProperties: true)), new OA\Property(property: 'meta', type: 'object', additionalProperties: true), new OA\Property(property: 'request_id', type: 'string')])),
            new OA\Response(response: 401, description: 'Unauthenticated.', content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse')),
            new OA\Response(response: 403, description: 'Access denied or account inactive.', content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse')),
            new OA\Response(response: 404, description: 'Resource not found.', content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse')),
        ],
    )]
    public function endpoint0051(): void {}

    #[OA\Get(
        path: '/v1/talent/funnel',
        operationId: 'routeInventory0052',
        parameters: [new OA\Parameter(ref: '#/components/parameters/AcceptLanguage')],
        tags: ['Talent Discovery'],
        summary: 'Funnel talent funnel',
        description: 'Funnel talent funnel. The response schema below shows the fields returned on success.',
        security: [['cookieAuth' => []], ['bearerAuth' => []]],
        responses: [
            new OA\Response(response: 200, description: 'Successful response.', content: new OA\JsonContent(properties: [new OA\Property(property: 'success', type: 'boolean', example: true), new OA\Property(property: 'message', type: 'string', example: 'Talent funnel retrieved successfully.'), new OA\Property(property: 'data', type: 'object', additionalProperties: true), new OA\Property(property: 'request_id', type: 'string')])),
            new OA\Response(response: 401, description: 'Unauthenticated.', content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse')),
            new OA\Response(response: 403, description: 'Access denied or account inactive.', content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse')),
        ],
    )]
    public function endpoint0052(): void {}

    #[OA\Get(
        path: '/v1/talent/invitations/me',
        operationId: 'routeInventory0053',
        tags: ['Talent Discovery'],
        summary: 'List talent invitations me',
        description: 'List talent invitations me. The response schema below shows the fields returned on success.',
        security: [['cookieAuth' => []], ['bearerAuth' => []]],
        parameters: [
            new OA\Parameter(ref: '#/components/parameters/AcceptLanguage'),
            new OA\Parameter(name: 'per_page', in: 'query', required: false, schema: new OA\Schema(type: 'integer')),
            new OA\Parameter(name: 'page', in: 'query', required: false, schema: new OA\Schema(type: 'integer')),
        ],
        responses: [
            new OA\Response(response: 200, description: 'Successful response.', content: new OA\JsonContent(properties: [new OA\Property(property: 'data', type: 'array', items: new OA\Items(type: 'object', additionalProperties: true)), new OA\Property(property: 'meta', type: 'object', properties: [new OA\Property(property: 'current_page', type: 'integer'), new OA\Property(property: 'last_page', type: 'integer'), new OA\Property(property: 'total', type: 'integer'), new OA\Property(property: 'per_page', type: 'integer')])])),
            new OA\Response(response: 401, description: 'Unauthenticated.', content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse')),
            new OA\Response(response: 403, description: 'Access denied or account inactive.', content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse')),
        ],
    )]
    public function endpoint0053(): void {}

    #[OA\Get(
        path: '/v1/talent/invitations/{invitation}',
        operationId: 'routeInventory0054',
        tags: ['Talent Discovery'],
        summary: 'Get talent invitations',
        description: 'Get talent invitations. The response schema below shows the fields returned on success.',
        security: [['cookieAuth' => []], ['bearerAuth' => []]],
        parameters: [
            new OA\Parameter(ref: '#/components/parameters/AcceptLanguage'),
            new OA\Parameter(name: 'invitation', in: 'path', required: true, schema: new OA\Schema(type: 'string')),
        ],
        responses: [
            new OA\Response(response: 200, description: 'Successful response.', content: new OA\JsonContent(properties: [new OA\Property(property: 'data', type: 'object', additionalProperties: true)])),
            new OA\Response(response: 401, description: 'Unauthenticated.', content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse')),
            new OA\Response(response: 403, description: 'Access denied or account inactive.', content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse')),
            new OA\Response(response: 404, description: 'Resource not found.', content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse')),
        ],
    )]
    public function endpoint0054(): void {}

    #[OA\Get(
        path: '/v1/talent/lists',
        operationId: 'routeInventory0055',
        tags: ['Talent Discovery'],
        summary: 'Index lists talent lists',
        description: 'Index lists talent lists. The response schema below shows the fields returned on success.',
        security: [['cookieAuth' => []], ['bearerAuth' => []]],
        parameters: [
            new OA\Parameter(ref: '#/components/parameters/AcceptLanguage'),
            new OA\Parameter(name: 'per_page', in: 'query', required: false, schema: new OA\Schema(type: 'integer')),
        ],
        responses: [
            new OA\Response(response: 200, description: 'Successful response.', content: new OA\JsonContent(properties: [new OA\Property(property: 'success', type: 'boolean', example: true), new OA\Property(property: 'message', type: 'string', example: 'Talent lists retrieved successfully.'), new OA\Property(property: 'data', type: 'array', items: new OA\Items(type: 'object', additionalProperties: true)), new OA\Property(property: 'meta', type: 'object', additionalProperties: true), new OA\Property(property: 'request_id', type: 'string')])),
            new OA\Response(response: 401, description: 'Unauthenticated.', content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse')),
            new OA\Response(response: 403, description: 'Access denied or account inactive.', content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse')),
        ],
    )]
    public function endpoint0055(): void {}

    #[OA\Get(
        path: '/v1/talent/lists/{list}',
        operationId: 'routeInventory0056',
        tags: ['Talent Discovery'],
        summary: 'Show list talent lists',
        description: 'Show list talent lists. The response schema below shows the fields returned on success.',
        security: [['cookieAuth' => []], ['bearerAuth' => []]],
        parameters: [
            new OA\Parameter(ref: '#/components/parameters/AcceptLanguage'),
            new OA\Parameter(name: 'list', in: 'path', required: true, schema: new OA\Schema(type: 'string')),
        ],
        responses: [
            new OA\Response(response: 200, description: 'Successful response.', content: new OA\JsonContent(properties: [new OA\Property(property: 'data', type: 'object', additionalProperties: true)])),
            new OA\Response(response: 401, description: 'Unauthenticated.', content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse')),
            new OA\Response(response: 403, description: 'Access denied or account inactive.', content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse')),
            new OA\Response(response: 404, description: 'Resource not found.', content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse')),
        ],
    )]
    public function endpoint0056(): void {}

    #[OA\Get(
        path: '/v1/team-invitations/{invitation}',
        operationId: 'routeInventory0057',
        tags: ['Team Invitations'],
        summary: 'Get team invitations',
        description: 'Get team invitations. The response schema below shows the fields returned on success.',
        security: [['cookieAuth' => []], ['bearerAuth' => []]],
        parameters: [
            new OA\Parameter(ref: '#/components/parameters/AcceptLanguage'),
            new OA\Parameter(name: 'invitation', in: 'path', required: true, schema: new OA\Schema(type: 'string')),
        ],
        responses: [
            new OA\Response(response: 200, description: 'Successful response.', content: new OA\JsonContent(properties: [new OA\Property(property: 'success', type: 'boolean', example: true), new OA\Property(property: 'message', type: 'string', example: 'Invitation retrieved successfully.'), new OA\Property(property: 'data', type: 'object', additionalProperties: true), new OA\Property(property: 'request_id', type: 'string')])),
            new OA\Response(response: 401, description: 'Unauthenticated.', content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse')),
            new OA\Response(response: 403, description: 'Access denied or account inactive.', content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse')),
            new OA\Response(response: 404, description: 'Resource not found.', content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse')),
        ],
    )]
    public function endpoint0057(): void {}

    #[OA\Get(
        path: '/v1/verify/{reference}',
        operationId: 'routeInventory0058',
        tags: ['Verify'],
        summary: 'Verify',
        description: 'Verify. The response schema below shows the fields returned on success.',
        parameters: [
            new OA\Parameter(ref: '#/components/parameters/AcceptLanguage'),
            new OA\Parameter(name: 'reference', in: 'path', required: true, schema: new OA\Schema(type: 'string')),
        ],
        responses: [
            new OA\Response(response: 200, description: 'Successful response.', content: new OA\JsonContent(properties: [new OA\Property(property: 'success', type: 'boolean', example: true), new OA\Property(property: 'message', type: 'string'), new OA\Property(property: 'data', type: 'object', properties: [new OA\Property(property: 'verification', type: 'string')]), new OA\Property(property: 'request_id', type: 'string')])),
            new OA\Response(response: 404, description: 'Resource not found.', content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse')),
        ],
    )]
    public function endpoint0058(): void {}

    #[OA\Patch(
        path: '/v1/admin/rubric-versions/{rubric}',
        operationId: 'routeInventory0059',
        tags: ['Admin'],
        summary: 'Update admin rubric versions',
        description: 'Update admin rubric versions. The response schema below shows the fields returned on success.',
        security: [['cookieAuth' => []], ['bearerAuth' => []]],
        parameters: [
            new OA\Parameter(ref: '#/components/parameters/AcceptLanguage'),
            new OA\Parameter(name: 'rubric', in: 'path', required: true, schema: new OA\Schema(type: 'string')),
        ],
        requestBody: new OA\RequestBody(required: false, content: new OA\MediaType(mediaType: 'application/json', schema: new OA\Schema(type: 'object', properties: [new OA\Property(property: 'title', type: 'string'), new OA\Property(property: 'description', type: 'string'), new OA\Property(property: 'applicable_project_types', type: 'array', items: new OA\Items(type: 'object', additionalProperties: true)), new OA\Property(property: 'score_min', type: 'number'), new OA\Property(property: 'score_max', type: 'number'), new OA\Property(property: 'dimensions', type: 'array', items: new OA\Items(type: 'object', additionalProperties: true))]))),
        responses: [
            new OA\Response(response: 200, description: 'Successful response.', content: new OA\JsonContent(properties: [new OA\Property(property: 'success', type: 'boolean', example: true), new OA\Property(property: 'message', type: 'string'), new OA\Property(property: 'data', type: 'object', properties: [new OA\Property(property: 'rubric', type: 'object', additionalProperties: true)]), new OA\Property(property: 'request_id', type: 'string')])),
            new OA\Response(response: 401, description: 'Unauthenticated.', content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse')),
            new OA\Response(response: 403, description: 'Access denied or account inactive.', content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse')),
            new OA\Response(response: 404, description: 'Resource not found.', content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse')),
            new OA\Response(response: 422, description: 'Validation failed.', content: new OA\JsonContent(ref: '#/components/schemas/ValidationErrorResponse')),
        ],
    )]
    public function endpoint0059(): void {}

    #[OA\Patch(
        path: '/v1/auth/me',
        operationId: 'routeInventory0060',
        parameters: [new OA\Parameter(ref: '#/components/parameters/AcceptLanguage')],
        tags: ['Authentication'],
        summary: 'Update me auth me',
        description: 'Update me auth me. The response schema below shows the fields returned on success.',
        security: [['cookieAuth' => []], ['bearerAuth' => []]],
        requestBody: new OA\RequestBody(required: false, content: new OA\MediaType(mediaType: 'application/json', schema: new OA\Schema(type: 'object', properties: [new OA\Property(property: 'name', type: 'string'), new OA\Property(property: 'phone', type: 'string'), new OA\Property(property: 'locale', type: 'string')]))),
        responses: [
            new OA\Response(response: 200, description: 'Successful response.', content: new OA\JsonContent(properties: [new OA\Property(property: 'success', type: 'boolean', example: true), new OA\Property(property: 'message', type: 'string', example: 'Account details updated successfully.'), new OA\Property(property: 'data', type: 'object', properties: [new OA\Property(property: 'user', type: 'string')])])),
            new OA\Response(response: 401, description: 'Unauthenticated.', content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse')),
            new OA\Response(response: 403, description: 'Access denied or account inactive.', content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse')),
            new OA\Response(response: 422, description: 'Validation failed.', content: new OA\JsonContent(ref: '#/components/schemas/ValidationErrorResponse')),
        ],
    )]
    public function endpoint0060(): void {}

    #[OA\Patch(
        path: '/v1/evaluations/{evaluation}',
        operationId: 'routeInventory0061',
        tags: ['Evaluations'],
        summary: 'Update evaluations',
        description: 'Update evaluations. The response schema below shows the fields returned on success.',
        security: [['cookieAuth' => []], ['bearerAuth' => []]],
        parameters: [
            new OA\Parameter(ref: '#/components/parameters/AcceptLanguage'),
            new OA\Parameter(name: 'evaluation', in: 'path', required: true, schema: new OA\Schema(type: 'string')),
        ],
        requestBody: new OA\RequestBody(required: false, content: new OA\MediaType(mediaType: 'application/json', schema: new OA\Schema(type: 'object', properties: [new OA\Property(property: 'dimension_scores', type: 'array', items: new OA\Items(type: 'object', additionalProperties: true)), new OA\Property(property: 'team_outcome', type: 'string'), new OA\Property(property: 'individual_contribution', type: 'string'), new OA\Property(property: 'improvement_guidance', type: 'string'), new OA\Property(property: 'confidential_notes', type: 'string')]))),
        responses: [
            new OA\Response(response: 200, description: 'Successful response.', content: new OA\JsonContent(properties: [new OA\Property(property: 'success', type: 'boolean', example: true), new OA\Property(property: 'message', type: 'string'), new OA\Property(property: 'data', type: 'object', properties: [new OA\Property(property: 'evaluation', type: 'object', additionalProperties: true)]), new OA\Property(property: 'request_id', type: 'string')])),
            new OA\Response(response: 401, description: 'Unauthenticated.', content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse')),
            new OA\Response(response: 403, description: 'Access denied or account inactive.', content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse')),
            new OA\Response(response: 404, description: 'Resource not found.', content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse')),
            new OA\Response(response: 422, description: 'Validation failed.', content: new OA\JsonContent(ref: '#/components/schemas/ValidationErrorResponse')),
        ],
    )]
    public function endpoint0061(): void {}

    #[OA\Patch(
        path: '/v1/extension-requests/{extension}',
        operationId: 'routeInventory0062',
        tags: ['Extension Requests'],
        summary: 'Decide extension extension requests',
        description: 'Decide extension extension requests. The response schema below shows the fields returned on success.',
        security: [['cookieAuth' => []], ['bearerAuth' => []]],
        parameters: [
            new OA\Parameter(ref: '#/components/parameters/AcceptLanguage'),
            new OA\Parameter(name: 'extension', in: 'path', required: true, schema: new OA\Schema(type: 'string')),
        ],
        requestBody: new OA\RequestBody(required: true, content: new OA\MediaType(mediaType: 'application/json', schema: new OA\Schema(type: 'object', properties: [new OA\Property(property: 'decision', type: 'string'), new OA\Property(property: 'new_due_date', type: 'string'), new OA\Property(property: 'reason', type: 'string')], required: ['decision']))),
        responses: [
            new OA\Response(response: 200, description: 'Successful response.', content: new OA\JsonContent(properties: [new OA\Property(property: 'success', type: 'boolean', example: true), new OA\Property(property: 'message', type: 'string'), new OA\Property(property: 'data', type: 'object', properties: [new OA\Property(property: 'extension_request', type: 'string')]), new OA\Property(property: 'request_id', type: 'string')])),
            new OA\Response(response: 401, description: 'Unauthenticated.', content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse')),
            new OA\Response(response: 403, description: 'Access denied or account inactive.', content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse')),
            new OA\Response(response: 404, description: 'Resource not found.', content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse')),
            new OA\Response(response: 422, description: 'Validation failed.', content: new OA\JsonContent(ref: '#/components/schemas/ValidationErrorResponse')),
        ],
    )]
    public function endpoint0062(): void {}

    #[OA\Patch(
        path: '/v1/milestones/{milestone}',
        operationId: 'routeInventory0063',
        tags: ['Milestones'],
        summary: 'Update milestone milestones',
        description: 'Update milestone milestones. The response schema below shows the fields returned on success.',
        security: [['cookieAuth' => []], ['bearerAuth' => []]],
        parameters: [
            new OA\Parameter(ref: '#/components/parameters/AcceptLanguage'),
            new OA\Parameter(name: 'milestone', in: 'path', required: true, schema: new OA\Schema(type: 'string')),
        ],
        requestBody: new OA\RequestBody(required: false, content: new OA\MediaType(mediaType: 'application/json', schema: new OA\Schema(type: 'object', properties: [new OA\Property(property: 'title', type: 'string'), new OA\Property(property: 'description', type: 'string'), new OA\Property(property: 'required_deliverables', type: 'array', items: new OA\Items(type: 'object', additionalProperties: true)), new OA\Property(property: 'submission_type', type: 'string'), new OA\Property(property: 'due_date', type: 'string'), new OA\Property(property: 'effective_deadline', type: 'string'), new OA\Property(property: 'status', type: 'string'), new OA\Property(property: 'order_index', type: 'integer')]))),
        responses: [
            new OA\Response(response: 200, description: 'Successful response.', content: new OA\JsonContent(properties: [new OA\Property(property: 'success', type: 'boolean', example: true), new OA\Property(property: 'message', type: 'string'), new OA\Property(property: 'data', type: 'object', properties: [new OA\Property(property: 'milestone', type: 'string')]), new OA\Property(property: 'request_id', type: 'string')])),
            new OA\Response(response: 401, description: 'Unauthenticated.', content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse')),
            new OA\Response(response: 403, description: 'Access denied or account inactive.', content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse')),
            new OA\Response(response: 404, description: 'Resource not found.', content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse')),
            new OA\Response(response: 422, description: 'Validation failed.', content: new OA\JsonContent(ref: '#/components/schemas/ValidationErrorResponse')),
        ],
    )]
    public function endpoint0063(): void {}

    #[OA\Patch(
        path: '/v1/notifications/{notification}/read',
        operationId: 'routeInventory0064',
        tags: ['Notifications'],
        summary: 'Mark as read notifications read',
        description: 'Mark as read notifications read. The response schema below shows the fields returned on success.',
        security: [['cookieAuth' => []], ['bearerAuth' => []]],
        parameters: [
            new OA\Parameter(ref: '#/components/parameters/AcceptLanguage'),
            new OA\Parameter(name: 'notification', in: 'path', required: true, schema: new OA\Schema(type: 'string')),
        ],
        responses: [
            new OA\Response(response: 200, description: 'Successful response.', content: new OA\JsonContent(properties: [new OA\Property(property: 'data', type: 'object', additionalProperties: true)])),
            new OA\Response(response: 401, description: 'Unauthenticated.', content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse')),
            new OA\Response(response: 403, description: 'Access denied or account inactive.', content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse')),
            new OA\Response(response: 404, description: 'Resource not found.', content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse')),
            new OA\Response(response: 422, description: 'Validation failed.', content: new OA\JsonContent(ref: '#/components/schemas/ValidationErrorResponse')),
        ],
    )]
    public function endpoint0064(): void {}

    #[OA\Patch(
        path: '/v1/profile/me',
        operationId: 'routeInventory0065',
        parameters: [new OA\Parameter(ref: '#/components/parameters/AcceptLanguage')],
        tags: ['Learner Profile'],
        summary: 'Update profile me',
        description: 'Update profile me. The response schema below shows the fields returned on success.',
        security: [['cookieAuth' => []], ['bearerAuth' => []]],
        requestBody: new OA\RequestBody(required: false, content: new OA\MediaType(mediaType: 'application/json', schema: new OA\Schema(type: 'object', properties: [new OA\Property(property: 'name', type: 'string'), new OA\Property(property: 'industry', type: 'string'), new OA\Property(property: 'company_size', type: 'string'), new OA\Property(property: 'website', type: 'string'), new OA\Property(property: 'description', type: 'string'), new OA\Property(property: 'country', type: 'string'), new OA\Property(property: 'city', type: 'string'), new OA\Property(property: 'address', type: 'string'), new OA\Property(property: 'postal_code', type: 'string'), new OA\Property(property: 'contact_email', type: 'string'), new OA\Property(property: 'contact_phone', type: 'string')]))),
        responses: [
            new OA\Response(response: 200, description: 'Successful response.', content: new OA\JsonContent(properties: [new OA\Property(property: 'success', type: 'boolean', example: true), new OA\Property(property: 'message', type: 'string'), new OA\Property(property: 'data', type: 'object', properties: [new OA\Property(property: 'profile', type: 'object', additionalProperties: true), new OA\Property(property: 'changed', type: 'boolean'), new OA\Property(property: 'reverification_triggered', type: 'boolean'), new OA\Property(property: 'reverification', type: 'object', additionalProperties: true)])])),
            new OA\Response(response: 401, description: 'Unauthenticated.', content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse')),
            new OA\Response(response: 403, description: 'Access denied or account inactive.', content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse')),
            new OA\Response(response: 422, description: 'Validation failed.', content: new OA\JsonContent(ref: '#/components/schemas/ValidationErrorResponse')),
        ],
    )]
    public function endpoint0065(): void {}

    #[OA\Patch(
        path: '/v1/profile/me/contact-preferences',
        operationId: 'routeInventory0066',
        parameters: [new OA\Parameter(ref: '#/components/parameters/AcceptLanguage')],
        tags: ['Learner Profile'],
        summary: 'Update preferences profile me contact preferences',
        description: 'Update preferences profile me contact preferences. The response schema below shows the fields returned on success.',
        security: [['cookieAuth' => []], ['bearerAuth' => []]],
        requestBody: new OA\RequestBody(required: true, content: new OA\MediaType(mediaType: 'application/json', schema: new OA\Schema(type: 'object', properties: [new OA\Property(property: 'invitations_allowed', type: 'boolean'), new OA\Property(property: 'messages_allowed', type: 'boolean')], required: ['invitations_allowed', 'messages_allowed']))),
        responses: [
            new OA\Response(response: 200, description: 'Successful response.', content: new OA\JsonContent(properties: [new OA\Property(property: 'data', type: 'object', additionalProperties: true)])),
            new OA\Response(response: 401, description: 'Unauthenticated.', content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse')),
            new OA\Response(response: 403, description: 'Access denied or account inactive.', content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse')),
            new OA\Response(response: 422, description: 'Validation failed.', content: new OA\JsonContent(ref: '#/components/schemas/ValidationErrorResponse')),
        ],
    )]
    public function endpoint0066(): void {}

    #[OA\Patch(
        path: '/v1/profile/me/talent-visibility',
        operationId: 'routeInventory0067',
        parameters: [new OA\Parameter(ref: '#/components/parameters/AcceptLanguage')],
        tags: ['Learner Profile'],
        summary: 'Update visibility profile me talent visibility',
        description: 'Update visibility profile me talent visibility. The response schema below shows the fields returned on success.',
        security: [['cookieAuth' => []], ['bearerAuth' => []]],
        requestBody: new OA\RequestBody(required: true, content: new OA\MediaType(mediaType: 'application/json', schema: new OA\Schema(type: 'object', properties: [new OA\Property(property: 'company_visible', type: 'boolean'), new OA\Property(property: 'visible_sections', type: 'array', items: new OA\Items(type: 'object', additionalProperties: true)), new OA\Property(property: 'consent_version', type: 'string'), new OA\Property(property: 'consent_given', type: 'boolean')], required: ['company_visible']))),
        responses: [
            new OA\Response(response: 200, description: 'Successful response.', content: new OA\JsonContent(properties: [new OA\Property(property: 'data', type: 'object', additionalProperties: true)])),
            new OA\Response(response: 401, description: 'Unauthenticated.', content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse')),
            new OA\Response(response: 403, description: 'Access denied or account inactive.', content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse')),
            new OA\Response(response: 422, description: 'Validation failed.', content: new OA\JsonContent(ref: '#/components/schemas/ValidationErrorResponse')),
        ],
    )]
    public function endpoint0067(): void {}

    #[OA\Patch(
        path: '/v1/roadmap-actions/{action}/progress',
        operationId: 'routeInventory0068',
        tags: ['Roadmap Actions'],
        summary: 'Progress roadmap actions progress',
        description: 'Progress roadmap actions progress. The response schema below shows the fields returned on success.',
        security: [['cookieAuth' => []], ['bearerAuth' => []]],
        parameters: [
            new OA\Parameter(ref: '#/components/parameters/AcceptLanguage'),
            new OA\Parameter(name: 'action', in: 'path', required: true, schema: new OA\Schema(type: 'string')),
        ],
        requestBody: new OA\RequestBody(required: true, content: new OA\MediaType(mediaType: 'application/json', schema: new OA\Schema(type: 'object', properties: [new OA\Property(property: 'progress_value', type: 'number'), new OA\Property(property: 'completion_evidence', type: 'string')], required: ['progress_value']))),
        responses: [
            new OA\Response(response: 200, description: 'Successful response.', content: new OA\JsonContent(properties: [new OA\Property(property: 'data', type: 'object', additionalProperties: true)])),
            new OA\Response(response: 401, description: 'Unauthenticated.', content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse')),
            new OA\Response(response: 403, description: 'Access denied or account inactive.', content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse')),
            new OA\Response(response: 404, description: 'Resource not found.', content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse')),
            new OA\Response(response: 422, description: 'Validation failed.', content: new OA\JsonContent(ref: '#/components/schemas/ValidationErrorResponse')),
        ],
    )]
    public function endpoint0068(): void {}

    #[OA\Patch(
        path: '/v1/talent/lists/{list}',
        operationId: 'routeInventory0069',
        tags: ['Talent Discovery'],
        summary: 'Update list talent lists',
        description: 'Update list talent lists. The response schema below shows the fields returned on success.',
        security: [['cookieAuth' => []], ['bearerAuth' => []]],
        parameters: [
            new OA\Parameter(ref: '#/components/parameters/AcceptLanguage'),
            new OA\Parameter(name: 'list', in: 'path', required: true, schema: new OA\Schema(type: 'string')),
        ],
        requestBody: new OA\RequestBody(required: false, content: new OA\MediaType(mediaType: 'application/json', schema: new OA\Schema(type: 'object', properties: [new OA\Property(property: 'name', type: 'string'), new OA\Property(property: 'description', type: 'string')]))),
        responses: [
            new OA\Response(response: 200, description: 'Successful response.', content: new OA\JsonContent(properties: [new OA\Property(property: 'data', type: 'object', additionalProperties: true)])),
            new OA\Response(response: 401, description: 'Unauthenticated.', content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse')),
            new OA\Response(response: 403, description: 'Access denied or account inactive.', content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse')),
            new OA\Response(response: 404, description: 'Resource not found.', content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse')),
            new OA\Response(response: 422, description: 'Validation failed.', content: new OA\JsonContent(ref: '#/components/schemas/ValidationErrorResponse')),
        ],
    )]
    public function endpoint0069(): void {}

    #[OA\Post(
        path: '/v1/admin/evaluation-exceptions',
        operationId: 'routeInventory0070',
        parameters: [new OA\Parameter(ref: '#/components/parameters/AcceptLanguage')],
        tags: ['Admin'],
        summary: 'Store exception admin evaluation exceptions',
        description: 'Store exception admin evaluation exceptions. The response schema below shows the fields returned on success.',
        security: [['cookieAuth' => []], ['bearerAuth' => []]],
        requestBody: new OA\RequestBody(required: true, content: new OA\MediaType(mediaType: 'application/json', schema: new OA\Schema(type: 'object', properties: [new OA\Property(property: 'type', type: 'string'), new OA\Property(property: 'subject_type', type: 'string'), new OA\Property(property: 'subject_id', type: 'integer'), new OA\Property(property: 'actor_id', type: 'integer'), new OA\Property(property: 'reason', type: 'string')], required: ['type', 'subject_type', 'subject_id', 'reason']))),
        responses: [
            new OA\Response(response: 201, description: 'Successful response.', content: new OA\JsonContent(properties: [new OA\Property(property: 'success', type: 'boolean', example: true), new OA\Property(property: 'message', type: 'string'), new OA\Property(property: 'data', type: 'object', properties: [new OA\Property(property: 'exception', type: 'string')]), new OA\Property(property: 'request_id', type: 'string')])),
            new OA\Response(response: 401, description: 'Unauthenticated.', content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse')),
            new OA\Response(response: 403, description: 'Access denied or account inactive.', content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse')),
            new OA\Response(response: 422, description: 'Validation failed.', content: new OA\JsonContent(ref: '#/components/schemas/ValidationErrorResponse')),
        ],
    )]
    public function endpoint0070(): void {}

    #[OA\Post(
        path: '/v1/admin/learning-activities/{activity}/review',
        operationId: 'routeInventory0071',
        tags: ['Admin'],
        summary: 'Review admin learning activities review',
        description: 'Review admin learning activities review. The response schema below shows the fields returned on success.',
        security: [['cookieAuth' => []], ['bearerAuth' => []]],
        parameters: [
            new OA\Parameter(ref: '#/components/parameters/AcceptLanguage'),
            new OA\Parameter(name: 'activity', in: 'path', required: true, schema: new OA\Schema(type: 'string')),
        ],
        requestBody: new OA\RequestBody(required: true, content: new OA\MediaType(mediaType: 'application/json', schema: new OA\Schema(type: 'object', properties: [new OA\Property(property: 'accepted', type: 'boolean'), new OA\Property(property: 'notes', type: 'string')], required: ['accepted', 'notes']))),
        responses: [
            new OA\Response(response: 200, description: 'Successful response.', content: new OA\JsonContent(properties: [new OA\Property(property: 'data', type: 'object', additionalProperties: true)])),
            new OA\Response(response: 401, description: 'Unauthenticated.', content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse')),
            new OA\Response(response: 403, description: 'Access denied or account inactive.', content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse')),
            new OA\Response(response: 404, description: 'Resource not found.', content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse')),
            new OA\Response(response: 422, description: 'Validation failed.', content: new OA\JsonContent(ref: '#/components/schemas/ValidationErrorResponse')),
        ],
    )]
    public function endpoint0071(): void {}

    #[OA\Post(
        path: '/v1/admin/learning-resources',
        operationId: 'routeInventory0072',
        parameters: [new OA\Parameter(ref: '#/components/parameters/AcceptLanguage')],
        tags: ['Admin'],
        summary: 'Create admin learning resources',
        description: 'Create admin learning resources. The response schema below shows the fields returned on success.',
        security: [['cookieAuth' => []], ['bearerAuth' => []]],
        requestBody: new OA\RequestBody(required: true, content: new OA\MediaType(mediaType: 'application/json', schema: new OA\Schema(type: 'object', properties: [new OA\Property(property: 'title', type: 'string'), new OA\Property(property: 'provider', type: 'string'), new OA\Property(property: 'url', type: 'string'), new OA\Property(property: 'skill_id', type: 'integer'), new OA\Property(property: 'language', type: 'string'), new OA\Property(property: 'level', type: 'number'), new OA\Property(property: 'prerequisites', type: 'string')], required: ['title', 'provider', 'url', 'skill_id', 'language', 'level', 'prerequisites']))),
        responses: [
            new OA\Response(response: 201, description: 'Successful response.', content: new OA\JsonContent(properties: [new OA\Property(property: 'data', type: 'object', additionalProperties: true)])),
            new OA\Response(response: 401, description: 'Unauthenticated.', content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse')),
            new OA\Response(response: 403, description: 'Access denied or account inactive.', content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse')),
            new OA\Response(response: 422, description: 'Validation failed.', content: new OA\JsonContent(ref: '#/components/schemas/ValidationErrorResponse')),
        ],
    )]
    public function endpoint0072(): void {}

    #[OA\Post(
        path: '/v1/admin/learning-resources/{resource}/approve',
        operationId: 'routeInventory0073',
        tags: ['Admin'],
        summary: 'Approve admin learning resources approve',
        description: 'Approve admin learning resources approve. The response schema below shows the fields returned on success.',
        security: [['cookieAuth' => []], ['bearerAuth' => []]],
        parameters: [
            new OA\Parameter(ref: '#/components/parameters/AcceptLanguage'),
            new OA\Parameter(name: 'resource', in: 'path', required: true, schema: new OA\Schema(type: 'string')),
        ],
        requestBody: new OA\RequestBody(required: true, content: new OA\MediaType(mediaType: 'application/json', schema: new OA\Schema(type: 'object', properties: [new OA\Property(property: 'reviewed_content_and_access', type: 'string')], required: ['reviewed_content_and_access']))),
        responses: [
            new OA\Response(response: 200, description: 'Successful response.', content: new OA\JsonContent(properties: [new OA\Property(property: 'data', type: 'object', additionalProperties: true)])),
            new OA\Response(response: 401, description: 'Unauthenticated.', content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse')),
            new OA\Response(response: 403, description: 'Access denied or account inactive.', content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse')),
            new OA\Response(response: 404, description: 'Resource not found.', content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse')),
            new OA\Response(response: 422, description: 'Validation failed.', content: new OA\JsonContent(ref: '#/components/schemas/ValidationErrorResponse')),
        ],
    )]
    public function endpoint0073(): void {}

    #[OA\Post(
        path: '/v1/admin/learning-resources/{resource}/deactivate',
        operationId: 'routeInventory0074',
        tags: ['Admin'],
        summary: 'Deactivate admin learning resources deactivate',
        description: 'Deactivate admin learning resources deactivate. The response schema below shows the fields returned on success.',
        security: [['cookieAuth' => []], ['bearerAuth' => []]],
        parameters: [
            new OA\Parameter(ref: '#/components/parameters/AcceptLanguage'),
            new OA\Parameter(name: 'resource', in: 'path', required: true, schema: new OA\Schema(type: 'string')),
        ],
        responses: [
            new OA\Response(response: 200, description: 'Successful response.', content: new OA\JsonContent(properties: [new OA\Property(property: 'data', type: 'object', additionalProperties: true)])),
            new OA\Response(response: 401, description: 'Unauthenticated.', content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse')),
            new OA\Response(response: 403, description: 'Access denied or account inactive.', content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse')),
            new OA\Response(response: 404, description: 'Resource not found.', content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse')),
            new OA\Response(response: 422, description: 'Validation failed.', content: new OA\JsonContent(ref: '#/components/schemas/ValidationErrorResponse')),
        ],
    )]
    public function endpoint0074(): void {}

    #[OA\Post(
        path: '/v1/admin/moderation-cases/{case}/decide',
        operationId: 'routeInventory0075',
        tags: ['Admin'],
        summary: 'Decide admin moderation cases decide',
        description: 'Decide admin moderation cases decide. The response schema below shows the fields returned on success.',
        security: [['cookieAuth' => []], ['bearerAuth' => []]],
        parameters: [
            new OA\Parameter(ref: '#/components/parameters/AcceptLanguage'),
            new OA\Parameter(name: 'case', in: 'path', required: true, schema: new OA\Schema(type: 'string')),
        ],
        requestBody: new OA\RequestBody(required: true, content: new OA\MediaType(mediaType: 'application/json', schema: new OA\Schema(type: 'object', properties: [new OA\Property(property: 'decision', type: 'string'), new OA\Property(property: 'reason', type: 'string'), new OA\Property(property: 'classification', type: 'string'), new OA\Property(property: 'corrective_action', type: 'string'), new OA\Property(property: 'outcome_reason', type: 'string'), new OA\Property(property: 'resolution_notes', type: 'string'), new OA\Property(property: 'replacement_evaluator_id', type: 'integer')], required: ['decision', 'reason']))),
        responses: [
            new OA\Response(response: 200, description: 'Successful response.', content: new OA\JsonContent(properties: [new OA\Property(property: 'success', type: 'boolean', example: true), new OA\Property(property: 'message', type: 'string'), new OA\Property(property: 'data', type: 'object', properties: [new OA\Property(property: 'case', type: 'string')]), new OA\Property(property: 'request_id', type: 'string')])),
            new OA\Response(response: 401, description: 'Unauthenticated.', content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse')),
            new OA\Response(response: 403, description: 'Access denied or account inactive.', content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse')),
            new OA\Response(response: 404, description: 'Resource not found.', content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse')),
            new OA\Response(response: 422, description: 'Validation failed.', content: new OA\JsonContent(ref: '#/components/schemas/ValidationErrorResponse')),
        ],
    )]
    public function endpoint0075(): void {}

    #[OA\Post(
        path: '/v1/admin/rubric-versions/{rubric}/deactivate',
        operationId: 'routeInventory0076',
        tags: ['Admin'],
        summary: 'Deactivate admin rubric versions deactivate',
        description: 'Deactivate admin rubric versions deactivate. The response schema below shows the fields returned on success.',
        security: [['cookieAuth' => []], ['bearerAuth' => []]],
        parameters: [
            new OA\Parameter(ref: '#/components/parameters/AcceptLanguage'),
            new OA\Parameter(name: 'rubric', in: 'path', required: true, schema: new OA\Schema(type: 'string')),
        ],
        requestBody: new OA\RequestBody(required: true, content: new OA\MediaType(mediaType: 'application/json', schema: new OA\Schema(type: 'object', properties: [new OA\Property(property: 'reason', type: 'string')], required: ['reason']))),
        responses: [
            new OA\Response(response: 200, description: 'Successful response.', content: new OA\JsonContent(properties: [new OA\Property(property: 'success', type: 'boolean', example: true), new OA\Property(property: 'message', type: 'string'), new OA\Property(property: 'data', type: 'object', properties: [new OA\Property(property: 'rubric', type: 'object', additionalProperties: true)]), new OA\Property(property: 'request_id', type: 'string')])),
            new OA\Response(response: 401, description: 'Unauthenticated.', content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse')),
            new OA\Response(response: 403, description: 'Access denied or account inactive.', content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse')),
            new OA\Response(response: 404, description: 'Resource not found.', content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse')),
            new OA\Response(response: 422, description: 'Validation failed.', content: new OA\JsonContent(ref: '#/components/schemas/ValidationErrorResponse')),
        ],
    )]
    public function endpoint0076(): void {}

    #[OA\Post(
        path: '/v1/admin/rubric-versions/{rubric}/publish',
        operationId: 'routeInventory0077',
        tags: ['Admin'],
        summary: 'Publish admin rubric versions publish',
        description: 'Publish admin rubric versions publish. The response schema below shows the fields returned on success.',
        security: [['cookieAuth' => []], ['bearerAuth' => []]],
        parameters: [
            new OA\Parameter(ref: '#/components/parameters/AcceptLanguage'),
            new OA\Parameter(name: 'rubric', in: 'path', required: true, schema: new OA\Schema(type: 'string')),
        ],
        requestBody: new OA\RequestBody(required: true, content: new OA\MediaType(mediaType: 'application/json', schema: new OA\Schema(type: 'object', properties: [new OA\Property(property: 'reason', type: 'string'), new OA\Property(property: 'effective_date', type: 'string')], required: ['reason']))),
        responses: [
            new OA\Response(response: 200, description: 'Successful response.', content: new OA\JsonContent(properties: [new OA\Property(property: 'success', type: 'boolean', example: true), new OA\Property(property: 'message', type: 'string'), new OA\Property(property: 'data', type: 'object', properties: [new OA\Property(property: 'rubric', type: 'object', additionalProperties: true)]), new OA\Property(property: 'request_id', type: 'string')])),
            new OA\Response(response: 401, description: 'Unauthenticated.', content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse')),
            new OA\Response(response: 403, description: 'Access denied or account inactive.', content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse')),
            new OA\Response(response: 404, description: 'Resource not found.', content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse')),
            new OA\Response(response: 422, description: 'Validation failed.', content: new OA\JsonContent(ref: '#/components/schemas/ValidationErrorResponse')),
        ],
    )]
    public function endpoint0077(): void {}

    #[OA\Post(
        path: '/v1/admin/rubrics',
        operationId: 'routeInventory0078',
        parameters: [new OA\Parameter(ref: '#/components/parameters/AcceptLanguage')],
        tags: ['Admin'],
        summary: 'Create admin rubrics',
        description: 'Create admin rubrics. The response schema below shows the fields returned on success.',
        security: [['cookieAuth' => []], ['bearerAuth' => []]],
        requestBody: new OA\RequestBody(required: true, content: new OA\MediaType(mediaType: 'application/json', schema: new OA\Schema(type: 'object', properties: [new OA\Property(property: 'title', type: 'string'), new OA\Property(property: 'description', type: 'string'), new OA\Property(property: 'applicable_project_types', type: 'array', items: new OA\Items(type: 'object', additionalProperties: true)), new OA\Property(property: 'score_min', type: 'number'), new OA\Property(property: 'score_max', type: 'number'), new OA\Property(property: 'dimensions', type: 'array', items: new OA\Items(type: 'object', additionalProperties: true))], required: ['title', 'dimensions']))),
        responses: [
            new OA\Response(response: 201, description: 'Successful response.', content: new OA\JsonContent(properties: [new OA\Property(property: 'success', type: 'boolean', example: true), new OA\Property(property: 'message', type: 'string'), new OA\Property(property: 'data', type: 'object', properties: [new OA\Property(property: 'rubric', type: 'object', additionalProperties: true)]), new OA\Property(property: 'request_id', type: 'string')])),
            new OA\Response(response: 401, description: 'Unauthenticated.', content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse')),
            new OA\Response(response: 403, description: 'Access denied or account inactive.', content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse')),
            new OA\Response(response: 422, description: 'Validation failed.', content: new OA\JsonContent(ref: '#/components/schemas/ValidationErrorResponse')),
        ],
    )]
    public function endpoint0078(): void {}

    #[OA\Post(
        path: '/v1/admin/rubrics/{rubric}/versions',
        operationId: 'routeInventory0079',
        tags: ['Admin'],
        summary: 'Store version admin rubrics versions',
        description: 'Store version admin rubrics versions. The response schema below shows the fields returned on success.',
        security: [['cookieAuth' => []], ['bearerAuth' => []]],
        parameters: [
            new OA\Parameter(ref: '#/components/parameters/AcceptLanguage'),
            new OA\Parameter(name: 'rubric', in: 'path', required: true, schema: new OA\Schema(type: 'string')),
        ],
        responses: [
            new OA\Response(response: 201, description: 'Successful response.', content: new OA\JsonContent(properties: [new OA\Property(property: 'success', type: 'boolean', example: true), new OA\Property(property: 'message', type: 'string'), new OA\Property(property: 'data', type: 'object', properties: [new OA\Property(property: 'rubric', type: 'object', additionalProperties: true)]), new OA\Property(property: 'request_id', type: 'string')])),
            new OA\Response(response: 401, description: 'Unauthenticated.', content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse')),
            new OA\Response(response: 403, description: 'Access denied or account inactive.', content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse')),
            new OA\Response(response: 404, description: 'Resource not found.', content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse')),
            new OA\Response(response: 422, description: 'Validation failed.', content: new OA\JsonContent(ref: '#/components/schemas/ValidationErrorResponse')),
        ],
    )]
    public function endpoint0079(): void {}

    #[OA\Post(
        path: '/v1/applications/{application}/decision',
        operationId: 'routeInventory0080',
        tags: ['Applications'],
        summary: 'Decide for application applications decision',
        description: 'Decide for application applications decision. The response schema below shows the fields returned on success.',
        security: [['cookieAuth' => []], ['bearerAuth' => []]],
        parameters: [
            new OA\Parameter(ref: '#/components/parameters/AcceptLanguage'),
            new OA\Parameter(name: 'application', in: 'path', required: true, schema: new OA\Schema(type: 'string')),
        ],
        requestBody: new OA\RequestBody(required: true, content: new OA\MediaType(mediaType: 'application/json', schema: new OA\Schema(type: 'object', properties: [new OA\Property(property: 'status', type: 'string'), new OA\Property(property: 'reason', type: 'string')], required: ['status']))),
        responses: [
            new OA\Response(response: 200, description: 'Successful response.', content: new OA\JsonContent(properties: [new OA\Property(property: 'data', type: 'object', additionalProperties: true)])),
            new OA\Response(response: 401, description: 'Unauthenticated.', content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse')),
            new OA\Response(response: 403, description: 'Access denied or account inactive.', content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse')),
            new OA\Response(response: 404, description: 'Resource not found.', content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse')),
            new OA\Response(response: 422, description: 'Validation failed.', content: new OA\JsonContent(ref: '#/components/schemas/ValidationErrorResponse')),
        ],
    )]
    public function endpoint0080(): void {}

    #[OA\Post(
        path: '/v1/auth/change-password',
        operationId: 'routeInventory0081',
        parameters: [new OA\Parameter(ref: '#/components/parameters/AcceptLanguage')],
        tags: ['Authentication'],
        summary: 'Change password auth change password',
        description: 'Change password auth change password. The response schema below shows the fields returned on success.',
        security: [['cookieAuth' => []], ['bearerAuth' => []]],
        requestBody: new OA\RequestBody(required: true, content: new OA\MediaType(mediaType: 'application/json', schema: new OA\Schema(type: 'object', properties: [new OA\Property(property: 'current_password', type: 'string'), new OA\Property(property: 'password', type: 'string')], required: ['current_password', 'password']))),
        responses: [
            new OA\Response(response: 200, description: 'Successful response.', content: new OA\JsonContent(properties: [new OA\Property(property: 'success', type: 'boolean', example: true), new OA\Property(property: 'message', type: 'string', example: 'Password changed successfully. Other devices have been signed out.'), new OA\Property(property: 'data', type: 'object', properties: [new OA\Property(property: 'revoked_sessions', type: 'string')])])),
            new OA\Response(response: 401, description: 'Unauthenticated.', content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse')),
            new OA\Response(response: 403, description: 'Access denied or account inactive.', content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse')),
            new OA\Response(response: 422, description: 'Validation failed.', content: new OA\JsonContent(ref: '#/components/schemas/ValidationErrorResponse')),
        ],
    )]
    public function endpoint0081(): void {}

    #[OA\Post(
        path: '/v1/auth/check-email',
        operationId: 'routeInventory0082',
        parameters: [new OA\Parameter(ref: '#/components/parameters/AcceptLanguage')],
        tags: ['Authentication'],
        summary: 'Check email auth check email',
        description: 'Check email auth check email. The response schema below shows the fields returned on success.',
        requestBody: new OA\RequestBody(required: true, content: new OA\MediaType(mediaType: 'application/json', schema: new OA\Schema(type: 'object', properties: [new OA\Property(property: 'email', type: 'string')], required: ['email']))),
        responses: [
            new OA\Response(response: 200, description: 'Successful response.', content: new OA\JsonContent(properties: [new OA\Property(property: 'success', type: 'boolean', example: true), new OA\Property(property: 'message', type: 'string', example: 'Email availability checked.'), new OA\Property(property: 'data', type: 'object', properties: [new OA\Property(property: 'email', type: 'string'), new OA\Property(property: 'exists', type: 'string'), new OA\Property(property: 'available', type: 'string')])])),
            new OA\Response(response: 422, description: 'Validation failed.', content: new OA\JsonContent(ref: '#/components/schemas/ValidationErrorResponse')),
        ],
    )]
    public function endpoint0082(): void {}

    #[OA\Post(
        path: '/v1/company/profile/documents',
        operationId: 'routeInventory0083',
        parameters: [new OA\Parameter(ref: '#/components/parameters/AcceptLanguage')],
        tags: ['Company'],
        summary: 'Upload document company profile documents',
        description: 'Upload document company profile documents. The response schema below shows the fields returned on success.',
        security: [['cookieAuth' => []], ['bearerAuth' => []]],
        requestBody: new OA\RequestBody(required: true, content: new OA\MediaType(mediaType: 'multipart/form-data', schema: new OA\Schema(type: 'object', properties: [new OA\Property(property: 'type', type: 'string'), new OA\Property(property: 'file', type: 'string', format: 'binary')], required: ['file']))),
        responses: [
            new OA\Response(response: 200, description: 'Successful response.', content: new OA\JsonContent(properties: [new OA\Property(property: 'success', type: 'boolean', example: true), new OA\Property(property: 'message', type: 'string'), new OA\Property(property: 'data', type: 'object', properties: [new OA\Property(property: 'document', type: 'string'), new OA\Property(property: 'replaced', type: 'boolean'), new OA\Property(property: 'profile', type: 'object', additionalProperties: true), new OA\Property(property: 'reverification_triggered', type: 'boolean'), new OA\Property(property: 'reverification', type: 'object', additionalProperties: true)])])),
            new OA\Response(response: 401, description: 'Unauthenticated.', content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse')),
            new OA\Response(response: 403, description: 'Access denied or account inactive.', content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse')),
            new OA\Response(response: 422, description: 'Validation failed.', content: new OA\JsonContent(ref: '#/components/schemas/ValidationErrorResponse')),
        ],
    )]
    public function endpoint0083(): void {}

    #[OA\Post(
        path: '/v1/company/profile/logo',
        operationId: 'routeInventory0084',
        parameters: [new OA\Parameter(ref: '#/components/parameters/AcceptLanguage')],
        tags: ['Company'],
        summary: 'Upload company profile logo',
        description: 'Upload company profile logo. The response schema below shows the fields returned on success.',
        security: [['cookieAuth' => []], ['bearerAuth' => []]],
        requestBody: new OA\RequestBody(required: true, content: new OA\MediaType(mediaType: 'multipart/form-data', schema: new OA\Schema(type: 'object', properties: [new OA\Property(property: 'logo', type: 'string', format: 'binary')], required: ['logo']))),
        responses: [
            new OA\Response(response: 200, description: 'Successful response.', content: new OA\JsonContent(properties: [new OA\Property(property: 'success', type: 'boolean', example: true), new OA\Property(property: 'message', type: 'string'), new OA\Property(property: 'data', type: 'object', properties: [new OA\Property(property: 'logo', type: 'object', additionalProperties: true), new OA\Property(property: 'logo_url', type: 'string'), new OA\Property(property: 'profile', type: 'object', additionalProperties: true)])])),
            new OA\Response(response: 401, description: 'Unauthenticated.', content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse')),
            new OA\Response(response: 403, description: 'Access denied or account inactive.', content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse')),
            new OA\Response(response: 422, description: 'Validation failed.', content: new OA\JsonContent(ref: '#/components/schemas/ValidationErrorResponse')),
        ],
    )]
    public function endpoint0084(): void {}

    #[OA\Post(
        path: '/v1/evaluations',
        operationId: 'routeInventory0085',
        parameters: [new OA\Parameter(ref: '#/components/parameters/AcceptLanguage')],
        tags: ['Evaluations'],
        summary: 'Create evaluations',
        description: 'Create evaluations. The response schema below shows the fields returned on success.',
        security: [['cookieAuth' => []], ['bearerAuth' => []]],
        requestBody: new OA\RequestBody(required: false, content: new OA\MediaType(mediaType: 'application/json', schema: new OA\Schema(type: 'object', properties: [new OA\Property(property: 'task_id', type: 'integer'), new OA\Property(property: 'project_id', type: 'integer'), new OA\Property(property: 'participant_id', type: 'integer')]))),
        responses: [
            new OA\Response(response: 201, description: 'Successful response.', content: new OA\JsonContent(properties: [new OA\Property(property: 'success', type: 'boolean', example: true), new OA\Property(property: 'message', type: 'string'), new OA\Property(property: 'data', type: 'object', properties: [new OA\Property(property: 'evaluation', type: 'object', additionalProperties: true)]), new OA\Property(property: 'request_id', type: 'string')])),
            new OA\Response(response: 401, description: 'Unauthenticated.', content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse')),
            new OA\Response(response: 403, description: 'Access denied or account inactive.', content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse')),
            new OA\Response(response: 422, description: 'Validation failed.', content: new OA\JsonContent(ref: '#/components/schemas/ValidationErrorResponse')),
        ],
    )]
    public function endpoint0085(): void {}

    #[OA\Post(
        path: '/v1/evaluations/{evaluation}/conflict',
        operationId: 'routeInventory0086',
        tags: ['Evaluations'],
        summary: 'Conflict evaluations conflict',
        description: 'Conflict evaluations conflict. The response schema below shows the fields returned on success.',
        security: [['cookieAuth' => []], ['bearerAuth' => []]],
        parameters: [
            new OA\Parameter(ref: '#/components/parameters/AcceptLanguage'),
            new OA\Parameter(name: 'evaluation', in: 'path', required: true, schema: new OA\Schema(type: 'string')),
        ],
        requestBody: new OA\RequestBody(required: true, content: new OA\MediaType(mediaType: 'application/json', schema: new OA\Schema(type: 'object', properties: [new OA\Property(property: 'reason', type: 'string')], required: ['reason']))),
        responses: [
            new OA\Response(response: 200, description: 'Successful response.', content: new OA\JsonContent(properties: [new OA\Property(property: 'success', type: 'boolean', example: true), new OA\Property(property: 'message', type: 'string'), new OA\Property(property: 'data', type: 'object', properties: [new OA\Property(property: 'evaluation', type: 'object', additionalProperties: true)]), new OA\Property(property: 'request_id', type: 'string')])),
            new OA\Response(response: 401, description: 'Unauthenticated.', content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse')),
            new OA\Response(response: 403, description: 'Access denied or account inactive.', content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse')),
            new OA\Response(response: 404, description: 'Resource not found.', content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse')),
            new OA\Response(response: 422, description: 'Validation failed.', content: new OA\JsonContent(ref: '#/components/schemas/ValidationErrorResponse')),
        ],
    )]
    public function endpoint0086(): void {}

    #[OA\Post(
        path: '/v1/evaluations/{evaluation}/corrections',
        operationId: 'routeInventory0087',
        tags: ['Evaluations'],
        summary: 'Correction evaluations corrections',
        description: 'Correction evaluations corrections. The response schema below shows the fields returned on success.',
        security: [['cookieAuth' => []], ['bearerAuth' => []]],
        parameters: [
            new OA\Parameter(ref: '#/components/parameters/AcceptLanguage'),
            new OA\Parameter(name: 'evaluation', in: 'path', required: true, schema: new OA\Schema(type: 'string')),
        ],
        requestBody: new OA\RequestBody(required: true, content: new OA\MediaType(mediaType: 'application/json', schema: new OA\Schema(type: 'object', properties: [new OA\Property(property: 'reason', type: 'string')], required: ['reason']))),
        responses: [
            new OA\Response(response: 201, description: 'Successful response.', content: new OA\JsonContent(properties: [new OA\Property(property: 'success', type: 'boolean', example: true), new OA\Property(property: 'message', type: 'string'), new OA\Property(property: 'data', type: 'object', properties: [new OA\Property(property: 'correction_request', type: 'object', additionalProperties: true)]), new OA\Property(property: 'request_id', type: 'string')])),
            new OA\Response(response: 401, description: 'Unauthenticated.', content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse')),
            new OA\Response(response: 403, description: 'Access denied or account inactive.', content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse')),
            new OA\Response(response: 404, description: 'Resource not found.', content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse')),
            new OA\Response(response: 422, description: 'Validation failed.', content: new OA\JsonContent(ref: '#/components/schemas/ValidationErrorResponse')),
        ],
    )]
    public function endpoint0087(): void {}

    #[OA\Post(
        path: '/v1/evaluations/{evaluation}/disputes',
        operationId: 'routeInventory0088',
        tags: ['Evaluations'],
        summary: 'Create evaluations disputes',
        description: 'Create evaluations disputes. The response schema below shows the fields returned on success.',
        security: [['cookieAuth' => []], ['bearerAuth' => []]],
        parameters: [
            new OA\Parameter(ref: '#/components/parameters/AcceptLanguage'),
            new OA\Parameter(name: 'evaluation', in: 'path', required: true, schema: new OA\Schema(type: 'string')),
        ],
        requestBody: new OA\RequestBody(required: true, content: new OA\MediaType(mediaType: 'application/json', schema: new OA\Schema(type: 'object', properties: [new OA\Property(property: 'grounds', type: 'string'), new OA\Property(property: 'disputed_criteria', type: 'array', items: new OA\Items(type: 'object', additionalProperties: true)), new OA\Property(property: 'evidence', type: 'string'), new OA\Property(property: 'exception_id', type: 'integer')], required: ['grounds']))),
        responses: [
            new OA\Response(response: 201, description: 'Successful response.', content: new OA\JsonContent(properties: [new OA\Property(property: 'success', type: 'boolean', example: true), new OA\Property(property: 'message', type: 'string'), new OA\Property(property: 'data', type: 'object', properties: [new OA\Property(property: 'dispute', type: 'string')]), new OA\Property(property: 'request_id', type: 'string')])),
            new OA\Response(response: 401, description: 'Unauthenticated.', content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse')),
            new OA\Response(response: 403, description: 'Access denied or account inactive.', content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse')),
            new OA\Response(response: 404, description: 'Resource not found.', content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse')),
            new OA\Response(response: 422, description: 'Validation failed.', content: new OA\JsonContent(ref: '#/components/schemas/ValidationErrorResponse')),
        ],
    )]
    public function endpoint0088(): void {}

    #[OA\Post(
        path: '/v1/evaluations/{evaluation}/submit',
        operationId: 'routeInventory0089',
        tags: ['Evaluations'],
        summary: 'Submit evaluations submit',
        description: 'Submit evaluations submit. The response schema below shows the fields returned on success.',
        security: [['cookieAuth' => []], ['bearerAuth' => []]],
        parameters: [
            new OA\Parameter(ref: '#/components/parameters/AcceptLanguage'),
            new OA\Parameter(name: 'evaluation', in: 'path', required: true, schema: new OA\Schema(type: 'string')),
        ],
        responses: [
            new OA\Response(response: 200, description: 'Successful response.', content: new OA\JsonContent(properties: [new OA\Property(property: 'success', type: 'boolean', example: true), new OA\Property(property: 'message', type: 'string'), new OA\Property(property: 'data', type: 'object', properties: [new OA\Property(property: 'evaluation', type: 'object', additionalProperties: true)]), new OA\Property(property: 'request_id', type: 'string')])),
            new OA\Response(response: 401, description: 'Unauthenticated.', content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse')),
            new OA\Response(response: 403, description: 'Access denied or account inactive.', content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse')),
            new OA\Response(response: 404, description: 'Resource not found.', content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse')),
            new OA\Response(response: 422, description: 'Validation failed.', content: new OA\JsonContent(ref: '#/components/schemas/ValidationErrorResponse')),
        ],
    )]
    public function endpoint0089(): void {}

    #[OA\Post(
        path: '/v1/learner/professional-record/items/{item}/verification',
        operationId: 'routeInventory0090',
        tags: ['Learner'],
        summary: 'Verification professional record items verification',
        description: 'Verification professional record items verification. The response schema below shows the fields returned on success.',
        security: [['cookieAuth' => []], ['bearerAuth' => []]],
        parameters: [
            new OA\Parameter(ref: '#/components/parameters/AcceptLanguage'),
            new OA\Parameter(name: 'item', in: 'path', required: true, schema: new OA\Schema(type: 'string')),
        ],
        requestBody: new OA\RequestBody(required: false, content: new OA\MediaType(mediaType: 'application/json', schema: new OA\Schema(type: 'object', properties: [new OA\Property(property: 'verification', type: 'string')]))),
        responses: [
            new OA\Response(response: 201, description: 'Successful response.', content: new OA\JsonContent(properties: [new OA\Property(property: 'success', type: 'boolean', example: true), new OA\Property(property: 'message', type: 'string'), new OA\Property(property: 'data', type: 'object', properties: [new OA\Property(property: 'verification', type: 'object', additionalProperties: true)]), new OA\Property(property: 'request_id', type: 'string')])),
            new OA\Response(response: 401, description: 'Unauthenticated.', content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse')),
            new OA\Response(response: 403, description: 'Access denied or account inactive.', content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse')),
            new OA\Response(response: 404, description: 'Resource not found.', content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse')),
            new OA\Response(response: 422, description: 'Validation failed.', content: new OA\JsonContent(ref: '#/components/schemas/ValidationErrorResponse')),
        ],
    )]
    public function endpoint0090(): void {}

    #[OA\Post(
        path: '/v1/learner/professional-record/share-links',
        operationId: 'routeInventory0091',
        parameters: [new OA\Parameter(ref: '#/components/parameters/AcceptLanguage')],
        tags: ['Learner'],
        summary: 'Create share link learner professional record share links',
        description: 'Create share link learner professional record share links. The response schema below shows the fields returned on success.',
        security: [['cookieAuth' => []], ['bearerAuth' => []]],
        requestBody: new OA\RequestBody(required: false, content: new OA\MediaType(mediaType: 'application/json', schema: new OA\Schema(type: 'object', properties: [new OA\Property(property: 'sections', type: 'array', items: new OA\Items(type: 'object', additionalProperties: true)), new OA\Property(property: 'days', type: 'integer')]))),
        responses: [
            new OA\Response(response: 200, description: 'Successful response.', content: new OA\JsonContent(properties: [new OA\Property(property: 'success', type: 'boolean', example: true), new OA\Property(property: 'message', type: 'string'), new OA\Property(property: 'data', type: 'object', additionalProperties: true), new OA\Property(property: 'request_id', type: 'string')])),
            new OA\Response(response: 401, description: 'Unauthenticated.', content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse')),
            new OA\Response(response: 403, description: 'Access denied or account inactive.', content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse')),
            new OA\Response(response: 422, description: 'Validation failed.', content: new OA\JsonContent(ref: '#/components/schemas/ValidationErrorResponse')),
        ],
    )]
    public function endpoint0091(): void {}

    #[OA\Post(
        path: '/v1/milestones/{milestone}/extension-requests',
        operationId: 'routeInventory0092',
        tags: ['Milestones'],
        summary: 'Store extension milestones extension requests',
        description: 'Store extension milestones extension requests. The response schema below shows the fields returned on success.',
        security: [['cookieAuth' => []], ['bearerAuth' => []]],
        parameters: [
            new OA\Parameter(ref: '#/components/parameters/AcceptLanguage'),
            new OA\Parameter(name: 'milestone', in: 'path', required: true, schema: new OA\Schema(type: 'string')),
        ],
        requestBody: new OA\RequestBody(required: true, content: new OA\MediaType(mediaType: 'application/json', schema: new OA\Schema(type: 'object', properties: [new OA\Property(property: 'reason', type: 'string'), new OA\Property(property: 'new_due_date', type: 'string')], required: ['reason', 'new_due_date']))),
        responses: [
            new OA\Response(response: 201, description: 'Successful response.', content: new OA\JsonContent(properties: [new OA\Property(property: 'success', type: 'boolean', example: true), new OA\Property(property: 'message', type: 'string'), new OA\Property(property: 'data', type: 'object', properties: [new OA\Property(property: 'extension_request', type: 'string')]), new OA\Property(property: 'request_id', type: 'string')])),
            new OA\Response(response: 401, description: 'Unauthenticated.', content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse')),
            new OA\Response(response: 403, description: 'Access denied or account inactive.', content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse')),
            new OA\Response(response: 404, description: 'Resource not found.', content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse')),
            new OA\Response(response: 422, description: 'Validation failed.', content: new OA\JsonContent(ref: '#/components/schemas/ValidationErrorResponse')),
        ],
    )]
    public function endpoint0092(): void {}

    #[OA\Post(
        path: '/v1/organizations/{organization}/deactivate',
        operationId: 'routeInventory0093',
        tags: ['Organizations'],
        summary: 'Deactivate organizations deactivate',
        description: 'Deactivate organizations deactivate. The response schema below shows the fields returned on success.',
        security: [['cookieAuth' => []], ['bearerAuth' => []]],
        parameters: [
            new OA\Parameter(ref: '#/components/parameters/AcceptLanguage'),
            new OA\Parameter(name: 'organization', in: 'path', required: true, schema: new OA\Schema(type: 'string')),
        ],
        requestBody: new OA\RequestBody(required: false, content: new OA\MediaType(mediaType: 'application/json', schema: new OA\Schema(type: 'object', properties: [new OA\Property(property: 'reason', type: 'string')]))),
        responses: [
            new OA\Response(response: 200, description: 'Successful response.', content: new OA\JsonContent(properties: [new OA\Property(property: 'success', type: 'boolean', example: true), new OA\Property(property: 'message', type: 'string', example: 'Your organization account has been deactivated. Contact support if you want it restored.'), new OA\Property(property: 'data', type: 'object', additionalProperties: true)])),
            new OA\Response(response: 401, description: 'Unauthenticated.', content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse')),
            new OA\Response(response: 403, description: 'Access denied or account inactive.', content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse')),
            new OA\Response(response: 404, description: 'Resource not found.', content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse')),
            new OA\Response(response: 422, description: 'Validation failed.', content: new OA\JsonContent(ref: '#/components/schemas/ValidationErrorResponse')),
        ],
    )]
    public function endpoint0093(): void {}

    #[OA\Post(
        path: '/v1/profile/avatar',
        operationId: 'routeInventory0094',
        parameters: [new OA\Parameter(ref: '#/components/parameters/AcceptLanguage')],
        tags: ['Learner Profile'],
        summary: 'Upload profile avatar',
        description: 'Upload profile avatar. The response schema below shows the fields returned on success.',
        security: [['cookieAuth' => []], ['bearerAuth' => []]],
        requestBody: new OA\RequestBody(required: true, content: new OA\MediaType(mediaType: 'multipart/form-data', schema: new OA\Schema(type: 'object', properties: [new OA\Property(property: 'avatar', type: 'string', format: 'binary')], required: ['avatar']))),
        responses: [
            new OA\Response(response: 200, description: 'Successful response.', content: new OA\JsonContent(properties: [new OA\Property(property: 'success', type: 'boolean', example: true), new OA\Property(property: 'message', type: 'string', example: 'Profile photo updated.'), new OA\Property(property: 'data', type: 'object', additionalProperties: true)])),
            new OA\Response(response: 401, description: 'Unauthenticated.', content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse')),
            new OA\Response(response: 403, description: 'Access denied or account inactive.', content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse')),
            new OA\Response(response: 422, description: 'Validation failed.', content: new OA\JsonContent(ref: '#/components/schemas/ValidationErrorResponse')),
        ],
    )]
    public function endpoint0094(): void {}

    #[OA\Post(
        path: '/v1/projects/{project}/clone',
        operationId: 'routeInventory0095',
        tags: ['Projects'],
        summary: 'Duplicate projects clone',
        description: 'Duplicate projects clone. The response schema below shows the fields returned on success.',
        security: [['cookieAuth' => []], ['bearerAuth' => []]],
        parameters: [
            new OA\Parameter(ref: '#/components/parameters/AcceptLanguage'),
            new OA\Parameter(name: 'project', in: 'path', required: true, schema: new OA\Schema(type: 'string')),
        ],
        requestBody: new OA\RequestBody(required: false, content: new OA\MediaType(mediaType: 'application/json', schema: new OA\Schema(type: 'object', properties: [new OA\Property(property: 'title', type: 'string'), new OA\Property(property: 'capacity', type: 'integer'), new OA\Property(property: 'start_date', type: 'string'), new OA\Property(property: 'end_date', type: 'string'), new OA\Property(property: 'application_deadline', type: 'string')]))),
        responses: [
            new OA\Response(response: 200, description: 'Successful response.', content: new OA\JsonContent(properties: [new OA\Property(property: 'data', type: 'object', additionalProperties: true)])),
            new OA\Response(response: 401, description: 'Unauthenticated.', content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse')),
            new OA\Response(response: 403, description: 'Access denied or account inactive.', content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse')),
            new OA\Response(response: 404, description: 'Resource not found.', content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse')),
            new OA\Response(response: 422, description: 'Validation failed.', content: new OA\JsonContent(ref: '#/components/schemas/ValidationErrorResponse')),
        ],
    )]
    public function endpoint0095(): void {}

    #[OA\Post(
        path: '/v1/projects/{project}/milestones',
        operationId: 'routeInventory0096',
        tags: ['Projects'],
        summary: 'Store milestone projects milestones',
        description: 'Store milestone projects milestones. The response schema below shows the fields returned on success.',
        security: [['cookieAuth' => []], ['bearerAuth' => []]],
        parameters: [
            new OA\Parameter(ref: '#/components/parameters/AcceptLanguage'),
            new OA\Parameter(name: 'project', in: 'path', required: true, schema: new OA\Schema(type: 'string')),
        ],
        requestBody: new OA\RequestBody(required: true, content: new OA\MediaType(mediaType: 'application/json', schema: new OA\Schema(type: 'object', properties: [new OA\Property(property: 'title', type: 'string'), new OA\Property(property: 'description', type: 'string'), new OA\Property(property: 'required_deliverables', type: 'array', items: new OA\Items(type: 'object', additionalProperties: true)), new OA\Property(property: 'submission_type', type: 'string'), new OA\Property(property: 'due_date', type: 'string'), new OA\Property(property: 'effective_deadline', type: 'string'), new OA\Property(property: 'order_index', type: 'integer')], required: ['title']))),
        responses: [
            new OA\Response(response: 201, description: 'Successful response.', content: new OA\JsonContent(properties: [new OA\Property(property: 'success', type: 'boolean', example: true), new OA\Property(property: 'message', type: 'string'), new OA\Property(property: 'data', type: 'object', properties: [new OA\Property(property: 'milestone', type: 'string')]), new OA\Property(property: 'request_id', type: 'string')])),
            new OA\Response(response: 401, description: 'Unauthenticated.', content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse')),
            new OA\Response(response: 403, description: 'Access denied or account inactive.', content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse')),
            new OA\Response(response: 404, description: 'Resource not found.', content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse')),
            new OA\Response(response: 422, description: 'Validation failed.', content: new OA\JsonContent(ref: '#/components/schemas/ValidationErrorResponse')),
        ],
    )]
    public function endpoint0096(): void {}

    #[OA\Post(
        path: '/v1/projects/{project}/milestones/reorder',
        operationId: 'routeInventory0097',
        tags: ['Projects'],
        summary: 'Reorder milestones projects milestones reorder',
        description: 'Reorder milestones projects milestones reorder. The response schema below shows the fields returned on success.',
        security: [['cookieAuth' => []], ['bearerAuth' => []]],
        parameters: [
            new OA\Parameter(ref: '#/components/parameters/AcceptLanguage'),
            new OA\Parameter(name: 'project', in: 'path', required: true, schema: new OA\Schema(type: 'string')),
        ],
        requestBody: new OA\RequestBody(required: true, content: new OA\MediaType(mediaType: 'application/json', schema: new OA\Schema(type: 'object', properties: [new OA\Property(property: 'milestone_ids', type: 'array', items: new OA\Items(type: 'object', additionalProperties: true))], required: ['milestone_ids']))),
        responses: [
            new OA\Response(response: 200, description: 'Successful response.', content: new OA\JsonContent(properties: [new OA\Property(property: 'success', type: 'boolean', example: true), new OA\Property(property: 'message', type: 'string'), new OA\Property(property: 'data', type: 'object', properties: [new OA\Property(property: 'milestones', type: 'string')]), new OA\Property(property: 'request_id', type: 'string')])),
            new OA\Response(response: 401, description: 'Unauthenticated.', content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse')),
            new OA\Response(response: 403, description: 'Access denied or account inactive.', content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse')),
            new OA\Response(response: 404, description: 'Resource not found.', content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse')),
            new OA\Response(response: 422, description: 'Validation failed.', content: new OA\JsonContent(ref: '#/components/schemas/ValidationErrorResponse')),
        ],
    )]
    public function endpoint0097(): void {}

    #[OA\Post(
        path: '/v1/projects/{project}/self-reflection',
        operationId: 'routeInventory0098',
        tags: ['Projects'],
        summary: 'Create projects self reflection',
        description: 'Create projects self reflection. The response schema below shows the fields returned on success.',
        security: [['cookieAuth' => []], ['bearerAuth' => []]],
        parameters: [
            new OA\Parameter(ref: '#/components/parameters/AcceptLanguage'),
            new OA\Parameter(name: 'project', in: 'path', required: true, schema: new OA\Schema(type: 'string')),
        ],
        requestBody: new OA\RequestBody(required: false, content: new OA\MediaType(mediaType: 'application/json', schema: new OA\Schema(type: 'object', properties: [new OA\Property(property: 'answers', type: 'array', items: new OA\Items(type: 'object', additionalProperties: true)), new OA\Property(property: 'learning_summary', type: 'string')]))),
        responses: [
            new OA\Response(response: 200, description: 'Successful response.', content: new OA\JsonContent(properties: [new OA\Property(property: 'success', type: 'boolean', example: true), new OA\Property(property: 'message', type: 'string'), new OA\Property(property: 'data', type: 'object', properties: [new OA\Property(property: 'self_reflection', type: 'string')]), new OA\Property(property: 'request_id', type: 'string')])),
            new OA\Response(response: 401, description: 'Unauthenticated.', content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse')),
            new OA\Response(response: 403, description: 'Access denied or account inactive.', content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse')),
            new OA\Response(response: 404, description: 'Resource not found.', content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse')),
            new OA\Response(response: 422, description: 'Validation failed.', content: new OA\JsonContent(ref: '#/components/schemas/ValidationErrorResponse')),
        ],
    )]
    public function endpoint0098(): void {}

    #[OA\Post(
        path: '/v1/projects/{project}/self-reflection/submit',
        operationId: 'routeInventory0099',
        tags: ['Projects'],
        summary: 'Submit projects self reflection submit',
        description: 'Submit projects self reflection submit. The response schema below shows the fields returned on success.',
        security: [['cookieAuth' => []], ['bearerAuth' => []]],
        parameters: [
            new OA\Parameter(ref: '#/components/parameters/AcceptLanguage'),
            new OA\Parameter(name: 'project', in: 'path', required: true, schema: new OA\Schema(type: 'string')),
        ],
        responses: [
            new OA\Response(response: 200, description: 'Successful response.', content: new OA\JsonContent(properties: [new OA\Property(property: 'success', type: 'boolean', example: true), new OA\Property(property: 'message', type: 'string'), new OA\Property(property: 'data', type: 'object', properties: [new OA\Property(property: 'self_reflection', type: 'string')]), new OA\Property(property: 'request_id', type: 'string')])),
            new OA\Response(response: 401, description: 'Unauthenticated.', content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse')),
            new OA\Response(response: 403, description: 'Access denied or account inactive.', content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse')),
            new OA\Response(response: 404, description: 'Resource not found.', content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse')),
            new OA\Response(response: 422, description: 'Validation failed.', content: new OA\JsonContent(ref: '#/components/schemas/ValidationErrorResponse')),
        ],
    )]
    public function endpoint0099(): void {}

    #[OA\Post(
        path: '/v1/projects/{project}/start',
        operationId: 'routeInventory0100',
        tags: ['Projects'],
        summary: 'Start projects start',
        description: 'Start projects start. The response schema below shows the fields returned on success.',
        security: [['cookieAuth' => []], ['bearerAuth' => []]],
        parameters: [
            new OA\Parameter(ref: '#/components/parameters/AcceptLanguage'),
            new OA\Parameter(name: 'project', in: 'path', required: true, schema: new OA\Schema(type: 'string')),
        ],
        responses: [
            new OA\Response(response: 200, description: 'Successful response.', content: new OA\JsonContent(properties: [new OA\Property(property: 'data', type: 'object', additionalProperties: true)])),
            new OA\Response(response: 401, description: 'Unauthenticated.', content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse')),
            new OA\Response(response: 403, description: 'Access denied or account inactive.', content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse')),
            new OA\Response(response: 404, description: 'Resource not found.', content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse')),
            new OA\Response(response: 422, description: 'Validation failed.', content: new OA\JsonContent(ref: '#/components/schemas/ValidationErrorResponse')),
        ],
    )]
    public function endpoint0100(): void {}

    #[OA\Post(
        path: '/v1/projects/{project}/submissions',
        operationId: 'routeInventory0101',
        tags: ['Projects'],
        summary: 'Create projects submissions',
        description: 'Create projects submissions. The response schema below shows the fields returned on success.',
        security: [['cookieAuth' => []], ['bearerAuth' => []]],
        parameters: [
            new OA\Parameter(ref: '#/components/parameters/AcceptLanguage'),
            new OA\Parameter(name: 'project', in: 'path', required: true, schema: new OA\Schema(type: 'string')),
        ],
        requestBody: new OA\RequestBody(required: true, content: new OA\MediaType(mediaType: 'multipart/form-data', schema: new OA\Schema(type: 'object', properties: [new OA\Property(property: 'submission_type', type: 'string'), new OA\Property(property: 'project_milestone_id', type: 'integer'), new OA\Property(property: 'link_url', type: 'string'), new OA\Property(property: 'notes', type: 'string'), new OA\Property(property: 'idempotency_key', type: 'string'), new OA\Property(property: 'file', type: 'string', format: 'binary')], required: ['submission_type']))),
        responses: [
            new OA\Response(response: 200, description: 'Successful response.', content: new OA\JsonContent(properties: [new OA\Property(property: 'success', type: 'boolean', example: true), new OA\Property(property: 'message', type: 'string'), new OA\Property(property: 'data', type: 'object', additionalProperties: true), new OA\Property(property: 'request_id', type: 'string')])),
            new OA\Response(response: 401, description: 'Unauthenticated.', content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse')),
            new OA\Response(response: 403, description: 'Access denied or account inactive.', content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse')),
            new OA\Response(response: 404, description: 'Resource not found.', content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse')),
            new OA\Response(response: 422, description: 'Validation failed.', content: new OA\JsonContent(ref: '#/components/schemas/ValidationErrorResponse')),
        ],
    )]
    public function endpoint0101(): void {}

    #[OA\Post(
        path: '/v1/projects/{project}/team/assignments',
        operationId: 'routeInventory0102',
        tags: ['Projects'],
        summary: 'Create projects team assignments',
        description: 'Create projects team assignments. The response schema below shows the fields returned on success.',
        security: [['cookieAuth' => []], ['bearerAuth' => []]],
        parameters: [
            new OA\Parameter(ref: '#/components/parameters/AcceptLanguage'),
            new OA\Parameter(name: 'project', in: 'path', required: true, schema: new OA\Schema(type: 'string')),
        ],
        requestBody: new OA\RequestBody(required: true, content: new OA\MediaType(mediaType: 'application/json', schema: new OA\Schema(type: 'object', properties: [new OA\Property(property: 'name', type: 'string'), new OA\Property(property: 'members', type: 'array', items: new OA\Items(type: 'object', additionalProperties: true))], required: ['members']))),
        responses: [
            new OA\Response(response: 201, description: 'Successful response.', content: new OA\JsonContent(properties: [new OA\Property(property: 'data', type: 'object', additionalProperties: true)])),
            new OA\Response(response: 401, description: 'Unauthenticated.', content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse')),
            new OA\Response(response: 403, description: 'Access denied or account inactive.', content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse')),
            new OA\Response(response: 404, description: 'Resource not found.', content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse')),
            new OA\Response(response: 422, description: 'Validation failed.', content: new OA\JsonContent(ref: '#/components/schemas/ValidationErrorResponse')),
        ],
    )]
    public function endpoint0102(): void {}

    #[OA\Post(
        path: '/v1/projects/{project}/team/invitations',
        operationId: 'routeInventory0103',
        tags: ['Projects'],
        summary: 'Invite projects team invitations',
        description: 'Invite projects team invitations. The response schema below shows the fields returned on success.',
        security: [['cookieAuth' => []], ['bearerAuth' => []]],
        parameters: [
            new OA\Parameter(ref: '#/components/parameters/AcceptLanguage'),
            new OA\Parameter(name: 'project', in: 'path', required: true, schema: new OA\Schema(type: 'string')),
        ],
        requestBody: new OA\RequestBody(required: false, content: new OA\MediaType(mediaType: 'application/json', schema: new OA\Schema(type: 'object', properties: [new OA\Property(property: 'message', type: 'string')]))),
        responses: [
            new OA\Response(response: 200, description: 'Successful response.', content: new OA\JsonContent(properties: [new OA\Property(property: 'success', type: 'boolean', example: true), new OA\Property(property: 'message', type: 'string'), new OA\Property(property: 'data', type: 'object', additionalProperties: true), new OA\Property(property: 'request_id', type: 'string')])),
            new OA\Response(response: 401, description: 'Unauthenticated.', content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse')),
            new OA\Response(response: 403, description: 'Access denied or account inactive.', content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse')),
            new OA\Response(response: 404, description: 'Resource not found.', content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse')),
            new OA\Response(response: 422, description: 'Validation failed.', content: new OA\JsonContent(ref: '#/components/schemas/ValidationErrorResponse')),
        ],
    )]
    public function endpoint0103(): void {}

    #[OA\Post(
        path: '/v1/projects/{project}/transitions',
        operationId: 'routeInventory0104',
        tags: ['Projects'],
        summary: 'Transition projects transitions',
        description: 'Transition projects transitions. The response schema below shows the fields returned on success.',
        security: [['cookieAuth' => []], ['bearerAuth' => []]],
        parameters: [
            new OA\Parameter(ref: '#/components/parameters/AcceptLanguage'),
            new OA\Parameter(name: 'project', in: 'path', required: true, schema: new OA\Schema(type: 'string')),
        ],
        requestBody: new OA\RequestBody(required: true, content: new OA\MediaType(mediaType: 'application/json', schema: new OA\Schema(type: 'object', properties: [new OA\Property(property: 'to', type: 'string'), new OA\Property(property: 'reason', type: 'string')], required: ['to']))),
        responses: [
            new OA\Response(response: 200, description: 'Successful response.', content: new OA\JsonContent(properties: [new OA\Property(property: 'data', type: 'object', additionalProperties: true)])),
            new OA\Response(response: 401, description: 'Unauthenticated.', content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse')),
            new OA\Response(response: 403, description: 'Access denied or account inactive.', content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse')),
            new OA\Response(response: 404, description: 'Resource not found.', content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse')),
            new OA\Response(response: 422, description: 'Validation failed.', content: new OA\JsonContent(ref: '#/components/schemas/ValidationErrorResponse')),
        ],
    )]
    public function endpoint0104(): void {}

    #[OA\Post(
        path: '/v1/recommendations/{recommendation}/events',
        operationId: 'routeInventory0105',
        tags: ['Recommendations'],
        summary: 'Record a recommendation event',
        description: 'A rating event requires an integer from 1 to 5 and returns the recorded value in data.rating.',
        security: [['cookieAuth' => []], ['bearerAuth' => []]],
        parameters: [
            new OA\Parameter(ref: '#/components/parameters/AcceptLanguage'),
            new OA\Parameter(name: 'recommendation', in: 'path', required: true, schema: new OA\Schema(type: 'string')),
            new OA\Parameter(name: 'Idempotency-Key', description: 'Must match idempotency_key in the request body.', in: 'header', required: true, schema: new OA\Schema(type: 'string')),
        ],
        requestBody: new OA\RequestBody(required: true, content: new OA\JsonContent(
            required: ['event_type', 'version', 'idempotency_key', 'timestamp'],
            properties: [
                new OA\Property(property: 'event_type', type: 'string', enum: ['view', 'click', 'apply', 'save', 'hide', 'rating', 'restore']),
                new OA\Property(property: 'version', type: 'string'),
                new OA\Property(property: 'idempotency_key', type: 'string'),
                new OA\Property(property: 'timestamp', type: 'string'),
                new OA\Property(property: 'reason', type: 'string', nullable: true),
                new OA\Property(property: 'rating', description: 'Required when event_type is rating.', type: 'integer', maximum: 5, minimum: 1, example: 4),
            ],
            type: 'object',
        )),
        responses: [
            new OA\Response(response: 200, description: 'Event already recorded. A retried rating event returns its original rating.', content: new OA\JsonContent(ref: '#/components/schemas/RecommendationEventResponse')),
            new OA\Response(response: 201, description: 'Event recorded.', content: new OA\JsonContent(ref: '#/components/schemas/RecommendationEventResponse')),
            new OA\Response(response: 401, description: 'Unauthenticated.', content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse')),
            new OA\Response(response: 403, description: 'Access denied or account inactive.', content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse')),
            new OA\Response(response: 404, description: 'Resource not found.', content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse')),
            new OA\Response(response: 422, description: 'Validation failed.', content: new OA\JsonContent(ref: '#/components/schemas/ValidationErrorResponse')),
        ],
    )]
    public function endpoint0105(): void {}

    #[OA\Post(
        path: '/v1/recommendations/{recommendation}/reports',
        operationId: 'routeInventory0106',
        tags: ['Recommendations'],
        summary: 'Report recommendations reports',
        description: 'Report recommendations reports. The response schema below shows the fields returned on success.',
        security: [['cookieAuth' => []], ['bearerAuth' => []]],
        parameters: [
            new OA\Parameter(ref: '#/components/parameters/AcceptLanguage'),
            new OA\Parameter(name: 'recommendation', in: 'path', required: true, schema: new OA\Schema(type: 'string')),
        ],
        requestBody: new OA\RequestBody(required: true, content: new OA\MediaType(mediaType: 'application/json', schema: new OA\Schema(type: 'object', properties: [new OA\Property(property: 'version', type: 'string'), new OA\Property(property: 'category', type: 'string'), new OA\Property(property: 'comment', type: 'string'), new OA\Property(property: 'idempotency_key', type: 'string')], required: ['version', 'category', 'idempotency_key']))),
        responses: [
            new OA\Response(response: 201, description: 'Successful response.', content: new OA\JsonContent(properties: [new OA\Property(property: 'data', type: 'object', properties: [new OA\Property(property: 'id', type: 'integer'), new OA\Property(property: 'status', type: 'string')])])),
            new OA\Response(response: 401, description: 'Unauthenticated.', content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse')),
            new OA\Response(response: 403, description: 'Access denied or account inactive.', content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse')),
            new OA\Response(response: 404, description: 'Resource not found.', content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse')),
            new OA\Response(response: 422, description: 'Validation failed.', content: new OA\JsonContent(ref: '#/components/schemas/ValidationErrorResponse')),
        ],
    )]
    public function endpoint0106(): void {}

    #[OA\Post(
        path: '/v1/roadmap-actions/{action}/start',
        operationId: 'routeInventory0107',
        tags: ['Roadmap Actions'],
        summary: 'Start roadmap actions start',
        description: 'Start roadmap actions start. The response schema below shows the fields returned on success.',
        security: [['cookieAuth' => []], ['bearerAuth' => []]],
        parameters: [
            new OA\Parameter(ref: '#/components/parameters/AcceptLanguage'),
            new OA\Parameter(name: 'action', in: 'path', required: true, schema: new OA\Schema(type: 'string')),
        ],
        requestBody: new OA\RequestBody(required: true, content: new OA\MediaType(mediaType: 'application/json', schema: new OA\Schema(type: 'object', properties: [new OA\Property(property: 'learning_resource_id', type: 'integer')], required: ['learning_resource_id']))),
        responses: [
            new OA\Response(response: 200, description: 'Successful response.', content: new OA\JsonContent(properties: [new OA\Property(property: 'data', type: 'object', properties: [new OA\Property(property: 'activity', type: 'string'), new OA\Property(property: 'url', type: 'string')])])),
            new OA\Response(response: 401, description: 'Unauthenticated.', content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse')),
            new OA\Response(response: 403, description: 'Access denied or account inactive.', content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse')),
            new OA\Response(response: 404, description: 'Resource not found.', content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse')),
            new OA\Response(response: 422, description: 'Validation failed.', content: new OA\JsonContent(ref: '#/components/schemas/ValidationErrorResponse')),
        ],
    )]
    public function endpoint0107(): void {}

    #[OA\Post(
        path: '/v1/support/requests',
        operationId: 'routeInventory0108',
        parameters: [new OA\Parameter(ref: '#/components/parameters/AcceptLanguage')],
        tags: ['Support'],
        summary: 'Create support requests',
        description: 'Create support requests. The response schema below shows the fields returned on success.',
        security: [['cookieAuth' => []], ['bearerAuth' => []]],
        requestBody: new OA\RequestBody(required: false, content: new OA\MediaType(mediaType: 'application/json', schema: new OA\Schema(type: 'object', properties: [new OA\Property(property: 'reason', type: 'string'), new OA\Property(property: 'subject', type: 'string'), new OA\Property(property: 'transcript', type: 'array', items: new OA\Items(type: 'object', additionalProperties: true)), new OA\Property(property: 'source_interaction_id', type: 'integer')]))),
        responses: [
            new OA\Response(response: 201, description: 'Successful response.', content: new OA\JsonContent(properties: [new OA\Property(property: 'data', type: 'object', additionalProperties: true)])),
            new OA\Response(response: 401, description: 'Unauthenticated.', content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse')),
            new OA\Response(response: 403, description: 'Access denied or account inactive.', content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse')),
            new OA\Response(response: 422, description: 'Validation failed.', content: new OA\JsonContent(ref: '#/components/schemas/ValidationErrorResponse')),
        ],
    )]
    public function endpoint0108(): void {}

    #[OA\Post(
        path: '/v1/support/requests/{supportRequest}/messages',
        operationId: 'routeInventory0109',
        tags: ['Support'],
        summary: 'Message support requests messages',
        description: 'Message support requests messages. The response schema below shows the fields returned on success.',
        security: [['cookieAuth' => []], ['bearerAuth' => []]],
        parameters: [
            new OA\Parameter(ref: '#/components/parameters/AcceptLanguage'),
            new OA\Parameter(name: 'supportRequest', in: 'path', required: true, schema: new OA\Schema(type: 'string')),
        ],
        requestBody: new OA\RequestBody(required: true, content: new OA\MediaType(mediaType: 'application/json', schema: new OA\Schema(type: 'object', properties: [new OA\Property(property: 'body', type: 'string')], required: ['body']))),
        responses: [
            new OA\Response(response: 201, description: 'Successful response.', content: new OA\JsonContent(properties: [new OA\Property(property: 'data', type: 'object', additionalProperties: true)])),
            new OA\Response(response: 401, description: 'Unauthenticated.', content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse')),
            new OA\Response(response: 403, description: 'Access denied or account inactive.', content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse')),
            new OA\Response(response: 404, description: 'Resource not found.', content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse')),
            new OA\Response(response: 422, description: 'Validation failed.', content: new OA\JsonContent(ref: '#/components/schemas/ValidationErrorResponse')),
        ],
    )]
    public function endpoint0109(): void {}

    #[OA\Post(
        path: '/v1/talent/candidates/{student}/contact',
        operationId: 'routeInventory0110',
        tags: ['Talent Discovery'],
        summary: 'Store contact talent candidates contact',
        description: 'Store contact talent candidates contact. The response schema below shows the fields returned on success.',
        security: [['cookieAuth' => []], ['bearerAuth' => []]],
        parameters: [
            new OA\Parameter(ref: '#/components/parameters/AcceptLanguage'),
            new OA\Parameter(name: 'student', in: 'path', required: true, schema: new OA\Schema(type: 'string')),
        ],
        requestBody: new OA\RequestBody(required: false, content: new OA\MediaType(mediaType: 'application/json', schema: new OA\Schema(type: 'object', properties: [new OA\Property(property: 'type', type: 'string'), new OA\Property(property: 'project_id', type: 'integer')]))),
        responses: [
            new OA\Response(response: 201, description: 'Successful response.', content: new OA\JsonContent(properties: [new OA\Property(property: 'success', type: 'boolean', example: true), new OA\Property(property: 'message', type: 'string', example: 'Contact request sent to the candidate.'), new OA\Property(property: 'data', type: 'object', properties: [new OA\Property(property: 'id', type: 'integer'), new OA\Property(property: 'student_id', type: 'string'), new OA\Property(property: 'candidate_name', type: 'string'), new OA\Property(property: 'message', type: 'string'), new OA\Property(property: 'status', type: 'string'), new OA\Property(property: 'type', type: 'string'), new OA\Property(property: 'created_at', type: 'string')]), new OA\Property(property: 'request_id', type: 'string')])),
            new OA\Response(response: 401, description: 'Unauthenticated.', content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse')),
            new OA\Response(response: 403, description: 'Access denied or account inactive.', content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse')),
            new OA\Response(response: 404, description: 'Resource not found.', content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse')),
            new OA\Response(response: 422, description: 'Validation failed.', content: new OA\JsonContent(ref: '#/components/schemas/ValidationErrorResponse')),
        ],
    )]
    public function endpoint0110(): void {}

    #[OA\Post(
        path: '/v1/talent/candidates/{student}/notes',
        operationId: 'routeInventory0111',
        tags: ['Talent Discovery'],
        summary: 'Store note talent candidates notes',
        description: 'Store note talent candidates notes. The response schema below shows the fields returned on success.',
        security: [['cookieAuth' => []], ['bearerAuth' => []]],
        parameters: [
            new OA\Parameter(ref: '#/components/parameters/AcceptLanguage'),
            new OA\Parameter(name: 'student', in: 'path', required: true, schema: new OA\Schema(type: 'string')),
        ],
        requestBody: new OA\RequestBody(required: true, content: new OA\MediaType(mediaType: 'application/json', schema: new OA\Schema(type: 'object', properties: [new OA\Property(property: 'body', type: 'string')], required: ['body']))),
        responses: [
            new OA\Response(response: 201, description: 'Successful response.', content: new OA\JsonContent(properties: [new OA\Property(property: 'success', type: 'boolean', example: true), new OA\Property(property: 'message', type: 'string', example: 'Note added successfully.'), new OA\Property(property: 'data', type: 'object', properties: [new OA\Property(property: 'id', type: 'integer'), new OA\Property(property: 'body', type: 'string'), new OA\Property(property: 'author', type: 'string'), new OA\Property(property: 'created_at', type: 'string')]), new OA\Property(property: 'request_id', type: 'string')])),
            new OA\Response(response: 401, description: 'Unauthenticated.', content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse')),
            new OA\Response(response: 403, description: 'Access denied or account inactive.', content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse')),
            new OA\Response(response: 404, description: 'Resource not found.', content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse')),
            new OA\Response(response: 422, description: 'Validation failed.', content: new OA\JsonContent(ref: '#/components/schemas/ValidationErrorResponse')),
        ],
    )]
    public function endpoint0111(): void {}

    #[OA\Post(
        path: '/v1/talent/compare',
        operationId: 'routeInventory0112',
        parameters: [new OA\Parameter(ref: '#/components/parameters/AcceptLanguage')],
        tags: ['Talent Discovery'],
        summary: 'Compare talent compare',
        description: 'Compare talent compare. The response schema below shows the fields returned on success.',
        security: [['cookieAuth' => []], ['bearerAuth' => []]],
        requestBody: new OA\RequestBody(required: true, content: new OA\MediaType(mediaType: 'application/json', schema: new OA\Schema(type: 'object', properties: [new OA\Property(property: 'student_ids', type: 'array', items: new OA\Items(type: 'object', additionalProperties: true))], required: ['student_ids']))),
        responses: [
            new OA\Response(response: 200, description: 'Successful response.', content: new OA\JsonContent(properties: [new OA\Property(property: 'success', type: 'boolean', example: true), new OA\Property(property: 'message', type: 'string', example: 'Candidates compared successfully.'), new OA\Property(property: 'data', type: 'object', additionalProperties: true), new OA\Property(property: 'request_id', type: 'string')])),
            new OA\Response(response: 401, description: 'Unauthenticated.', content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse')),
            new OA\Response(response: 403, description: 'Access denied or account inactive.', content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse')),
            new OA\Response(response: 422, description: 'Validation failed.', content: new OA\JsonContent(ref: '#/components/schemas/ValidationErrorResponse')),
        ],
    )]
    public function endpoint0112(): void {}

    #[OA\Post(
        path: '/v1/talent/contact-all',
        operationId: 'routeInventory0113',
        parameters: [new OA\Parameter(ref: '#/components/parameters/AcceptLanguage')],
        tags: ['Talent Discovery'],
        summary: 'Store contact all talent contact all',
        description: 'Store contact all talent contact all. The response schema below shows the fields returned on success.',
        security: [['cookieAuth' => []], ['bearerAuth' => []]],
        requestBody: new OA\RequestBody(required: false, content: new OA\MediaType(mediaType: 'application/json', schema: new OA\Schema(type: 'object', properties: [new OA\Property(property: 'type', type: 'string'), new OA\Property(property: 'project_id', type: 'integer')]))),
        responses: [
            new OA\Response(response: 201, description: 'Successful response.', content: new OA\JsonContent(properties: [new OA\Property(property: 'success', type: 'boolean', example: true), new OA\Property(property: 'message', type: 'string'), new OA\Property(property: 'data', type: 'object', properties: [new OA\Property(property: 'sent_to', type: 'string')]), new OA\Property(property: 'request_id', type: 'string')])),
            new OA\Response(response: 401, description: 'Unauthenticated.', content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse')),
            new OA\Response(response: 403, description: 'Access denied or account inactive.', content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse')),
            new OA\Response(response: 422, description: 'Validation failed.', content: new OA\JsonContent(ref: '#/components/schemas/ValidationErrorResponse')),
        ],
    )]
    public function endpoint0113(): void {}

    #[OA\Post(
        path: '/v1/talent/invitations/{invitation}/response',
        operationId: 'routeInventory0114',
        tags: ['Talent Discovery'],
        summary: 'Respond talent invitations response',
        description: 'Respond talent invitations response. The response schema below shows the fields returned on success.',
        security: [['cookieAuth' => []], ['bearerAuth' => []]],
        parameters: [
            new OA\Parameter(ref: '#/components/parameters/AcceptLanguage'),
            new OA\Parameter(name: 'invitation', in: 'path', required: true, schema: new OA\Schema(type: 'string')),
        ],
        requestBody: new OA\RequestBody(required: true, content: new OA\MediaType(mediaType: 'application/json', schema: new OA\Schema(type: 'object', properties: [new OA\Property(property: 'response', type: 'string')], required: ['response']))),
        responses: [
            new OA\Response(response: 200, description: 'Successful response.', content: new OA\JsonContent(properties: [new OA\Property(property: 'data', type: 'object', additionalProperties: true)])),
            new OA\Response(response: 401, description: 'Unauthenticated.', content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse')),
            new OA\Response(response: 403, description: 'Access denied or account inactive.', content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse')),
            new OA\Response(response: 404, description: 'Resource not found.', content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse')),
            new OA\Response(response: 422, description: 'Validation failed.', content: new OA\JsonContent(ref: '#/components/schemas/ValidationErrorResponse')),
        ],
    )]
    public function endpoint0114(): void {}

    #[OA\Post(
        path: '/v1/talent/lists',
        operationId: 'routeInventory0115',
        parameters: [new OA\Parameter(ref: '#/components/parameters/AcceptLanguage')],
        tags: ['Talent Discovery'],
        summary: 'Store list talent lists',
        description: 'Store list talent lists. The response schema below shows the fields returned on success.',
        security: [['cookieAuth' => []], ['bearerAuth' => []]],
        requestBody: new OA\RequestBody(required: true, content: new OA\MediaType(mediaType: 'application/json', schema: new OA\Schema(type: 'object', properties: [new OA\Property(property: 'name', type: 'string'), new OA\Property(property: 'description', type: 'string')], required: ['name']))),
        responses: [
            new OA\Response(response: 201, description: 'Successful response.', content: new OA\JsonContent(properties: [new OA\Property(property: 'data', type: 'object', additionalProperties: true)])),
            new OA\Response(response: 401, description: 'Unauthenticated.', content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse')),
            new OA\Response(response: 403, description: 'Access denied or account inactive.', content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse')),
            new OA\Response(response: 422, description: 'Validation failed.', content: new OA\JsonContent(ref: '#/components/schemas/ValidationErrorResponse')),
        ],
    )]
    public function endpoint0115(): void {}

    #[OA\Post(
        path: '/v1/talent/lists/{list}/candidates',
        operationId: 'routeInventory0116',
        tags: ['Talent Discovery'],
        summary: 'Store list candidate talent lists candidates',
        description: 'Store list candidate talent lists candidates. The response schema below shows the fields returned on success.',
        security: [['cookieAuth' => []], ['bearerAuth' => []]],
        parameters: [
            new OA\Parameter(ref: '#/components/parameters/AcceptLanguage'),
            new OA\Parameter(name: 'list', in: 'path', required: true, schema: new OA\Schema(type: 'string')),
        ],
        requestBody: new OA\RequestBody(required: true, content: new OA\MediaType(mediaType: 'application/json', schema: new OA\Schema(type: 'object', properties: [new OA\Property(property: 'student_id', type: 'integer'), new OA\Property(property: 'note', type: 'string')], required: ['student_id']))),
        responses: [
            new OA\Response(response: 200, description: 'Successful response.', content: new OA\JsonContent(properties: [new OA\Property(property: 'success', type: 'boolean', example: true), new OA\Property(property: 'message', type: 'string'), new OA\Property(property: 'data', type: 'object', properties: [new OA\Property(property: 'id', type: 'integer'), new OA\Property(property: 'student_id', type: 'string'), new OA\Property(property: 'name', type: 'string'), new OA\Property(property: 'note', type: 'string'), new OA\Property(property: 'already_listed', type: 'string')]), new OA\Property(property: 'request_id', type: 'string')])),
            new OA\Response(response: 401, description: 'Unauthenticated.', content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse')),
            new OA\Response(response: 403, description: 'Access denied or account inactive.', content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse')),
            new OA\Response(response: 404, description: 'Resource not found.', content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse')),
            new OA\Response(response: 422, description: 'Validation failed.', content: new OA\JsonContent(ref: '#/components/schemas/ValidationErrorResponse')),
        ],
    )]
    public function endpoint0116(): void {}

    #[OA\Post(
        path: '/v1/team-invitations/{invitation}/response',
        operationId: 'routeInventory0117',
        tags: ['Team Invitations'],
        summary: 'Respond team invitations response',
        description: 'Respond team invitations response. The response schema below shows the fields returned on success.',
        security: [['cookieAuth' => []], ['bearerAuth' => []]],
        parameters: [
            new OA\Parameter(ref: '#/components/parameters/AcceptLanguage'),
            new OA\Parameter(name: 'invitation', in: 'path', required: true, schema: new OA\Schema(type: 'string')),
        ],
        requestBody: new OA\RequestBody(required: true, content: new OA\MediaType(mediaType: 'application/json', schema: new OA\Schema(type: 'object', properties: [new OA\Property(property: 'response', type: 'string')], required: ['response']))),
        responses: [
            new OA\Response(response: 200, description: 'Successful response.', content: new OA\JsonContent(properties: [new OA\Property(property: 'success', type: 'boolean', example: true), new OA\Property(property: 'message', type: 'string'), new OA\Property(property: 'data', type: 'object', additionalProperties: true), new OA\Property(property: 'request_id', type: 'string')])),
            new OA\Response(response: 401, description: 'Unauthenticated.', content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse')),
            new OA\Response(response: 403, description: 'Access denied or account inactive.', content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse')),
            new OA\Response(response: 404, description: 'Resource not found.', content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse')),
            new OA\Response(response: 422, description: 'Validation failed.', content: new OA\JsonContent(ref: '#/components/schemas/ValidationErrorResponse')),
        ],
    )]
    public function endpoint0117(): void {}

    #[OA\Put(
        path: '/v1/learner/professional-record/visibility',
        operationId: 'routeInventory0118',
        parameters: [new OA\Parameter(ref: '#/components/parameters/AcceptLanguage')],
        tags: ['Learner'],
        summary: 'Update visibility learner professional record visibility',
        description: 'Update visibility learner professional record visibility. The response schema below shows the fields returned on success.',
        security: [['cookieAuth' => []], ['bearerAuth' => []]],
        requestBody: new OA\RequestBody(required: true, content: new OA\MediaType(mediaType: 'application/json', schema: new OA\Schema(type: 'object', properties: [new OA\Property(property: 'sections', type: 'array', items: new OA\Items(type: 'object', additionalProperties: true))], required: ['sections']))),
        responses: [
            new OA\Response(response: 200, description: 'Successful response.', content: new OA\JsonContent(properties: [new OA\Property(property: 'success', type: 'boolean', example: true), new OA\Property(property: 'message', type: 'string'), new OA\Property(property: 'data', type: 'object', properties: [new OA\Property(property: 'visibility', type: 'object', additionalProperties: true)]), new OA\Property(property: 'request_id', type: 'string')])),
            new OA\Response(response: 401, description: 'Unauthenticated.', content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse')),
            new OA\Response(response: 403, description: 'Access denied or account inactive.', content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse')),
            new OA\Response(response: 422, description: 'Validation failed.', content: new OA\JsonContent(ref: '#/components/schemas/ValidationErrorResponse')),
        ],
    )]
    public function endpoint0118(): void {}
}
