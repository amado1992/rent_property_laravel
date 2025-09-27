<?php namespace Ozorrilla\IReportParser\Container;

use Ozorrilla\IReportParser\IReportParser;
/**
 * Lowest Class
 *
 * Clase que representa las variables en el iReport.
 *
 * @category  IReportParser
 * @package   Variable
 * @version   1.0
 * @copyright Zoapp, Todos los derechos reservados.
 */
class Lowest extends Variable {

    /**
     * {@inheritdoc}
     */
    public function __construct($data)
    {
        parent::__construct($data);
        $this->value = INF;
    }

    /**
     * {@inheritdoc}
     */
    public function evaluate()
    {
        $value = (float) IReportParser::get_instance()->analyse($this->variableExpression(), $this->parse['variableExpression']);
        if ($value < $this->value)
        {
            $this->value = $value;
        }
    }

    public function reset()
    {
        $this->value = INF;
    }

}
