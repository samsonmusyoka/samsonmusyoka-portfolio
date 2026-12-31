#!/usr/bin/env python3
"""Generate PostgreSQL 15 companions from the canonical MySQL schema and seed."""
from pathlib import Path
import re

ROOT = Path(__file__).resolve().parents[1]


def convert_schema(source: str) -> str:
    source = source.replace("SET NAMES utf8mb4;", "SET client_encoding = 'UTF8';")
    source = source.replace("SET time_zone = '+00:00';", "SET TIME ZONE 'UTC';")
    source = re.sub(r"BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY", "BIGSERIAL PRIMARY KEY", source)
    source = re.sub(r"(?:BIGINT|SMALLINT) UNSIGNED", lambda m: m.group(0).replace(" UNSIGNED", ""), source)
    source = re.sub(r"TINYINT\(1\)", "SMALLINT", source)
    source = re.sub(r"TINYINT", "SMALLINT", source)
    source = source.replace("SMALLINT UNSIGNED", "SMALLINT")
    source = re.sub(r"\bINT\b", "INTEGER", source)
    source = source.replace("MEDIUMTEXT", "TEXT")
    source = source.replace("DATETIME", "TIMESTAMP")
    source = source.replace(" JSON", " JSONB")
    source = re.sub(r"ENUM\(([^)]*)\)", r"VARCHAR(30)", source)
    source = source.replace(" ON UPDATE CURRENT_TIMESTAMP", "")
    source = source.replace(" ENGINE=InnoDB", "")
    source = source.replace("`", '"')

    indexes = []
    def convert_table(match):
        table, body = match.group(1), match.group(2)
        def take_index(index_match):
            indexes.append((index_match.group(1), table, index_match.group(2)))
            return ""
        body = re.sub(r",\n\s*INDEX (\w+) \(([^)]+)\)", take_index, body)
        body = re.sub(r"\n\s*INDEX (\w+) \(([^)]+)\)", take_index, body)
        return f"CREATE TABLE {table} ({body});"
    source = re.sub(r"CREATE TABLE (\w+) \((.*?)\);", convert_table, source, flags=re.S)

    trigger_tables = []
    for table, body in re.findall(r"CREATE TABLE (\w+) \((.*?)\);", source, re.S):
        if "updated_at" in body:
            trigger_tables.append(table)
    triggers = ["", "CREATE OR REPLACE FUNCTION set_updated_at() RETURNS trigger AS $$", "BEGIN", "  NEW.updated_at = CURRENT_TIMESTAMP;", "  RETURN NEW;", "END;", "$$ LANGUAGE plpgsql;", ""]
    for table in trigger_tables:
        triggers.append(f"CREATE TRIGGER trg_{table}_updated_at BEFORE UPDATE ON {table} FOR EACH ROW EXECUTE FUNCTION set_updated_at();")
    for name, table, columns in indexes:
        triggers.append(f"CREATE INDEX {name} ON {table} ({columns});")
    return source.rstrip() + "\n" + "\n".join(triggers) + "\n"


def convert_seed(source: str) -> str:
    source = source.replace("SET NAMES utf8mb4;", "SET client_encoding = 'UTF8';")
    source = source.replace("SET time_zone = '+00:00';", "SET TIME ZONE 'UTC';")
    source = source.replace("JSON_OBJECT(", "json_build_object(")
    source = source.replace("JSON_ARRAY(", "json_build_array(")
    source = source.replace("CONCAT('/assets/img/og/', slug, '.png')", "'/assets/img/og/' || slug || '.png'")
    source = source.replace("`", '"')
    return source


if __name__ == "__main__":
    schema = convert_schema((ROOT / "database/schema.sql").read_text(encoding="utf-8"))
    seed = convert_seed((ROOT / "database/seed.sql").read_text(encoding="utf-8"))
    (ROOT / "database/schema.postgres.sql").write_text(schema, encoding="utf-8")
    (ROOT / "database/seed.postgres.sql").write_text(seed, encoding="utf-8")
    print("Generated PostgreSQL schema and seed.")
