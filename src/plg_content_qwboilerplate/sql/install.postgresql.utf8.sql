--
-- PostgreSQL. "#__" is replaced by the table prefix.
--
CREATE TABLE IF NOT EXISTS "#__plg_content_qwboilerplate" (
  "id" serial NOT NULL,
  "content_id" integer NOT NULL,
  "visitor_hash" char(64) NOT NULL,
  "vote" smallint NOT NULL DEFAULT 0,
  "created" timestamp without time zone NOT NULL,
  PRIMARY KEY ("id"),
  CONSTRAINT "#__plg_content_qwboilerplate_content_visitor" UNIQUE ("content_id", "visitor_hash")
);
