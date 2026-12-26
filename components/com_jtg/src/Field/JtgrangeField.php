<?php
/**
 * @component  J!Track Gallery (jtg) for Joomla! 2.5 and 3.x
 *
 * @package     Comjtg
 * @subpackage  Frontend
 * @author      Alessio Romanato
 * @copyright   (C) 2026 Alessio Romanato
 * @license     http://www.gnu.org/licenses/gpl-3.0.html GNU/GPLv3
 */

namespace Jtg\Component\Jtg\Site\Field;

defined('JPATH_BASE') or die;

use Joomla\CMS\Factory;
use Joomla\CMS\Form\Field\NumberField;
use Joomla\CMS\Language\Text;
use Joomla\Database\DatabaseInterface;

/**
 * Slider doppio (min/max) usato dai filtri distanza/dislivello.
 *
 * Attributi: source (distance|ele_asc), unit (km|m).
 */
class JtgrangeField extends NumberField
{
	/**
	 * The form field type.
	 *
	 * @var    string
	 */
	protected $type = 'JtgRange';

	/**
	 * Cache dei limiti per source.
	 *
	 * @var    array
	 */
	private static $bounds = array();

	/**
	 * Script JS emesso una sola volta per pagina.
	 *
	 * @var    boolean
	 */
	private static $scriptDone = false;

	/**
	 * Method to get the field input markup.
	 *
	 * @return  string  The field input markup.
	 */
	protected function getInput()
	{
		$source = (string) ($this->element['source'] ?? 'distance');
		$unit   = (string) ($this->element['unit'] ?? 'km');

		$names = ($source === 'ele_asc')
			? array('minele', 'maxele')
			: array('mindist', 'maxdist');
		$label = $source === 'ele_asc' ? 'COM_JTG_FILTER_ELEVATION' : 'COM_JTG_FILTER_DISTANCE';

		list($min, $max, $step) = $this->getBounds($source);

		$filter = (array) Factory::getApplication()->input->get('filter', array(), 'array');
		$minRaw = isset($filter[$names[0]]) && $filter[$names[0]] !== '' ? (string) $filter[$names[0]] : '';
		$maxRaw = isset($filter[$names[1]]) && $filter[$names[1]] !== '' ? (string) $filter[$names[1]] : '';
		$minVal = $minRaw !== '' ? (float) $minRaw : $min;
		$maxVal = $maxRaw !== '' ? (float) $maxRaw : $max;
		$minVal = max($min, min($max, $minVal));
		$maxVal = max($minVal, min($max, $maxVal));

		$html   = array();
		$html[] = '<div class="jtg-dualrange">';
		$html[] = '<div class="jtg-dualrange__head">';
		$html[] = '<span class="jtg-dualrange__label">' . Text::_($label) . '</span>';
		$html[] = '<span class="jtg-dualrange__reading">'
			. '<output class="jtg-dualrange__out-min">' . $this->formatValue($minVal, $step) . '</output>'
			. '<span class="jtg-dualrange__dash">&ndash;</span>'
			. '<output class="jtg-dualrange__out-max">' . $this->formatValue($maxVal, $step) . '</output>'
			. '<span class="jtg-dualrange__unit">' . Text::_($unit === 'm' ? 'COM_JTG_FILTER_M' : 'COM_JTG_FILTER_KM') . '</span>'
			. '</span>';
		$html[] = '</div>';
		$html[] = '<div class="jtg-dualrange__track">';
		$html[] = '<span class="jtg-dualrange__fill"></span>';
		$html[] = '<input type="range" class="jtg-dualrange__input jtg-dualrange__min"'
			. ' min="' . $min . '" max="' . $max . '" step="' . $step . '"'
			. ' value="' . $this->formatValue($minVal, $step) . '"'
			. ' aria-label="' . Text::_('COM_JTG_FILTER_MIN') . ' ' . Text::_($label) . '">';
		$html[] = '<input type="range" class="jtg-dualrange__input jtg-dualrange__max"'
			. ' min="' . $min . '" max="' . $max . '" step="' . $step . '"'
			. ' value="' . $this->formatValue($maxVal, $step) . '"'
			. ' aria-label="' . Text::_('COM_JTG_FILTER_MAX') . ' ' . Text::_($label) . '">';
		$html[] = '</div>';
		$html[] = '<input type="hidden" class="jtg-dualrange__val-min" name="filter[' . $names[0] . ']" id="filter_' . $names[0] . '" value="' . $this->escape($minRaw) . '">';
		$html[] = '<input type="hidden" class="jtg-dualrange__val-max" name="filter[' . $names[1] . ']" id="filter_' . $names[1] . '" value="' . $this->escape($maxRaw) . '">';
		$html[] = '</div>';

		if (!self::$scriptDone)
		{
			self::$scriptDone = true;
			$html[] = self::getScript();
		}

		return implode("\n", $html);
	}

	/**
	 * Escape per attributi HTML.
	 *
	 * @return  string
	 */
	private function escape($value)
	{
		return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
	}

	/**
	 * Limiti calcolati dal valore massimo reale nel database.
	 *
	 * @return  array  min, max, step
	 */
	private function getBounds($source)
	{
		$column = ($source === 'ele_asc') ? 'ele_asc' : 'distance';

		if (isset(self::$bounds[$column]))
		{
			return self::$bounds[$column];
		}

		$db    = Factory::getContainer()->get(DatabaseInterface::class);
		$query = $db->getQuery(true)
			->select('MAX(' . $db->quoteName($column) . ')')
			->from($db->quoteName('#__jtg_files'))
			->where($db->quoteName('published') . ' = 1');
		$db->setQuery($query);
		$max = (float) $db->loadResult();

		if ($column === 'distance')
		{
			$max  = max(1.0, ceil($max));
			$min  = 0.0;
			$step = 1.0;
		}
		else
		{
			$max  = max(100.0, ceil($max / 100) * 100);
			$min  = 0.0;
			$step = 50.0;
		}

		return self::$bounds[$column] = array($min, $max, $step);
	}

	/**
	 * Formatta il valore in base al passo.
	 *
	 * @return  string
	 */
	private function formatValue($value, $step)
	{
		return ($step < 1)
			? rtrim(rtrim(number_format((float) $value, 1, '.', ''), '0'), '.')
			: (string) (int) $value;
	}

	/**
	 * JS condiviso per sincronizzare le due maniglie.
	 *
	 * @return  string
	 */
	private static function getScript()
	{
		return <<<'JS'
<script>
document.addEventListener('DOMContentLoaded', function () {
	document.querySelectorAll('.jtg-dualrange').forEach(function (box) {
		var min = box.querySelector('.jtg-dualrange__min');
		var max = box.querySelector('.jtg-dualrange__max');
		var fill = box.querySelector('.jtg-dualrange__fill');
		var outMin = box.querySelector('.jtg-dualrange__out-min');
		var outMax = box.querySelector('.jtg-dualrange__out-max');
		var valMin = box.querySelector('.jtg-dualrange__val-min');
		var valMax = box.querySelector('.jtg-dualrange__val-max');
		var low = parseFloat(min.min) || 0;
		var high = parseFloat(min.max) || 100;
		var pct = function (v) { return ((v - low) / (high - low)) * 100; };

		var paint = function (write) {
			var a = parseFloat(min.value);
			var b = parseFloat(max.value);

			if (a > b) { a = b; min.value = b; }
			if (b < a) { b = a; max.value = a; }

			outMin.textContent = a;
			outMax.textContent = b;

			if (write) {
				valMin.value = a;
				valMax.value = b;
			}

			fill.style.left = pct(a) + '%';
			fill.style.width = (pct(b) - pct(a)) + '%';
		};

		[min, max].forEach(function (el) {
			el.addEventListener('input', function () { paint(true); });
			el.addEventListener('change', function () {
				paint(true);
				el.form.submit();
			});
		});

		paint(false);
	});
});
</script>
JS;
	}
}
