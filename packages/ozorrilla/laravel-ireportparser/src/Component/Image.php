<?php

namespace Ozorrilla\IReportParser\Component;

use Illuminate\Support\Facades\Storage;
use Ozorrilla\IReportParser\IReportParser;

/**
 * Image Class
 *
 * Clase que representa el componente que lleva el mismo nombre en el iReport.
 *
 * @category  IReportParser
 * @package   Component
 * @version   1.0
 * @copyright Zoapp, Todos los derechos reservados.
 */
class Image extends Component
{

    /**
     * {@inheritdoc}
     */
    public function __construct($data)
    {
        parent::__construct($data);
        $this->parse['imageExpression'] = IReportParser::parseExpression($this->imageExpression());
    }

    /**
     * Devuelve el valor en la propiedad imageExpression.
     *
     * @return string Propiedad imageExpression.
     */
    public function imageExpression()
    {
        return (string)$this->data->imageExpression;
    }

    /**
     * {@inheritdoc}
     */
    public function render($x, $y)
    {
        $this->enableRender();

        $report = IReportParser::get_instance();
        $name = $report->getState();
        $height = $this->height();

        $imagespath = $this->imageExpression() ? '' : config('ireports.imagespath', '');

        $imagefilename = $report->analyse($this->imageExpression(), $this->parse['imageExpression']);

        $path = $imagespath . $imagefilename;

        if (is_dir( Storage::disk()->path($path)) || !Storage::disk()->exists($path) ) {
            $this->disableRender();
            return;
        }
        else
        {
            $localdisk = Storage::disk('local');

            $imagefilename = basename($imagefilename);

            $localdisk->put('tmp_ireportsfiles/'.$report->uniqueId .'/'.$imagefilename, Storage::disk()->get($path));
            $path = Storage::disk('local')->path('tmp_ireportsfiles/'.$report->uniqueId .'/'.$imagefilename);
        }

        /**
         * No usamos el calculatePosition porque la imagen tiene
         * implementado el flowing render lo cual permite si pasamos null
         * en la y que ella misma calcule saltos de pagina y posicion de
         * rendereo
         */
        $y = $this->positionType() == 'Float' ? null : $this->y() + $y;

        if ($y + $height > $report->getPageBreakTrigger() && !$report->isInHeader() && !$report->isInFooter() && $report->AcceptPageBreak()) {
            $report->AddPage($report->getCurOrientation(), $report->getCurPageSize());
            $y = $name == 'pagefooter' ? ($report->property->pageHeight - $report->property->bottomMargin - $this->height()) : $report->GetY();
        }


        try {
            $report->Image($path, $this->x() + $x, $y, $this->width(), $height);
        }catch (\Exception $e)
        {
            $this->disableRender();
            return;
        }

    }
}
