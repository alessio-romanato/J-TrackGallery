-- J!TrackGallery fork: waypoint photos table (#__jtg_wpt_photos).
--
-- How this script is applied:
-- * com_jtg.xml declares the folder sql/upgrade as the MySQL schema path for
--   updates (<update><schemas><schemapath type="mysql">sql/upgrade</schemapath>).
-- * On install, Joomla runs sql/install.sql (which creates the same table) and
--   Installer::setSchemaVersion() stores the highest file name of sql/upgrade in
--   #__schemas.version_id for com_jtg, so no upgrade script runs on install.
-- * On update, InstallerAdapter::parseQueries() calls
--   Installer::parseSchemaUpdates(). It sorts the files in sql/upgrade by
--   version_compare, reads #__schemas.version_id and runs only the scripts with
--   a version greater than the stored one, then updates #__schemas.version_id.
-- * The file name matches the fork version 0.10.1 of the manifests: on update
--   from an earlier version, Joomla runs this script once on existing sites.
-- * installuninstallscript.php update() runs after the schema update and does not
--   create tables; ConfigModel::createColumns() only adds missing columns to
--   existing tables starting from sql/install.sql, so it does not handle this
--   new table.
-- The statement is idempotent (CREATE TABLE IF NOT EXISTS).

CREATE TABLE IF NOT EXISTS `#__jtg_wpt_photos` (
	`id` int NOT NULL AUTO_INCREMENT,
	`track_id` int NOT NULL,
	`wpt_lat` decimal(10,6) NOT NULL,
	`wpt_lon` decimal(10,6) NOT NULL,
	`wpt_name` varchar(255) NOT NULL DEFAULT '',
	`photo_id` int NOT NULL,
	PRIMARY KEY (`id`),
	UNIQUE KEY `uniq_wpt` (`track_id`, `wpt_lat`, `wpt_lon`),
	KEY `track_id` (`track_id`),
	KEY `photo_id` (`photo_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
