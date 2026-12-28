---
title: Language support
nav_order: 7
---
## Language support

J!TrackGallery currently supports the following languages:
   - English
	- Dutch
   - French
   - German
   - Italian (thanks to @mambanero)
   - Polish
   - Spanish (partial)
   - Russian (thanks to @sergpnm)

If you are interested in adding another language, please contact the authors via the [issues page](https://github.com/alessio-romanato/J-TrackGallery/issues).

The language/translation files are located here in the [source tree](https://github.com/alessio-romanato/J-TrackGallery/tree/develop/components/com_jtg/language) 
(and in a [different location for administrator interface](https://github.com/alessio-romanato/J-TrackGallery/tree/develop/administrator/components/com_jtg/language)).

## Difficulty legend and track labels

Difficulty level names and descriptions come from the language keys `COM_JTG_LEVEL_NAME_<LEVEL>` and `COM_JTG_LEVEL_DESC_<LEVEL>` for the levels `T`, `E`, `EE`, `EEA`, `F`, `EAI_F`, `EAI_PD` in `*_com_jtg_common.ini`. A site can replace these texts with Joomla language overrides. The keys must exist in the component language files, because Joomla applies file overrides only to keys already defined.

The track detail and map templates use these language keys for their labels: `COM_JTG_LEVEL_TITLE`, `COM_JTG_DETAILS_TITLE`, `COM_JTG_ELEVATION_GAIN`, `COM_JTG_ELEVATION_GAIN_POS`, `COM_JTG_ELEVATION_GAIN_NEG`.
