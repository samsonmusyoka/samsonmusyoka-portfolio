# Database migrations

`schema.sql` and `seed.sql` are the canonical MySQL baseline. `schema.postgres.sql` and `seed.postgres.sql` are generated PostgreSQL companions.

For future schema changes:

1. Add a numbered SQL migration in this directory.
2. Update the canonical schema and seed where appropriate.
3. Regenerate PostgreSQL files with `python tools/generate_postgres.py`.
4. Add integration assertions for the changed behaviour.
5. Never edit historical migrations after they have been applied to production.

Example naming: `002_add_project_featured_order.sql`.
