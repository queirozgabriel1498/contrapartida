-- Runs once, on the first start with an empty volume.
-- After changing it: docker compose down -v (this deletes the local database).

CREATE DATABASE contrapartida_test OWNER contrapartida;

CREATE EXTENSION IF NOT EXISTS pg_trgm;

\connect contrapartida_test
CREATE EXTENSION IF NOT EXISTS pg_trgm;
