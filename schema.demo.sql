-- Production only. Applied after schema.sql by bin/init-db.php.
-- Every task must belong to a demo session, and is deleted with it.

CREATE TABLE IF NOT EXISTS demo_sessions (
    id CHAR(64) PRIMARY KEY,
    data TEXT NOT NULL,
    expires_at TIMESTAMPTZ NOT NULL
);

CREATE INDEX IF NOT EXISTS demo_sessions_expires_at_idx
    ON demo_sessions (expires_at);

ALTER TABLE tasks ADD COLUMN IF NOT EXISTS session_id CHAR(64) NOT NULL
    REFERENCES demo_sessions (id) ON DELETE CASCADE;

CREATE INDEX IF NOT EXISTS tasks_session_id_idx ON tasks (session_id);
