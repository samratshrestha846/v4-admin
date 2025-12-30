#### Description:

Provide a brief summary of the changes in this PR. Explain the purpose and context of the changes (e.g., bug fix, new
feature, etc.).

#### Changes Summary:

- List the key changes made in this PR.
    - **Example:** Implemented Passport authentication for API.
    - **Example:** Refactored `UserController` for improved error handling.

#### Testing Instructions:

- Provide steps for testing the changes, including any necessary commands or API endpoints to test.
    - **Example:** Run `php artisan migrate` to apply migrations.
    - **Example:** Test the `/api/register` and `/api/login` endpoints using Postman.

### Checklist:

- [ ] Code follows the [Laravel coding standards](https://laravel.com/docs/master/contributions#coding-standards).
- [ ] Code has been formatted using [Pint](https://github.com/laravel/pint).
- [ ] Static analysis has passed with [Psalm](https://psalm.dev).
- [ ] All relevant tests have been added/updated.
- [ ] Documentation has been updated (if applicable).
- [ ] No debug code (e.g., `dd()`, `dump()`) is left in the codebase.

#### Additional Notes:

- Ensure code is formatted by running `php artisan pint`.
- Run `vendor/bin/psalm` to verify that static analysis passes.
- Add any further context or important details for the reviewer here.
