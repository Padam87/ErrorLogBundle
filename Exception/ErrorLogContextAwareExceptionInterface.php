<?php

namespace Padam87\ErrorLogBundle\Exception;

/**
 * Exceptions implementing this have their context persisted with the error log entry.
 */
interface ErrorLogContextAwareExceptionInterface extends \Throwable
{
    /**
     * Must be JSON encodable, and valid UTF-8: the error log drops entries it can't persist.
     */
    public function getErrorLogContext(): array;
}
