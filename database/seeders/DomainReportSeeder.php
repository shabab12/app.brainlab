<?php

namespace Database\Seeders;

use App\Models\Domain;
use App\Models\DomainReport;
use Illuminate\Database\Seeder;

class DomainReportSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $domainReports = [
            [
                'domain_name' => 'RC',
            ],
            [
                'domain_name' => 'IE',
            ],
            [
                'domain_name' => 'IS',
            ],
            [
                'domain_name' => 'IA',
            ],
            [
                'domain_name' => 'IC',
            ],
            [
                'domain_name' => 'IR',
            ],
            [
                'domain_name' => 'CE',
            ],
            [
                'domain_name' => 'CS',
            ],
            [
                'domain_name' => 'CA',
            ],
            [
                'domain_name' => 'RE',
            ],
            [
                'domain_name' => 'RS',
            ],
            [
                'domain_name' => 'RA',
            ],
            [
                'domain_name' => 'SE',
            ],
            [
                'domain_name' => 'AE',
            ],
            [
                'domain_name' => 'AS',
            ],
        ];

        foreach ($domainReports as $domainReport) {
            $domainReportObject = DomainReport::create($domainReport);
            $characters = str_split($domainReport['domain_name']);
            foreach ($characters as $character) {
                $domain = Domain::where('name' ,$character)->first();
                $domainReportObject->domains()->attach($domain);
            }
        }

        $complexDomainReports = [
            [
                'domain_name' => 'COM/MEN',
            ],
            [
                'domain_name' => 'INF/ART',
            ],
            [
                'domain_name' => 'IPR/INF',
            ],
            [
                'domain_name' => 'HEL/IPR',
            ],
            [
                'domain_name' => 'ADM/HEL',
            ],
            [
                'domain_name' => 'ORG/ADM',
            ],
            [
                'domain_name' => 'MEN/ORG',
            ],
            [
                'domain_name' => 'TEC/MEN',
            ],
            [
                'domain_name' => 'COM/TEC',
            ],
            [
                'domain_name' => 'COM/HEL',
            ],
            [
                'domain_name' => 'COM/ADM',
            ],
            [
                'domain_name' => 'IPR/ART',
            ],
            [
                'domain_name' => 'HEL/INF',
            ],
            [
                'domain_name' => 'ADM/IPR',
            ],
            [
                'domain_name' => 'ORG/HEL',
            ],
            [
                'domain_name' => 'MEN/ADM',
            ],
            [
                'domain_name' => 'TEC/ORG',
            ],
            [
                'domain_name' => 'COM/ORG',
            ],
            [
                'domain_name' => 'COM/ART',
            ],
            [
                'domain_name' => 'TEC/INF',
            ],
            [
                'domain_name' => 'MEN/INF',
            ],
            [
                'domain_name' => 'HEL/ART',
            ],
            [
                'domain_name' => 'ADM/ART',
            ],
            [
                'domain_name' => 'ORG/IPR',
            ],
            [
                'domain_name' => 'MEN/HEL',
            ],
            [
                'domain_name' => 'TEC/ADM',
            ],
            [
                'domain_name' => 'COM/IPR',
            ],
            [
                'domain_name' => 'COM/INF',
            ],
            [
                'domain_name' => 'ADM/INF',
            ],
            [
                'domain_name' => 'MEN/ART',
            ],
            [
                'domain_name' => 'TEC/IPR',
            ],
            [
                'domain_name' => 'ADM/INF',
            ],
            [
                'domain_name' => 'ORG/ART',
            ],
            [
                'domain_name' => 'MEN/IPR',
            ],
            [
                'domain_name' => 'TEC/HEL',
            ],
            [
                'domain_name' => 'TEC/ART',
            ],
        ];

        foreach ($complexDomainReports as $complexDomainReport) {
            $domainReportObject = DomainReport::create($complexDomainReport);
            $symbols = explode('/' , $complexDomainReport['domain_name']);

            foreach ($symbols as $symbol) {
                $domain = Domain::where('name' ,$symbol)->first();
                $domainReportObject->domains()->attach($domain);
            }
        }

    }
}
