<?php

namespace Ozorrilla\IReportParser;

use FPDF;
use \setasign\Fpdi\Fpdi;


/**
 * HFPDF Class
 *
 * Esta clase define nuevas funcionalidad y sobre escribir metodos de FPDF.
 *
 * @category  IReportParser
 * @package   Band
 * @version   1.0
 * @copyright Zoapp, Todos los derechos reservados.
 */
class FPDFExtended extends Fpdi
{


    /* SETTERS AND GETTERS */

    /**
     * @return int
     */
    public function getPage(): int
    {
        return $this->page;
    }

    /**
     * @param int $page
     */
    public function setPage(int $page): void
    {
        $this->page = $page;
    }

    /**
     * @return int
     */
    public function getN(): int
    {
        return $this->n;
    }

    /**
     * @param int $n
     */
    public function setN(int $n): void
    {
        $this->n = $n;
    }

    /**
     * @return mixed
     */
    public function getOffsets()
    {
        return $this->offsets;
    }

    /**
     * @param mixed $offsets
     */
    public function setOffsets($offsets): void
    {
        $this->offsets = $offsets;
    }

    /**
     * @return string
     */
    public function getBuffer(): string
    {
        return $this->buffer;
    }

    /**
     * @param string $buffer
     */
    public function setBuffer(string $buffer): void
    {
        $this->buffer = $buffer;
    }

    /**
     * @return array
     */
    public function getPages(): array
    {
        return $this->pages;
    }

    /**
     * @param array $pages
     */
    public function setPages(array $pages): void
    {
        $this->pages = $pages;
    }

    /**
     * @return int
     */
    public function getStateparam(): int
    {
        return $this->state;
    }

    /**
     * @param int $state
     */
    public function setStateParam(int $state): void
    {
        $this->state = $state;
    }

    /**
     * @return mixed
     */
    public function getCompress()
    {
        return $this->compress;
    }

    /**
     * @param mixed $compress
     */
    public function setCompress($compress): void
    {
        $this->compress = $compress;
    }

    /**
     * @return int
     */
    public function getK(): int
    {
        return $this->k;
    }

    /**
     * @param int $k
     */
    public function setK(int $k): void
    {
        $this->k = $k;
    }

    /**
     * @return string
     */
    public function getDefOrientation(): string
    {
        return $this->DefOrientation;
    }

    /**
     * @param string $DefOrientation
     */
    public function setDefOrientation(string $DefOrientation): void
    {
        $this->DefOrientation = $DefOrientation;
    }

    /**
     * @return string
     */
    public function getCurOrientation(): string
    {
        return $this->CurOrientation;
    }

    /**
     * @param string $CurOrientation
     */
    public function setCurOrientation(string $CurOrientation): void
    {
        $this->CurOrientation = $CurOrientation;
    }

    /**
     * @return array
     */
    public function getStdPageSizes(): array
    {
        return $this->StdPageSizes;
    }

    /**
     * @param array $StdPageSizes
     */
    public function setStdPageSizes(array $StdPageSizes): void
    {
        $this->StdPageSizes = $StdPageSizes;
    }

    /**
     * @return array|string
     */
    public function getDefPageSize()
    {
        return $this->DefPageSize;
    }

    /**
     * @param array|string $DefPageSize
     */
    public function setDefPageSize($DefPageSize): void
    {
        $this->DefPageSize = $DefPageSize;
    }

    /**
     * @return array|string
     */
    public function getCurPageSize()
    {
        return $this->CurPageSize;
    }

    /**
     * @param array|string $CurPageSize
     */
    public function setCurPageSize($CurPageSize): void
    {
        $this->CurPageSize = $CurPageSize;
    }

    /**
     * @return int
     */
    public function getCurRotation(): int
    {
        return $this->CurRotation;
    }

    /**
     * @param int $CurRotation
     */
    public function setCurRotation(int $CurRotation): void
    {
        $this->CurRotation = $CurRotation;
    }

    /**
     * @return array
     */
    public function getPageInfo(): array
    {
        return $this->PageInfo;
    }

    /**
     * @param array $PageInfo
     */
    public function setPageInfo(array $PageInfo): void
    {
        $this->PageInfo = $PageInfo;
    }

    /**
     * @return float|int
     */
    public function getWPt()
    {
        return $this->wPt;
    }

    /**
     * @param float|int $wPt
     */
    public function setWPt($wPt): void
    {
        $this->wPt = $wPt;
    }

    /**
     * @return float|int
     */
    public function getHPt()
    {
        return $this->hPt;
    }

    /**
     * @param float|int $hPt
     */
    public function setHPt($hPt): void
    {
        $this->hPt = $hPt;
    }

    /**
     * @return mixed
     */
    public function getW()
    {
        return $this->w;
    }

    /**
     * @param mixed $w
     */
    public function setW($w): void
    {
        $this->w = $w;
    }

    /**
     * @return mixed
     */
    public function getH()
    {
        return $this->h;
    }

    /**
     * @param mixed $h
     */
    public function setH($h): void
    {
        $this->h = $h;
    }

    /**
     * @return mixed
     */
    public function getLMargin()
    {
        return $this->lMargin;
    }

    /**
     * @param mixed $lMargin
     */
    public function setLMargin($lMargin): void
    {
        $this->lMargin = $lMargin;
    }

    /**
     * @return mixed
     */
    public function getTMargin()
    {
        return $this->tMargin;
    }

    /**
     * @param mixed $tMargin
     */
    public function setTMargin($tMargin): void
    {
        $this->tMargin = $tMargin;
    }

    /**
     * @return mixed
     */
    public function getRMargin()
    {
        return $this->rMargin;
    }

    /**
     * @param mixed $rMargin
     */
    public function setRMargin($rMargin): void
    {
        $this->rMargin = $rMargin;
    }

    /**
     * @return mixed
     */
    public function getBMargin()
    {
        return $this->bMargin;
    }

    /**
     * @param mixed $bMargin
     */
    public function setBMargin($bMargin): void
    {
        $this->bMargin = $bMargin;
    }

    /**
     * @return float|int
     */
    public function getCMargin()
    {
        return $this->cMargin;
    }

    /**
     * @param float|int $cMargin
     */
    public function setCMargin($cMargin): void
    {
        $this->cMargin = $cMargin;
    }

    /**
     * @return int
     */
    public function getLasth(): int
    {
        return $this->lasth;
    }

    /**
     * @param int $lasth
     */
    public function setLasth(int $lasth): void
    {
        $this->lasth = $lasth;
    }

    /**
     * @return string
     */
    public function getFontpath(): string
    {
        return $this->fontpath;
    }

    /**
     * @param string $fontpath
     */
    public function setFontpath(string $fontpath): void
    {
        $this->fontpath = $fontpath;
    }

    /**
     * @return array
     */
    public function getCoreFonts(): array
    {
        return $this->CoreFonts;
    }

    /**
     * @param array $CoreFonts
     */
    public function setCoreFonts(array $CoreFonts): void
    {
        $this->CoreFonts = $CoreFonts;
    }

    /**
     * @return array
     */
    public function getFonts(): array
    {
        return $this->fonts;
    }

    /**
     * @param array $fonts
     */
    public function setFonts(array $fonts): void
    {
        $this->fonts = $fonts;
    }

    /**
     * @return array
     */
    public function getFontFiles(): array
    {
        return $this->FontFiles;
    }

    /**
     * @param array $FontFiles
     */
    public function setFontFiles(array $FontFiles): void
    {
        $this->FontFiles = $FontFiles;
    }

    /**
     * @return array
     */
    public function getEncodings(): array
    {
        return $this->encodings;
    }

    /**
     * @param array $encodings
     */
    public function setEncodings(array $encodings): void
    {
        $this->encodings = $encodings;
    }

    /**
     * @return array
     */
    public function getCmaps(): array
    {
        return $this->cmaps;
    }

    /**
     * @param array $cmaps
     */
    public function setCmaps(array $cmaps): void
    {
        $this->cmaps = $cmaps;
    }

    /**
     * @return string
     */
    public function getFontFamily(): string
    {
        return $this->FontFamily;
    }

    /**
     * @param string $FontFamily
     */
    public function setFontFamily(string $FontFamily): void
    {
        $this->FontFamily = $FontFamily;
    }

    /**
     * @return string
     */
    public function getFontStyle(): string
    {
        return $this->FontStyle;
    }

    /**
     * @param string $FontStyle
     */
    public function setFontStyle(string $FontStyle): void
    {
        $this->FontStyle = $FontStyle;
    }

    /**
     * @return bool
     */
    public function isUnderline(): bool
    {
        return $this->underline;
    }

    /**
     * @param bool $underline
     */
    public function setUnderline(bool $underline): void
    {
        $this->underline = $underline;
    }

    /**
     * @return mixed
     */
    public function getCurrentFont()
    {
        return $this->CurrentFont;
    }

    /**
     * @param mixed $CurrentFont
     */
    public function setCurrentFont($CurrentFont): void
    {
        $this->CurrentFont = $CurrentFont;
    }

    /**
     * @return int
     */
    public function getFontSizePt(): int
    {
        return $this->FontSizePt;
    }

    /**
     * @param int $FontSizePt
     */
    public function setFontSizePt(int $FontSizePt): void
    {
        $this->FontSizePt = $FontSizePt;
    }

    /**
     * @return bool
     */
    public function isColorFlag(): bool
    {
        return $this->ColorFlag;
    }

    /**
     * @param bool $ColorFlag
     */
    public function setColorFlag(bool $ColorFlag): void
    {
        $this->ColorFlag = $ColorFlag;
    }

    /**
     * @return bool
     */
    public function isWithAlpha(): bool
    {
        return $this->WithAlpha;
    }

    /**
     * @param bool $WithAlpha
     */
    public function setWithAlpha(bool $WithAlpha): void
    {
        $this->WithAlpha = $WithAlpha;
    }

    /**
     * @return int
     */
    public function getWs(): int
    {
        return $this->ws;
    }

    /**
     * @param int $ws
     */
    public function setWs(int $ws): void
    {
        $this->ws = $ws;
    }

    /**
     * @return array
     */
    public function getImages(): array
    {
        return $this->images;
    }

    /**
     * @param array $images
     */
    public function setImages(array $images): void
    {
        $this->images = $images;
    }

    /**
     * @return mixed
     */
    public function getPageLinks()
    {
        return $this->PageLinks;
    }

    /**
     * @param mixed $PageLinks
     */
    public function setPageLinks($PageLinks): void
    {
        $this->PageLinks = $PageLinks;
    }

    /**
     * @return array
     */
    public function getLinks(): array
    {
        return $this->links;
    }

    /**
     * @param array $links
     */
    public function setLinks(array $links): void
    {
        $this->links = $links;
    }

    /**
     * @return mixed
     */
    public function getPageBreakTrigger()
    {
        return $this->PageBreakTrigger;
    }


    /**
     * @param mixed $PageBreakTrigger
     */
    public function setPageBreakTrigger($PageBreakTrigger): void
    {
        $this->PageBreakTrigger = $PageBreakTrigger;
    }


    /**
     * @return bool
     */
    public function isInHeader(): bool
    {
        return $this->InHeader;
    }

    /**
     * @param bool $InHeader
     */
    public function setInHeader(bool $InHeader): void
    {
        $this->InHeader = $InHeader;
    }

    /**
     * @return bool
     */
    public function isInFooter(): bool
    {
        return $this->InFooter;
    }

    /**
     * @param bool $InFooter
     */
    public function setInFooter(bool $InFooter): void
    {
        $this->InFooter = $InFooter;
    }

    /**
     * @return mixed
     */
    public function getAliasNbPages()
    {
        return $this->AliasNbPages;
    }

    /**
     * @param mixed $AliasNbPages
     */
    public function setAliasNbPages($AliasNbPages): void
    {
        $this->AliasNbPages = $AliasNbPages;
    }

    /**
     * @return mixed
     */
    public function getZoomMode()
    {
        return $this->ZoomMode;
    }

    /**
     * @param mixed $ZoomMode
     */
    public function setZoomMode($ZoomMode): void
    {
        $this->ZoomMode = $ZoomMode;
    }

    /**
     * @return mixed
     */
    public function getLayoutMode()
    {
        return $this->LayoutMode;
    }

    /**
     * @param mixed $LayoutMode
     */
    public function setLayoutMode($LayoutMode): void
    {
        $this->LayoutMode = $LayoutMode;
    }

    /**
     * @return mixed
     */
    public function getMetadata()
    {
        return $this->metadata;
    }

    /**
     * @param mixed $metadata
     */
    public function setMetadata($metadata): void
    {
        $this->metadata = $metadata;
    }

    /**
     * @return string
     */
    public function getPDFVersion(): string
    {
        return $this->PDFVersion;
    }

    /**
     * @param string $PDFVersion
     */
    public function setPDFVersion(string $PDFVersion): void
    {
        $this->PDFVersion = $PDFVersion;
    }         // PDF version number


    /* OVERRIDE FUNCTIONS */

    public function _outExtended($s)
    {

        $this->_out($s);

    }


    /**
     * Permite saber si ha ocurrido un salto entre los tags para asi
     * evitar que se empriman dos saltos entre tags
     * @var bool
     */
    public $htmlJump = FALSE;

    /**
     * Permite guardar la ultima x donde inicio un li
     */
    public $lastLiX = 0;

    /**
     * Permite crear una pila de tags para tener un mejor control de la estructura
     * que se muestra
     */
    public $htmlTagStack = [];

    /**
     * Indica que tipo de alineacion se usara cuando se muestra un texto html
     */
    public $haling = '';

    /**
     * La direccion en la que va a rotar el texto.
     * @var array
     */
    var $TextDirection;

    /**
     * Historico de los valores que toma la y en una pagina y en las bandas.
     * @var array
     */
    public $hp = array();

    /**
     * Indica si se debe dibujar una linea a través del texto.
     * @var boolean
     */
    public $linethrough = FALSE;


    /**
     * table properties
     */
    /**
     * Indica si se esta rendereando un td
     * @var bool
     */
    var $tdRender = FALSE;
    var $tdAlign = "L";
    var $tdValign = "C";
    var $tdBGColor = FALSE;

    /**
     * Permite establecer el tipo de rotacion a aplicar al texto
     *
     * @param integer $direction La posicion en la que se desea rotar, por defecto [Right].
     */
    function SetRotation($direction = 'Right')
    {
        $this->TextDirection = $direction;
    }

    /**
     * Permite cambiar la direccion al texto
     *
     * @param integer $x La posicion x.
     * @param integer $y La posicion y.
     * @param string $text El texto que se desea modificar.
     * @return string El texto formateado en la direccion deseada.
     */
    function SetTextDirection($x, $y, $txt)
    {
        switch ($this->TextDirection) {
            case "Left":
                $s = sprintf('BT %.2F %.2F %.2F %.2F %.2F %.2F Tm (%s) Tj ET', 0, 1, -1, 0, $x, $y, $this->_escape($txt));
                break;
            case "Right":
                $s = sprintf('BT %.2F %.2F %.2F %.2F %.2F %.2F Tm (%s) Tj ET', 0, -1, 1, 0, $x, $y, $this->_escape($txt));
                break;
            case "UpsideDown":
                $s = sprintf('BT %.2F %.2F %.2F %.2F %.2F %.2F Tm (%s) Tj ET', -1, 0, 0, -1, $x, $y, $this->_escape($txt));
                break;
            default:
                $s = sprintf('BT %.2F %.2F Td (%s) Tj ET', $x, $y, $this->_escape($txt));
                break;
        }
        return $s;
    }

    /**
     * Devuelve un string con el width pasado por parametro.
     *
     * @param string $s El texto a formatear.
     * @param float $width El width deseado para el texto.
     * @return string El texto formateado.
     */
    public function GetStringInWidth($s, $width)
    {
        // Get width of a string in the current font
        $cw = &$this->CurrentFont['cw'];
        $wmax = ($width - 2 * $this->cMargin) * 1000 / $this->FontSize;
        $w = 0;
        $l = strlen($s);
        $t = '';
        for ($i = 0; $i < $l; $i++) {
            $k = $s[$i];
            $w += $cw[$k];
            if ($w > $wmax) {
                break;
            } else {
                $t .= $s[$i];
            }
        }
        return $t;
    }


    /**
     * Modificado
     * {@inheritdoc}
     */
    function SetFont($family, $style = '', $size = 0)
    {
        // Select a font; size given in points
        if ($family == '')
            $family = $this->FontFamily;
        else
            $family = strtolower($family);
        $style = strtoupper($style);
        if (strpos($style, 'U') !== false) {
            $this->underline = true;
            $style = str_replace('U', '', $style);
        } else
            $this->underline = false;
        //@add
        if (strpos($style, 'D') !== false) {
            $this->linethrough = true;
            $style = str_replace('D', '', $style);
        } else {
            $this->linethrough = false;
        }
        if ($style == 'IB')
            $style = 'BI';
        if ($size == 0)
            $size = $this->FontSizePt;
        // Test if font is already selected
        if ($this->FontFamily == $family && $this->FontStyle == $style && $this->FontSizePt == $size)
            return;
        // Test if font is already loaded
        $fontkey = $family . $style;
        if (!isset($this->fonts[$fontkey])) {
            // Test if one of the core fonts
            if ($family == 'arial')
                $family = 'helvetica';
            if (in_array($family, $this->CoreFonts)) {
                if ($family == 'symbol' || $family == 'zapfdingbats')
                    $style = '';
                $fontkey = $family . $style;
                if (!isset($this->fonts[$fontkey]))
                    $this->AddFont($family, $style);
            } else
                $this->Error('Undefined font: ' . $family . ' ' . $style);
        }
        // Select it
        $this->FontFamily = $family;
        $this->FontStyle = $style;
        $this->FontSizePt = $size;
        $this->FontSize = $size / $this->k;
        $this->CurrentFont = &$this->fonts[$fontkey];
        if ($this->page > 0)
            $this->_out(sprintf('BT /F%d %.2F Tf ET', $this->CurrentFont['i'], $this->FontSizePt));
    }


    function MultiCell($w, $h, $txt, $border = 0, $halign = 'J', $valign = 'J', $fill = false, $break = false)
    {
        // Output text with automatic or explicit line breaks
        $cw = &$this->CurrentFont['cw'];
        if ($w == 0)
            $w = $this->w - $this->rMargin - $this->x;

        $wm = $w;
        if ($this->TextDirection == 'Left' || $this->TextDirection == 'Right') {
            $wm = $h;
        }

        $wmax = ($wm - 2 * $this->cMargin) * 1000 / $this->FontSize;
        $s = str_replace("\r", '', $txt);
        $nb = strlen($s);
        if ($nb > 0 && $s[$nb - 1] == "\n")
            $nb--;
        $b = 0;
        if ($border) {
            if ($border == 1) {
                $border = 'LTRB';
                $b = 'LRT';
                $b2 = 'LR';
            } else {
                $b2 = '';
                if (strpos($border, 'L') !== false)
                    $b2 .= 'L';
                if (strpos($border, 'R') !== false)
                    $b2 .= 'R';
                $b = (strpos($border, 'T') !== false) ? $b2 . 'T' : $b2;
            }
        }
        $sep = -1;
        $i = 0;
        $j = 0;
        $l = 0;
        $ns = 0;
        $nl = 1;
        while ($i < $nb) {
            // Get next character
            $c = $s[$i];
            if ($c == "\n") {
                // Explicit line break
                if ($this->ws > 0) {
                    $this->ws = 0;
                    $this->_out('0 Tw');
                }
                $this->Cell($w, $h, substr($s, $j, $i - $j), $b, 2, $halign, $valign, $fill);
                $i++;
                $sep = -1;
                $j = $i;
                $l = 0;
                $ns = 0;
                $nl++;
                if ($border && $nl == 2)
                    $b = $b2;
                continue;
            }
            if ($c == ' ') {
                $sep = $i;
                $ls = $l;
                $ns++;
            }
            $l += $cw[$c];
            if ($l > $wmax) {
                if($break){
                    break;
                }
                // Automatic line break
                if ($sep == -1) {
                    if ($i == $j)
                        $i++;
                    if ($this->ws > 0) {
                        $this->ws = 0;
                        $this->_out('0 Tw');
                    }
                    $this->Cell($w, $h, substr($s, $j, $i - $j), $b, 2, $halign, $valign, $fill);
                } else {
                    if ($halign == 'J') {
                        $this->ws = ($ns > 1) ? ($wmax - $ls) / 1000 * $this->FontSize / ($ns - 1) : 0;
                        $this->_out(sprintf('%.3F Tw', $this->ws * $this->k));
                    }
                    $this->Cell($w, $h, substr($s, $j, $sep - $j), $b, 2, $halign, $valign, $fill);
                    $i = $sep + 1;
                }

                $sep = -1;
                $j = $i;
                $l = 0;
                $ns = 0;
                $nl++;
                if ($border && $nl == 2)
                    $b = $b2;
            } else
                $i++;
        }
        // Last chunk
        if ($this->ws > 0) {
            $this->ws = 0;
            $this->_out('0 Tw');
        }
        if ($border && strpos($border, 'B') !== false)
            $b .= 'B';
        $this->Cell($w, $h, substr($s, $j, $i - $j), $b, 2, $halign, $valign, $fill);
        $this->x = $this->lMargin;
    }


    /**
     * Modificado
     * {@inheritdoc}
     */
    function Cell($w, $h = 0, $txt = '', $border = 0, $ln = 0, $halign = '', $valign = '', $fill = false, $link = '')
    {
        // Output a cell
        $k = $this->k;
        if ($this->y + $h > $this->PageBreakTrigger && !$this->InHeader && !$this->InFooter && $this->AcceptPageBreak()) {
            // Automatic page break
            $x = $this->x;
            $ws = $this->ws;
            if ($ws > 0) {
                $this->ws = 0;
                $this->_out('0 Tw');
            }
            $this->AddPage($this->CurOrientation, $this->CurPageSize);
            $this->x = $x;
            if ($ws > 0) {
                $this->ws = $ws;
                $this->_out(sprintf('%.3F Tw', $ws * $k));
            }
        }
        if ($w == 0)
            $w = $this->w - $this->rMargin - $this->x;
        $s = '';
        if ($fill || $border == 1) {
            if ($fill)
                $op = ($border == 1) ? 'B' : 'f';
            else
                $op = 'S';
            $s = sprintf('%.2F %.2F %.2F %.2F re %s ', $this->x * $k, ($this->h - $this->y) * $k, $w * $k, -$h * $k, $op);
        }
        if (is_string($border)) {
            $x = $this->x;
            $y = $this->y;
            if (strpos($border, 'L') !== false)
                $s .= sprintf('%.2F %.2F m %.2F %.2F l S ', $x * $k, ($this->h - $y) * $k, $x * $k, ($this->h - ($y + $h)) * $k);
            if (strpos($border, 'T') !== false)
                $s .= sprintf('%.2F %.2F m %.2F %.2F l S ', $x * $k, ($this->h - $y) * $k, ($x + $w) * $k, ($this->h - $y) * $k);
            if (strpos($border, 'R') !== false)
                $s .= sprintf('%.2F %.2F m %.2F %.2F l S ', ($x + $w) * $k, ($this->h - $y) * $k, ($x + $w) * $k, ($this->h - ($y + $h)) * $k);
            if (strpos($border, 'B') !== false)
                $s .= sprintf('%.2F %.2F m %.2F %.2F l S ', $x * $k, ($this->h - ($y + $h)) * $k, ($x + $w) * $k, ($this->h - ($y + $h)) * $k);
        }
        if ($txt !== '') {
            if ($halign == 'R')
                $dx = $w - $this->cMargin - $this->GetStringWidth($txt);
            elseif ($halign == 'C')
                $dx = ($w - $this->GetStringWidth($txt)) / 2;
            else
                $dx = $this->cMargin;

            if ($valign == 'T')
                $dy = ($h - .9 * $this->FontSize) / 2;
            elseif ($valign == 'B')
                $dy = -(($h - .9 * $this->FontSize) / 2);
            else {
                $dy = $this->cMargin;
            }

            if ($this->ColorFlag)
                $s .= 'q ' . $this->TextColor . ' ';

            $s .= $this->SetTextDirection(($this->x + $dx) * $k, (($this->h - ($this->y + .5 * $h + .3 * $this->FontSize)) * $k) + $dy, $txt);
            // $s .= sprintf('BT %.2F %.2F Td (%s) Tj ET', ($this->x + $dx) * $k, ($this->h - ($this->y + .5 * $h + .3 * $this->FontSize)) * $k, $txt);
            if ($this->underline)
                $s .= ' ' . $this->_dounderline($this->x + $dx, $this->y + .5 * $h + .3 * $this->FontSize, $txt);
            //@add
            if ($this->linethrough) {
                $s .= ' ' . $this->_dolinethroughw($this->x + $dx, $this->y + .5 * $h + .3 * $this->FontSize, $this->GetStringWidth($txt));
            }
            if ($this->ColorFlag)
                $s .= ' Q';
            if ($link)
                $this->Link($this->x + $dx, $this->y + .5 * $h - .5 * $this->FontSize, $this->GetStringWidth($txt), $this->FontSize, $link);
        }
        if ($s)
            $this->_out($s);
        $this->lasth = $h;
        if ($ln > 0) {
            // Go to next line
            $this->y += $h;
            if ($ln == 1)
                $this->x = $this->lMargin;
        } else
            $this->x += $w;
        $this->TextDirection = null;
    }

    /**
     * Dibuja una linea a traves de un texto.
     *
     * @param $x (int) Posicion x
     * @param $y (int) Posicion y
     * @param $w (int) Ancho de la linea.
     * @return string El formato de la linea para pdf.
     */
    protected function _dolinethroughw($x, $y, $w)
    {
        $linew = -$this->CurrentFont['ut'] / 1000 * $this->FontSizePt;
        return sprintf('%F %F %F %F re f', $x * $this->k, ((($this->h - $y) * $this->k) + $linew + ($this->FontSizePt / 3)), $w * $this->k, $linew);
    }

    /**
     * Modificado
     * {@inheritdoc}
     */
    public function AddPage($orientation = '', $size = '', $rotation = 0)
    {
        $name = $this->getState();

        if (array_key_exists($this->page + 1, $this->pages)) {
            $this->page++;
            $this->y = $this->hp[$this->PageNo()]['yi'];

            //resturamos las propiedades del componente, por si se han perdido.
            if ($this->rComponent instanceof TextField || $this->rComponent instanceof StaticText) {
                $this->rComponent->style();
            }
            $band = ($name == 'group') ? $this->activeGroup : $this->$name;
            foreach ($band->activeFrames as $i => $c) {
                $this->_out('#-' . $c->uuid() . '-#');
            }
        } else {
            //el ultimo valor que tomo la y antes del salto de pagina
            if (!isset($this->hp[$this->PageNo()])) {
                $this->hp[$this->PageNo()] = array();
            }
            $this->hp[$this->PageNo()]['yl'] = $this->GetY();

            //evaluamos los componentes que faltan antes de crear una nueva pagina
            /// @todo No implementado
            // $this->evaluationTime();

            parent::AddPage($orientation, $size, $rotation);

            if ($name) {
                $band = ($name == 'group') ? $this->activeGroup : $this->$name;
                if ($band->render == TRUE) {
                    if ((count($band->stretchComponent) > 0 || count($band->activeFrames) > 0)) {
                        foreach ($band->stretchComponent as $i => $c) {
                            $this->_out('#-' . $c->uuid() . '-#');
                        }
                        foreach ($band->activeFrames as $i => $c) {
                            $this->_out('#-' . $c->uuid() . '-#');
                        }
                    }
                } else {
                    //si el salto de pagina no es provocado por un componente
                    //damos reset a las variables de tipo Page, en caso en caso
                    //contrario la banda es quien dara reset a las variables de
                    //tipo Page.
                    $this->resetVariables('Page');
                }
            }
            //actualizamos el historicPage
            $ym = $this->property->pageHeight - $this->property->bottomMargin - ($this->pagefooter ? $this->pagefooter->height() : 0);
            $this->hp[$this->PageNo()]['yi'] = $this->GetY();
            $this->hp[$this->PageNo()]['ym'] = $ym;
        }
    }

    /**
     * Cambia el estilo de la linea.
     *
     * @param array $style Estilo de la line.
     */
    public function SetLineStyle($style)
    {
        extract($style);
        if (isset($width)) {
            $width_prev = $this->LineWidth;
            $this->SetLineWidth($width);
            $this->LineWidth = $width_prev;
        }
        if (isset($cap)) {
            $ca = array('butt' => 0, 'round' => 1, 'square' => 2);
            if (isset($ca[$cap]))
                $this->_out($ca[$cap] . ' J');
        }
        if (isset($join)) {
            $ja = array('miter' => 0, 'round' => 1, 'bevel' => 2);
            if (isset($ja[$join]))
                $this->_out($ja[$join] . ' j');
        }
        if (isset($dash)) {
            $dash_string = '';
            if ($dash) {
                if (preg_match('/^.+, /', $dash))
                    $tab = explode(', ', $dash);
                else
                    $tab = array($dash);
                $dash_string = '';
                foreach ($tab as $i => $v) {
                    if ($i > 0)
                        $dash_string .= ' ';
                    $dash_string .= sprintf('%.2f', $v);
                }
            }
            if (!isset($phase) || !$dash)
                $phase = 0;
            $this->_out(sprintf('[%s] %.2f d', $dash_string, $phase));
        }
        if (isset($color)) {
            list($r, $g, $b) = $color;
            $this->SetDrawColor($r, $g, $b);
        }
    }

    // Draws a line
    // Parameters:
    // - x1, y1: Start point
    // - x2, y2: End point
    // - style: Line style. Array like for SetLineStyle
    /**
     * Dibuja una linea.
     *
     * @param integer $x1 La x inicial.
     * @param integer $y1 La y inicial.
     * @param integer $x2 La x final.
     * @param integer $y2 La y final.
     * @param array $style El estilo de la linea. Opcional.
     */
    function Line($x1, $y1, $x2, $y2, $style = null)
    {
        if ($style)
            $this->SetLineStyle($style);
        parent::Line($x1, $y1, $x2, $y2);
        //@add actualizamos el valor de la y
        $this->y = $y2;
    }

    // Draws a rectangle
    // Parameters:
    // - x, y: Top left corner
    // - w, h: Width and height
    // - style: Style of rectangle (draw and/or fill: D, F, DF, FD)
    // - border_style: Border style of rectangle. Array with some of this index
    //   . all: Line style of all borders. Array like for SetLineStyle
    //   . L: Line style of left border. null (no border) or array like for SetLineStyle
    //   . T: Line style of top border. null (no border) or array like for SetLineStyle
    //   . R: Line style of right border. null (no border) or array like for SetLineStyle
    //   . B: Line style of bottom border. null (no border) or array like for SetLineStyle
    // - fill_color: Fill color. Array with components (red, green, blue)
    function Rect($x, $y, $w, $h, $style = '', $border_style = null, $fill_color = null)
    {
        if (!(false === strpos($style, 'F')) && $fill_color) {
            list($r, $g, $b) = $fill_color;
            $this->SetFillColor($r, $g, $b);
        }
        switch ($style) {
            case 'F':
                $border_style = null;
                parent::Rect($x, $y, $w, $h, $style);
                break;
            case 'DF':
            case 'FD':
                if (!$border_style || isset($border_style['all'])) {
                    if (isset($border_style['all'])) {
                        $this->SetLineStyle($border_style['all']);
                        $border_style = null;
                    }
                } else
                    $style = 'F';
                parent::Rect($x, $y, $w, $h, $style);
                break;
            default:
                if (!$border_style || isset($border_style['all'])) {
                    if (isset($border_style['all']) && $border_style['all']) {
                        $this->SetLineStyle($border_style['all']);
                        $border_style = null;
                    }
                    parent::Rect($x, $y, $w, $h, $style);
                }
                break;
        }
        if ($border_style) {
            if (isset($border_style['L']) && $border_style['L'])
                $this->Line($x, $y, $x, $y + $h, $border_style['L']);
            if (isset($border_style['T']) && $border_style['T'])
                $this->Line($x, $y, $x + $w, $y, $border_style['T']);
            if (isset($border_style['R']) && $border_style['R'])
                $this->Line($x + $w, $y, $x + $w, $y + $h, $border_style['R']);
            if (isset($border_style['B']) && $border_style['B'])
                $this->Line($x, $y + $h, $x + $w, $y + $h, $border_style['B']);
        }
        //@add actualizamos la posicion del puntero en las y
        $this->y = $y + $h;
    }

    // Draws a Bézier curve (the Bézier curve is tangent to the line between the control points at either end of the curve)
    // Parameters:
    // - x0, y0: Start point
    // - x1, y1: Control point 1
    // - x2, y2: Control point 2
    // - x3, y3: End point
    // - style: Style of rectangule (draw and/or fill: D, F, DF, FD)
    // - line_style: Line style for curve. Array like for SetLineStyle
    // - fill_color: Fill color. Array with components (red, green, blue)
    function Curve($x0, $y0, $x1, $y1, $x2, $y2, $x3, $y3, $style = '', $line_style = null, $fill_color = null)
    {
        if (!(false === strpos($style, 'F')) && $fill_color) {
            list($r, $g, $b) = $fill_color;
            $this->SetFillColor($r, $g, $b);
        }
        switch ($style) {
            case 'F':
                $op = 'f';
                $line_style = null;
                break;
            case 'FD':
            case 'DF':
                $op = 'B';
                break;
            default:
                $op = 'S';
                break;
        }
        if ($line_style)
            $this->SetLineStyle($line_style);

        $this->_Point($x0, $y0);
        $this->_Curve($x1, $y1, $x2, $y2, $x3, $y3);
        $this->_out($op);
    }

    // Draws an ellipse
    // Parameters:
    // - x0, y0: Center point
    // - rx, ry: Horizontal and vertical radius (if ry = 0, draws a circle)
    // - angle: Orientation angle (anti-clockwise)
    // - astart: Start angle
    // - afinish: Finish angle
    // - style: Style of ellipse (draw and/or fill: D, F, DF, FD, C (D + close))
    // - line_style: Line style for ellipse. Array like for SetLineStyle
    // - fill_color: Fill color. Array with components (red, green, blue)
    // - nSeg: Ellipse is made up of nSeg Bézier curves
    function Ellipse($x0, $y0, $rx, $ry = 0, $angle = 0, $astart = 0, $afinish = 360, $style = '', $line_style = null, $fill_color = null, $nSeg = 8)
    {
        if ($rx) {
            //@add consevamor intactos los valor enviados
            $zy0 = $y0;
            $zry = $ry;

            if (!(false === strpos($style, 'F')) && $fill_color) {
                list($r, $g, $b) = $fill_color;
                $this->SetFillColor($r, $g, $b);
            }
            switch ($style) {
                case 'F':
                    $op = 'f';
                    $line_style = null;
                    break;
                case 'FD':
                case 'DF':
                    $op = 'B';
                    break;
                case 'C':
                    $op = 's'; // small 's' means closing the path as well
                    break;
                default:
                    $op = 'S';
                    break;
            }
            if ($line_style)
                $this->SetLineStyle($line_style);
            if (!$ry)
                $ry = $rx;
            $rx *= $this->k;
            $ry *= $this->k;
            if ($nSeg < 2)
                $nSeg = 2;

            $astart = deg2rad((float)$astart);
            $afinish = deg2rad((float)$afinish);
            $totalAngle = $afinish - $astart;

            $dt = $totalAngle / $nSeg;
            $dtm = $dt / 3;

            $x0 *= $this->k;
            $y0 = ($this->h - $y0) * $this->k;
            if ($angle != 0) {
                $a = -deg2rad((float)$angle);
                $this->_out(sprintf('q %.2f %.2f %.2f %.2f %.2f %.2f cm', cos($a), -1 * sin($a), sin($a), cos($a), $x0, $y0));
                $x0 = 0;
                $y0 = 0;
            }

            $t1 = $astart;
            $a0 = $x0 + ($rx * cos($t1));
            $b0 = $y0 + ($ry * sin($t1));
            $c0 = -$rx * sin($t1);
            $d0 = $ry * cos($t1);
            $this->_Point($a0 / $this->k, $this->h - ($b0 / $this->k));
            for ($i = 1; $i <= $nSeg; $i++) {
                // Draw this bit of the total curve
                $t1 = ($i * $dt) + $astart;
                $a1 = $x0 + ($rx * cos($t1));
                $b1 = $y0 + ($ry * sin($t1));
                $c1 = -$rx * sin($t1);
                $d1 = $ry * cos($t1);
                $this->_Curve(($a0 + ($c0 * $dtm)) / $this->k, $this->h - (($b0 + ($d0 * $dtm)) / $this->k), ($a1 - ($c1 * $dtm)) / $this->k, $this->h - (($b1 - ($d1 * $dtm)) / $this->k), $a1 / $this->k, $this->h - ($b1 / $this->k));
                $a0 = $a1;
                $b0 = $b1;
                $c0 = $c1;
                $d0 = $d1;
            }
            $this->_out($op);
            if ($angle != 0)
                $this->_out('Q');

            //@add actualizamos el valor de la y
            $this->y = ($zy0 - $zry) + $zry * 2;
        }
    }

    // Draws a circle
    // Parameters:
    // - x0, y0: Center point
    // - r: Radius
    // - astart: Start angle
    // - afinish: Finish angle
    // - style: Style of circle (draw and/or fill) (D, F, DF, FD, C (D + close))
    // - line_style: Line style for circle. Array like for SetLineStyle
    // - fill_color: Fill color. Array with components (red, green, blue)
    // - nSeg: Ellipse is made up of nSeg Bézier curves
    function Circle($x0, $y0, $r, $astart = 0, $afinish = 360, $style = '', $line_style = null, $fill_color = null, $nSeg = 8)
    {
        $this->Ellipse($x0, $y0, $r, 0, 0, $astart, $afinish, $style, $line_style, $fill_color, $nSeg);
    }

    // Draws a polygon
    // Parameters:
    // - p: Points. Array with values x0, y0, x1, y1, ..., x(np-1), y(np - 1)
    // - style: Style of polygon (draw and/or fill) (D, F, DF, FD)
    // - line_style: Line style. Array with one of this index
    //   . all: Line style of all lines. Array like for SetLineStyle
    //   . 0..np-1: Line style of each line. Item is 0 (not line) or like for SetLineStyle
    // - fill_color: Fill color. Array with components (red, green, blue)
    function Polygon($p, $style = '', $line_style = null, $fill_color = null)
    {
        $np = count($p) / 2;
        if (!(false === strpos($style, 'F')) && $fill_color) {
            list($r, $g, $b) = $fill_color;
            $this->SetFillColor($r, $g, $b);
        }
        switch ($style) {
            case 'F':
                $line_style = null;
                $op = 'f';
                break;
            case 'FD':
            case 'DF':
                $op = 'B';
                break;
            default:
                $op = 'S';
                break;
        }
        $draw = true;
        if ($line_style)
            if (isset($line_style['all']))
                $this->SetLineStyle($line_style['all']);
            else { // 0 .. (np - 1), op = {B, S}
                $draw = false;
                if ('B' == $op) {
                    $op = 'f';
                    $this->_Point($p[0], $p[1]);
                    for ($i = 2; $i < ($np * 2); $i = $i + 2)
                        $this->_Line($p[$i], $p[$i + 1]);
                    $this->_Line($p[0], $p[1]);
                    $this->_out($op);
                }
                $p[$np * 2] = $p[0];
                $p[($np * 2) + 1] = $p[1];
                for ($i = 0; $i < $np; $i++)
                    if (!empty($line_style[$i]))
                        $this->Line($p[$i * 2], $p[($i * 2) + 1], $p[($i * 2) + 2], $p[($i * 2) + 3], $line_style[$i]);
            }

        if ($draw) {
            $this->_Point($p[0], $p[1]);
            for ($i = 2; $i < ($np * 2); $i = $i + 2)
                $this->_Line($p[$i], $p[$i + 1]);
            $this->_Line($p[0], $p[1]);
            $this->_out($op);
        }
    }

    // Draws a regular polygon
    // Parameters:
    // - x0, y0: Center point
    // - r: Radius of circumscribed circle
    // - ns: Number of sides
    // - angle: Orientation angle (anti-clockwise)
    // - circle: Draw circumscribed circle or not
    // - style: Style of polygon (draw and/or fill) (D, F, DF, FD)
    // - line_style: Line style. Array with one of this index
    //   . all: Line style of all lines. Array like for SetLineStyle
    //   . 0..ns-1: Line style of each line. Item is 0 (not line) or like for SetLineStyle
    // - fill_color: Fill color. Array with components (red, green, blue)
    // - circle_style: Style of circumscribed circle (draw and/or fill) (D, F, DF, FD) (if draw)
    // - circle_line_style: Line style for circumscribed circle. Array like for SetLineStyle (if draw)
    // - circle_fill_color: Fill color for circumscribed circle. Array with components (red, green, blue) (if draw fill circle)
    function RegularPolygon($x0, $y0, $r, $ns, $angle = 0, $circle = false, $style = '', $line_style = null, $fill_color = null, $circle_style = '', $circle_line_style = null, $circle_fill_color = null)
    {
        if ($ns < 3)
            $ns = 3;
        if ($circle)
            $this->Circle($x0, $y0, $r, 0, 360, $circle_style, $circle_line_style, $circle_fill_color);
        $p = null;
        for ($i = 0; $i < $ns; $i++) {
            $a = $angle + ($i * 360 / $ns);
            $a_rad = deg2rad((float)$a);
            $p[] = $x0 + ($r * sin($a_rad));
            $p[] = $y0 + ($r * cos($a_rad));
        }
        $this->Polygon($p, $style, $line_style, $fill_color);
    }

    // Draws a star polygon
    // Parameters:
    // - x0, y0: Center point
    // - r: Radius of circumscribed circle
    // - nv: Number of vertices
    // - ng: Number of gaps (ng % nv = 1 => regular polygon)
    // - angle: Orientation angle (anti-clockwise)
    // - circle: Draw circumscribed circle or not
    // - style: Style of polygon (draw and/or fill) (D, F, DF, FD)
    // - line_style: Line style. Array with one of this index
    //   . all: Line style of all lines. Array like for SetLineStyle
    //   . 0..n-1: Line style of each line. Item is 0 (not line) or like for SetLineStyle
    // - fill_color: Fill color. Array with components (red, green, blue)
    // - circle_style: Style of circumscribed circle (draw and/or fill) (D, F, DF, FD) (if draw)
    // - circle_line_style: Line style for circumscribed circle. Array like for SetLineStyle (if draw)
    // - circle_fill_color: Fill color for circumscribed circle. Array with components (red, green, blue) (if draw fill circle)
    function StarPolygon($x0, $y0, $r, $nv, $ng, $angle = 0, $circle = false, $style = '', $line_style = null, $fill_color = null, $circle_style = '', $circle_line_style = null, $circle_fill_color = null)
    {
        if ($nv < 2)
            $nv = 2;
        if ($circle)
            $this->Circle($x0, $y0, $r, 0, 360, $circle_style, $circle_line_style, $circle_fill_color);
        $p2 = null;
        $visited = null;
        for ($i = 0; $i < $nv; $i++) {
            $a = $angle + ($i * 360 / $nv);
            $a_rad = deg2rad((float)$a);
            $p2[] = $x0 + ($r * sin($a_rad));
            $p2[] = $y0 + ($r * cos($a_rad));
            $visited[] = false;
        }
        $p = null;
        $i = 0;
        do {
            $p[] = $p2[$i * 2];
            $p[] = $p2[($i * 2) + 1];
            $visited[$i] = true;
            $i += $ng;
            $i %= $nv;
        } while (!$visited[$i]);
        $this->Polygon($p, $style, $line_style, $fill_color);
    }

    // Draws a rounded rectangle
    // Parameters:
    // - x, y: Top left corner
    // - w, h: Width and height
    // - r: Radius of the rounded corners
    // - round_corner: Draws rounded corner or not. String with a 0 (not rounded i-corner) or 1 (rounded i-corner) in i-position. Positions are, in order and begin to 0: top left, top right, bottom right and bottom left
    // - style: Style of rectangle (draw and/or fill) (D, F, DF, FD)
    // - border_style: Border style of rectangle. Array like for SetLineStyle
    // - fill_color: Fill color. Array with components (red, green, blue)
    function RoundedRect($x, $y, $w, $h, $r, $round_corner = '1111', $style = '', $border_style = null, $fill_color = null)
    {
        if ('0000' == $round_corner) // Not rounded
            $this->Rect($x, $y, $w, $h, $style, $border_style, $fill_color);
        else { // Rounded
            if (!(false === strpos($style, 'F')) && $fill_color) {
                list($red, $g, $b) = $fill_color;
                $this->SetFillColor($red, $g, $b);
            }
            switch ($style) {
                case 'F':
                    $border_style = null;
                    $op = 'f';
                    break;
                case 'FD':
                case 'DF':
                    $op = 'B';
                    break;
                default:
                    $op = 'S';
                    break;
            }
            if ($border_style)
                $this->SetLineStyle($border_style);

            $MyArc = 4 / 3 * (sqrt(2) - 1);

            $this->_Point($x + $r, $y);
            $xc = $x + $w - $r;
            $yc = $y + $r;
            $this->_Line($xc, $y);
            if ($round_corner[0])
                $this->_Curve($xc + ($r * $MyArc), $yc - $r, $xc + $r, $yc - ($r * $MyArc), $xc + $r, $yc);
            else
                $this->_Line($x + $w, $y);

            $xc = $x + $w - $r;
            $yc = $y + $h - $r;
            $this->_Line($x + $w, $yc);

            if ($round_corner[1])
                $this->_Curve($xc + $r, $yc + ($r * $MyArc), $xc + ($r * $MyArc), $yc + $r, $xc, $yc + $r);
            else
                $this->_Line($x + $w, $y + $h);

            $xc = $x + $r;
            $yc = $y + $h - $r;
            $this->_Line($xc, $y + $h);
            if ($round_corner[2])
                $this->_Curve($xc - ($r * $MyArc), $yc + $r, $xc - $r, $yc + ($r * $MyArc), $xc - $r, $yc);
            else
                $this->_Line($x, $y + $h);

            $xc = $x + $r;
            $yc = $y + $r;
            $this->_Line($x, $yc);
            if ($round_corner[3])
                $this->_Curve($xc - $r, $yc - ($r * $MyArc), $xc - ($r * $MyArc), $yc - $r, $xc, $yc - $r);
            else {
                $this->_Line($x, $y);
                $this->_Line($x + $r, $y);
            }
            $this->_out($op);
        }
        //@add actualizamos la posicion del puntero en las y
        $this->y = $y + $h;
    }

    /* PRIVATE METHODS */

    // Sets a draw point
    // Parameters:
    // - x, y: Point
    function _Point($x, $y)
    {
        $this->_out(sprintf('%.2f %.2f m', $x * $this->k, ($this->h - $y) * $this->k));
    }

    // Draws a line from last draw point
    // Parameters:
    // - x, y: End point
    function _Line($x, $y)
    {
        $this->_out(sprintf('%.2f %.2f l', $x * $this->k, ($this->h - $y) * $this->k));
    }

    // Draws a Bézier curve from last draw point
    // Parameters:
    // - x1, y1: Control point 1
    // - x2, y2: Control point 2
    // - x3, y3: End point
    function _Curve($x1, $y1, $x2, $y2, $x3, $y3)
    {
        $this->_out(sprintf('%.2f %.2f %.2f %.2f %.2f %.2f c', $x1 * $this->k, ($this->h - $y1) * $this->k, $x2 * $this->k, ($this->h - $y2) * $this->k, $x3 * $this->k, ($this->h - $y3) * $this->k));
    }

    var $B;
    var $I;
    var $U;
    var $HREF;
    var $fontList;
    var $issetfont;
    var $issetcolor;

    function PDF($orientation = 'P', $unit = 'mm', $format = 'A4')
    {
        //Call parent constructor
        parent::__construct($orientation, $unit, $format);
        //Initialization
        $this->B = 0;
        $this->I = 0;
        $this->U = 0;
        $this->HREF = '';
        $this->fontlist = array("arial", "times", "courier", "helvetica", "symbol");
        $this->issetfont = false;
        $this->issetcolor = false;


    }

    public function startRecord($uuid)
    {
        $this->_outExtended("#RECORD-$uuid-RECORD#");
    }

    public function endRecord($uuid)
    {
        $this->_outExtended("#RECORD-$uuid-RECORD#");
        $buffer = &$this->pages[$this->page];
        $chunks = explode("#RECORD-$uuid-RECORD#", $buffer);
        if(count($chunks) == 3){
            $object = $chunks[1];
            $buffer = str_replace($object, '', $buffer);
            $buffer = str_replace("#RECORD-$uuid-RECORD#", '', $buffer);
            $buffer = str_replace("#-$uuid-#", $object, $buffer);
        }
    }

    /*
    |--------------------------------------------------------------------------
    | HTML Parser
    |--------------------------------------------------------------------------
    |
    | Las siguientes funciones permiten introducir texto html en un pdf
    | actualmente estan en desarrollo por lo que el resultado puede ser
    | inestable.
    |
    */

    /**
     * Permite escribir texto html en un pdf
     *
     * @param $width
     * @param $height
     * @param $html
     * @param $border
     * @param $haling
     * @param $valing
     * @param $fill
     */
    function writeHtmlCell($width, $height, $html, $border, $haling, $valing, $fill)
    {
        $rm = $this->rMargin;
        $lm = $this->lMargin;
        $this->SetRightMargin($this->w - $this->GetX() - $width);

        $this->SetLeftMargin($this->GetX());
        /**
         * Limpiamos los estilos
         */
        $this->SetFont('');
        $this->SetLineStyle(['color' => [0, 0, 0]]);

        $this->writeHTML($width, $height, $html, $border, $haling, $valing, $fill);
        $this->SetRightMargin($rm);
        $this->SetLeftMargin($lm);
    }

    /**
     * Permite codificar cada tag html a la salida esperado por un pdf
     *
     * @param $width
     * @param $height
     * @param $html
     * @param $border
     * @param $haling
     * @param $valing
     * @param $fill
     */
    function writeHTML($width, $height, $html, $border, $haling, $valing, $fill)
    {
        $html = strip_tags($html, "<center><ul><ol><li><span><div><b><u><i><a><img><p><strong><em><font><br><blockquote><hr><td><tr><table><tbody><thead>"); //remove all unsupported tags
        $html = str_replace("\n", '', $html); //replace carriage returns by spaces
        $html = str_replace("\r", '', $html); //replace carriage returns by spaces
        $html = str_replace("\t", '', $html); //replace carriage returns by spaces
        $html = str_replace("&nbsp;", ' ', $html); //replace html spaces

        $html = preg_split('/<(.*)>/U', $html, -1, PREG_SPLIT_DELIM_CAPTURE); //explodes the string
        foreach ($html as $index => $line) {
            if ($index % 2 == 0) {
                //Text
                if (trim($line) == "") {
                    continue;
                }
                if ($this->HREF) {
                    $this->PutLink($this->HREF, $line);
                } elseif ($this->tdRender) {
                    $index = $this->tagParent('TABLE');
                    if (is_int($index)) {
                        $parentTable = $this->htmlTagStack[$index];
                        $this->Cell($parentTable['tdwidth'], $parentTable['tdheigth'], $line, $parentTable['tbborder'], '', $this->tdAlign, $this->tdValign, $this->tdBGColor);
                    }
                    $this->tdRender = FALSE;
                } else {
                    $this->htmlJump = FALSE;
                    $this->writeTo($height, stripslashes(txtentities($line)));
                }

                /**
                 * verifica y actualiza el crecimiento de los datos rendereados
                 * facilitando el calculo de la altura en las proximas celdas a dibujar
                 */
                $this->storeGrowInRowTable();
            } else {
                //Tag
                if ($line[0] == '/') {
                    $this->closeTag(strtoupper(substr($line, 1)));
                } else {
                    //Extract attributes
                    $a2 = explode(' ', $line);
                    $tag = strtoupper(array_shift($a2));
                    $attr = [];
                    foreach ($a2 as $v) {
                        if (preg_match('/^([^=]*)=["\']?([^"\']*)["\']?$/', $v, $a3)) {
                            $attr[strtoupper($a3[1])] = $a3[2];
                        }
                    }
                    $this->openTag($tag, $attr);
                }
            }
        }
        /**
         * No se envio html sino un texto plano, por lo que
         * imprimimos el salto de linea, ademas verificamos que no
         * este vacia la linea de texto
         */
        if (count($html) && $line != "") {
            $this->jumpHtmlLine();
        }
    }

    /**
     * Permite escibir contenido en modo fluido, sin saltos de lineas
     *
     * @param $h
     * @param $txt
     * @param string $link
     */
    function writeTo($h, $txt, $link = '')
    {
        // Output text in flowing mode
        $currentWord = &$this->CurrentFont['cw'];
        $width = $this->w - $this->rMargin - $this->x;
        $maxWidth = ($width - 2 * $this->cMargin) * 1000 / $this->FontSize;
        $text = str_replace("\r", '', $txt);
        $totalCharacters = strlen($text);
        $lineBreak = -1;
        $index = 0;
        $initialIndexChunk = 0;
        $line = 0;
        $lineNumber = 1;
        while ($index < $totalCharacters) {
            // Get next character
            $character = $text[$index];
            if ($character == "\n") {
                // Explicit line break
                $this->Cell($width, $h, substr($text, $initialIndexChunk, $index - $initialIndexChunk), 0, 2, '', '', 0, $link);
                $index++;
                $lineBreak = -1;
                $initialIndexChunk = $index;
                $line = 0;
                if ($lineNumber == 1) {
                    $this->x = $this->lMargin;
                    $width = $this->w - $this->rMargin - $this->x;
                    $maxWidth = ($width - 2 * $this->cMargin) * 1000 / $this->FontSize;
                }
                $lineNumber++;
                continue;
            }

            if ($character == ' ') {
                $lineBreak = $index;
            }

            $line += $currentWord[$character];
            if ($line > $maxWidth) {
                // Automatic line break
                if ($lineBreak == -1) {
                    if ($this->x > $this->lMargin) {
                        // Move to next line
                        $this->x = $this->lMargin;
                        $this->y += $h;
                        $width = $this->w - $this->rMargin - $this->x;
                        $maxWidth = ($width - 2 * $this->cMargin) * 1000 / $this->FontSize;
                        $index++;
                        $lineNumber++;
                        continue;
                    }

                    if ($index == $initialIndexChunk) {
                        $index++;
                    }

                    $this->Cell($width, $h, substr($text, $initialIndexChunk, $index - $initialIndexChunk), 0, 2, $this->haling, '', 0, $link);
                } else {
                    $this->Cell($width, $h, substr($text, $initialIndexChunk, $lineBreak - $initialIndexChunk), 0, 2, $this->haling, '', 0, $link);
                    $index = $lineBreak + 1;
                }

                $lineBreak = -1;
                $initialIndexChunk = $index;
                $line = 0;
                if ($lineNumber == 1) {
                    $this->x = $this->lMargin;
                    $width = $this->w - $this->rMargin - $this->x;
                    $maxWidth = ($width - 2 * $this->cMargin) * 1000 / $this->FontSize;
                }
                $lineNumber++;
            } else {
                $index++;
            }
        }
        // Last chunk
        if ($index != $initialIndexChunk) {
            $this->Cell($line / 1000 * $this->FontSize, $h, substr($text, $initialIndexChunk), 0, 0, $this->haling, '', 0, $link);
        }
    }

    /**
     * Permite controlar la apertura de etiquetas html
     * @param string $tag La etiqueta html ej. div, span, p etc.
     * @param array $attr Un arreglo de atributos presentes en las etiquetas
     */
    function openTag($tag, $attr)
    {
        $tagMetadata = ['tag' => $tag];

        switch ($tag) {
            /**
             * table
             */
            case 'TABLE':
                $tbBorder = 1;
                if (isset($attr['BORDER'])) {
                    $tbBorder = $attr['BORDER'];
                }

                $tagMetadata['initX'] = $this->GetX();
                $tagMetadata['initY'] = $this->GetY();
                $tagMetadata['lastY'] = $this->GetY();
                $tagMetadata['expand'] = $this->GetX();
                $tagMetadata['tbborder'] = $tbBorder;
                $tagMetadata['tdwidth'] = 0;
                $tagMetadata['tdheigth'] = 0;
                $tagMetadata['rowGrow'] = 0;
                $tagMetadata['height'] = 0;

                break;
            case 'TR':
                $index = $this->tagParent('TABLE');
                if (is_int($index)) {
                    $parentTable = &$this->htmlTagStack[$index];
                    $parentTable['initY'] = $this->GetY();
                    $parentTable['lastY'] = $this->GetY();
                    $parentTable['rowGrow'] = 0;
                    $parentTable['expand'] = $parentTable['initX'];
                }
                break;
            case 'TD':

                $index = $this->tagParent('TABLE');
                if (!is_int($index)) {
                    break;
                }

                $parentTable = &$this->htmlTagStack[$index];

                $tdwidth = 40;
                if (isset($attr['WIDTH'])) {
                    $tdwidth = $attr['WIDTH'];
                }
                $parentTable['tdwidth'] = $tdwidth;
                /**
                 * La (x) donde inicia la celda es equivalente
                 * a la expancion que ha tenido la tabla en esta fila
                 */
                $tagMetadata['initX'] = $parentTable['expand'];
                /**
                 * Guardamos el ancho de la celda para calcular
                 * la proxima expancion
                 */
                $tagMetadata['width'] = $parentTable['tdwidth'];

                /**
                 * Le asignamos un height por defecto
                 * para los casos en que no se le defina ninguno
                 */
                $tdheigth = 30;
                /**
                 * Si se ha definido el height
                 * cambiamos al del usuario
                 */
                if (isset($attr['HEIGHT'])) {
                    $tdheigth = $attr['HEIGHT'];
                }
                $parentTable['tdheigth'] = $tdheigth;
                /**
                 * Si la fila no tiene nungun crecimiento le asignamos
                 * el height actual porque es la primera celda en mostrarse
                 */
                if ($parentTable['rowGrow'] == 0) {
                    $parentTable['rowGrow'] = $parentTable['tdheigth'];
                } /**
                 * Si ya existe crecimiento y el height del
                 * td es menor que el mayor crecimiento que ha
                 * existido en la fila se actualiza el height del TD
                 */
                else if ($parentTable['tdheigth'] < $parentTable['rowGrow']) {
                    $parentTable['tdheigth'] = $parentTable['rowGrow'];
                }

                /**
                 * Posicionamos el cursor de dibujo en las coordenadas
                 * donde comienza la celda
                 */
                $this->SetXY($parentTable['expand'], $parentTable['initY']);

                $this->tdAlign = 'L';
                if (isset($attr['ALIGN'])) {
                    $align = $attr['ALIGN'];
                    if ($align == 'LEFT') {
                        $this->tdAlign = 'L';
                    } elseif ($align == 'CENTER') {
                        $this->tdAlign = 'C';
                    } elseif ($align == 'RIGHT') {
                        $this->tdAlign = 'R';
                    }
                }

                $this->tdBGColor = false;
                if (isset($attr['BGCOLOR'])) {
                    $backgroundColor = $this->hex2dec($attr['BGCOLOR']);
                    $this->SetFillColor($backgroundColor['R'], $backgroundColor['G'], $backgroundColor['B']);
                    $this->tdBGColor = true;
                }

                $this->tdRender = TRUE;
                break;

            case 'HR':
                $Width = $this->w - $this->lMargin - $this->rMargin;
                if (!empty($attr['WIDTH'])) {
                    $Width = $attr['WIDTH'];
                }

                $x = $this->GetX();
                $y = $this->GetY();
                $this->SetLineWidth(0.2);
                $this->Line($x, $y, $x + $Width, $y);
                $this->SetLineWidth(0.2);
                $this->Ln(1);
                break;
            /**
             * general html
             */
            case 'STRONG':
                $this->SetStyle('B', true);
                break;
            case 'EM':
                $this->SetStyle('I', true);
                break;
            case 'B':
            case 'I':
            case 'U':
                $this->SetStyle($tag, true);
                break;
            case 'A':
                $this->HREF = $attr['HREF'];
                break;
            case 'IMG':
                if (isset($attr['SRC']) and (isset($attr['WIDTH']) or isset($attr['HEIGHT']))) {
                    if (!isset($attr['WIDTH'])) {
                        $attr['WIDTH'] = 0;
                    }
                    if (!isset($attr['HEIGHT'])) {
                        $attr['HEIGHT'] = 0;
                    }
                    $this->Image($attr['SRC'], $this->GetX(), $this->GetY(), px2mm($attr['WIDTH']), px2mm($attr['HEIGHT']));
                }
                break;
            case 'BLOCKQUOTE':
            case 'BR':
                $this->jumpHtmlLine();
                break;
            case 'UL':
            case 'OL':
                $tagMetadata['count'] = 0;
                $this->jumpHtmlLine();
                break;
            case 'LI':
                if (!$this->lastLiX) {
                    $this->lastLiX = $this->GetX() + 15;
                    $this->SetX($this->lastLiX);
                } else {
                    $this->SetX($this->lastLiX);
                }

                $bullet = chr(149);
                $index = $this->tagParent('OL');
                if (is_int($index)) {
                    $this->htmlTagStack[$index] ['count']++;
                    $bullet = $this->htmlTagStack[$index] ['count'] . ".";
                }

                $this->writeTo(18, $bullet . ' ');
                break;
            case 'FONT':
                if (isset($attr['COLOR']) and $attr['COLOR'] != '') {
                    $backgroundColor = $this->hex2dec($attr['COLOR']);
                    $this->SetTextColor($backgroundColor['R'], $backgroundColor['G'], $backgroundColor['B']);
                    $this->issetcolor = true;
                }
                if (isset($attr['FACE']) and in_array(strtolower($attr['FACE']), $this->fontlist)) {
                    $this->SetFont(strtolower($attr['FACE']));
                    $this->issetfont = true;
                }
                break;
        }

        $this->htmlTagStack [] = $tagMetadata;
    }

    /**
     * Permite cerrar controlar el cierre de las etiquetas html
     *
     * @param string $tag La etiqueta html ej. div, span, p etc.
     */
    function closeTag($tag)
    {

        /**
         * extraemos el tag que cerro
         */
        $tagMetadata = array_pop($this->htmlTagStack);

        //Closing tag
        if ($tag == 'STRONG') {
            $tag = 'B';
        }
        if ($tag == 'EM') {
            $tag = 'I';
        }

        switch ($tag) {
            /**
             * table
             */
            case 'TABLE':
                $this->jumpHtmlLine();

                $index = $this->tagParent('TABLE');
                if (is_int($index)) {
                    $parentTable = &$this->htmlTagStack[$index];
                    $parentTable['rowGrow'] = $tagMetadata['height'];
                }
                break;
            case 'TR':

                $index = $this->tagParent('TABLE');
                if (is_int($index)) {
                    $parentTable = &$this->htmlTagStack[$index];
                    $parentTable['height'] += $parentTable['rowGrow'];
                    $parentTable['expand'] = $parentTable['initX'];
                    $this->y += $parentTable['rowGrow'];
                }
                break;
            case 'TD':
                $this->tdAlign = "L";
                $this->tdValign = "C";
                $this->tdBGColor = false;

                $index = $this->tagParent('TABLE');
                if (!is_int($index)) {
                    break;
                }
                $parentTable = &$this->htmlTagStack[$index];
                $parentTable['tdwidth'] = 0;
                $parentTable['tdheigth'] = 0;
                $parentTable['expand'] = $tagMetadata['initX'] + $tagMetadata['width'];
                break;
            /**
             * general tag
             */
            case 'B':
            case 'I':
            case 'U':
                $this->SetStyle($tag, false);
                break;
            case 'P':
            case 'LI':
                $this->jumpHtmlLine();
                break;
            case 'A':
                $this->HREF = '';
                break;
            case 'UL':
            case 'OL':
                $this->lastLiX = 0;
                break;
            case 'FONT':
                if ($this->issetcolor == true) {
                    $this->SetTextColor(0);
                }
                if ($this->issetfont) {
                    $this->SetFont('arial');
                    $this->issetfont = false;
                }
                break;
        }
    }

    /**
     * Permite saber si un tag se encuentra dentro del
     * tag pasado por parametro.
     *
     * @param string $tag El tag que se desea buscar
     * @return bool|int Devuelve false si no pertenece o el indice en el $htmlTagStack
     */
    public function tagParent($tag)
    {
        $stack = $this->htmlTagStack;
        $index = count($stack);
        $exist = FALSE;
        while ($row = array_pop($stack)) {
            $index--;
            if ($row['tag'] == $tag) {
                $exist = TRUE;
                break;
            }
        }
        return $exist ? $index : $exist;
    }

    /**
     * Comprueba que el elemento rendereado pertenezca a una tabla
     * si es asi entonces actualiza el crecimiento de la fila para que
     * la proxima celda sea del mismo tamaño
     */
    public function storeGrowInRowTable()
    {
        $index = $this->tagParent('TABLE');

        if (is_int($index)) {
            $parentTable = &$this->htmlTagStack[$index];

            $grow = $this->GetY() - $parentTable['initY'];
            /**
             * Si el crecimiento es mayor que el ultimo que
             * almaceno lo actualizamos
             */
            if ($grow > $parentTable['rowGrow']) {
                $parentTable['rowGrow'] = $grow;
                $parentTable['lastY'] = $this->GetY();
            }
        }
    }

    /**
     * Genera un salto de linea y lo notifica a htmlJump
     *
     * @param int $h La altura que se desea saltar por defecto es igual a 30
     */
    public function jumpHtmlLine($h = 30)
    {
        if (!$this->htmlJump) {
            $this->htmlJump = TRUE;
            $this->Ln($h);
        }
    }

    function SetStyle($tag, $enable)
    {
        //Modify style and select corresponding font
        $this->$tag += ($enable ? 1 : -1);
        $style = '';
        foreach (array('B', 'I', 'U') as $s)
            if ($this->$s > 0)
                $style .= $s;
        $this->SetFont('', $style);
    }

    function PutLink($URL, $txt)
    {
        //Put a hyperlink
        $this->SetTextColor(0, 0, 255);
        $this->SetStyle('U', true);
        $this->writeTo(10, $txt, $URL);
        $this->SetStyle('U', false);
        $this->SetTextColor(0);
    }

    /**
     * Formatea un color en exadecimal a decimal, devolviendolo
     * en el formato [R,G,B]
     *
     * @param string $color El color en exadecimal (e.g. #3FE5AA)
     * @return array Un arreglo con los colores asociado en el siguiente formato (e.g ['R'=>12, 'G'=> 45, 'B'=>'67])
     */
    function hex2dec($color = "#000000")
    {
        return [
            'R' => hexdec(substr($color, 1, 2)),
            'G' => hexdec(substr($color, 3, 2)),
            'B' => hexdec(substr($color, 5, 2))
        ];
    }
}

//conversion pixel -> millimeter at 72 dpi
function px2mm($px)
{
    return $px * 25.4 / 72;
}

function txtentities($html)
{
    $trans = get_html_translation_table(HTML_ENTITIES);
    $trans = array_flip($trans);
    return strtr($html, $trans);
}
