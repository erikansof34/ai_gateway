CREATE TABLE domains (
  id SERIAL PRIMARY KEY,
  domain TEXT UNIQUE NOT NULL,
  status BOOLEAN DEFAULT true,
  created_at TIMESTAMP DEFAULT now()
);

CREATE TABLE api_keys (
  id SERIAL PRIMARY KEY,
  key_id TEXT UNIQUE NOT NULL,
  secret_hash TEXT NOT NULL,
  domain_id INT REFERENCES domains(id),
  status BOOLEAN DEFAULT true
);

CREATE TABLE token_balances (
  domain_id INT PRIMARY KEY REFERENCES domains(id),
  monthly_limit BIGINT,
  tokens_used BIGINT DEFAULT 0,
  reset_date DATE
);

CREATE TABLE ai_tasks (
  id SERIAL PRIMARY KEY,
  code TEXT UNIQUE,
  name TEXT
);

CREATE TABLE ai_models (
  id SERIAL PRIMARY KEY,
  provider TEXT,
  model_id TEXT,
  cost_per_1k NUMERIC(10,4),
  type TEXT
);

CREATE TABLE task_model_map (
  id SERIAL PRIMARY KEY,
  task_id INT REFERENCES ai_tasks(id),
  model_id INT REFERENCES ai_models(id),
  priority INT,
  active BOOLEAN DEFAULT true
);

CREATE TABLE usage_logs (
  id SERIAL PRIMARY KEY,
  domain_id INT,
  task TEXT,
  model TEXT,
  tokens INT,
  cost NUMERIC(10,4),
  created_at TIMESTAMP DEFAULT now()
);

ALTER TABLE ai_tasks ADD COLUMN status boolean DEFAULT true;
ALTER TABLE ai_tasks ADD COLUMN sla text;

ALTER TABLE ai_models
ADD COLUMN IF NOT EXISTS status boolean DEFAULT true;

-- Asegura la columna status en ai_models (ya usada por el CRUD de modelos)
ALTER TABLE ai_models
ADD COLUMN IF NOT EXISTS status boolean DEFAULT true;

-- Tabla de ruteo (si no existe)
CREATE TABLE IF NOT EXISTS task_model_map (
  id SERIAL PRIMARY KEY,
  task_id INT REFERENCES ai_tasks(id),
  model_id INT REFERENCES ai_models(id),
  priority INT,
  active BOOLEAN DEFAULT true
);