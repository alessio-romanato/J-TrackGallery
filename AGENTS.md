# J!TrackGallery fork — GNU GPL v3 compliance rules

This fork is public software under the GNU General Public License v3. The rules below
are mandatory for anyone (human or AI agent) who modifies, packages or releases it.

## Mandatory GNU GPL v3 rules

1. **Keep License Intact**: Never delete, rename, or alter `gpl-3.0.txt`, and never
   relicense the code under anything other than GNU GPL v3.
2. **Preserve Original Copyrights & Credits**: Never remove or overwrite existing
   `@copyright`, `@author`, or license headers from original authors (Christoph
   Seguinot, mastervanleeuwen, Michael Pfister, Christian Knorr).
3. **Add Modification Notices (GPL v3 Requirement)**: On substantially modified
   existing files, add `* @copyright (C) 2026 Alessio Romanato - Modifications to
   original component` below existing headers. On new files, include a standard GNU
   GPL v3 header with `Alessio Romanato` as copyright holder.
4. **Document All Changes**: Always log added features, bug fixes, or compatibility
   updates in `README.md` or `CHANGELOG.md` of the fork.
5. **GPLv3-Compatible Dependencies Only**: Never add third-party libraries, assets, or
   snippets incompatible with GNU GPL v3 (only MIT, BSD, Apache 2.0, or GPLv3).
6. **Keep Source Code Publicly Accessible**: Every public release/package (`.zip`)
   must correspond to publicly available source code in
   `https://github.com/alessio-romanato/J-TrackGallery`.
7. **Isolate Fork Metadata & License Boundary**: In XML manifests (`autoupdate.xml`,
   `com_jtg.xml`, `pkg_jtrackgallery.xml`), never point update servers back to
   `mastervanleeuwen`; point them to `alessio-romanato/J-TrackGallery` or leave them
   disabled. Keep `J-TrackGallery` cleanly separated from any non-GPL proprietary code
   in the parent project.

## Operational checklist

- **License**: `gpl-3.0.txt` identical to the original; no other license file; new
  files carry the GPL v3 header (template below).
- **Headers**: on substantially modified existing files add, below the original
  headers, the line
  `* @copyright (C) 2026 Alessio Romanato - Modifications to original component`;
  never touch original `@copyright`, `@author` and license lines.
- **Change log**: every feature, fix or compatibility update is logged in
  `CHANGELOG.md` (create it in the fork root if missing) in the same commit or in a
  dedicated commit. `README.md` may summarize the differences from upstream.
- **Dependencies**: only MIT, BSD, Apache 2.0 or GPL v3 (or compatible); no snippets
  with unknown or incompatible license; note license and provenance.
- **Public source**: before publishing a `.zip` or a release, the corresponding source
  must be pushed to the fork in a public commit; build the package from that commit.
  No local-only builds.
- **Manifests**: in `autoupdate.xml`, `com_jtg.xml`, `pkg_jtrackgallery.xml` update
  and download URLs must point to `alessio-romanato/J-TrackGallery` or be disabled;
  never to `mastervanleeuwen` (e.g. `autoupdate.xml` currently points to
  `github.com/mastervanleeuwen/.../releases/download/0.9.36/…`, `com_jtg.xml` has a
  `<server>` at `raw.githubusercontent.com/mastervanleeuwen/...` and
  `authorUrl`/`<url>` at `mastervanleeuwen.github.io` → fix in the fork before a
  release). Original author credits stay.
- **Separation**: no file from a private/parent project in the fork (credentials,
  `configuration.php`, `.env`, site data, uploaded GPX/photos, dumps, media).

## Header templates

Modified existing file (add below the existing header, remove nothing):

```php
 * @copyright (C) 2026 Alessio Romanato - Modifications to original component
```

New file:

```php
<?php
/**
 * @package     Comjtg
 * @subpackage  <section>
 * @author      Alessio Romanato
 * @copyright   (C) 2026 Alessio Romanato
 * @license     http://www.gnu.org/licenses/gpl-3.0.html GNU/GPLv3
 */
```

## Checklist before a release/zip

- [ ] `gpl-3.0.txt` present and unchanged.
- [ ] Original headers intact; modification line on modified files; GPL v3 header on
      new files.
- [ ] `CHANGELOG.md` updated.
- [ ] Dependencies compatible with GPL v3 only.
- [ ] Manifests without URLs to `mastervanleeuwen` (fork or disabled).
- [ ] The public commit on the fork matches the published package exactly.
- [ ] No file from a private/parent project in the fork or in the package.

## AI agents

- Any agent modifying the fork (source files, language files, XML manifests, release
  packages) must read this document first and follow the seven mandatory rules above.
- Substantial changes require the copyright notice, a `CHANGELOG.md` entry and the
  checklist verification.
- Never remove `gpl-3.0.txt` or change the license. Never point manifests to
  `mastervanleeuwen`. Never mix non-GPL code into the fork.
- Branches, commits, pushes and releases in the fork require explicit authorization
  from the fork owner.
