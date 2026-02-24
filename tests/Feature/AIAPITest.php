<?php
use function App\Helpers\enrichTicketWithOpenAI;

it('returns a structured response', function (string $title, string $description) {
    expect(enrichTicketWithOpenAI($title, $description))->toHaveKeys(['category', 'sentiment', 'suggested_reply']);
})->with([
    ['Login issue', 'I cannot log into my account with correct credentials.'],
    //['Payment failure', 'My payment was declined but I have sufficient funds.'],
    //['Feature request', 'It would be great to have a dark mode in the app.'],
]);
