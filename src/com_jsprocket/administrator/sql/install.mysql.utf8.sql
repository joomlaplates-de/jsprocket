--
-- JSprocket – Installation (MySQL 8.0.13+ / MariaDB 10.4+)
--

--
-- Widgets: ein Datensatz pro Widget.
-- Position, Modul-Status, Modul-Zugriff und Menüzuweisung liegen bewusst NICHT hier,
-- sondern im verknüpften Datensatz in #__modules (module_id) – single source of truth.
-- state/access hier gelten für das Widget selbst (auch für den Shortcode).
--
CREATE TABLE IF NOT EXISTS `#__jsprocket_widgets` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `asset_id` int unsigned NOT NULL DEFAULT 0 COMMENT 'FK to #__assets (ACL pro Widget, optional)',
  `title` varchar(255) NOT NULL DEFAULT '',
  `note` varchar(255) NOT NULL DEFAULT '',
  `layout` varchar(50) NOT NULL DEFAULT 'features' COMMENT 'features, mosaic, tabs, lists, ...',
  `theme` varchar(50) NOT NULL DEFAULT 'default' COMMENT 'Template-Datei innerhalb des Layouts',
  `provider` varchar(50) NOT NULL DEFAULT 'custom' COMMENT 'custom | articles',
  `params` mediumtext NOT NULL COMMENT 'JSON: Layout- und Provider-Optionen',
  `module_id` int unsigned NOT NULL DEFAULT 0 COMMENT 'Verknüpfte Instanz in #__modules',
  `state` tinyint NOT NULL DEFAULT 1,
  `access` int unsigned NOT NULL DEFAULT 1,
  `language` char(7) NOT NULL DEFAULT '*',
  `ordering` int NOT NULL DEFAULT 0,
  `checked_out` int unsigned,
  `checked_out_time` datetime,
  `created` datetime NOT NULL,
  `created_by` int unsigned NOT NULL DEFAULT 0,
  `modified` datetime NOT NULL,
  `modified_by` int unsigned NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`),
  KEY `idx_state` (`state`),
  KEY `idx_access` (`access`),
  KEY `idx_language` (`language`),
  KEY `idx_layout` (`layout`),
  KEY `idx_module_id` (`module_id`),
  KEY `idx_checkout` (`checked_out`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 DEFAULT COLLATE=utf8mb4_unicode_ci;

--
-- Items: eigene Einträge (Provider "custom"), gepflegt über das Subform im Widget-Formular.
-- Layout-spezifische Felder (Preis, Features, Zitat-Autor, Rating, Icon …) liegen in `extra` (JSON),
-- damit neue Layouts keine Schemaänderung brauchen.
--
CREATE TABLE IF NOT EXISTS `#__jsprocket_items` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `widget_id` int unsigned NOT NULL DEFAULT 0,
  `title` varchar(255) NOT NULL DEFAULT '',
  `subtitle` varchar(255) NOT NULL DEFAULT '',
  `image` varchar(1024) NOT NULL DEFAULT '' COMMENT 'Wert des Media-Felds inkl. #joomlaImage://-Suffix',
  `image_alt` varchar(255) NOT NULL DEFAULT '',
  `text` mediumtext NOT NULL,
  `link_url` varchar(2048) NOT NULL DEFAULT '',
  `link_text` varchar(255) NOT NULL DEFAULT '',
  `link_target` varchar(10) NOT NULL DEFAULT '' COMMENT 'leer = gleiches Fenster, _blank',
  `tags` varchar(1024) NOT NULL DEFAULT '' COMMENT 'Eigene Schlagwörter, kommagetrennt',
  `tag_ids` varchar(1024) NOT NULL DEFAULT '' COMMENT 'Joomla-Tag-IDs (#__tags), kommagetrennt',
  `date_start` datetime NULL DEFAULT NULL COMMENT 'Kalender / Headlines',
  `date_end` datetime NULL DEFAULT NULL,
  `extra` mediumtext NOT NULL COMMENT 'JSON: layoutspezifische Zusatzfelder',
  `state` tinyint NOT NULL DEFAULT 1,
  `publish_up` datetime NULL DEFAULT NULL,
  `publish_down` datetime NULL DEFAULT NULL,
  `ordering` int NOT NULL DEFAULT 0,
  `created` datetime NOT NULL,
  `created_by` int unsigned NOT NULL DEFAULT 0,
  `modified` datetime NOT NULL,
  `modified_by` int unsigned NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`),
  KEY `idx_widget_list` (`widget_id`, `state`, `ordering`),
  KEY `idx_date_start` (`date_start`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 DEFAULT COLLATE=utf8mb4_unicode_ci;
