<?php

namespace Kysqrpdf;

use setasign\Fpdi\Fpdi as BaseFpdi;

/**
 * FPDI sınıfına alpha (şeffaflık) desteği ekler
 */
class Fpdi extends BaseFpdi
{
    /**
     * Mevcut alpha değerlerini saklar
     */
    protected $extgstates = [];

    /**
     * Alpha (şeffaflık) değerini ayarlar
     *
     * @param float $alpha 0-1 arası değer (0 = tamamen şeffaf, 1 = tamamen opak)
     * @param string $bm Karışım modu
     * @return void
     */
    public function SetAlpha(float $alpha, string $bm = 'Normal'): void
    {
        // Graphic state oluştur
        $gs = $this->AddExtGState(['ca' => $alpha, 'CA' => $alpha, 'BM' => '/' . $bm]);
        $this->SetExtGState($gs);
    }

    /**
     * Extended Graphic State ekler
     *
     * @param array $parms Parametreler
     * @return int State numarası
     */
    protected function AddExtGState(array $parms): int
    {
        $n = count($this->extgstates) + 1;
        $this->extgstates[$n] = ['parms' => $parms];
        return $n;
    }

    /**
     * Extended Graphic State'i uygular
     *
     * @param int $gs State numarası
     * @return void
     */
    protected function SetExtGState(int $gs): void
    {
        $this->_out(sprintf('/GS%d gs', $gs));
    }

    /**
     * PDF çıktısını oluşturur
     *
     * @return void
     */
    protected function _enddoc(): void
    {
        if (!empty($this->extgstates) && count($this->extgstates) > 0) {
            $this->_putextgstates();
        }
        parent::_enddoc();
    }

    /**
     * Extended Graphic State'leri PDF'e yazar
     *
     * @return void
     */
    protected function _putextgstates(): void
    {
        foreach ($this->extgstates as $i => $eg) {
            $this->extgstates[$i]['n'] = $this->_newobj();
            $this->_put('<</Type /ExtGState');
            foreach ($eg['parms'] as $k => $v) {
                $this->_put('/' . $k . ' ' . $v);
            }
            $this->_put('>>');
            $this->_put('endobj');
        }
    }

    /**
     * Kaynakları (resources) PDF'e yazar
     *
     * @return void
     */
    protected function _putresources(): void
    {
        $this->_putextgstates();
        parent::_putresources();
    }

    /**
     * Kaynak sözlüğünü oluşturur
     *
     * @return void
     */
    protected function _putresourcedict(): void
    {
        parent::_putresourcedict();
        $this->_put('/ExtGState <<');
        foreach ($this->extgstates as $k => $eg) {
            $this->_put('/GS' . $k . ' ' . $eg['n'] . ' 0 R');
        }
        $this->_put('>>');
    }
}
