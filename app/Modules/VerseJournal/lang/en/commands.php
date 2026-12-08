<?php

declare(strict_types=1);

return [

    'arguments' => [
        'id' => 'The ID of the saved verse',
        'book' => 'The book, for example "John" or "1 Corinthians"',
        'chapter' => 'The chapter number',
        'verse' => 'The verse number',
    ],

    'not_found' => 'No verse found with that ID.',

    'create' => [
        'description' => 'Fetch a verse from the ESV API and save it',
    ],

    'list' => [
        'description' => 'List saved verses in Bible order',
        'empty' => 'No verses saved yet.',
        'headers' => ['ID', 'Reference', 'Text (ESV)'],
    ],

    'show' => [
        'description' => 'Show a saved verse',
        'reference' => ':reference (ESV)',
    ],

    'update' => [
        'description' => 'Change a saved verse, refetching its text if the reference changes',
    ],

    'delete' => [
        'description' => 'Delete a saved verse',
        'force' => 'Delete without asking for confirmation',
        'confirm' => 'Delete :reference?',
        'cancelled' => 'Nothing deleted.',
        'deleted' => 'Deleted :reference.',
    ],

];
