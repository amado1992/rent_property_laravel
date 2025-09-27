<?php namespace Ozorrilla\IReportParser\Constant;

use Ozorrilla\IReportParser\IReportParser;

/**
 * TextAdjust Class
 *
 * Class for represent the type of text adjust.
 *
 * @category  IReportParser
 * @package   Constant
 * @version   2.0
 * @tag       Jaspersoft Studio version 6.11.0
 * @copyright Zoapp, Todos los derechos reservados.
 */
class TextAdjust
{
    /**
     * The default value for show the text, equivalent to isStretchWithOverflow with false value.
     */
    const CutText = '';

    /**
     * Equivalent to isStretchWithOverflow with true value.
     */
    const StretchHeight = 'StretchHeight';

    /**
     * Scale the font in the text.
     */
    const ScaleFont = 'ScaleFont';
}
