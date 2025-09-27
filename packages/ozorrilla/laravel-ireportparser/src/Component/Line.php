<?php namespace Ozorrilla\IReportParser\Component;

use Ozorrilla\IReportParser\IReportParser;

/**
 * Line Class
 *
 * Clase que representa el componente que lleva el mismo nombre en el iReport.
 *
 * @category  IReportParser
 * @package   Component
 * @version   1.0
 * @copyright Zoapp, Todos los derechos reservados.
 */
class Line extends GraphicProperty
{

    /**
     * {@inheritdoc}
     */
    public function __construct($data)
    {
        parent::__construct($data);
    }

    /**
     * Devuelve TRUE o FALSE si la propiedad direction si ha sido cambiada.
     *
     * @return boolean TRUE o FALSE
     */
    public function directionBottomUp()
    {
        return isset($this->data['direction']);
    }

    /**
     * {@inheritdoc}
     */
    public function render($x, $y)
    {
        $report = IReportParser::get_instance();
        $y = $this->calculatePosition($y);
        $height = $this->height();

        $x1 = $this->x() + $x;
        $y1 = $y;

        $x2 = $x1 + $this->width() + ($this->width() == 1 ? -1 : 0);
        $y2 = $height == 1 ? $y1 : $y1 + $height;

        if ($this->directionBottomUp()) {
            $report->Line($x1, $y1, $x2, $y2, $this->getLineStyle());
            if ($this->lineStyle() == 'Double') {
                $report->Line($x1, $y1 + 2, $x2, $y2 + 2, $this->getLineStyle());
            }
        } else {
            $report->Line($x1, $y1, $x2, $y2, $this->getLineStyle());
            if ($this->lineStyle() == 'Double') {
                $report->Line($x1, $y1 + 2, $x2, $y2 + 2, $this->getLineStyle());
            }
        }
        if ($height == 1) {
            $y = $report->GetY() + 1;
            $report->SetY($y, false);
        }
    }

}
