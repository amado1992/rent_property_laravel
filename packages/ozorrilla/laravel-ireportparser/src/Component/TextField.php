<?php

namespace Ozorrilla\IReportParser\Component;

use Ozorrilla\IReportParser\Constant\TextAdjust;
use Ozorrilla\IReportParser\IReportParser;

/**
 * TextField Class
 *
 * Clase que representa el componente que lleva el mismo nombre en el iReport.
 *
 * @category  IReportParser
 * @package   Component
 * @version   1.0
 * @copyright Zoapp, Todos los derechos reservados.
 */
class TextField extends TextProperty
{

    /**
     * Expresiones regulares para los formatos de fecha en java y su
     * equivalente en php.
     * @var array
     */
    private $java_format_date = array(
        '/GG/' => '',
        '/yyyy/' => 'Y',
        '/yy/' => 'y',
        '/MMMMM|MMMM/' => 'F',
        '/MMM/' => 'M',
        '/MM/' => 'm',
        '/M/' => 'n',
        '/dd/' => 'd',
        '/d/' => 'j',
        '/hh|kk/' => 'h',
        '/h|k/' => 'g',
        '/HH|KK/' => 'H',
        '/H|K/' => 'G',
        '/mm|m/' => 'i',
        '/ss|s/' => 's',
        '/SSS/' => 'u',
        '/EEEEE|EEEE/' => 'l',
        '/EE/' => 'D',
        '/DDD|D/' => 'z',
        '/F/' => 'N',
        '/w|W/' => 'W',
        '/aa/' => 'A',
        '/a/' => 'a',
        '/zzzz|zzz|z/' => 'T'
    );

    /**
     * Simbolo de porciento.
     * @var string
     */
    public static $PERCENT_SYMBOL = NULL;

    /**
     * Simbolo de moneda.
     * @var string
     */
    public static $CURRENCY_SYMBOL = "$";

    /**
     * {@inheritdoc}
     */
    public function __construct($data)
    {
        parent::__construct($data);
        $this->parse['textFieldExpression'] = IReportParser::parseExpression((string)$this->data->textFieldExpression);
    }

    /**
     * Devuelve el valor en la propiedad textFieldExpression.
     *
     * @return string El resultado de evaluar la propiedad textFieldExpression.
     */
    public function text()
    {
        if ((string)$this->data->textFieldExpression == "new java.util.Date()") {
            return date($this->formatDate($this->pattern()));
        }

        $traslate = IReportParser::get_instance()->lang((string)$this->data->textFieldExpression);
        $result = IReportParser::get_instance()->analyse($traslate, $this->parse['textFieldExpression']);

        //obtenemos el patron que usa para los datos
        $pattern = $this->pattern();

        //evaluamos el patron
        if ($pattern) {
            if (is_numeric($result)) {
                return $this->numberPattern($pattern, $result);
            }

            $date = date_create($result);

            if ($date !== FALSE) {
                $format = $this->formatDate($this->pattern());
                return date_format($date, $format);
            }
        }

        if ($this->isBlankWhenNull() && ($result == "NULL" || $result == NULL)) {
            return '';
        }

        //analizamos para capturar expresiones
        return utf8_decode(IReportParser::get_instance()->lang($result));
    }

    /**
     * Devuelve el valor en la propiedad pattern.
     *
     * @return string Propiedad pattern.
     */
    public function pattern()
    {
        return isset($this->data['pattern']) ? (string)$this->data['pattern'] : NULL;
    }

    /**
     * Devuelve el valor en la propiedad isBlankWhenNull.
     *
     * @return string Propiedad isBlankWhenNull.
     */
    public function isBlankWhenNull()
    {
        return isset($this->data['isBlankWhenNull']) ? TRUE : FALSE;
    }

    /**
     * Devuelve el valor en la propiedad isStretchWithOverflow.
     *
     * @return boolean Propiedad isStretchWithOverflow.
     */
    public function isStretchWithOverflow()
    {
        return (string)$this->data['isStretchWithOverflow'] == "true";
    }

    /**
     * Devuelve el valor en la propiedad textAdjust.
     *
     * @tag Jaspersoft Studio version 6.11.0
     * @return string CutText by default or blank |StretchHeight|ScaleFont.
     */
    public function textAdjust()
    {
        return (string)$this->data['textAdjust'];
    }

    /**
     * Convierte los patrones de fecha en java a patrones php.
     *
     * @param string $pattern Patron en java.
     * @return string Los patrones java parseado a php.
     */
    public function formatDate($pattern)
    {
        $total = 0;
        $chunk = array();
        $key = NULL;

        foreach ($this->java_format_date as $key => $val) {
            $chunk = preg_split("$key", $pattern);
            $total = count($chunk);
            if ($total > 1) {
                break;
            }
        }

        $new_pattern = "";

        if ($total > 1) {
            foreach ($chunk as $ch => $v) {
                if ($v != "") {
                    $new_pattern .= $this->formatDate($v);
                }
                if ($ch + 1 < $total) {
                    $new_pattern .= $this->java_format_date[$key];
                }
            }
        } else {
            $new_pattern = $pattern;
        }

        return $new_pattern;
    }

    /**
     * Aplica el valor de pattern a un número.
     *
     * @param string $pattern El patron numérico a aplicar.
     * @param string $value El numero.
     * @return mixed Un numero con el patron aplicado.
     */
    public function numberPattern($pattern, $value)
    {

        if (config('ireports.enable_intl') && class_exists('NumberFormatter')) {
            $fmt = new \NumberFormatter(config('ireports.number_format_locale'), \NumberFormatter::DECIMAL, $pattern);
            try {
                if ($pattern[strlen($pattern) - 1] == '%' || $pattern[strlen($pattern) - 1] == '‰') {
                    $fmt = new \NumberFormatter(config('ireports.number_format_locale'), \NumberFormatter::PERCENT, $pattern);
                }
                if ($fmt) {

                    $fmtp = new \NumberFormatter(config('ireports.default_locale_format'), \NumberFormatter::DECIMAL);
                    $value = $fmtp->parse($value);

                    $fmt->setAttribute($fmt::FRACTION_DIGITS, config('ireports.decimal_precision'));
                    $fmt->setSymbol(\NumberFormatter::GROUPING_SEPARATOR_SYMBOL, config('ireports.grouping_separator_symbol'));
                    $fmt->setSymbol(\NumberFormatter::DECIMAL_SEPARATOR_SYMBOL, config('ireports.decimal_separator_symbol'));

                    $result = $fmt->format($value);
                    if (!intl_is_failure($fmt->getErrorCode())) {
                        return $result;
                    }
                }
            } catch (\Exception $e) {
                logger($e->getMessage());
            }
        }

        return number_format($value, config('ireports.decimal_precision'), config('ireports.decimal_separator_symbol'), config('ireports.grouping_separator_symbol'));

    }

    /**
     * {@inheritdoc}
     */
    public function render($x, $y)
    {
        $this->enableRender();

        $y = $this->calculatePosition($y);

        $report = IReportParser::get_instance();

        $time = $this->evaluationTime();

        //no se puede evaluar hasta terminar la pagina
        if ($report->readyPage == FALSE && $time == 'Page') {
            //adicionamos al registro para que sea evaluada al final
            $report->evaluatePage[] = array('x' => $x, 'y' => $y, 'index' => $report->REPORT_COUNT, 'object' => $this);
            return;
        }
        $text = $this->text();
        if ($text == "") {
            $this->disableRender();
            return;
        }


        $fill = $this->style();

        $report->SetXY($x + $this->x(), $y);
        if (!$this->isStretchWithOverflow() && $this->textAdjust() != TextAdjust::StretchHeight) {
            $width = $this->width();

            //$text = $report->GetStringInWidth((string)$text, $width);


            //si hay rotacion usamos el height en vez del width
//            if ($this->rotate() == 'Left' || $this->rotate() == 'Right') {
//                $width = $this->height();
//            }

            $report->MultiCell($this->width(), $this->height(), $text, 0, $this->haling(), $this->valing(), $fill, true);
        } else {

            $report->MultiCell($this->width(), $this->height(), $text, 0, $this->haling(), $this->valing(), $fill);
        }
    }
}
