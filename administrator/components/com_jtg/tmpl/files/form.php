<?php
/**
 * @component  J!Track Gallery (jtg) for Joomla! 2.5 and 3.x
 *
 *
 * @package     Comjtg
 * @subpackage  Backend
 * @author      Christophe Seguinot <christophe@jtrackgallery.net>
 * @author      Pfister Michael, JoomGPStracks <info@mp-development.de>
 * @author      Christian Knorr, InJooOSM  <christianknorr@users.sourceforge.net>
 * @copyright   2015 J!TrackGallery, InJooosm and joomGPStracks teams
 *
 * @license     http://www.gnu.org/licenses/gpl-3.0.html GNU/GPLv3
 * @link        http://jtrackgallery.net/
 *
 * @copyright (C) 2026 Alessio Romanato - Modifications to original component
 */

defined('_JEXEC') or die('Restricted access');

use Joomla\CMS\Component\ComponentHelper;
use Joomla\CMS\Factory;
use Joomla\CMS\HTML\HTMLHelper;
use Joomla\CMS\Language\Text;
use Joomla\CMS\Toolbar\ToolbarHelper;
use Joomla\CMS\Uri\Uri;
use Joomla\Filesystem\File;

use Jtg\Component\Jtg\Site\Helpers\JtgHelper;
use Jtg\Component\Jtg\Site\Helpers\JtgMapHelper;
use Jtg\Component\Jtg\Site\Helpers\GPSData;

// Toolbar
if ($this->id < 1)
{
$title = Text::_('COM_JTG_ADD_FILE');
}
else
{
	$title = Text::_('COM_JTG_EDIT_FILE');
}

ToolbarHelper::title($title, 'categories.png');
ToolbarHelper::back();
ToolbarHelper::spacer();

if ($this->id < 1)
{
	ToolbarHelper::save('savefile', $alt = 'COM_JTG_SAVE', 'save.png');
}
else
{
	ToolbarHelper::save('updatefile', $alt = 'COM_JTG_SAVE');
	ToolbarHelper::custom('updateGeneratedValues', 'apply', 'apply', 'COM_JTG_REFRESH_DATAS', false);
}
//ToolbarHelper::help('files/form', true);

$document = Factory::getDocument();
$document->addStyleSheet(Uri::base(true) . '/components/com_jtg/template.css');
$document->addStyleSheet(Uri::root(true) . '/components/com_jtg/assets/template/default/jtg_style.css');
$document->addStyleSheet(Uri::root(true) . '/media/com_jtg/js/openlayers/ol.css');
$document->addStyleSheet(Uri::root(true) . '/media/com_jtg/js/openlayers/ol.css.map');

// Add jtg_map stylesheet
$cfg = JtgHelper::getConfig();
$tmpl = strlen($cfg->template) ? $cfg->template : 'default';
$document->addStyleSheet(Uri::root(true) . '/components/com_jtg/assets/template/' . $tmpl . '/jtg_map_style.css');
$map = "";

if ($this->id >= 1)
{
	// Edit file
	$infoIconText = 0;
	if (version_compare(JVERSION, '4.0', 'ge')) {
		$infoIconText = '<i class="fas fa-info-circle"></i>';
	}
	else {
		HTMLHelper::_('behavior.tooltip');
	}
	$cfg = JtgHelper::getConfig();
	$params = ComponentHelper::getParams('com_jtg');
	$model = $this->getModel();
	$track = $model->getFile($this->id);
	$document = Factory::getDocument();
	$document->addScript( Uri::root(true) . '/media/com_jtg/js/openlayers/ol.js');
	$document->addScript( Uri::root(true) . '/components/com_jtg/assets/js/jtg.js');
	if ($params->get('jtg_param_disable_map_animated_cursor') == "0") {
		$document->addScript(Uri::root(true) . '/components/com_jtg/assets/js/animatedCursor.js');
	}
	$file = JPATH_SITE . '/images/jtrackgallery/uploaded_tracks/' . $this->track->file;
	$gpsData = new GPSData($file, $track->file);
	$imageList = $model->getImages($this->id);

	if ($gpsData->displayErrors())
	{
		$map = "";
	}
	else
	{
		$map = '<style type="text/css">

.olButton::before{
	display: none;
}
#jtg_map img{
	max-width: none; /* joomla3 max-width=100% breaks popups*/
}

/* Fix Bootstrap-Openlayers issue */
.olMap img { max-width: none !important;
}

img.olTileImage {
	max-width: none !important;
}
</style>';
		$map .= ("\n<div id=\"jtg_map\"  align=\"center\" class=\"olMap\" ");
		$map .= ("style=\"width: 400px; height: 500px; background-color:#EEE; vertical-align:middle;\" >");
		$map .= ("\n</div>");
		$map .= JtgMapHelper::parseTrackMapJS( $gpsData, $this->id, $this->track->default_map, $imageList, false, false );
	}
}

?>

<form action="" method="post" name="adminForm" id="adminForm"
	class="adminForm" enctype="multipart/form-data">
	<table class="table table-striped">
		<thead>
			<tr>
				<th colspan="2" align="center"><h1><?php echo $title; ?></h1></th><th></th>
			</tr>
		</thead>
		<tbody>
			<tr>
				<td>
				<?php
				echo Text::_('COM_JTG_GPS_FILE') . ":";
				echo $this->id < 1? '*': '';
				?>
				</td>
				<td>
					<?php
					if ($this->id < 1)
					{
					?><input type="file" name="file"
						value="" size="30" /> <?php
					}
					else
					{
						echo wordwrap($this->track->file,25,"<wbr>",true);
					}
					?>
				</td>
				<td rowspan="13" valign="top"><?php echo $map; ?></td>
			</tr>
<?php
if ($this->id >= 1)
{
?>
			<tr>
				<td>Id:</td>
				<td><?php echo $this->id; ?></td>
			</tr>
<?php
}
?>
			<tr>
				<td><?php echo Text::_('COM_JTG_PUBLISHED'); ?>:*</td>
				<td><?php echo $this->lists['published']; ?></td>
			</tr>
			<tr>
				<td><?php echo Text::_('COM_JTG_TITLE'); ?>:*</td>
				<td><input id="title" class="inputbox form-control" type="text" name="title"
					value="<?php echo (isset($this->id) AND ($this->id != 0))? $this->track->title: ''; ?>"
					style="width:100%;" /></td>
			</tr>
			<tr>
				<td><?php echo Text::_('JALIAS'); ?>:</td>
				<td><input id="alias" class="inputbox form-control" type="text" name="alias" placeholder="<?php echo Text::_('JFIELD_ALIAS_PLACEHOLDER'); ?>"
					value="<?php echo (isset($this->id) AND ($this->id != 0))? $this->track->alias: ''; ?>"
					style="width:100%;" /></td>
			<tr>
				<td><?php echo Text::_('COM_JTG_DATE'); ?>:*</td>
				<td><input id="date" class="inputbox form-control" type="text" name="date"
					value="<?php echo (isset($this->id) AND ($this->id != 0))? $this->track->date: ''; ?>"
					size="10" /></td>
			</tr>
			<tr>
				<td><?php echo Text::_('COM_JTG_INFO_AUTHOR'); ?>:*<br />
				</td>
				<td><?php echo $this->lists['uid']; ?></td>
			</tr>
			<tr>
				<td>
<?php
		echo Text::_('COM_JTG_LEVEL').':*';
		echo HTMLHelper::tooltip(Text::_('COM_JTG_TT_LEVEL'),'','tooltip.png',$infoIconText);
?>
				</td>
				<td><?php echo $this->lists['level']; ?></td>
			</tr>
			<tr>
				<td><?php echo Text::_('COM_JTG_CAT'); ?>:</td>
				<td><?php echo $this->lists['cats']; ?></td>
			</tr>
			<tr>
				<td><?php echo Text::_('COM_JTG_ACCESS_LEVEL'); ?>:</td>
				<td><?php echo $this->lists['access']; ?></td>
			</tr>
			<tr>
				<td><?php echo Text::_('COM_JTG_HIDDEN'); ?>:</td>
				<td><?php echo $this->lists['hidden']; ?></td>
			</tr>
			<tr>
				<td><?php echo Text::_('COM_JTG_FILE_DEFAULT_MAP'); ?>:</td>
				<td><?php echo $this->lists['default_map']; ?></td>
			</tr>
			<tr>
				<td><?php echo Text::_('COM_JTG_TERRAIN'); ?>:</td>
				<td><?php echo $this->lists['terrain']; ?></td>
			</tr>
			<tr>
				<td><?php echo Text::_('JTAG'); ?>:</td>
				<td><?php echo $this->lists['tags']; ?></td>
			</tr>
			<tr>
				<td><?php echo Text::_('COM_JTG_CALCULATED_VALUES'); ?>:</td>
				<td><?php echo $this->lists['values']; ?></td>
			</tr>
			<tr>
				<td colspan="3"><?php echo Text::_('COM_JTG_DESCRIPTION'); ?>:*
				<?php
				if ( isset($this->track->description) )
				{
					$trackdescription = $this->track->description;
				}
				else
				{
					$trackdescription = null;
				}

				echo $this->editor->display('description', $trackdescription, '100%', '200px', '15', '25', false, null);
				?>
				</td>
			</tr>
			<?php
			/*
			 echo "	<tr>
			<td>" . Text::_('COM_JTG_WPS') . ":</td>
			<td colspan=\"2\"></td>
			</tr>
			<tr>
			<td>" . Text::_('COM_JTG_TRACKS') . ":</td>
			<td colspan=\"2\"></td>
			</tr>
			";
		 */
			?>
			<tr>
				<td valign="top" colspan="3"><?php echo Text::_('COM_JTG_IMAGES'); ?>
					(max. 10): <input type="file" name="images[]" class="multi"
					maxlength="10"><br clear="all" /> <br /> <?php echo isset($this->images)? $this->images: ''; ?>
				</td>
			</tr>
			<?php
			// Blocco «Foto sui punti di passaggio»: solo in modifica e solo se il GPX ha waypoint
			if ($this->id >= 1 && isset($gpsData) && !empty($gpsData->wps))
			{
				$wptPhotoMap = isset($this->wptPhotos) ? $this->wptPhotos : array();
				$wptPhotoTotal = count($gpsData->wps);
				$wptPin = Uri::root() . 'components/com_jtg/assets/template/' . (strlen($cfg->template) ? $cfg->template : 'default') . '/images/unknown_WP.png';
				$wptImgPath = Uri::root() . 'images/jtrackgallery/uploaded_tracks_images/track_' . $this->id . '/';
				$wptImgDir = JPATH_SITE . '/images/jtrackgallery/uploaded_tracks_images/track_' . $this->id . '/';
				$wptImageList = isset($imageList) ? $imageList : array();
				?>
			<tr>
				<td valign="top" colspan="3" class="jtg-wpt-photos">
					<div class="jtg-wpt-photos__head">
						<strong><?php echo Text::_('COM_JTG_WPT_PHOTOS'); ?></strong>
						<span class="jtg-wpt-photos__count" id="jtg-wpt-photos-count" data-count-text="<?php echo htmlspecialchars(Text::_('COM_JTG_WPT_PHOTOS_COUNT'), ENT_QUOTES); ?>"><?php echo Text::sprintf('COM_JTG_WPT_PHOTOS_COUNT', count($wptPhotoMap), $wptPhotoTotal); ?></span>
					</div>
					<p class="jtg-wpt-photos__hint"><?php echo Text::_('COM_JTG_WPT_PHOTOS_HINT'); ?></p>
					<?php if (empty($wptImageList)) { ?>
					<p class="jtg-wpt-photos__noimages"><?php echo Text::_('COM_JTG_WPT_PHOTOS_NOIMAGES'); ?></p>
					<?php } ?>
					<input type="hidden" name="wptphotos_sent" value="1" />
					<ul class="jtg-wpt-photos__list">
					<?php
					$wptIndex = 0;
					foreach ($gpsData->wps as $wp)
					{
						$wptLat = sprintf('%.6F', $wp->lat);
						$wptLon = sprintf('%.6F', $wp->lon);
						$wptKey = GPSData::wptKey($wp->lat, $wp->lon);
						$wptSelected = isset($wptPhotoMap[$wptKey]) ? (int) $wptPhotoMap[$wptKey] : 0;
						$wptName = (isset($wp->name) && trim($wp->name) !== '') ? trim($wp->name) : Text::sprintf('COM_JTG_WPT_NONAME', $wptIndex + 1);
						$wptSelectedThumb = '';
						?>
						<li class="jtg-wpt-photo-row" data-wpt-index="<?php echo $wptIndex; ?>" data-lat="<?php echo $wptLat; ?>" data-lon="<?php echo $wptLon; ?>">
							<span class="jtg-wpt-photo-row__num" aria-hidden="true"><?php echo sprintf('%02d', $wptIndex + 1); ?></span>
							<img class="jtg-wpt-photo-row__pin" src="<?php echo $wptPin; ?>" alt="" width="16" height="16" />
							<span class="jtg-wpt-photo-row__label">
								<span class="jtg-wpt-photo-row__name"><?php echo htmlspecialchars($wptName, ENT_QUOTES); ?></span>
								<span class="jtg-wpt-photo-row__coords"><?php echo $wptLat . ', ' . $wptLon; ?></span>
							</span>
							<input type="hidden" name="wptname[<?php echo $wptKey; ?>]" value="<?php echo htmlspecialchars($wptName, ENT_QUOTES); ?>" />
							<select class="form-select jtg-wpt-photo-select" name="wptphoto[<?php echo $wptKey; ?>]" aria-label="<?php echo htmlspecialchars(Text::sprintf('COM_JTG_WPT_PHOTO_FOR', $wptName), ENT_QUOTES); ?>" onchange="jtgWptPhotoChange(this)"<?php echo empty($wptImageList) ? ' disabled="disabled"' : ''; ?>>
								<option value="0"><?php echo Text::_('COM_JTG_WPT_PHOTO_NONE'); ?></option>
								<?php
								foreach ($wptImageList as $image)
								{
									$imgLabel = (!empty($image->title)) ? $image->title : $image->filename;
									if (File::exists($wptImgDir . 'thumbs/thumb1_' . $image->filename))
									{
										$imgThumbUrl = $wptImgPath . 'thumbs/' . rawurlencode('thumb1_' . $image->filename);
									}
									else
									{
										// Miniatura assente: fallback all'immagine intera
										$imgThumbUrl = $wptImgPath . rawurlencode($image->filename);
									}
									$imgSelected = ($wptSelected === (int) $image->id);
									if ($imgSelected)
									{
										$wptSelectedThumb = $imgThumbUrl;
									}
									?>
								<option value="<?php echo (int) $image->id; ?>" data-thumb="<?php echo htmlspecialchars($imgThumbUrl, ENT_QUOTES); ?>"<?php echo $imgSelected ? ' selected="selected"' : ''; ?>><?php echo htmlspecialchars($imgLabel, ENT_QUOTES); ?></option>
									<?php
								}
								?>
							</select>
							<span class="jtg-wpt-photo-row__preview">
								<img class="jtg-wpt-photo-preview" src="<?php echo $wptSelectedThumb; ?>" alt=""<?php echo $wptSelectedThumb === '' ? ' hidden="hidden"' : ''; ?> />
							</span>
						</li>
						<?php
						$wptIndex++;
					}
					?>
					</ul>
				</td>
			</tr>
			<?php } ?>
			<?php
			if ($cfg->terms == 1)
			{
			?>
			<tr>
				<td><?php echo Text::_('COM_JTG_TERMS'); ?></td>
				<td><input id="terms" type="checkbox" name="terms" value="" /> <?php echo Text::_('COM_JTG_AGREE'); ?>
					<a class="modal"
					href="<?php echo Uri::base() . "../?option=com_content&view=article&id=" . $cfg->terms_id; ?>"
					target="_blank"><?php echo Text::_('COM_JTG_TERMS'); ?> </a></td>
			</tr>
			<?php
			}
			?>
		</tbody>
	</table>
			<?php if ($this->id >= 1 && isset($gpsData) && !empty($gpsData->wps)) { ?>
			<style type="text/css">
			.jtg-wpt-photos__head { display: flex; justify-content: space-between; align-items: baseline; gap: 12px; margin-bottom: 2px; }
			.jtg-wpt-photos__count { color: #12406b; font-size: 0.9em; white-space: nowrap; }
			.jtg-wpt-photos__hint { margin: 0 0 8px; color: #6c757d; font-size: 0.9em; }
			.jtg-wpt-photos__noimages { margin: 0 0 8px; color: #a00; font-size: 0.9em; }
			.jtg-wpt-photos__list { list-style: none; margin: 0; padding: 0; border: 1px solid #dee2e6; border-radius: 4px; }
			.jtg-wpt-photo-row { display: flex; align-items: center; flex-wrap: wrap; gap: 8px 10px; padding: 8px 10px; border-top: 1px solid #e9ecef; }
			.jtg-wpt-photo-row:first-child { border-top: 0; }
			.jtg-wpt-photo-row.is-active { background: #eef5fb; box-shadow: inset 3px 0 0 #12406b; }
			.jtg-wpt-photo-row:focus-within { background: #f6f9fc; }
			.jtg-wpt-photo-row__num { font-weight: 600; color: #12406b; font-size: 0.85em; min-width: 1.8em; }
			.jtg-wpt-photo-row__pin { flex: 0 0 auto; }
			.jtg-wpt-photo-row__label { display: flex; flex-direction: column; flex: 1 1 160px; min-width: 0; }
			.jtg-wpt-photo-row__name { font-weight: 600; overflow-wrap: anywhere; }
			.jtg-wpt-photo-row__coords { color: #6c757d; font-size: 0.8em; }
			.jtg-wpt-photo-select { flex: 0 1 240px; max-width: 100%; }
			.jtg-wpt-photo-row__preview { flex: 0 0 56px; width: 56px; height: 56px; display: inline-flex; align-items: center; justify-content: center; border: 1px dashed #ced4da; border-radius: 4px; background: #f8f9fa; overflow: hidden; }
			.jtg-wpt-photo-preview { max-width: 56px; max-height: 56px; width: auto; height: auto; display: block; }
			.jtg-wpt-photo-preview[hidden] { display: none; }
			@media (max-width: 640px) { .jtg-wpt-photo-select { flex-basis: 100%; } }
			</style>
			<script type="text/javascript">
			// Aggiorna l'anteprima miniatura della riga selezionata
			var jtgWptPhotoChange = function (select) {
				var row = select.closest ? select.closest('.jtg-wpt-photo-row') : null;
				if (row) {
					var img = row.querySelector('.jtg-wpt-photo-preview');
					var opt = select.options[select.selectedIndex];
					var thumb = (opt && select.value !== '0') ? (opt.getAttribute('data-thumb') || '') : '';
					if (img) {
						if (thumb) { img.src = thumb; img.hidden = false; } else { img.hidden = true; }
					}
				}
				jtgWptPhotoUpdateCount();
			};
			// Aggiorna il contatore «Già associati: N di M»
			var jtgWptPhotoUpdateCount = function () {
				var rows = document.querySelectorAll('.jtg-wpt-photo-row');
				var assigned = 0;
				rows.forEach(function (row) {
					var select = row.querySelector('.jtg-wpt-photo-select');
					if (select && select.value !== '0') { assigned++; }
				});
				var el = document.getElementById('jtg-wpt-photos-count');
				if (el) {
					var text = el.getAttribute('data-count-text') || '';
					el.textContent = text.replace('%d', assigned).replace('%d', rows.length);
				}
			};
			(function () {
				// Collegamento mappa ↔ riga: hover/focus riga → cerchio sul marker; clic sul marker → riga attiva
				if (typeof wpLayer === 'undefined' || !wpLayer || typeof ol === 'undefined' || typeof jtgMap === 'undefined') { return; }
				var rows = document.querySelectorAll('.jtg-wpt-photo-row');
				var features = wpLayer.getSource().getFeatures();
				var highlightSource = new ol.source.Vector();
				var highlightLayer = new ol.layer.Vector({
					source: highlightSource,
					style: new ol.style.Style({
						image: new ol.style.Circle({
							radius: 14,
							stroke: new ol.style.Stroke({ color: '#12406b', width: 3 }),
							fill: new ol.style.Fill({ color: 'rgba(18, 64, 107, 0.12)' })
						})
					})
				});
				jtgMap.addLayer(highlightLayer);
				var highlightRow = function (row, on) {
					highlightSource.clear();
					if (!on) { return; }
					var idx = parseInt(row.getAttribute('data-wpt-index'), 10);
					var feature = (!isNaN(idx) && features[idx]) ? features[idx] : null;
					if (feature) {
						var geom = feature.getGeometry();
						if (geom && geom.getType() === 'Point') {
							highlightSource.addFeature(new ol.Feature({ geometry: geom.clone() }));
						}
					}
				};
				rows.forEach(function (row) {
					row.addEventListener('mouseenter', function () { highlightRow(row, true); });
					row.addEventListener('mouseleave', function () { highlightRow(row, false); });
					row.addEventListener('focusin', function () { highlightRow(row, true); });
					row.addEventListener('focusout', function () { highlightRow(row, false); });
				});
				jtgMap.on('singleclick', function (evt) {
					var hit = null;
					jtgMap.forEachFeatureAtPixel(evt.pixel, function (feature) {
						if (!hit && features.indexOf(feature) !== -1) { hit = feature; }
					});
					rows.forEach(function (row) { row.classList.remove('is-active'); });
					if (hit) {
						var idx = features.indexOf(hit);
						var row = document.querySelector('.jtg-wpt-photo-row[data-wpt-index="' + idx + '"]');
						if (row) {
							row.classList.add('is-active');
							if (typeof row.scrollIntoView === 'function') { row.scrollIntoView({ block: 'nearest' }); }
						}
					}
				});
			})();
			</script>
			<?php } ?>
	<?php echo HTMLHelper::_('form.token'); ?>
	<input type="hidden" name="option" value="com_jtg" /> <input
		type="hidden" name="controller" value="files" /> <input type="hidden"
		name="task" value="" />
	<?php
	if ($this->id)
	{
		echo "<input type=\"hidden\" name=\"id\" value=\"" . $this->id . "\" />";
		echo "<input type=\"hidden\" name=\"file\" value=\"" . $this->track->file . "\" />";
	}
	?>
</form>
