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

// No direct access
defined('_JEXEC') or die('Restricted access');

use Joomla\CMS\Factory;
use Joomla\Filesystem\File;
use Joomla\CMS\HTML\HTMLHelper;
use Joomla\CMS\Language\Text;
use Joomla\CMS\Router\Route;
use Joomla\CMS\Uri\Uri;

use Jtg\Component\Jtg\Site\Helpers\JtgHelper;
use Jtg\Component\Jtg\Site\Helpers\JtgMapHelper;
use Jtg\Component\Jtg\Site\Model\JtgModel;

$app = Factory::getApplication();
$sitename = $app->getCfg('sitename');
$document = Factory::getDocument();
$document->setTitle($this->track->title . " - " . $sitename);
$pathway = $app->getPathway();
$pathway->addItem($this->track->title, '');
if ($this->track->description) {
    $description = substr(strip_tags($this->track->description), 0, 160);
} else {
    $description = "View details for the track: " . $this->track->title . " on " . $sitename;
}
$document->setDescription($description);

echo $this->menubar;

$JtgHelper = new JtgHelper;
$maySeeSingleFile = $this->maySeeSingleFile($this);

if ($maySeeSingleFile === true)
{	
	Factory::getDocument()->setMetaData('og:type', 'website', 'property');
	Factory::getDocument()->setMetaData('og:url', Uri::getInstance()->toString(), 'property');
	Factory::getDocument()->setMetaData('og:title', $this->track->title, 'property');
	$mapimagefile='images/jtrackgallery/maps/track_'.$this->track->id.'.png';
	if (File::exists(JPATH_SITE.'/'.$mapimagefile)) {
		Factory::getDocument()->setMetaData('og:image', Uri::root().$mapimagefile, 'property');
	}
	
	if ( $this->params->get("jtg_param_hide_track_info") )
	{
		$gps_info = false;
	}
	else
 	{
		$gps_info = true;
	}

	//echo $this->map;

	if ( !empty($this->imageList) && 
		( $this->cfg->gallery == "highslide" ) )
		{
?>
              <script type="text/javascript">
               hs.graphicsDir = '<?php echo Uri::base() . "components/com_jtg/assets/highslide/graphics/"; ?>';
               hs.align = 'center';
               hs.transitions = ['expand', 'crossfade'];
               hs.fadeInOut = true;
               hs.outlineType = 'rounded-white';
               hs.headingEval = 'this.a.title';
               hs.numberPosition = 'heading';
               hs.useBox = true;
               hs.width = 600;
               hs.height = 400;
               hs.showCredits = false;
               hs.dimmingOpacity = 0.8;

               // Add the slideshow providing the controlbar and the thumbstrip
               hs.addSlideshow({
               //slideshowGroup: 'group1',
               interval: 5000,
               repeat: false,
               useControls: true,
               fixedControls: 'fit',
               overlayOptions: {
               position: 'top right',
               offsetX: 200,
               offsetY: -65
         },
         thumbstrip: {
         position: 'rightpanel',
         mode: 'float',
         relativeTo: 'expander',
         width: '210px'
         }
         });
         // Make all images animate to the one visible thumbnail
         var miniGalleryOptions1 = {
         	thumbnailId: 'thumb1'
         }
 </script>
<?php
	}

	echo $this->parseTemplate("headline", $this->track->title, "jtg_param_header_map", null, $this->track->title);
	?>

<style type="text/css">
#jtg_map.olMap {
	height: <?php echo $this->cfg->map_height; ?>;
	width: <?php echo $this->cfg->map_width; ?>;
	z-index: 0;
}
.olButton::before {
	display: none;
}

#jtg_map.fullscreen {
	height: 800px;
	width: 100%;
	z-index: 10000;
}

/* Fix Bootstrap-Openlayers issue */
img.olTileImage {
	max-width: none !important;
}
.olPopup img { max-width: none !important;
}

/* Card styled like the track list */
.jtg-card{background:#fff;border:1px solid #dee2e6;border-radius:12px;padding:1rem;margin:0 0 1rem;box-shadow:0 1px 2px rgba(0,0,0,.04);width:100%;box-sizing:border-box}
.gps-info.jtg-card{display:block}
#profile.jtg-card{margin-top:1rem}
.gps-subheadline{font-size:.8rem;font-weight:600;text-transform:uppercase;letter-spacing:.04em;color:#12406b;border:0;padding:0 0 .5rem}
.jtg-info-rows{margin:0;padding:0}
.jtg-info-rows dt{color:#6c757d;font-weight:400}
.jtg-info-rows dd{margin:0;color:#212529;font-weight:600}
.jtg-info-row{display:flex;justify-content:space-between;align-items:baseline;padding:.3rem 0}
.jtg-info-row+.jtg-info-row{border-top:1px solid #eef0f2}
.jtg-info-row+.jtg-info-level .jtg-info-row,
.jtg-info-level+.jtg-info-row{border-top:1px solid #eef0f2}
.jtg-level-toggle{background:none;border:0;padding:0;font:inherit;color:inherit;cursor:pointer}
.jtg-info-level .jtg-info-row dd{margin-left:auto}
.jtg-level-caret{display:inline-block;margin-left:.45rem;width:1.1rem;font-size:.95rem;line-height:1;color:#12406b;transition:transform .15s ease;text-align:right}
.jtg-level-caret.open{transform:rotate(90deg)}
.jtg-info-level .jtg-info-row{cursor:pointer}
.jtg-info-level .jtg-info-row:hover{background:#f8f9fa}
.jtg-level-body{display:flex;align-items:flex-start;gap:.5rem;padding:.4rem .1rem .5rem;font-size:.8rem;color:#212529}
.jtg-level-body .jtg-legend__badge{margin-top:.05rem}
.jtg-level-badge{display:inline-block;padding:.15rem .45rem;background:#e9ecef;color:#12406b;border:1px solid #12406b;border-radius:0;font-size:.75rem;font-weight:600;line-height:1.3;text-align:center}
.jtg-legend{margin:1rem 0 0;border:1px solid #eef0f2;border-radius:10px;background:#f8f9fa;padding:.55rem .9rem .65rem}
.jtg-legend__title{font-size:.7rem;font-weight:600;text-transform:uppercase;letter-spacing:.04em;color:#6c757d;margin:0 0 .15rem}
.jtg-legend__list{margin:.25rem 0 0;padding:0;list-style:none}
.jtg-legend__item{display:flex;align-items:flex-start;gap:.5rem;margin:.25rem 0;font-size:.75rem;color:#212529}
.jtg-legend__badge{display:inline-block;min-width:4rem;padding:.05rem .3rem;background:#e9ecef;color:#12406b;border:1px solid #dee2e6;font-size:.65rem;font-weight:600;line-height:1.3;text-align:center;flex:0 0 auto;margin-top:.05rem}
.jtg-legend__text strong{font-weight:600}
.jtg-legend__desc{color:#6c757d}
.jtg-ele-icon{display:inline-block;margin-right:.2rem;color:#12406b;font-weight:700}
.jtg-download{background:#12406b;border-color:#12406b;color:#fff;border-radius:10px;padding:.5rem 1.25rem;font-weight:600}
.jtg-download:hover,.jtg-download:focus{background:#0d3054;border-color:#0d3054;color:#fff}
.jtg-download-icon{margin-right:.4rem}

</style>
<center><div id="jtg_map" class="olMap"></div></center>
	<div id="popup" class="ol-popup">
   <a href="#" id="popup-closer" class="ol-popup-closer"></a>
   <div id="popup-content"></div>
</div>
<?php
	echo $this->mapJS;
	$graphJS = "";
	if (isset($this->gpsTrack))
	{
		// Elevation profile only: speed/pace disabled at template level
		$graphParams = clone $this->params;
		$graphParams->set('jtg_param_show_speedchart', 0);
		$graphCfg = clone $this->cfg;
		$graphCfg->charts_linec = '12406b';
		$graphJS = JtgMapHelper::parseGraphJS($this->gpsTrack, $graphCfg, $graphParams, false);
	}
	if (!empty($graphJS))
	{
	?>
<div id="profile" class="jtg-card" style="width: <?php echo $this->cfg->charts_width; ?>;" >
	<div class="profile-img" id="elevation" style="width: 100%; height: <?php echo $this->cfg->charts_height; ?>;"></div>
</div>
	<?php
		echo $graphJS;
		echo '<div class="description"></div>'."\n";
	}

$user = $app->getIdentity();
$showDownload = $this->canDo->get('jtg.download') && (bool) $this->params->get("jtg_param_offer_download_gpx");
	// "Details" card: elevation rows only with GPS data, the download is independent
	$gpsInfo = $gps_info && isset($this->gpsTrack);
	$levelBadge = '';
	$dist = '';
	if ($gpsInfo)
	{
		if ($this->cfg->uselevel && $this->track->level != "0")
		{
			$levelRaw = JtgHelper::formatLevel($this->track->level, $this->cfg);
			$levelParts = explode(' - ', strip_tags((string) $levelRaw));
			$levelLetter = trim(end($levelParts));
			// level labels may include a description, e.g. "E (hiking)"
			if (preg_match('/^\s*(EAI-PD|EAI-F|EEA|EE|E|T|F)\b/u', $levelLetter, $levelMatch))
			{
				$levelLetter = $levelMatch[1];
			}
			$levelDescriptions = JtgHelper::getLevelLegendFull();
			$levelTitle = isset($levelDescriptions[$levelLetter])
				? Text::sprintf('COM_JTG_LEVEL_TITLE', $levelLetter, $levelDescriptions[$levelLetter][0])
				: Text::_('COM_JTG_LEVEL');
			// legend entry for the detail accordion: [name, description]
			$levelEntry = isset($levelDescriptions[$levelLetter]) ? $levelDescriptions[$levelLetter] : null;
			$levelBadge = '<span class="jtg-level-badge" title="' . $levelTitle . '" aria-label="' . $levelTitle . '">'
				. htmlentities($levelLetter) . '</span>';
		}
		$dist = ($this->track->distance != "" && (float) $this->track->distance != 0)
			? JtgHelper::getFormattedDistance($this->track->distance, '', $this->cfg->unit)
			: '';
	}

	if ($gpsInfo || $showDownload)
	{
?>
<script type="text/javascript">
function toggleLevelLegend() {
	var body = document.getElementById('level-legend-body');
	if (!body) {
		return;
	}
	var open = body.hidden;
	body.hidden = !open;
	var toggle = document.querySelector('.jtg-level-toggle');
	if (toggle) {
		toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
	}
	var caret = document.querySelector('.jtg-level-caret');
	if (caret) {
		caret.classList.toggle('open', open);
	}
}
</script>
<div class="gps-info-cont jtg-card">
	<div class="gps-subheadline"><?php echo Text::_('COM_JTG_DETAILS_TITLE'); ?></div>
<?php if ($gpsInfo) { ?>
	<dl class="jtg-info-rows">
<?php if ($levelBadge && $levelEntry) { ?>
		<div class="jtg-info-level">
		<div class="jtg-info-row" onclick="toggleLevelLegend();">
			<dt>
				<button type="button" class="jtg-level-toggle" aria-expanded="false" aria-controls="level-legend-body">
					<?php echo Text::_('COM_JTG_LEVEL'); ?>
				</button>
			</dt>
			<dd><?php echo $levelBadge; ?></dd>
			<span class="jtg-level-caret" aria-hidden="true">&#9656;</span>
		</div>
		<div id="level-legend-body" class="jtg-level-body" hidden>
			<span class="jtg-level-body-text"><strong><?php echo htmlentities($levelEntry[0]); ?></strong>
			<span class="jtg-legend__desc">&mdash; <?php echo htmlentities($levelEntry[1]); ?></span></span>
		</div>
		</div>
<?php } elseif ($levelBadge) { ?>
		<div class="jtg-info-row">
			<dt><?php echo Text::_('COM_JTG_LEVEL'); ?></dt>
			<dd><?php echo $levelBadge; ?></dd>
		</div>
<?php } ?>
<?php
	// only one non-zero elevation difference: single "Elevation difference" row
	$eleAsc = (float) $this->track->ele_asc;
	$eleDesc = (float) $this->track->ele_desc;
?>
<?php if ($eleAsc != 0) { ?>
		<div class="jtg-info-row">
			<dt><?php echo ($eleDesc == 0) ? Text::_('COM_JTG_ELEVATION_GAIN') : Text::_('COM_JTG_ELEVATION_GAIN_POS'); ?></dt>
			<dd><span class="jtg-ele-icon" aria-hidden="true">&#8599;</span> <?php echo $eleAsc; ?> m</dd>
		</div>
<?php } ?>
<?php if ($eleDesc != 0) { ?>
		<div class="jtg-info-row">
			<dt><?php echo ($eleAsc == 0) ? Text::_('COM_JTG_ELEVATION_GAIN') : Text::_('COM_JTG_ELEVATION_GAIN_NEG'); ?></dt>
			<dd><span class="jtg-ele-icon" aria-hidden="true">&#8600;</span> <?php echo $eleDesc; ?> m</dd>
		</div>
<?php } ?>
<?php if ($dist) { ?>
		<div class="jtg-info-row">
			<dt><?php echo Text::_('COM_JTG_DISTANCE'); ?></dt>
			<dd><?php echo $dist; ?></dd>
		</div>
<?php } ?>
	</dl>
<?php } ?>
<?php if ($showDownload) { ?>
	<!-- GPX only, converted by J!TrackGallery: original/KML/TCX disabled at template level -->
	<form name="adminForm" id="adminForm" method="post"
		action="<?php echo Route::_("index.php?option=com_jtg&controller=track&task=download"); ?>">
		<div class="block-text">
			<button class="btn btn-primary jtg-download" type="button" onclick="download('gpx')">
				<span class="jtg-download-icon" aria-hidden="true">&#8681;</span> Download GPX</button>
			<?php echo HTMLHelper::_('form.token') . "\n"; ?>
			<input type="hidden" name="format" id="format" value="gpx" />
			<input type="hidden" name="option" value="com_jtg" />
			<input type="hidden" name="id" value="<?php echo $this->track->id; ?>" />
			<input type="hidden" name="task" value="" />
		</div>
	</form>
<?php } ?>
</div>
<?php
	}
	echo "<div class=\"description\">\n";
	if ($this->cfg->usevote == 1)
	{
		//echo $this->parseTemplate("headline", Text::_('COM_JTG_VOTING'), "jtg_param_header_rating");
		$vote = $this->model->getVotes($this->id);

		$stars = array(
			1 => "one",
			2 => "two",
			3 => "three",
			4 => "four",
			5 => "five",
			6 => "six",
			7 => "seven",
			8 => "eight",
			9 => "nine",
			10 => "ten"
		);

		echo "<div class=\"ratinglabel\">";
		if ( $vote['count'] == 0 )
		{
			echo Text::_('COM_JTG_NOT_VOTED') . "\n";
		}
		else
		{
			echo Text::sprintf(
				'COM_JTG_TRACK_RATING',
				$JtgHelper->getLocatedFloat($vote['rate'],0),
				$vote['count']
				) . "\n";
		}
		echo "</div>\n<div id=\"ratingbox\">
		<ul id=\"1001\" class=\"rating " . $vote['class'] . "\">\n";


		for ($i = 1; $i <= 10; $i++)
		{
			$link = "index.php?option=com_jtg&controller=track&id=" . $this->track->id . "&task=vote&rate=" . $i . "#jtg_param_header_rating";
			$link = Route::_($link, false);
			echo "		<li id=\"" . $i . "\" class=\"rate " . $stars[$i] . "\">\n"
				. "			<a href=\"" . $link . "\" title=\"" . Text::_('COM_JTG_STARS_' . $i) . "\" rel=\"nofollow\">" . $i . "</a>\n"
				. "		</li>\n";
		}

		echo "	</ul>\n</div>";
	}
	else
	{
  		echo "<a name=\"jtg_param_header_rating\"></a>";
	}

	?>
  </div>

<div class="no-float"></div>

<?php

if ($this->track->description)
{
	// no "Description" headline: text only
	echo $this->parseTemplate("description", $this->track->description);
}
else
{
	echo '<a name="jtg_param_header_description"></a>';
}

if ($this->params->get('jtg_param_navigate_start_button'))
{
?>
<div class="gps-info" style="padding: 20px 20px">
<a href="https://www.google.com/maps?daddr=
<?php echo $this->track->start_n.','.$this->track->start_e;?>"
class="btn btn-secondary" target="blank_">
   <?php echo Text::_('COM_JTG_NAV_START'); ?> </a>
</div>
<?php
}
if (($this->imageList) AND ( $this->cfg->gallery != "none" ))
{
	echo $this->parseTemplate('subheadline', Text::_('COM_JTG_GALLERY'), 'jtg_param_header_gallery');
	echo "<div class=\"description\">";
	
	$imgurlpath=Uri::root() . "images/jtrackgallery/uploaded_tracks_images/track_" . $this->track->id . "/";
	switch ($this->cfg->gallery)
	{
            case 'highslide' :

            	$document->addScript( Uri::root(true) . '/components/com_jtg/assets/highslide/highslide-with-gallery.packed.js');
            	$document->addStyleSheet(Uri::root(true) . '/components/com_jtg/assets/highslide/highslide.css');

               // TODO This style sheet is not overridden.
            	echo "\n<div class=\"highslide-gallery\" style=\"width: auto; margin: auto\">\n";
            	echo "\n<div class=\"jtg-photo-grid\">\n";
               $imgcount = count($this->imageList);

               foreach ($this->imageList as $image)
               {
                  if ($imgcount < 5)
                  {
                     $thumb = 'thumbs/thumb1_' . $image->filename;
                  }
 else
                  {
                     $thumb = 'thumbs/thumb2_' . $image->filename;
                  }

                  if ( ! File::exists(JPATH_SITE . '/images/jtrackgallery/uploaded_tracks_images/track_' . $this->track->id . '/' . $thumb) )
                  {
                     $thumb = $image->filename;
                  }
                  $title = '';
				  $hstitle = $image->filename;
				if (!empty($image->title)) 
				{
					$title = $image->title;
					$hstitle = $image->title;
				}
                  echo "  <div class=\"jtg-photo-item\"> <a class=\"highslide\" href='" . $imgurlpath . $image->filename . "' title=\"" . $hstitle . "\" onclick=\"return hs.expand(this)\">
                     <img src=\"" . $imgurlpath . $thumb . "\" alt=\"$image->filename\"  /></a>
                     <div class=\"jtg-caption\">$title</div> <br>
                     </div>\n";
               }

               echo "</div></div>\n";
               break;

            case 'straight' :
               echo "<div class=\"jtg-photo-grid\">\n";
               foreach ($this->imageList as $image)
               {
                  echo "<div class=\"jtg-photo-item\"> <img src=\"" . $imgurlpath
                     . $image->filename . "\" alt=\"" . $image->filename . " (" . $image->filename . ")" . "\" title=\"" . $track->title
                     . "\" />\n <br>$image->title</div>";
               }
               echo "</div>\n";
               break;

            case 'ext_plugin':
               $gallery_folder = "jtrackgallery/uploaded_tracks_images/track_" . $this->track->id;
               $external_gallery = str_replace('%folder%', $gallery_folder, $cfg->gallery_code);
               echo HTMLHelper::_('content.prepare', $external_gallery);
               break;

            default:
         }
			echo "</div>";
      }
else
{
	echo '<a name="jtg_param_header_gallery"></a>';
}

if ( $this->cfg->approach != 'no' )
{
	echo $this->parseTemplate("subheadline", Text::_('COM_JTG_APPROACH_SERVICE'), "jtg_param_header_approach");
	$description = "	<table id=\"approach\">
	<tr valign=\"top\">";

	switch ($this->cfg->approach)
	{
		case 'ors':
			$description .= $this->approach('ors');
			break;
		case 'cm':
			$description .= $this->approach('cm');
			break;
		case 'cmkey':
			$description .= $this->approach('cmkey');
			break;
		case 'easy':
			$description .= $this->approach('easy');
			break;
	}

	$description .= "		</tr>
	</table>\n";
	echo $this->parseTemplate("description", $description);
}
else
{
	echo "<a name=\"jtg_param_header_approach\"></a>";
}
// Approach END
?>
<div>
<?php
	if ( $user->id && $this->params->get("jtg_param_show_plugin_button") )
	{
?>
<button class="btn btn-primary" type="button" onclick="navigator.clipboard.writeText('<?php echo "{JTRACKGALLERYMAP} gpxfilename=".$this->track->file." {/JTRACKGALLERYMAP}";?>'); alert('<?php echo Text::sprintf('COM_JTG_SCRIPT_MESSAGE',$this->track->file);?>')"><?php echo Text::_('COM_JTG_SCRIPT_CLIPBOARD');?></button>

<?php
}
?>
<?php
	if ($this->canDo->get('core.edit') || ($this->canDo->get('core.edit.own') && $this->track->uid == $user->id)) { ?>
  <button class="btn btn-primary" type="button" onclick="location = '<?php echo Route::_("index.php?option=com_jtg&view=track&layout=form&id=$this->id"); ?>'">
    <?php echo Text::_('JACTION_EDIT'); ?>
  </button>
<?php
	}
	if ($this->canDo->get('core.delete')) {
?>
  <a href="<?php echo Route::_('index.php?option=com_jtg&controller=track&task=delete&id=').$this->id; ?>"
               onclick="return confirm('<?php echo Text::_('COM_JTG_VALIDATE_DELETE_TRACK')?>')">
  <button class="btn btn-danger" type="button">
    <?php echo Text::_('JACTION_DELETE'); ?>
  </button></a>
<?php
	}
?>
</div>
<?php
// Adding the comments
if ($this->cfg->comments == 1)
{
	echo $this->parseTemplate("subheadline", Text::_('COM_JTG_COMMENTS'), "jtg_param_header_comment");
	$comments = $this->model->getComments($this->id, $this->cfg->ordering);

	if (!$comments)
	{
		echo $this->parseTemplate("description",Text::_('COM_JTG_NO_COMMENTS_DESC'));
	}
	else
	{
		for ($i = 0, $n = count($comments); $i < $n; $i++)
		{
			$comment = $comments[$i];
			?>
<div class='comment'>
	<div class="comment-header">
		<div class="comment-title">
			<?php echo $i + 1 . ": " . $comment->title; ?>
		</div>
		<div class="date">
			<?php if ($comment->date != null) echo HTMLHelper::_('date', $comment->date, Text::_('COM_JTG_DATE_FORMAT_LC4')); ?>
		</div>
		<div class="no-float"></div>
	</div>
	<div class="comment-autor">
		<?php echo $comment->user; ?>
		<br />
		<?php
		if (!empty($comment->email)) {
			echo $this->model->parseEMailIcon($comment->email);
		}
		if ($comment->homepage)
		{
			echo ' ' . $this->model->parseHomepageIcon($comment->homepage);
		}
		?>
	</div>
	<div class="comment-text">
		<?php echo $comment->text; ?>
	</div>
	<div class="no-float"></div>
</div>
<?php
		}
	}
	//

	if ($this->canDo->get('jtg.comment'))
	{
		echo $this->model->addcomment($this->cfg);
	}
	else
	{
		echo $this->parseTemplate('description',Text::_('COM_JTG_ADD_COMMENT_NOT_AUTH'));
	}
}
elseif ($this->cfg->comments == 3)
{
	$jcommentsfile = 'components/com_jcomments/jcomments.php';

	if ((File::exists(JPATH_SITE . '/' . $jcommentsfile)))
	{
		// 	global $mosConfig_absolute_path;
		require_once 'components/com_jcomments/jcomments.php';
		echo JComments::showComments($this->track->id, "com_jtg");
	}
	else
	{
		Factory::getApplication()->enqueueMessage(Text::_('COM_JTG_ERROR_ACTIVATE_JCOMMENTS'), 'Error');
	}
}
else
{
	echo "<a name=\"jtg_param_header_comment\"></a>";
}
?>
<div style="display: none">
	<!-- load necessary pics in background -->
	<img src="///www.openlayers.org/api/img/cloud-popup-relative.png"
		alt="display:none" /> <img
		src="///www.openlayers.org/api/img/marker.png" alt="display:none" />
	<img src="///www.openlayers.org/api/theme/default/img/close.gif"
		alt="display:none" />
</div>
<?php
}
elseif ($maySeeSingleFile === false)
{
	echo '<p class="error">' . Text::_('COM_JTG_NOT_AUTH') . '</p>';
}
else
{
	echo '<p class="error">' . $maySeeSingleFile . '</p>';
}

echo $this->footer;

?>
