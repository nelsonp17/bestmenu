<?php

namespace Tests\Unit\Http\Controllers\Table;

use App\Http\Controllers\Table\DiningTableController;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use Mockery;
use SimpleSoftwareIO\QrCode\Facades\QrCode;
use Stancl\Tenancy\Tenancy;
use Tests\TestCase;

class DiningTableControllerTest extends TestCase
{
    /**
     * @test
     */
    public function test_something()
    {
        $ext = "svg";
//        $filename = Str::random(10) . $ext;
        $filename = "generado_16-8-2025" . $ext;
//        $slug = Str::slug($table_number);
//        $url = URL::to('/') . "/#/menu/" . $slug;

        $table_number = '5';
        $data = [
            "tenant_id" => 'ec392586-2295-4737-a744-2158811e7006',
            "table_number" => $table_number,
            "is_qr_code" => true,
        ];
        $dataString = json_encode($data);

        if (!File::exists(storage_path('app/public/qr_codes/'))) {
            File::makeDirectory(storage_path('app/public/qr_codes/'),0777, true, true);
        }
        $path = "app/public/qr_codes/$filename.$ext";
        QrCode::format($ext)->size(200)->generate($dataString, storage_path($path));
    }
}
