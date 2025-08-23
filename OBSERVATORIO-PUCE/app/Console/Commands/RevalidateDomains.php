<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class RevalidateDomains extends Command
{
    protected $signature = 'domains:revalidate';
    protected $description = 'Revalida los dominios que fueron verificados hace más de 7 días.';

    public function handle()
    {
        $domains = DB::table('valid_domains')
            ->where('last_checked', '<', now()->subDays(7))
            ->get();

        foreach ($domains as $domain) {
            $hasMx = checkdnsrr($domain->domain, 'MX');
            
            DB::table('valid_domains')
                ->where('id', $domain->id)
                ->update(['is_valid' => $hasMx, 'last_checked' => now()]);
        }

        $this->info('Dominios revalidados: ' . $domains->count());
    }
}