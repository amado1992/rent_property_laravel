<?php namespace Ozorrilla\IReportParser\Component;

use Mpdf\HTMLParserMode;
use Ozorrilla\IReportParser\IReportParser;
use Mpdf\Mpdf;
use setasign\Fpdi\PdfParser\StreamReader;
use setasign\Fpdi\Tfpdf\Fpdi;

/**
 * Html Class
 *
 * Clase que representa el componente que lleva el mismo nombre en el iReport.
 *
 * @category  IReportParser
 * @package   Component
 * @version   1.0
 * @copyright Zoapp, Todos los derechos reservados.
 */
class Html extends Component
{

    /**
     * Datos del XML.
     * @var \SimpleXMLElement
     */
    private $html;

    /**
     * {@inheritdoc}
     */
    public function __construct($data)
    {
        parent::__construct($data);

        $this->html = $data->children('hc', TRUE)->html;
        $this->parse['htmlContentExpression'] = IReportParser::parseExpression((string)$this->html->children('hc', TRUE)->htmlContentExpression);
    }

    /**
     * Evalua y devuelve el valor de la propiedad htmlContentExpression.
     *
     * @return string Propiedad htmlContentExpression.
     */
    public function text()
    {
        return IReportParser::get_instance()->analyse((string)$this->html->children('hc', TRUE)->htmlContentExpression, $this->parse['htmlContentExpression']);
    }

    /**
     * Devuelve el valor en la propiedad horizontalAlign.
     *
     * @return string Propiedad horizontalAlign.
     */
    public function haling()
    {
        return isset($this->html['horizontalAlign']) ? substr((string)$this->html['horizontalAlign'], 0, 1) : 'L';
    }

    /**
     * Devuelve el valor de la propiedad verticalAlignment.
     *
     * @return string Propiedad verticalAlignment.
     */
    public function valing()
    {
        return isset($this->html['verticalAlignment']) ? substr((string)$this->html['verticalAlignment'], 0, 1) : 'T';
    }

    /**
     * Devuelve el valor de la propiedad scaleType.
     * @return string Propiedad scaleType.
     * @todo No implementado.
     */
    public function scaleType()
    {
        return (string)$this->html['scaleType'];
    }

    /**
     * {@inheritdoc}
     */
    public function render($x, $y)
    {
        $this->enableRender();

        $y = $this->calculatePosition($y);

        $report = IReportParser::get_instance();

        $text = $this->text();

        if ($text == "" || $text =='<p><br></p>') {
            $this->disableRender();
            return;
        }



        //background
        if ($this->opaque() == "Opaque") {
            $bgcolor = $this->backgroundColor();
            $report->SetFillColor($bgcolor[0], $bgcolor[1], $bgcolor[2]);

            $fill = TRUE;
        } else {
            $fill = FALSE;
        }

        $report->SetXY($x + $this->x(), $y);


        //Escribimos el HTML
        $p = $report->property;

        $x = $report->GetX();
        $y =$report->GetY();


        $ptTommMultiplier = 0.352778;
        $mmToptMultiplier = 2.834646;

        $mpdf = new Mpdf(['dpi'=>96,'orientation' => $p->orientation, 'format' => $p->format, 'mgl' =>  $p->leftMargin * $ptTommMultiplier, 'mgr' => $p->rightMargin * $ptTommMultiplier, 'mgt'=> $p->topMargin * $ptTommMultiplier, 'mgb' => $p->bottomMargin * $ptTommMultiplier]);
        $mpdf->AddPage($p->orientation, '','','','',($x * $ptTommMultiplier), 30, $p->topMargin * $ptTommMultiplier, 20 );//$p->bottomMargin * $ptTommMultiplier);

        $mpdf->SetY($y * $ptTommMultiplier, false);
        $mpdf->SetFont($report->getFontFamily());
        $mpdf->SetFontSize($report->getFontSizePt());
        $mpdf->WriteHTML($text,HTMLParserMode::DEFAULT_MODE, $init = true, $close = true);


        //Obtenemos el tamaño del HTML
        if(count($mpdf->pages)>1)
        {
            $htmlheight= $mpdf->y * $mmToptMultiplier;
        }
        else
        {
            $htmlheight= ($mpdf->_getHtmlHeight($text) * $mmToptMultiplier); //mm to pt
        }


        //Leemos el pdf con el HTML y pintamos el contenido en las coordenadas apropiadas
        $stream = StreamReader::createByString($mpdf->Output('','S'));
        $pageCount = $report->setSourceFile($stream);
        //$tplIdx = $report->importPage(1);
        //$report->useImportedPage($tplIdx,0,0);


            for ($i=1;$i<=$pageCount;$i++)
            {
                $tplIdx = $report->importPage($i);


                if($i>1)
                {
                    $report->AddPage();
                    $newsize = $report->useImportedPage($tplIdx);
                    //$y = $newsize['height'];
                    $y = $report->GetY();

                }
                else
                {
                    $report->useImportedPage($tplIdx,0);
                }
            }

//        else
//        {
//
//        }

        //Actualizamos la Y del documento para que tenga en cuenta el nuevo contenido.
        $y = $report->GetY() +  $htmlheight;
        $report->SetY($y);//$report->getImportedPageSize($tplIdx)['height']); );



    }
}
