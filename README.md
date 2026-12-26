# Buddy · Pet adoption

A PHP adoption portal where users can list pets, filter available animals and submit proposals to listing owners.

## How it works

| Source | Responsibility |
| --- | --- |
| [action_search_pet.php](actions/search/action_search_pet.php) | Accepts search criteria and delegates database work to the pet module. |
| [database/db_pet.php](database/db_pet.php) | Stores pet details including species, age, color, location and owner. |
| [action_adopt_pet.php](actions/pet/action_adopt_pet.php) | Checks the session and CSRF token before processing a proposal. |
| [action_manage_proposal.php](actions/pet/action_manage_proposal.php) | Handles the owner’s response. |

## Local setup

1. Use PHP with PDO MySQL and an isolated MySQL database named `buddy`.
2. Review [buddy.sql](buddy.sql) and import its table definitions into the empty database. Skip bundled account and personal records.
3. Set local connection details in `includes/database.php`. Keep credentials out of commits.
4. From the project root run `php -S 127.0.0.1:8000` and open [index.php](http://127.0.0.1:8000/index.php).

## Walkthrough

Use two test accounts. List a pet with the first, locate it by species or location with the second and send a proposal. Return to the listing owner to review the request.

## Demo scope

Use synthetic data and keep the server on localhost. Review authentication, input handling and access to database exports before hosting this project.
