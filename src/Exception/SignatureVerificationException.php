<?php

declare(strict_types=1);

namespace Platmia\Exception;

/**
 * Un webhook cuya firma falta, no coincide o es demasiado antigua.
 */
class SignatureVerificationException extends PlatmiaException
{
}
