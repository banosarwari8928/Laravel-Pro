<?php

namespace Database\Seeders;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ProvinecesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //
        $provinces =[
            ["ProvinecName"=>'Kabul'],
            ["ProvinecName"=>'Ghazni'],
            ["ProvinecName"=>'Mazar-Sharif'],
            ["ProvinecName"=>'Ghur'],
            ["ProvinecName"=>'Hilmand'],
            ["ProvinecName"=>'Herat'],
            ["ProvinecName"=>'Samangan'],
            ["ProvinecName"=>'Paktia'],
            ["ProvinecName"=>'Paktika'],
            ["ProvinecName"=>'Bamyan'],
            ["ProvinecName"=>'Nooristan'],
            ["ProvinecName"=>'Panjsher'],
            ["ProvinecName"=>'Logar'],
            ["ProvinecName"=>'Badakhshan'],
            ["ProvinecName"=>'Takhar'],
            ["ProvinecName"=>'Qandahar'],
            ["ProvinecName"=>'Parwan'],
            ["ProvinecName"=>'Qunduz'],
            ["ProvinecName"=>'Kunar'],
            ["ProvinecName"=>'Laghman'],
            ["ProvinecName"=>'Jawzjan'],
            ["ProvinecName"=>'Sarepul'],
            ["ProvinecName"=>'Wardak'],
            ["ProvinecName"=>'Daikundi'],
            ["ProvinecName"=>'Uruzgan'],
            ["ProvinecName"=>'Faryab'],
            ["ProvinecName"=>'Farah'],
            ["ProvinecName"=>'Badghis'],
            ["ProvinecName"=>'Nangarhar'],
            ["ProvinecName"=>'Khust'],
            ["ProvinecName"=>'Baghlan'],
            ["ProvinecName"=>'Zabul'],
            ["ProvinecName"=>'Ningarhar'],
            ["ProvinecName"=>'Kapisa'],
            ["ProvinecName"=>'Nimroz'],
        ];
        DB::table("provinces")->insert($provinces);
    }
}
