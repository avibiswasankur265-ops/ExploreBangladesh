-- Run once ONLY for an existing database from the previous project ZIP.
USE explore_bangladesh;

ALTER TABLE admin_access_requests
    ADD COLUMN specialization VARCHAR(200) DEFAULT '',
    ADD COLUMN introduction TEXT;
