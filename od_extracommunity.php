<?php
if (!defined('_PS_VERSION_')) {
    exit;
}

class Od_Extracommunity extends Module
{
    public function __construct()
    {
        $this->name = 'od_extracommunity';
        $this->tab = 'front_office_features';
        $this->version = '1.0.0';
        $this->author = 'Lucas Méndez García';
        $this->need_instance = 0;
        $this->ps_versions_compliancy = [
            'min' => '8.1.7',
            'max' => '8.1.7'
        ];
        $this->bootstrap = true;
        parent::__construct();
        $this->displayName = $this->trans('Extracommunity', [], 'Modules.Odextracommunity.Admin');
        $this->description = $this->trans('Displays a warning to international customers about the need for ID/Passport numbers.', [], 'Modules.Odextracommunity.Admin');
    }

    public function install(): bool
    {
        if (!parent::install() ||
            !$this->registerHook('displayBeforeCarrier') ||
            !$this->registerHook('displayPaymentTop') ||
            !$this->registerHook('displayOrderConfirmation')
        ) {
            return false;
        }

        // Forzamos la posición 1 en el bloque de envíos, para que aparezca encima del mensaje de la Dana
        $this->updatePosition((int)Hook::getIdByName('displayBeforeCarrier'), 0, 1); 

        return true;
    }

    public function uninstall(): bool
    {
        return parent::uninstall();
    }

    public function isUsingNewTranslationSystem(): bool
    {
        return true;
    }

    /**
     * Processes and returns the template content for the warning message.
     * This method centralizes the rendering logic to be reused across different hooks.
     *
     * @return string The rendered HTML from the Smarty template.
     */
    private function getWarningContent()
    {
        return $this->display(__FILE__, 'views/templates/hook/display_message.tpl');
    }

    public function hookDisplayBeforeCarrier($params) { return $this->getWarningContent(); }
    public function hookDisplayPaymentTop($params) { return $this->getWarningContent(); }
    public function hookDisplayOrderConfirmation($params) { return $this->getWarningContent(); }

}