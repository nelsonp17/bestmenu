<?php

namespace App\Http\Controllers\Image;

use App\Http\Controllers\Controller;

//use Intervention\Image\ImageManager;
//use Intervention\Image\Drivers\Imagick\Driver;
//use Intervention\Image\Drivers\Imagick\Driver;

use Illuminate\Support\Str;
use Spatie\Image\Image;
use Illuminate\Http\Request;
use Spatie\ImageOptimizer\OptimizerChain;
use Spatie\ImageOptimizer\Optimizers\Jpegoptim;
use Spatie\ImageOptimizer\Optimizers\Pngquant;

class ImageCompressController extends Controller
{
    public function upload()
    {
//        // create image manager with desired driver
//        $manager = new ImageManager(
//            (array) new Intervention\Image\Drivers\Gd\Driver()
//        );
//
//        // open an image file
//        $image = $manager->read('images/example.gif');
//
//        // resize image instance
//        //$image->resize(height: 300);
//
//        // insert a watermark
//        $image->place('images/watermark.png');
//
//        // encode edited image
//        $encoded = $image->toWebp();
//
//        // save encoded image
//        $encoded->save('images/example.jpg');
    }

}
