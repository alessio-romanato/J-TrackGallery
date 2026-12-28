---
layout: page
title: Track view
nav_order: 2
---

# Front-end options

{: .no_toc }

<details open markdown="block">
  <summary>
    Table of contents
  </summary>
  {: .text-delta }
1. TOC
{:toc}
</details>

## Map configuration

Maps are shown via the [openlayers API](https://openlayers.org/). By default, a zoom bar and a geolocation button are shown. 
The choice of maps and the default map source can be configured in the adminstrator menu. 
All [openstreetmap variants](https://wiki.openstreetmap.org/wiki/Using_OpenStreetMap#Ready-made_online_maps) can be used, as well as Bing Maps and the maps from the French Institut Geographique National.

## Map and elevation chart sync

When the animated cursor option is active (default: option "disable map animated cursor" off in the component configuration), the map and the elevation chart are linked:
- moving the pointer on the map shows the same point on the chart;
- moving the pointer on the chart shows the same point on the map, with an orange dot and a red segment.

The link uses the cumulative distance of the GPX points, so it also works when the chart is sampled (limited number of points).

## Menu bar

A menu bar is shown at the top of the track view and other J!TrackGallery pages. This menu bar can be hidden by a setting in the configuration menu.

## Track list and map filters

The track list and the map use the same search and filter fields: free text search, difficulty level, distance range and elevation gain range.
Distance (km) and elevation gain (m) use a slider with two handles (minimum and maximum).
The slider limits come from the published tracks in the database: distance is rounded to the km, elevation gain to 100 m.
The filter forms have no tag or category fields.

## Download buttons

To enable front-end downloads, you have to set permissions in the configuration menu in the administator view. 
Download permissions can be given to a specific user group (e.g. anyone with an account), or to everyone, by setting permissions for 'Public'.
Different formats can be offered for download:
  - Original GPX file
  - Generated GPX file
  - Generated KML file

## Uploading tracks

Track upload permissions are controlled in administrator menu ('Create' and 'Edit' permissions). 
When a user is logged in and has permission to create a track, an item 'Add track' appears in the menu bar.
The system can be configured to send a notification to an administrator user when a track is uploaded.
The track form has a Reset button that reloads the form with the saved data.

## Comments

A basic commenting system is available and can be enabled in the administrator menu. Permissions to post comments are controlled in the permissions menu.
E-mail notifications can be send to the owner/author of the track.

## Waypoint icons

Waypoints are displayed by icons on the map. The icon is set by the `<sym>` xml tag in the GPX file. The corresponding icon files are stored in the directory `components/com_jtg/assets/images/symbols`. Icons need to be provided in png file format, and for each icon there is a corresponding xml file that defines the anchor point of the icon (bottom left, bottom middle, etc) by specifying a relative offset in x and y.

## Waypoint photos

In the backend track editor, the block "Photos for waypoints" lets you select one photo of the track for each `<wpt>` waypoint of the GPX file. Only photos already uploaded for the track can be selected.
- The associations are stored in the table `#__jtg_wpt_photos` (track id, waypoint latitude and longitude with 6 decimals, waypoint name and photo id). The table is created by `sql/install.sql` and by the upgrade script `sql/upgrade/0.10.1.sql` (existing sites), and dropped by `sql/uninstall.sql`.
- The key is the pair of waypoint coordinates at 6 decimals. If the GPX waypoint is moved, the association no longer matches.
- On the track map, the waypoint popup shows a thumbnail of the photo that links to the full image.
- When a photo or a track is deleted, the related associations are removed.
