# Buddy · Pet adoption

A PHP adoption portal where users can list pets, filter available animals and submit proposals to listing owners.

**PHP · MySQL · PDO**

## Why I built this

A listing site becomes more interesting when two people can act on the same record. I wanted to understand how a visitor can discover a pet, express interest and receive a decision while the listing owner stays in control of the process.

## How it works

| Source | Responsibility |
| --- | --- |
| [action_search_pet.php](actions/search/action_search_pet.php) | Accepts search criteria and delegates database work to the pet module. |
| [database/db_pet.php](database/db_pet.php) | Stores pet details including species, age, color, location and owner. |
| [action_adopt_pet.php](actions/pet/action_adopt_pet.php) | Checks the session and CSRF token before processing a proposal. |
| [action_manage_proposal.php](actions/pet/action_manage_proposal.php) | Handles the owner’s response. |

## Design decisions and trade-offs

The `Pet` record contains the owner and searchable attributes. Photos, favorites, questions and proposals reference the listing separately. This lets two visitors interact with one listing without either of them editing the pet’s description.

A proposal links the signed-in user to a pet. The adoption handler checks the submitted CSRF value against session state. The management handler maps accept and decline actions to distinct stored states. Authorization must still verify that the current user controls the listing.

## A proposal is different from a favorite

A favorite is a private reference a visitor can return to. A proposal asks the owner for a decision. [The decision handler](actions/pet/action_manage_proposal.php) maps accept to `1` and decline to `-1`. Inspect this mapping when following a request through the database.

## Local setup

### 1. Get the source

```sh
git clone https://github.com/itsroshan09/Buddy.git
cd Buddy
```

### 2. Prepare the database

1. Use PHP with PDO MySQL and an isolated MySQL database named `buddy`.
2. Review [buddy.sql](buddy.sql) and import its table definitions into the empty database. Skip bundled account and personal records.
3. Set local connection details in `includes/database.php`. Keep credentials out of commits.

In a local MySQL session with database creation privileges, create a fresh schema. Save only the reviewed table and index definitions to a separate file outside the web root. Replace the example path below with that file.

```sql
CREATE DATABASE buddy CHARACTER SET utf8mb4;
USE buddy;
SOURCE C:/demo/schema-only.sql
SHOW TABLES;
```

Verify `Pet`, `Photo`, `Favorite`, `Question` and `AdoptionProposal` in the imported schema. The active PHP connection uses MySQL through PDO. The bundled `.db` file is separate. Create two synthetic accounts and use separate browser profiles to preserve independent sessions.

### 3. Serve the application

Run `php -m` to check that `pdo_mysql` is enabled in the CLI runtime. From the project root run `php -S 127.0.0.1:8000` and open [index.php](http://127.0.0.1:8000/index.php). Stop the local server with Ctrl+C when you finish.

## Walkthrough

Use two test accounts. List a pet with the first, locate it by species or location with the second and send a proposal. Return to the listing owner to review the request.

## What to verify

These are manual checks for a local build.

| Scenario | What to inspect |
| --- | --- |
| Search for a unique test pet | Compare the displayed species, color and location with the original record. |
| Favorite the listing | Verify that this action does not create an adoption proposal. |
| Send and review a proposal | Check the applicant and pet ID before recording a decision. |
| Decline a second synthetic proposal | Compare the resulting state with the accepted case. |

## What I would improve next

Enforce one pending proposal per applicant and pet and handle competing acceptances inside a transaction. Add owner-only checks at every state change and cover the case where a listing is removed during review.

## Demo scope

Use synthetic data and keep the server on localhost. Review authentication, input handling and access to database exports before hosting this project.
