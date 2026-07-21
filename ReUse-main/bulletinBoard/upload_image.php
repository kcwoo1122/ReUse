<?php
function uploadImage($fileInput){
    $target_dir = "images/";
    $fileName = time()."_".basename($fileInput['name']);
    $target_file = $target_dir.$fileName;
    $imageFileType = strtolower(pathinfo($target_file,PATHINFO_EXTENSION));

    $check = getimagesize($fileInput['tmp_name']);
    if($check === false){
        return["error" => "File is not an image"];
    }

    // if(file_exists($fileInput)){
    //     return ["error" => "Sorry, file already exists."];
    // }

    if($fileInput['size'] > 500000){
        return ["error" => "Sorry, your file is too large (must be less than 500kb)!"];
    }

    if($imageFileType != "jpg" && $imageFileType != "png" && $imageFileType != "jpeg"){
        return["error" => "Sorry, only jpg, jpeg and png images allowed!"];
    }

    if(move_uploaded_file($fileInput["tmp_name"], $target_file)){
        return["success" => $fileName];
    }else{
        return["error" => "Error uploading file."];
    }
}
?>