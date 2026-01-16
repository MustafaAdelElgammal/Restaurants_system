<?php

namespace App\Traits;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Input;
use File;
use Image;

trait StoreImageTrait {

    /**
     * Does very basic image validity checking and stores it. Redirects back if somethings wrong.
     * @Notice: This is not an alternative to the model validation for this field.
     *
     * @param Request $request
     * @return $this|false|string
     */
    public function verifyAndUpdateFile($old_file,Request $request, $fieldname, $directory)
    {
        $filename = $old_file;
        if($request->hasFile($fieldname)){
            $file_path = base_path() . '/'.$directory.'/';
            if($old_file != null && $old_file != ''){
                unlink(sprintf($file_path . '%s', $old_file));
            }
            
            $extension = $request->file($fieldname)->getClientOriginalExtension();
            $filename = rand(11111111, 99999999). '.' . $extension;
            $path = base_path($directory.'/');
            $request->file($fieldname)->move($path,$filename);
        }
        return $filename;
    }
    
    public function verifyAndUpdateImage($old_image, Request $request, $fieldname, $directory_source,$directory_resize200,$directory_resize800 ) 
    {
        $fileName = $old_image;
        //dd($fileName);
        if( $request->hasFile( $fieldname ) ) {
            $file = $request->file($fieldname);
            $mime = File::mimeType($file);
            $mimearr = explode('/', $mime);
            
            $img_path = base_path() . '/'.$directory_source.'/';
            //$img_path200 = base_path() . '/'.$directory_resize200.'/';
            //$img_path800 = base_path() . '/'.$directory_resize800.'/';
            if($old_image != null && $old_image != ''){
                if(File::exists($img_path . $old_image)){
                    unlink(sprintf($img_path . '%s', $old_image));
                }
                /*if(File::exists($img_path200 . $old_image)) {
                    unlink(sprintf($img_path200 . '%s', $old_image));
                }
                if(File::exists($img_path800 . $old_image)) {
                    unlink(sprintf($img_path800 . '%s', $old_image));
                }*/
            }

            // $destinationPath = base_path() . '/uploads/'; // upload path   
            $extension = 'webp';/*$mimearr[1];*/ // getting file extension
            $fileName = rand(11111, 99999).'-'.rand(11111, 99999) . '.' . $extension; // renameing image
            $path = base_path($directory_source.'/' . $fileName);
            // $resize200 = base_path($directory_resize200.'/' . $fileName);
            // $resize800 = base_path($directory_resize800.'/' . $fileName);
              //  $file->move($destinationPath, $fileName);
            //dd($path);
            Image::make($file->getRealPath())->save($path);

            $arrayimage = getimagesize($file->getRealPath());
            $widthreal = $arrayimage[0];
            $heightreal = $arrayimage[1];
            // $width200 = ($widthreal / $heightreal) * 200;
            // $height200 = $width200 / ($widthreal / $heightreal);
            // if($widthreal > 200 && $heightreal > 200){
            //     $img200 = Image::canvas($width200, $height200);
            //     $image200 = Image::make($file->getRealPath())->resize($width200, $height200, function ($c) {
            //         $c->aspectRatio();
            //         $c->upsize();
            //     });
            //     $img200->insert($image200, 'center');
            //     $img200->save($resize200);
            // }
            // else{
            //   Image::make($file->getRealPath())->save($resize200);
            // }
            // $width800 = ($widthreal / $heightreal) * 800;
            // $height800 = $width800 / ($widthreal / $heightreal);
            // if($widthreal > 800 && $heightreal > 800){
            //     $img800 = Image::canvas($width800, $height800);
            //     $image800 = Image::make($file->getRealPath())->resize($width800, $height800, function ($c) {
            //         $c->aspectRatio();
            //         $c->upsize();
            //     });
            //     $img800->insert($image800, 'center');
            //     $img800->save($resize800);
            // }
            // else{
            //   Image::make($file->getRealPath())->save($resize800);
            // }
        }

        return $fileName;

    }

    public function verifyAndStoreFile(Request $request, $fieldname, $directory)
    {
        $filename = null;
        if($request->hasFile($fieldname)){
            $extension = $request->file($fieldname)->getClientOriginalExtension();
            $filename = rand(11111111, 99999999). '.' . $extension;
            $path = base_path($directory.'/');
            $request->file($fieldname)->move($path,$filename);
        }
        return $filename;
    }
    
    public function verifyAndDeleteFile($old_file, $directory)
    {
        $file_path = base_path() . '/'.$directory.'/';
        if($old_file != null && $old_file != ''){
            unlink(sprintf($file_path . '%s', $old_file));
        }
    }
    
    public function verifyAndDeleteImage($old_image, $directory_source,$directory_resize200,$directory_resize800 ) 
    {
        
        $img_path = base_path() . '/'.$directory_source.'/';
        //$img_path200 = base_path() . '/'.$directory_resize200.'/';
        //$img_path800 = base_path() . '/'.$directory_resize800.'/';
    
        if($old_image != null && $old_image != ''){
            unlink(sprintf($img_path . '%s', $old_image));
            //unlink(sprintf($img_path200 . '%s', $old_image));
            //unlink(sprintf($img_path800 . '%s', $old_image));
        }
        
    }
    
    public function verifyAndStoreImage( Request $request, $fieldname, $directory_source,$directory_resize200,$directory_resize800 ) 
    {
        $fileName = null;
        if( $request->hasFile( $fieldname ) ) {
            $file = $request->file($fieldname);
            $mime = File::mimeType($file);
            $mimearr = explode('/', $mime);

           // $destinationPath = base_path() . '/uploads/'; // upload path   
            $extension = 'webp';/*$mimearr[1];*/ // getting file extension
            $fileName = rand(11111, 99999).'-'.rand(11111, 99999) . '.' . $extension; // renameing image
            $path = base_path($directory_source.'/' . $fileName);
            // $resize200 = base_path($directory_resize200.'/' . $fileName);
            // $resize800 = base_path($directory_resize800.'/' . $fileName);
              //  $file->move($destinationPath, $fileName);

            Image::make($file->getRealPath())->save($path);

            $arrayimage = getimagesize($file->getRealPath());
            $widthreal = $arrayimage[0];
            $heightreal = $arrayimage[1];
            // $width200 = ($widthreal / $heightreal) * 200;
            // $height200 = $width200 / ($widthreal / $heightreal);
            // if($widthreal > 200 && $heightreal > 200){
            //     $img200 = Image::canvas($width200, $height200);
            //     $image200 = Image::make($file->getRealPath())->resize($width200, $height200, function ($c) {
            //         $c->aspectRatio();
            //         $c->upsize();
            //     });
            //     $img200->insert($image200, 'center');
            //     $img200->save($resize200);
            // }
            // else{
            //   Image::make($file->getRealPath())->save($resize200);
            // }
            // $width800 = ($widthreal / $heightreal) * 800;
            // $height800 = $width800 / ($widthreal / $heightreal);
            // if($widthreal > 800 && $heightreal > 800){
            //     $img800 = Image::canvas($width800, $height800);
            //     $image800 = Image::make($file->getRealPath())->resize($width800, $height800, function ($c) {
            //         $c->aspectRatio();
            //         $c->upsize();
            //     });
            //     $img800->insert($image800, 'center');
            //     $img800->save($resize800);
            // }
            // else{
            //   Image::make($file->getRealPath())->save($resize800);
            // }
        }

        return $fileName;

    }

    public function verifyAndStoreImageURL( $url, $directory_source,$directory_resize200,$directory_resize800 ) 
    {
        try{
            $fileName = null;
            //$file_content = file_get_contents($url);
            //dd($file_content);
            //dd($file_content);
            if( $url != null && $url != '' ) {
                $img_url = explode('?k=',$url);
                $file_name = basename($img_url[0]);
                //dd($file_name);
                $fileName = rand(11111, 99999).'-'.$file_name; // renameing image
                $path = base_path($directory_source.'/' . $fileName);
                // $resize200 = base_path($directory_resize200.'/' . $fileName);
                // $resize800 = base_path($directory_resize800.'/' . $fileName);
                //$file->move($destinationPath, $fileName);
                //dd('ddddd');
                $file = Image::make($url)->save($path);
                
                $arrayimage = getimagesize($path);
                $widthreal = $arrayimage[0];
                $heightreal = $arrayimage[1];
                // $width200 = ($widthreal / $heightreal) * 200;
                // $height200 = $width200 / ($widthreal / $heightreal);
                // if($widthreal > 200 && $heightreal > 200){
                //     $img200 = Image::canvas($width200, $height200);
                //     $image200 = Image::make($url)->resize($width200, $height200, function ($c) {
                //         $c->aspectRatio();
                //         $c->upsize();
                //     });
                //     $img200->insert($image200, 'center');
                //     $img200->save($resize200);
                // }
                // else{
                //   Image::make($url)->save($resize200);
                // }
                // $width800 = ($widthreal / $heightreal) * 800;
                // $height800 = $width800 / ($widthreal / $heightreal);
                // if($widthreal > 800 && $heightreal > 800){
                //     $img800 = Image::canvas($width800, $height800);
                //     $image800 = Image::make($url)->resize($width800, $height800, function ($c) {
                //         $c->aspectRatio();
                //         $c->upsize();
                //     });
                //     $img800->insert($image800, 'center');
                //     $img800->save($resize800);
                // }
                // else{
                //   Image::make($url)->save($resize800);
                // }
            }
    
            return $fileName;
        }catch(Exception $e){
            dd($e);
        }
    }
}
