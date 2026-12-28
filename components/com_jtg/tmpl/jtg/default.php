<?php
/**
 * @component  J!Track Gallery (jtg) for Joomla! 2.5 and 3.x
 *
 *
 * @package     Comjtg
 * @subpackage  Frontend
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

use Joomla\CMS\Factory;
use Joomla\CMS\Layout\LayoutHelper;
use Joomla\CMS\Language\Text;
use Joomla\CMS\Router\Route;
use Joomla\CMS\Uri\Uri;

use Jtg\Component\Jtg\Site\Helpers\JtgHelper;
use Jtg\Component\Jtg\Site\Helpers\JtgMapHelper;

$this->get('State'); // have to get state before we can set state variables
$this->getModel()->setState('list.limit','0'); // show all tracks
$this->items = $this->get('Items');
$this->filterForm = $this->get('FilterForm');

if (!$this->params->get('jtg_param_use_cats')) $this->filterForm->removeField('trackcat','filter');
if (!$this->cfg->uselevel) $this->filterForm->removeField('tracklevel','filter');

echo $this->lh;

echo "\n<script>\n";
echo "  DPCalLocs = ".JtgMapHelper::parseDPCalLocations($this->dpcallocs);
echo "\n  DPCalIconFile = '/components/com_jtg/assets/images/orange-dot.png';\n";
echo "</script>\n";

Factory::getDocument()->addScript(Uri::root(true) . '/components/com_jtg/assets/js/geolocation.js',array('version'=>'auto'));
Factory::getDocument()->addScript(Uri::root(true) . '/components/com_jtg/assets/js/jtgOverView.js',array('version'=>'auto'));
Factory::getDocument()->addStyleSheet('https://fonts.googleapis.com/icon?family=Material+Icons'); // For geolocation/center icon
?>

<style type="text/css">
#jtg_map.olMap {
	height: <?php echo $this->cfg->map_height; ?>;
	width: <?php echo $this->cfg->map_width; ?>;
	z-index: 0;
}

.olButton::before{
	display: none;
}
#jtg_map.fullscreen {
	height: 800px;
	width: 100%;
	z-index: 10000;
}
/* Fix Joomla3 max-width=100% breaks popups
   Fix Yooytheme theme.css also breaks popups */
#jtg_map canvas,img{
	max-width: none;
}

/* Fix Bootstrap-Openlayers issue */
.olMap img { max-width: none !important;
}

.olPopup img { max-width: none ! important; }

img.olTileImage {
	max-width: none !important;
}

/* Search toolbar: same style as the track list page */
.js-stools{background:#fff;border:1px solid #dee2e6;border-radius:12px;padding:1rem;margin:0 0 1rem;box-shadow:0 1px 2px rgba(0,0,0,.04)}
.js-stools .js-stools-container-bar{padding:0}
.js-stools .btn-toolbar{display:flex;flex-wrap:wrap;align-items:center;gap:.5rem;justify-content:flex-start}
.js-stools .btn-toolbar>*{margin:0}
.js-stools .filter-search-bar{flex:1 1 320px;min-width:220px}
.js-stools .filter-search-bar .input-group{display:flex;flex-wrap:nowrap;width:100%}
.js-stools .js-stools-search-string{height:42px;border:1px solid #dee2e6;border-right:0;border-radius:10px 0 0 10px;padding:0 .9rem;font-size:.95rem;box-shadow:none}
.js-stools .js-stools-search-string:focus{border-color:#12406b;box-shadow:0 0 0 .2rem rgba(18,64,107,.12);outline:0}
.js-stools .filter-search-bar__button{height:42px;width:46px;border-radius:0 10px 10px 0;display:inline-flex;align-items:center;justify-content:center;background:#12406b;border-color:#12406b}
.js-stools .filter-search-bar__button:hover{background:#0d3054;border-color:#0d3054}
.js-stools .filter-search-actions{display:flex;gap:.5rem}
.js-stools .filter-search-actions .filter-search-actions__button{height:42px;border-radius:10px;padding:0 1rem;font-size:.9rem;font-weight:600;background:#fff;border:1px solid #ced4da;color:#12406b}
.js-stools .filter-search-actions .filter-search-actions__button:not(:last-child){border-top-right-radius:10px;border-bottom-right-radius:10px}
.js-stools .filter-search-actions .filter-search-actions__button:hover{background:#f1f3f5;border-color:#adb5bd;color:#0d3054}
.js-stools .filter-search-actions .js-stools-btn-clear{background-color:#fff;color:#6c757d}
.js-stools .js-stools-container-filters{margin:0;padding:0}
.js-stools .js-stools-container-filters-visible{margin-top:1rem;padding-top:1rem;border-top:1px solid #eef0f2;grid-template-columns:repeat(auto-fill,minmax(200px,1fr));gap:.75rem;background:transparent}
.js-stools .js-stools-field-filter{margin:0}
.js-stools .js-stools-field-filter .form-control,
.js-stools .js-stools-field-filter .form-select{height:42px;border-radius:10px;border-color:#ced4da}
.js-stools .js-stools-field-filter select[multiple]{height:auto;min-height:42px;padding:.35rem}
.jtg-dualrange{width:100%;min-width:170px}
.jtg-dualrange__head{display:flex;justify-content:space-between;align-items:baseline;margin-bottom:.35rem;font-size:.8rem;color:#6c757d}
.jtg-dualrange__label{font-weight:600;text-transform:uppercase;letter-spacing:.04em;font-size:.7rem}
.jtg-dualrange__reading{display:inline-flex;align-items:baseline;gap:.2rem;color:#12406b;font-weight:700}
.jtg-dualrange__dash{font-weight:400;color:#adb5bd}
.jtg-dualrange__unit{font-size:.7rem;color:#6c757d;font-weight:400}
.jtg-dualrange__track{position:relative;height:24px}
.jtg-dualrange__track::before{content:"";position:absolute;left:0;right:0;top:50%;height:4px;margin-top:-2px;background:#dee2e6;border-radius:2px}
.jtg-dualrange__fill{position:absolute;top:50%;height:4px;margin-top:-2px;background:#12406b;border-radius:2px}
.jtg-dualrange__input{position:absolute;left:0;top:0;width:100%;height:24px;margin:0;background:none;-webkit-appearance:none;appearance:none;pointer-events:none}
.jtg-dualrange__input:focus{outline:none}
.jtg-dualrange__input::-webkit-slider-runnable-track{background:none;border:none;height:24px}
.jtg-dualrange__input::-moz-range-track{background:none;border:none;height:24px}
.jtg-dualrange__input::-webkit-slider-thumb{-webkit-appearance:none;pointer-events:auto;width:16px;height:16px;margin-top:2px;border-radius:50%;background:#12406b;border:2px solid #fff;box-shadow:0 1px 3px rgba(0,0,0,.35);cursor:pointer}
.jtg-dualrange__input::-moz-range-thumb{pointer-events:auto;width:16px;height:16px;border-radius:50%;background:#12406b;border:2px solid #fff;box-shadow:0 1px 3px rgba(0,0,0,.35);cursor:pointer}
.jtg-dualrange__input:focus-visible::-webkit-slider-thumb{box-shadow:0 0 0 3px rgba(18,64,107,.25)}
.jtg-dualrange__max{z-index:2}
@media(max-width:768px){
	.js-stools{padding:.75rem;border-radius:10px}
	.js-stools .filter-search-actions{flex:1 1 auto}
	.js-stools .filter-search-actions .filter-search-actions__button{flex:1 1 auto;padding:0 .6rem}
	.js-stools .js-stools-field-filter{width:100%}
}

/* Recent/popular tracks blocks: same cards as the track list */
.jtg-block__title{font-size:1.1rem;color:#12406b;font-weight:700;margin:1.75rem 0 .75rem}
.jtg-list{margin:.75rem 0 1.5rem}
.jtg-list__table{width:100%;border-collapse:collapse;background:#fff}
.jtg-list__row{display:grid;grid-template-columns:auto minmax(0,1fr) auto auto;gap:.25rem 1.25rem;align-items:center;border:1px solid #dee2e6;border-radius:8px;margin-bottom:.75rem;padding:.75rem 1rem;position:relative;background:#fff}
.jtg-list__row:hover{background:#f8f9fa}
.jtg-list__row td{display:block;border:none;padding:0;text-align:left}
.jtg-list__row td::before{content:none}
.jtg-list__row .jtg-list__level{grid-column:1;grid-row:1;min-width:4rem;text-align:center}
.jtg-list__name{grid-column:2;grid-row:1;font-weight:600;font-size:1rem}
.jtg-list__name a{color:#212529;text-decoration:none;position:static}
.jtg-list__name a::after{content:"";position:absolute;top:0;right:0;bottom:0;left:0}
.jtg-list__name a:hover{text-decoration:underline}
.jtg-list__row .jtg-list__ele{grid-column:3;grid-row:1;text-align:center;white-space:nowrap}
.jtg-list__row .jtg-list__distance{grid-column:4;grid-row:1;text-align:center;white-space:nowrap}
.jtg-list__level,.jtg-list__ele,.jtg-list__distance{font-size:.8rem;color:#212529}
.jtg-list__level-badge{display:inline-block;padding:.15rem .35rem;background:#e9ecef;color:#12406b;border:1px solid #12406b;border-radius:0;font-size:.75rem;font-weight:600;line-height:1.3;text-align:center;box-sizing:border-box}
.jtg-list__ele-icon{display:inline-block;margin-right:.2rem;color:#12406b;font-weight:700}
.jtg-list__ele-sign{display:none}
@media(max-width:768px){
	.jtg-list__row{grid-template-columns:auto minmax(0,1fr) auto;gap:.2rem .6rem;padding:.75rem}
	.jtg-list__row .jtg-list__level{grid-column:1;grid-row:1 / span 2;align-self:center}
	.jtg-list__name{grid-column:2;grid-row:1 / span 2;align-self:center}
	.jtg-list__row .jtg-list__ele{grid-column:3;grid-row:1;text-align:center}
	.jtg-list__row .jtg-list__distance{grid-column:3;grid-row:2;text-align:center}
}
</style>

<?php
if (count($this->items))
{
?>
	<div id="jtg_map" class="olMap"></div>
	<div id="popup" class="ol-popup">
		<a href="#" id="popup-closer" class="ol-popup-closer"></a>
		<div id="popup-content"></div>
	</div>
<?php
}
else
{
	echo "<div>".Text::_('COM_JTG_LIST_NO_TRACK')."</div>";
}
?>
	<div>
		<div id="geo-msg"></div>
		<form action="<?php echo Uri::getInstance(); ?>" method="post"
			name="adminForm" id="adminForm">
<?php
	if ($this->params->get('jtg_param_overview_filterbox', 1)) {
?>
	<div class="row-fluid">
		<div class="span12">
		<?php
			echo LayoutHelper::render(
				'joomla.searchtools.default',
				array('view' => $this)
			);
		?>
		</div>
	</div>
<?php
	}
?>
</form>
</div>
<?php

// Karten-Auswahl END

/*
 * "Recent tracks" and "Most popular tracks" blocks:
 * same cards as the track list (difficulty, elevation difference, length).
 */
$blocks = array();

if (!empty($this->newest))
{
	$blocks[] = array('title' => Text::_('COM_JTG_NEWEST'), 'items' => $this->newest);
}

if (!empty($this->hits))
{
	$blocks[] = array('title' => Text::_('COM_JTG_MOSTHITS'), 'items' => $this->hits);
}

foreach ($blocks as $block)
{
?>
<h2 class="jtg-block__title"><?php echo $block['title']; ?></h2>
<?php
	if (empty($block['items']))
	{
		echo '<b class="jtg-list__empty">' . Text::_('COM_JTG_NOENTRY') . '</b>';
	}
	else
	{
?>
	<div class="jtg-list">
		<table class="jtg-list__table">
			<tbody>
			<?php
			foreach ($block['items'] as $track)
			{
				$link = Route::_('index.php?option=com_jtg&view=track&id=' . $track->id, false);
				$title = $track->title != ""
					? htmlentities($track->title, ENT_QUOTES, 'UTF-8')
					: '<i>' . Text::_('COM_JTG_NO_TITLE') . '</i>';
				if (!$track->distance) {
					$track->distance = 0;
				}
				$distance = JtgHelper::getFormattedDistance($track->distance, '-', $this->cfg->unit);
				$level = '';
				if ($this->cfg->uselevel) {
					$levelRaw = JtgHelper::formatLevel($track->level, $this->cfg);
					$levelParts = explode(' - ', strip_tags((string) $levelRaw));
					$level = trim(end($levelParts));
					// level labels may include a description, e.g. "E (hiking)"
					if (preg_match('/^\s*(EAI-PD|EAI-F|EEA|EE|E|T|F)\b/u', $level, $levelMatch)) {
						$level = $levelMatch[1];
					}
				}
				$levelDescriptions = JtgHelper::getLevelLegend();
				$levelTitle = $level && isset($levelDescriptions[$level])
					? Text::sprintf('COM_JTG_LEVEL_TITLE', $level, $levelDescriptions[$level])
					: Text::_('COM_JTG_LEVEL');
				$eleAsc = isset($track->ele_asc) && $track->ele_asc ? (int)$track->ele_asc : null;
				$eleDesc = isset($track->ele_desc) && $track->ele_desc ? (int)$track->ele_desc : null;
				$dislivello = '';
				if ($eleAsc) {
					$dislivello = '<span class="jtg-list__ele-icon" aria-hidden="true">↗</span><span class="jtg-list__ele-sign">+</span> ' . $eleAsc . ' m';
				} elseif ($eleDesc) {
					$dislivello = '<span class="jtg-list__ele-icon" aria-hidden="true">↘</span><span class="jtg-list__ele-sign">-</span> ' . (int)$eleDesc . ' m';
				}
			?>
				<tr class="jtg-list__row">
					<td class="jtg-list__name"><a href="<?php echo $link; ?>"><?php echo $title; ?></a></td>
					<td class="jtg-list__cell jtg-list__cell--center jtg-list__level"><?php echo $level ? '<span class="jtg-list__level-badge" title="' . $levelTitle . '" aria-label="' . $levelTitle . '">' . htmlentities($level) . '</span>' : '-'; ?></td>
					<td class="jtg-list__cell jtg-list__ele"><?php echo $dislivello ? '<span class="visually-hidden">' . Text::_('COM_JTG_ELEVATION_GAIN') . ': </span>' . $dislivello : '-'; ?></td>
					<td class="jtg-list__cell jtg-list__distance"><span class="visually-hidden"><?php echo Text::_('COM_JTG_FILTER_DISTANCE'); ?>: </span><?php echo $distance; ?></td>
				</tr>
			<?php } ?>
			</tbody>
		</table>
	</div>
<?php
	}
}
?>
<div class="no-float">
<?php
	if (count($this->items))
	{
		echo JtgMapHelper::parseOverviewMapJS($this->items,0,$this->showtracks,$this->zoomlevel,Factory::getApplication()->input->get('lon'),Factory::getApplication()->input->get('lat'),Factory::getApplication()->input->getBool('geoloc'));
	}

	echo $this->footer;
?>
</div>
