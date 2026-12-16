<?php
declare(strict_types=1);

namespace GDMexico\TwoFactorToggle\Plugin;

use GDMexico\TwoFactorToggle\Model\Config;
use Magento\Framework\Event\Observer;
use Magento\TwoFactorAuth\Observer\ControllerActionPredispatch;

/**
 * Skips the 2FA redirect when the feature is switched off in the admin config.
 */
class SkipTwoFactorWhenDisabled
{
    /** @var Config */
    private $config;

    public function __construct(Config $config)
    {
        $this->config = $config;
    }

    /**
     * @param ControllerActionPredispatch $subject
     * @param callable $proceed
     * @param Observer $observer
     * @return mixed
     */
    public function aroundExecute(ControllerActionPredispatch $subject, callable $proceed, Observer $observer)
    {
        if (!$this->config->isEnabled()) {
            return null;
        }
        return $proceed($observer);
    }
}
