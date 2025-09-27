<?php namespace Ozorrilla\IReportParser\Container;

use Ozorrilla\IReportParser\IReportParser;
/**
 * Count Class
 *
 * Clase que representa las variables en el iReport.
 *
 * @category  IReportParser
 * @package   Variable
 * @version   1.0
 * @copyright Zoapp, Todos los derechos reservados.
 */
class Count extends Variable {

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
        $this->value++;
    }

}
