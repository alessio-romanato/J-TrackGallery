# Changelog

Changes of this fork with respect to upstream J!TrackGallery (branch J4-refactor).
All changes are under GNU GPL v3; see gpl-3.0.txt.

## Unreleased

### Added
- Component installer: `sql/install.sql` and the new upgrade script
  `sql/upgrade/0.10.1.sql` create the table `#__jtg_wpt_photos` (waypoint photo
  associations); `sql/uninstall.sql` drops it. New installations and existing
  sites get the table without manual SQL.
- Language keys `COM_JTG_LEVEL_TITLE`, `COM_JTG_DETAILS_TITLE`,
  `COM_JTG_ELEVATION_GAIN`, `COM_JTG_ELEVATION_GAIN_POS`,
  `COM_JTG_ELEVATION_GAIN_NEG` in the en-GB and it-IT common language files.

### Changed
- Version 0.10.1 for the component, plugin, modules and package manifests.
- Difficulty legend: level names and descriptions in
  `JtgHelper::getLevelLegendFull()` now come from the language keys
  `COM_JTG_LEVEL_NAME_*` and `COM_JTG_LEVEL_DESC_*` (`T`, `E`, `EE`, `EEA`,
  `F`, `EAI_F`, `EAI_PD`) in the en-GB and it-IT common language files, so a
  site can replace them with Joomla language overrides.
- Track detail and map templates: hardcoded Italian labels moved to the new
  language keys (level tooltip, details heading, elevation difference, distance,
  accessible labels).
- Code comments in the component translated to English.

## 0.10.0 (v0.10.0-fork.1) - 2026-12-26

### Changed
- Version 0.10.0 for the component, plugin, modules and package manifests. The
  fork now uses its own version numbering (0.10.0, next 0.10.1, 0.11.0, ...).
- `autoupdate.xml`: version 0.10.0; download URLs point to the release assets of
  this fork (v0.10.0-fork.1); SHA-256 checksum of each asset.

## 0.9.38 (v0.9.38-fork.2) - 2026-12-26

### Changed
- Project links now point to this fork instead of upstream: administrator Info
  page, frontend footer, administrator language strings, plugin and module
  `authorUrl`, README and docs pages.
- `autoupdate.xml`: added the SHA-256 checksum of each release asset, so
  Joomla validates downloads (no checksum warning).

## 0.9.38 (v0.9.38-fork.1) - 2026-12-26

### Changed
- Version 0.9.38 for the component, plugin, modules and package manifests.
- Update servers in the plugin and module manifests point to this fork.
- `autoupdate.xml`: version 0.9.38; download URLs point to the release assets of
  this fork (v0.9.38-fork.1); a single `targetplatform` entry matches Joomla 4, 5 and 6.

## 2026-12-26

### Added
- Waypoint photos: associate a photo of the track to a GPX waypoint from the track
  editor in the administrator; the waypoint popup on the map shows a thumbnail linked
  to the full image. Associations are stored in the dedicated table
  `#__jtg_wpt_photos` (key: track, waypoint coordinates at 6 decimals).
  - administrator `FilesModel`: `getWptPhotos()`, `saveWptPhotos()`, cleanup when a
    photo or a track is deleted;
  - `GPSData::wptKey()`, optional `$wptPhotos` argument in `GPSData::parseWPs()`,
    new `JtgMapHelper::parseWptPhotos()`;
  - administrator track editor (`tmpl/files/form.php`): "Photos for waypoints" block
    with one row per waypoint (name, coordinates, photo select, thumbnail preview),
    "Assigned: N of M" counter, map/row highlight; `$this->wptPhotos` in
    `src/View/Files/HtmlView.php`;
  - language strings `COM_JTG_WPT_*` in administrator it-IT and en-GB files.
- Track list and map filters: dual-range slider field `JtgrangeField` for distance and
  elevation gain, min/max elevation query filters, simplified filter forms (tags and
  category fields removed), filter labels and navigation labels (Map, Track list).
- Difficulty legend helpers: `JtgHelper::getLevelLegendFull()`,
  `getLevelLegend()`, `getLevelLegendHtml()` with the hiking difficulty scale
  (T, E, EE, EEA, F, EAI-F, EAI-PD) and the `COM_JTG_LEVEL_LEGEND` string.
- Track detail and list/map templates: custom detail card (difficulty badge,
  elevation gains, distance), level badge with legend accordion, GPX download only,
  elevation chart options and labels.
- Two-way sync between map pointer and elevation chart, based on cumulative point
  distances (`animatedCursor.js`, `jtg.js`); chart tooltip
  "Distance : x km / Altitude : y m"; cache-busting query on `animatedCursor.js`.
- Track frontend form: reset button.

### Fixed
- `FilesModel::updateGeneratedValues()`: read the GPX filename from the database and
  use `strtolower()`, so track files with spaces or non-ASCII characters are found.
- `GPSData`: route segment objects use `$this->trackCount` instead of
  `$this->routeCount`.
- `TracklevelField`: level option label without numeric prefix.
- Italian language file `it-IT.com_jtg.ini`: fixed a multi-line string that made the
  whole file invalid.

### Changed
- Language files: distance label "Distance", filter/legend strings, Italian decimal
  and thousands separators (`,` and `.`), Italian empty-list message.
- Manifests (`autoupdate.xml`, `com_jtg.xml`, `pkg_jtrackgallery.xml`): update and
  download URLs and project URL point to this fork; update server points to the
  `develop` branch of this fork.

## AI assistance

Some changes in this fork were written with the help of AI coding assistants and
reviewed by the fork owner before commit.
