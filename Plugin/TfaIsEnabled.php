<?php
declare(strict_types=1);

namespace GDMexico\TwoFactorToggle\Plugin;

use GDMexico\TwoFactorToggle\Model\Config;
use Magento\TwoFactorAuth\Model\Tfa;

class TfaIsEnabled
{
    /** @var Config */
    private $config;

    public function __construct(Config $config)
    {
        $this->config = $config;
    }

    public function afterIsEnabled(Tfa $subject, bool $result): bool
    {
        return $result && $this->config->isEnabled();
    }
}
