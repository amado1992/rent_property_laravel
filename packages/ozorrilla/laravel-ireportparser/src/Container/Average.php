<?php namespace Ozorrilla\IReportParser\Container;

use Ozorrilla\IReportParser\Container\Variable;
use Ozorrilla\IReportParser\IReportParser;

/**
 * Average Class
 *
 * Clase que representa las variables en el iReport.
 *
 * @category  IReportParser
 * @package   Variable
 * @version   1.0
 * @copyright Zoapp, Todos los derechos reservados.
 */
class Average extends Variable
{

    /**
     * Contador.
     * @var int
     */
    private $count = 0;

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
        $this->count++;

        $value = IReportParser::get_instance()->analyse($this->variableExpression(), $this->parse['variableExpression']);
        if ($value != "") {
            $this->value +=  $value;
        }
    }

    /**
     * {@inheritdoc}
     */
    public function reset()
    {
        $this->value = 0;
        $this->count = 0;
    }

    /**
     * {@inheritdoc}
     */
    public function value()
    {
        return $this->value == 0 || $this->count == 0 ? 0 : $this->value / $this->count;
    }

}
