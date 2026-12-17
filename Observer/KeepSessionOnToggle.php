<?php
declare(strict_types=1);

namespace GDMexico\TwoFactorToggle\Observer;

use Magento\Framework\Event\Observer;
use Magento\Framework\Event\ObserverInterface;
use Magento\TwoFactorAuth\Api\TfaSessionInterface;

/**
 * After saving the toggle, mark the current admin session as 2FA-verified so the
 * user who changed the setting is not redirected to the 2FA configuration page.
 */
class KeepSessionOnToggle implements ObserverInterface
{
    /** @var TfaSessionInterface */
    private $tfaSession;

    public function __construct(TfaSessionInterface $tfaSession)
    {
        $this->tfaSession = $tfaSession;
    }

    public function execute(Observer $observer): void
    {
        $this->tfaSession->grantAccess();
    }
}
