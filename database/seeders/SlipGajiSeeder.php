<?php

namespace Database\Seeders;
use App\Models\SlipGaji;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class SlipGajiSeeder extends Seeder
{
    public function run(): void
    {
        SlipGaji::insert([

            ['id_slip'=>'SLP001','id_penggajian'=>'TRX001','total_pendapatan'=>20000000,'total_potongan'=>0,'gaji_bersih'=>20000000],
            ['id_slip'=>'SLP002','id_penggajian'=>'TRX002','total_pendapatan'=>13000000,'total_potongan'=>50000,'gaji_bersih'=>12950000],
            ['id_slip'=>'SLP003','id_penggajian'=>'TRX003','total_pendapatan'=>13000000,'total_potongan'=>0,'gaji_bersih'=>13000000],
            ['id_slip'=>'SLP004','id_penggajian'=>'TRX004','total_pendapatan'=>13000000,'total_potongan'=>50000,'gaji_bersih'=>12950000],
            ['id_slip'=>'SLP005','id_penggajian'=>'TRX005','total_pendapatan'=>13000000,'total_potongan'=>0,'gaji_bersih'=>13000000],

            ['id_slip'=>'SLP006','id_penggajian'=>'TRX006','total_pendapatan'=>8500000,'total_potongan'=>50000,'gaji_bersih'=>8450000],
            ['id_slip'=>'SLP007','id_penggajian'=>'TRX007','total_pendapatan'=>8500000,'total_potongan'=>0,'gaji_bersih'=>8500000],
            ['id_slip'=>'SLP008','id_penggajian'=>'TRX008','total_pendapatan'=>8500000,'total_potongan'=>50000,'gaji_bersih'=>8450000],
            ['id_slip'=>'SLP009','id_penggajian'=>'TRX009','total_pendapatan'=>8500000,'total_potongan'=>0,'gaji_bersih'=>8500000],
            ['id_slip'=>'SLP010','id_penggajian'=>'TRX010','total_pendapatan'=>8500000,'total_potongan'=>100000,'gaji_bersih'=>8400000],

            ['id_slip'=>'SLP011','id_penggajian'=>'TRX011','total_pendapatan'=>8500000,'total_potongan'=>0,'gaji_bersih'=>8500000],
            ['id_slip'=>'SLP012','id_penggajian'=>'TRX012','total_pendapatan'=>8500000,'total_potongan'=>50000,'gaji_bersih'=>8450000],
            ['id_slip'=>'SLP013','id_penggajian'=>'TRX013','total_pendapatan'=>8500000,'total_potongan'=>0,'gaji_bersih'=>8500000],
            ['id_slip'=>'SLP014','id_penggajian'=>'TRX014','total_pendapatan'=>8500000,'total_potongan'=>50000,'gaji_bersih'=>8450000],
            ['id_slip'=>'SLP015','id_penggajian'=>'TRX015','total_pendapatan'=>8500000,'total_potongan'=>0,'gaji_bersih'=>8500000],

            ['id_slip'=>'SLP016','id_penggajian'=>'TRX016','total_pendapatan'=>6000000,'total_potongan'=>50000,'gaji_bersih'=>5950000],
            ['id_slip'=>'SLP017','id_penggajian'=>'TRX017','total_pendapatan'=>6000000,'total_potongan'=>0,'gaji_bersih'=>6000000],
            ['id_slip'=>'SLP018','id_penggajian'=>'TRX018','total_pendapatan'=>6000000,'total_potongan'=>50000,'gaji_bersih'=>5950000],
            ['id_slip'=>'SLP019','id_penggajian'=>'TRX019','total_pendapatan'=>6000000,'total_potongan'=>0,'gaji_bersih'=>6000000],
            ['id_slip'=>'SLP020','id_penggajian'=>'TRX020','total_pendapatan'=>6000000,'total_potongan'=>100000,'gaji_bersih'=>5900000],

            ['id_slip'=>'SLP021','id_penggajian'=>'TRX021','total_pendapatan'=>6000000,'total_potongan'=>0,'gaji_bersih'=>6000000],
            ['id_slip'=>'SLP022','id_penggajian'=>'TRX022','total_pendapatan'=>6000000,'total_potongan'=>50000,'gaji_bersih'=>5950000],
            ['id_slip'=>'SLP023','id_penggajian'=>'TRX023','total_pendapatan'=>6000000,'total_potongan'=>0,'gaji_bersih'=>6000000],
            ['id_slip'=>'SLP024','id_penggajian'=>'TRX024','total_pendapatan'=>6000000,'total_potongan'=>50000,'gaji_bersih'=>5950000],
            ['id_slip'=>'SLP025','id_penggajian'=>'TRX025','total_pendapatan'=>6000000,'total_potongan'=>0,'gaji_bersih'=>6000000],

            ['id_slip'=>'SLP026','id_penggajian'=>'TRX026','total_pendapatan'=>6000000,'total_potongan'=>50000,'gaji_bersih'=>5950000],
            ['id_slip'=>'SLP027','id_penggajian'=>'TRX027','total_pendapatan'=>6000000,'total_potongan'=>0,'gaji_bersih'=>6000000],
            ['id_slip'=>'SLP028','id_penggajian'=>'TRX028','total_pendapatan'=>6000000,'total_potongan'=>50000,'gaji_bersih'=>5950000],
            ['id_slip'=>'SLP029','id_penggajian'=>'TRX029','total_pendapatan'=>6000000,'total_potongan'=>0,'gaji_bersih'=>6000000],
            ['id_slip'=>'SLP030','id_penggajian'=>'TRX030','total_pendapatan'=>6000000,'total_potongan'=>100000,'gaji_bersih'=>5900000],

            ['id_slip'=>'SLP031','id_penggajian'=>'TRX031','total_pendapatan'=>4000000,'total_potongan'=>0,'gaji_bersih'=>4000000],
            ['id_slip'=>'SLP032','id_penggajian'=>'TRX032','total_pendapatan'=>4000000,'total_potongan'=>50000,'gaji_bersih'=>3950000],
            ['id_slip'=>'SLP033','id_penggajian'=>'TRX033','total_pendapatan'=>4000000,'total_potongan'=>0,'gaji_bersih'=>4000000],
            ['id_slip'=>'SLP034','id_penggajian'=>'TRX034','total_pendapatan'=>4000000,'total_potongan'=>50000,'gaji_bersih'=>3950000],
            ['id_slip'=>'SLP035','id_penggajian'=>'TRX035','total_pendapatan'=>4000000,'total_potongan'=>0,'gaji_bersih'=>4000000],

            ['id_slip'=>'SLP036','id_penggajian'=>'TRX036','total_pendapatan'=>4000000,'total_potongan'=>50000,'gaji_bersih'=>3950000],
            ['id_slip'=>'SLP037','id_penggajian'=>'TRX037','total_pendapatan'=>4000000,'total_potongan'=>0,'gaji_bersih'=>4000000],
            ['id_slip'=>'SLP038','id_penggajian'=>'TRX038','total_pendapatan'=>4000000,'total_potongan'=>50000,'gaji_bersih'=>3950000],
            ['id_slip'=>'SLP039','id_penggajian'=>'TRX039','total_pendapatan'=>4000000,'total_potongan'=>0,'gaji_bersih'=>4000000],
            ['id_slip'=>'SLP040','id_penggajian'=>'TRX040','total_pendapatan'=>4000000,'total_potongan'=>100000,'gaji_bersih'=>3900000],

            ['id_slip'=>'SLP041','id_penggajian'=>'TRX041','total_pendapatan'=>4000000,'total_potongan'=>0,'gaji_bersih'=>4000000],
            ['id_slip'=>'SLP042','id_penggajian'=>'TRX042','total_pendapatan'=>4000000,'total_potongan'=>50000,'gaji_bersih'=>3950000],
            ['id_slip'=>'SLP043','id_penggajian'=>'TRX043','total_pendapatan'=>4000000,'total_potongan'=>0,'gaji_bersih'=>4000000],
            ['id_slip'=>'SLP044','id_penggajian'=>'TRX044','total_pendapatan'=>4000000,'total_potongan'=>50000,'gaji_bersih'=>3950000],
            ['id_slip'=>'SLP045','id_penggajian'=>'TRX045','total_pendapatan'=>4000000,'total_potongan'=>0,'gaji_bersih'=>4000000],
            ['id_slip'=>'SLP046','id_penggajian'=>'TRX046','total_pendapatan'=>4000000,'total_potongan'=>50000,'gaji_bersih'=>3950000],
            ['id_slip'=>'SLP047','id_penggajian'=>'TRX047','total_pendapatan'=>4000000,'total_potongan'=>0,'gaji_bersih'=>4000000],
            ['id_slip'=>'SLP048','id_penggajian'=>'TRX048','total_pendapatan'=>4000000,'total_potongan'=>50000,'gaji_bersih'=>3950000],
            ['id_slip'=>'SLP049','id_penggajian'=>'TRX049','total_pendapatan'=>4000000,'total_potongan'=>0,'gaji_bersih'=>4000000],
            ['id_slip'=>'SLP050','id_penggajian'=>'TRX050','total_pendapatan'=>4000000,'total_potongan'=>100000,'gaji_bersih'=>3900000],

        ]);
    }
}
