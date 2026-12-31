-- Samson Musyoka portfolio — MySQL 8 schema
-- Run once against an empty database. All timestamps are UTC.
SET client_encoding = 'UTF8';
SET TIME ZONE 'UTC';

CREATE TABLE users (
  id BIGSERIAL PRIMARY KEY,
  name VARCHAR(150) NOT NULL,
  email VARCHAR(190) NOT NULL UNIQUE,
  password_hash VARCHAR(255) NOT NULL,
  role VARCHAR(30) NOT NULL DEFAULT 'editor',
  is_active SMALLINT NOT NULL DEFAULT 1,
  failed_attempts SMALLINT NOT NULL DEFAULT 0,
  locked_until TIMESTAMP NULL,
  last_login_at TIMESTAMP NULL,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE profiles (
  id BIGSERIAL PRIMARY KEY,
  name VARCHAR(150) NOT NULL,
  title VARCHAR(180) NOT NULL,
  bio TEXT NOT NULL,
  email VARCHAR(190) NOT NULL,
  phone VARCHAR(50) NULL,
  location VARCHAR(120) NOT NULL,
  socials JSONB NOT NULL,
  cv_file VARCHAR(255) NULL,
  availability_status VARCHAR(160) NULL,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  created_by BIGINT NULL,
  updated_by BIGINT NULL
);

CREATE TABLE services (
  id BIGSERIAL PRIMARY KEY,
  slug VARCHAR(190) NOT NULL UNIQUE,
  title VARCHAR(180) NOT NULL,
  summary TEXT NOT NULL,
  body TEXT NOT NULL,
  icon VARCHAR(80) NOT NULL DEFAULT 'cloud',
  deliverables JSONB NOT NULL,
  is_published SMALLINT NOT NULL DEFAULT 1,
  sort_order INTEGER NOT NULL DEFAULT 0,
  meta_title VARCHAR(255) NULL,
  meta_description VARCHAR(320) NULL,
  og_image VARCHAR(255) NULL,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  created_by BIGINT NULL,
  updated_by BIGINT NULL
);

CREATE TABLE projects (
  id BIGSERIAL PRIMARY KEY,
  slug VARCHAR(190) NOT NULL UNIQUE,
  title VARCHAR(220) NOT NULL,
  client VARCHAR(160) NOT NULL,
  year SMALLINT NOT NULL,
  category VARCHAR(100) NOT NULL,
  service_slug VARCHAR(190) NULL,
  summary TEXT NOT NULL,
  body TEXT NOT NULL,
  tech_stack JSONB NOT NULL,
  cover_image VARCHAR(255) NULL,
  gallery JSONB NULL,
  live_url VARCHAR(500) NULL,
  repo_url VARCHAR(500) NULL,
  metrics JSONB NULL,
  is_featured SMALLINT NOT NULL DEFAULT 0,
  is_published SMALLINT NOT NULL DEFAULT 1,
  published_at TIMESTAMP NULL,
  meta_title VARCHAR(255) NULL,
  meta_description VARCHAR(320) NULL,
  og_image VARCHAR(255) NULL,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  created_by BIGINT NULL,
  updated_by BIGINT NULL
);

CREATE TABLE case_studies (
  id BIGSERIAL PRIMARY KEY,
  slug VARCHAR(190) NOT NULL UNIQUE,
  project_id BIGINT NOT NULL,
  challenge TEXT NOT NULL,
  approach TEXT NOT NULL,
  outcome TEXT NOT NULL,
  metrics JSONB NOT NULL,
  is_published SMALLINT NOT NULL DEFAULT 1,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  created_by BIGINT NULL,
  updated_by BIGINT NULL,
  CONSTRAINT fk_case_project FOREIGN KEY (project_id) REFERENCES projects(id) ON DELETE RESTRICT
);

CREATE TABLE posts (
  id BIGSERIAL PRIMARY KEY,
  slug VARCHAR(190) NOT NULL UNIQUE,
  title VARCHAR(220) NOT NULL,
  excerpt TEXT NOT NULL,
  body TEXT NOT NULL,
  cover_image VARCHAR(255) NULL,
  tags JSONB NOT NULL,
  author VARCHAR(150) NOT NULL DEFAULT 'Samson Musyoka',
  is_published SMALLINT NOT NULL DEFAULT 1,
  published_at TIMESTAMP NULL,
  meta_title VARCHAR(255) NULL,
  meta_description VARCHAR(320) NULL,
  og_image VARCHAR(255) NULL,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  created_by BIGINT NULL,
  updated_by BIGINT NULL
);

CREATE TABLE testimonials (
  id BIGSERIAL PRIMARY KEY,
  client_name VARCHAR(150) NOT NULL,
  company VARCHAR(160) NOT NULL,
  role VARCHAR(150) NOT NULL,
  quote TEXT NOT NULL,
  avatar VARCHAR(255) NULL,
  rating SMALLINT NULL,
  is_published SMALLINT NOT NULL DEFAULT 1,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  created_by BIGINT NULL,
  updated_by BIGINT NULL
);

CREATE TABLE faqs (
  id BIGSERIAL PRIMARY KEY,
  question VARCHAR(255) NOT NULL,
  answer TEXT NOT NULL,
  category VARCHAR(100) NOT NULL DEFAULT 'general',
  sort_order INTEGER NOT NULL DEFAULT 0,
  is_published SMALLINT NOT NULL DEFAULT 1,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  created_by BIGINT NULL,
  updated_by BIGINT NULL
);

CREATE TABLE leads (
  id BIGSERIAL PRIMARY KEY,
  name VARCHAR(150) NOT NULL,
  email VARCHAR(190) NOT NULL,
  phone VARCHAR(50) NULL,
  company VARCHAR(160) NULL,
  service_interest VARCHAR(160) NULL,
  message TEXT NOT NULL,
  source_page VARCHAR(255) NULL,
  ip_hash CHAR(64) NOT NULL,
  status VARCHAR(30) NOT NULL DEFAULT 'new',
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  created_by BIGINT NULL,
  updated_by BIGINT NULL
);

CREATE TABLE newsletter_subscribers (
  id BIGSERIAL PRIMARY KEY,
  email VARCHAR(190) NOT NULL UNIQUE,
  confirmed SMALLINT NOT NULL DEFAULT 0,
  confirmation_token CHAR(64) NULL,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  created_by BIGINT NULL,
  updated_by BIGINT NULL
);

CREATE TABLE settings (
  id BIGSERIAL PRIMARY KEY,
  "key" VARCHAR(190) NOT NULL UNIQUE,
  value TEXT NOT NULL,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  created_by BIGINT NULL,
  updated_by BIGINT NULL
);

CREATE TABLE media_assets (
  id BIGSERIAL PRIMARY KEY,
  filename VARCHAR(255) NOT NULL,
  provider VARCHAR(80) NOT NULL,
  creator VARCHAR(160) NOT NULL,
  source_url VARCHAR(500) NOT NULL,
  license VARCHAR(160) NOT NULL,
  license_url VARCHAR(500) NOT NULL,
  poster_filename VARCHAR(255) NULL,
  slot VARCHAR(80) NOT NULL,
  active SMALLINT NOT NULL DEFAULT 1,
  downloaded_at TIMESTAMP NULL,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  created_by BIGINT NULL,
  updated_by BIGINT NULL
);

CREATE TABLE activity_log (
  id BIGSERIAL PRIMARY KEY,
  user_id BIGINT NULL,
  action VARCHAR(100) NOT NULL,
  entity_type VARCHAR(80) NOT NULL,
  entity_id BIGINT NULL,
  details JSONB NULL,
  ip_hash CHAR(64) NULL,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_activity_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE RESTRICT
);

CREATE TABLE redirects (
  id BIGSERIAL PRIMARY KEY,
  from_path VARCHAR(500) NOT NULL UNIQUE,
  to_path VARCHAR(500) NOT NULL,
  status_code SMALLINT NOT NULL DEFAULT 301,
  hits BIGINT NOT NULL DEFAULT 0,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  created_by BIGINT NULL,
  updated_by BIGINT NULL
);

CREATE TABLE page_meta (
  id BIGSERIAL PRIMARY KEY,
  page_key VARCHAR(190) NOT NULL UNIQUE,
  title VARCHAR(255) NULL,
  description VARCHAR(320) NULL,
  og_image VARCHAR(255) NULL,
  canonical_override VARCHAR(500) NULL,
  noindex SMALLINT NOT NULL DEFAULT 0,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  created_by BIGINT NULL,
  updated_by BIGINT NULL
);

ALTER TABLE profiles
  ADD CONSTRAINT fk_profile_creator FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE RESTRICT,
  ADD CONSTRAINT fk_profile_updater FOREIGN KEY (updated_by) REFERENCES users(id) ON DELETE RESTRICT;
ALTER TABLE services
  ADD CONSTRAINT fk_service_creator FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE RESTRICT,
  ADD CONSTRAINT fk_service_updater FOREIGN KEY (updated_by) REFERENCES users(id) ON DELETE RESTRICT;
ALTER TABLE projects
  ADD CONSTRAINT fk_project_creator FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE RESTRICT,
  ADD CONSTRAINT fk_project_updater FOREIGN KEY (updated_by) REFERENCES users(id) ON DELETE RESTRICT;
ALTER TABLE case_studies
  ADD CONSTRAINT fk_case_creator FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE RESTRICT,
  ADD CONSTRAINT fk_case_updater FOREIGN KEY (updated_by) REFERENCES users(id) ON DELETE RESTRICT;
ALTER TABLE posts
  ADD CONSTRAINT fk_post_creator FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE RESTRICT,
  ADD CONSTRAINT fk_post_updater FOREIGN KEY (updated_by) REFERENCES users(id) ON DELETE RESTRICT;
ALTER TABLE testimonials
  ADD CONSTRAINT fk_testimonial_creator FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE RESTRICT,
  ADD CONSTRAINT fk_testimonial_updater FOREIGN KEY (updated_by) REFERENCES users(id) ON DELETE RESTRICT;
ALTER TABLE faqs
  ADD CONSTRAINT fk_faq_creator FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE RESTRICT,
  ADD CONSTRAINT fk_faq_updater FOREIGN KEY (updated_by) REFERENCES users(id) ON DELETE RESTRICT;
ALTER TABLE leads
  ADD CONSTRAINT fk_lead_creator FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE RESTRICT,
  ADD CONSTRAINT fk_lead_updater FOREIGN KEY (updated_by) REFERENCES users(id) ON DELETE RESTRICT;
ALTER TABLE newsletter_subscribers
  ADD CONSTRAINT fk_news_creator FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE RESTRICT,
  ADD CONSTRAINT fk_news_updater FOREIGN KEY (updated_by) REFERENCES users(id) ON DELETE RESTRICT;
ALTER TABLE settings
  ADD CONSTRAINT fk_setting_creator FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE RESTRICT,
  ADD CONSTRAINT fk_setting_updater FOREIGN KEY (updated_by) REFERENCES users(id) ON DELETE RESTRICT;
ALTER TABLE media_assets
  ADD CONSTRAINT fk_media_creator FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE RESTRICT,
  ADD CONSTRAINT fk_media_updater FOREIGN KEY (updated_by) REFERENCES users(id) ON DELETE RESTRICT;
ALTER TABLE redirects
  ADD CONSTRAINT fk_redirect_creator FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE RESTRICT,
  ADD CONSTRAINT fk_redirect_updater FOREIGN KEY (updated_by) REFERENCES users(id) ON DELETE RESTRICT;
ALTER TABLE page_meta
  ADD CONSTRAINT fk_meta_creator FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE RESTRICT,
  ADD CONSTRAINT fk_meta_updater FOREIGN KEY (updated_by) REFERENCES users(id) ON DELETE RESTRICT;

CREATE OR REPLACE FUNCTION set_updated_at() RETURNS trigger AS $$
BEGIN
  NEW.updated_at = CURRENT_TIMESTAMP;
  RETURN NEW;
END;
$$ LANGUAGE plpgsql;

CREATE TRIGGER trg_users_updated_at BEFORE UPDATE ON users FOR EACH ROW EXECUTE FUNCTION set_updated_at();
CREATE TRIGGER trg_profiles_updated_at BEFORE UPDATE ON profiles FOR EACH ROW EXECUTE FUNCTION set_updated_at();
CREATE TRIGGER trg_services_updated_at BEFORE UPDATE ON services FOR EACH ROW EXECUTE FUNCTION set_updated_at();
CREATE TRIGGER trg_projects_updated_at BEFORE UPDATE ON projects FOR EACH ROW EXECUTE FUNCTION set_updated_at();
CREATE TRIGGER trg_case_studies_updated_at BEFORE UPDATE ON case_studies FOR EACH ROW EXECUTE FUNCTION set_updated_at();
CREATE TRIGGER trg_posts_updated_at BEFORE UPDATE ON posts FOR EACH ROW EXECUTE FUNCTION set_updated_at();
CREATE TRIGGER trg_testimonials_updated_at BEFORE UPDATE ON testimonials FOR EACH ROW EXECUTE FUNCTION set_updated_at();
CREATE TRIGGER trg_faqs_updated_at BEFORE UPDATE ON faqs FOR EACH ROW EXECUTE FUNCTION set_updated_at();
CREATE TRIGGER trg_leads_updated_at BEFORE UPDATE ON leads FOR EACH ROW EXECUTE FUNCTION set_updated_at();
CREATE TRIGGER trg_newsletter_subscribers_updated_at BEFORE UPDATE ON newsletter_subscribers FOR EACH ROW EXECUTE FUNCTION set_updated_at();
CREATE TRIGGER trg_settings_updated_at BEFORE UPDATE ON settings FOR EACH ROW EXECUTE FUNCTION set_updated_at();
CREATE TRIGGER trg_media_assets_updated_at BEFORE UPDATE ON media_assets FOR EACH ROW EXECUTE FUNCTION set_updated_at();
CREATE TRIGGER trg_redirects_updated_at BEFORE UPDATE ON redirects FOR EACH ROW EXECUTE FUNCTION set_updated_at();
CREATE TRIGGER trg_page_meta_updated_at BEFORE UPDATE ON page_meta FOR EACH ROW EXECUTE FUNCTION set_updated_at();
CREATE INDEX idx_services_published ON services (is_published, sort_order);
CREATE INDEX idx_projects_published ON projects (is_published, published_at);
CREATE INDEX idx_projects_category ON projects (category);
CREATE INDEX idx_case_published ON case_studies (is_published);
CREATE INDEX idx_posts_published ON posts (is_published, published_at);
CREATE INDEX idx_faq_published ON faqs (is_published, sort_order);
CREATE INDEX idx_leads_created ON leads (created_at);
CREATE INDEX idx_leads_status ON leads (status);
CREATE INDEX idx_media_slot ON media_assets (slot, active);
CREATE INDEX idx_activity_created ON activity_log (created_at);
