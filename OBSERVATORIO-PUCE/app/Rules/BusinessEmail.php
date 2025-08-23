<?php

namespace App\Rules;

use Illuminate\Contracts\Validation\Rule;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;

class BusinessEmail implements Rule
{
    private $message = 'El correo electrónico no es válido.';

    public function passes($attribute, $value)
    {
        // Extraer el dominio del correo
        $domain = Str::after($value, '@');

        // Lista de dominios de correo gratuitos
        $freeDomains = [
            'gmail.com', 'yahoo.com', 'hotmail.com', 'outlook.com', 
            'aol.com', 'icloud.com', 'protonmail.com', 'zoho.com', 
            'yandex.com', 'mail.com'
        ];

        // Verificar si el dominio está en la lista de gratuitos
        if (in_array(strtolower($domain), $freeDomains)) {
            $this->message = 'No se permiten correos de dominios gratuitos.';
            return false;
        }

        // Verificar si el dominio ya está en la base de datos como válido
        $cachedDomain = DB::table('valid_domains')->where('domain', $domain)->first();
        
        if ($cachedDomain && now()->diffInDays($cachedDomain->last_checked) < 7) {
            return $cachedDomain->is_valid;
        }

        // Verificar registros MX del dominio
        $hasMx = $this->checkMxRecords($domain);

        // Almacenar el resultado en la base de datos
        DB::table('valid_domains')->updateOrInsert(
            ['domain' => $domain],
            ['is_valid' => $hasMx, 'last_checked' => now()]
        );

        if (!$hasMx) {
            $this->message = 'El dominio no existe o no está configurado para recibir correos.';
            return false;
        }

        return true;
    }

    private function checkMxRecords($domain)
    {
        return checkdnsrr($domain, 'MX');
    }

    public function message()
    {
        return $this->message;
    }
}