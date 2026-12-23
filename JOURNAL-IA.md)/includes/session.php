<?php

/**
 * Démarre la session PHP si elle n'est pas déjà active.
 *
 * @return void
 */
function demarrerSession(): void
{
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
}
