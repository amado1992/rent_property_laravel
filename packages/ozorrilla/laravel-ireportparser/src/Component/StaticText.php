<?php namespace Ozorrilla\IReportParser\Component;

use Ozorrilla\IReportParser\IReportParser;

/**
 * StaticText Class
 *
 * Clase que representa el componente que lleva el mismo nombre en el iReport.
 *
 * @category  IReportParser
 * @package   Component
 * @version   1.0
 * @copyright Zoapp, Todos los derechos reservados.
 */
class StaticText extends TextProperty {

    /**
     * {@inheritdoc}
     */
    public function __construct($data)
    {
        parent::__construct($data);
    }

    /**
     * Devuelve el valor en la propiedad text
     *
     * @return string Propiedad text
     */
    public function text()
    {
        return utf8_decode(IReportParser::get_instance()->lang((string) $this->data->text));
    }

    /**
     * {@inheritdoc}
     */
    public function render($x, $y)
    {
        $y = $this->calculatePosition($y);

        $report = IReportParser::get_instance();

        $fill = $this->style();

        $report->SetXY($x + $this->x(), $y);
        $report->MultiCell($this->width(), $this->height(), $this->text(), 0, $this->haling(), $this->valing(), $fill);
    }

}
