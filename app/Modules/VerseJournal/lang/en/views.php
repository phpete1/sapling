<?php

declare(strict_types=1);

return [

    'layout' => [
        'brand' => 'Verse Journal',
        'add_verse' => 'Add verse',
    ],

    'back_to_index' => 'Back to saved verses',

    'index' => [
        'title' => 'Saved verses',
        'empty_title' => 'No verses saved yet.',
        'empty_body' => 'Add a book, chapter and verse to start your journal.',
        'add_first' => 'Add your first verse',
    ],

    'show' => [
        'edit' => 'Edit',
        'delete' => 'Delete',
    ],

    'create' => [
        'title' => 'Add a verse',
        'intro' => 'The text is fetched from the ESV API and saved with the reference.',
        'save' => 'Save verse',
    ],

    'edit' => [
        'title' => 'Edit :reference',
        'current_text' => 'Current text',
        'hint' => 'Changing the reference fetches the new text from the ESV API.',
        'update' => 'Update verse',
        'cancel' => 'Cancel',
    ],

    'fields' => [
        'book' => 'Book',
        'choose_book' => 'Choose a book',
        'chapter' => 'Chapter',
        'verse' => 'Verse',
    ],

    'esv' => [
        'label' => 'ESV',
        'source' => 'Scripture text from the :link.',
    ],

];
