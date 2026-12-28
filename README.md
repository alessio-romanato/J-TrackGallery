### J!TrackGallery

J!TrackGallery is a Joomla GPS Track Gallery component.  
Our Goal is to provide a non commercial, free, open source, GNU/GPL3 licensed component for Joomla 4.x and Joomla 3.x (with some backward compatibility), which allows
 to seamlessly upload GPX tracks and display maps and tracks on Joomla based website.
- J!Track Gallery documentation: https://github.com/alessio-romanato/J-TrackGallery/tree/develop/docs and [release notes](https://github.com/alessio-romanato/J-TrackGallery/blob/develop/docs/releasenotes.md)
- For bug reports and enhancement requests, please use the [github issues page](https://github.com/alessio-romanato/J-TrackGallery/issues)

#### Technical notes

J!TrackGallery uses:
- OpenLayers for maps and GPS track drawing
- Highslide to display (geotagged) photos
- The 'gd' PHP package to perform image operations like thumbnail creation for photos

#### Fork notes

This repository is a fork of [MasterVanLeeuwen/J-TrackGallery](https://github.com/MasterVanLeeuwen/J-TrackGallery), maintained by Alessio Romanato. All changes with respect to upstream are listed in [CHANGELOG.md](CHANGELOG.md).

- From version 0.10.0 the fork uses its own version numbers (0.10.0, then 0.10.1, 0.11.0, ...); release tags use the form `v<version>-fork.<n>`.
- The update server and the download URLs in the manifests point to this fork; `autoupdate.xml` contains the SHA-256 checksum of each release asset.
- Main additions: waypoint photos (backend), dual-range filters for distance and elevation gain, hiking difficulty legend with language keys, two-way sync between the map pointer and the elevation chart.

#### History of J!TrackGallery  

The original versions of J!TrackGallery were written by Christoph Seguinot and published on the jtrackgallery.net website. The website recently disappeared; new versions are hosted on Github.
J!TrackGallery may be considered as a fork of [InJooosm](http://injooosm.sourceforge.net/)
This valuable component is no longer maintained (last version is for Joomla 1.5). At the beginning of this project, I was not able to reach previous author so I decided to rename the component from InJooOSM to J!TrackGallery. 

It may be note that **InJooosm** was a fork of [joomgpstracks](http://www.joomlaos.de/Joomla_CMS_Downloads/Joomla_Komponenten/JoomGPSTracks.html)

 - Many Thanks to *Michael Pfister* (JoomGPSTracks) and *Christian Knorr* (InJooOSM) for providing this valuable component to the Open source community. 

N.B. For those who always use InJooosm 0.5.7, see manual: http://jtrackgallery.net/wiki/install/migrate-from-injoosm

