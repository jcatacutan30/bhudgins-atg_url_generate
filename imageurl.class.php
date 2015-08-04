<?php
class ImageURL
{
    // Images
    public $FamilyURL = '';
    public $VariationURL = '';
    public $MainImages = array();
    
    public $Error = '';
    
    // Settings
    private static $ProductImages = array(
        'HC' => 1,
        'HY' => 3,
        'RB' => 2,
        'TP' => 2,
        'FD' => 3
    );
    
    // Main Entry Point
    public function __construct($sku)
    {
        // Check Custom Label Class
        if (!file_exists(dirname(__FILE__) . '/HeadCaseCustomLabel.class.php'))
            return $this->setError('Cannot find HeadCaseCustomLabel.class.php');
        require_once(dirname(__FILE__) . '/HeadCaseCustomLabel.class.php');
        
        // Read Custom Label
        try {
            $cl = new HeadCaseCustomLabel($sku);
            if ($cl->isVariation())
                return $this->setError('Cannot generate image urls for variation label');
            
            $family = $cl->familyCode();
            $design = $cl->designCode();
            $product = $cl->productCode();
            $color = $cl->productColor();
            $unit = $cl->unitCode();
            
            if ($product == 'BC')
                $product = 'HC';
        }
        catch(Exception $e) {
            return $this->setError($e->getMessage());
        }
        
        // Generate Image URLs
        
        // Family
        $this->FamilyURL = 'http://elcellonline.com/atg/' . $family . '/' . $product . '-' . $color . '-' . $unit . '-1.jpg';
        
        // Variation
        $this->VariationURL = 'http://elcellonline.com/atg/' . $family . '/' . $product . '-' . $color . '-' . $unit . '-2.jpg';
        
        // Main Images
        for ($i = 1; $i <= self::$ProductImages[$product]; $i++)
            $this->MainImages[] = 'http://elcellonline.com/atg/' . $family . '/' . $design . '/' . $product . '-' . $color . '-' . $unit . '-' . $i . '.jpg';
    }
    
    private function setError($error)
    {
        $this->FamilyURL = '';
        $this->VariationURL = '';
        $this->MainImages = array();
        
        $this->Error = $error;
        
        return;
    }
}