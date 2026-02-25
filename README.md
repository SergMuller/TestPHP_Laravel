## Instructions

- Run the composer

php composer update

- Run the migrations

php artisan migrate

## Prompt Strategy
*input.content* section explains the intended action and passes known ticket details

*text.format* section describes the output format:
- that it has to be in JSON
- should have all the requested field names
- stick to requested data types: enums for categories, plain text for a suggestion
