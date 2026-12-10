-- database/grants.sql - the app must NOT use root. This account cannot UPDATE or DELETE the activity log (handout 13.3, S11).
-- Change CHANGE_ME, run this once as root, then put the same password in config.php.
CREATE USER IF NOT EXISTS 'derma_app'@'localhost' IDENTIFIED BY 'CHANGE_ME';

GRANT SELECT, INSERT, UPDATE, DELETE ON derma_ia.users            TO 'derma_app'@'localhost';
GRANT SELECT, INSERT, UPDATE, DELETE ON derma_ia.security_answers TO 'derma_app'@'localhost';
GRANT SELECT, INSERT, UPDATE, DELETE ON derma_ia.otps             TO 'derma_app'@'localhost';
GRANT SELECT, INSERT, UPDATE, DELETE ON derma_ia.password_history TO 'derma_app'@'localhost';
GRANT SELECT, INSERT, UPDATE, DELETE ON derma_ia.login_state      TO 'derma_app'@'localhost';
GRANT SELECT, INSERT, UPDATE, DELETE ON derma_ia.ip_failures      TO 'derma_app'@'localhost';
GRANT SELECT, INSERT, UPDATE, DELETE ON derma_ia.ip_blocks        TO 'derma_app'@'localhost';
GRANT SELECT, INSERT, UPDATE, DELETE ON derma_ia.screenings       TO 'derma_app'@'localhost';
GRANT SELECT, INSERT                 ON derma_ia.activity_log     TO 'derma_app'@'localhost';   -- append-only
GRANT SELECT, INSERT                 ON derma_ia.security_flags   TO 'derma_app'@'localhost';
FLUSH PRIVILEGES;
