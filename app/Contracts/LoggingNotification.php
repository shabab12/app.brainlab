<?php

namespace App\Contracts;

interface LoggingNotification
{
    /**
     * @param  mixed  $notifiable
     * @return array
     */
    public function toLog($notifiable): array;
}
