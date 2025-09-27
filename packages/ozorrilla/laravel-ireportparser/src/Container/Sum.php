<?php namespace Ozorrilla\IReportParser\Container;

use Ozorrilla\IReportParser\IReportParser;

/**
 * Sum Class
 *
 * Clase que representa las variables en el iReport.
 *
 * @category  IReportParser
 * @package   Variable
 * @version   1.0
 * @copyright Zoapp, Todos los derechos reservados.
 */
class Sum extends Variable
{

    /**
     * {@inheritdoc}
     */
    public function __construct($data)
    {
        parent::__construct($data);
    }

    /**
     * {@inheritdoc}
     */
    public function evaluate()
    {
        $value = IReportParser::get_instance()->analyse($this->variableExpression(), $this->parse['variableExpression']);
        if ($value != "") {
            $this->value +=  (double) $value;
        }
    }

}
