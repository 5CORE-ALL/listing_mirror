private function mergeIntoSampleAttributes(array $sample, array $input, string $marketplaceId): array
{
    $payload = $sample;
    $final=[];
    foreach ($input as $key => $eInput) {
        $inputValue=$eInput;
        $sample1=$sample[$key];
        // $final=array_merge($inputValue,$sample1);
        if(isset($sample1[0]["value"])){
            $final[$key]=$sample1;
             $final[$key][0]["value"]=$inputValue[0]["value"]."_______ VALUE UPDATED TO SAMPLE PAYLOAD _______";
        }

        if(isset($sample1[0]["type"])){
            $final[$key]=$sample1;
             $final[$key][0]["type"]=$inputValue[0]["type"]."##_______ TYPE UPDATED TO SAMPLE PAYLOAD _______##";
        }

         if(isset($sample1[0]["type"]) && isset($sample1[0]["value"])){
            $final[$key]=$sample1;
            $final[$key][0]["value"]=$inputValue[0]["value"]."L! _______ VALUE UPDATED TO SAMPLE PAYLOAD _______ L!";
             $final[$key][0]["type"]=$inputValue[0]["type"]."#L!#_______ TYPE UPDATED TO SAMPLE PAYLOAD _______#L!#";
        }

        if(isset($sample1[0]["unit"])){
            $final[$key]=$sample1;
             $final[$key][0]["unit"]=$inputValue[0]["unit"]."#_#_______ UNIT UPDATED TO SAMPLE PAYLOAD _______#_#";
        }

           if(isset($sample1[0]["unit"]) && isset($sample1[0]["value"])){
            $final[$key]=$sample1;
            $final[$key][0]["value"]=$inputValue[0]["value"]."!U! _______ VALUE UPDATED TO SAMPLE PAYLOAD _______ !U!";
             $final[$key][0]["unit"]=$inputValue[0]["unit"]."#!U!#_______ TYPE UPDATED TO SAMPLE PAYLOAD _______#!U!#";
        }
        
        if(is_array($sample1) && $key=='bullet_point')
        {   
            for($i=0;$i<count($sample1);$i++){
                $final[$key][$i]["value"]=$inputValue[$i]["value"]."================== BP ==================";
            }
        }

        if(is_array($sample1) && $key=='main_product_image_locator')
        {   
             $final[$key][0]["media_location"]=$inputValue[0]["media_location"]."iii ## iii _______ MEDIA UPDATED TO SAMPLE PAYLOAD _______ iii ## iii";            
        }


        if(is_array($sample1) && $key=='other_product_image_locator_1')
        {
             $final[$key][0]["media_location"]=$inputValue[0]["media_location"]."x1 iii ## iii _______ MEDIA UPDATED TO SAMPLE PAYLOAD _______ iii ## iii x1";            
        }

           if(is_array($sample1) && $key=='other_product_image_locator_2')
        {
             $final[$key][0]["media_location"]=$inputValue[0]["media_location"]."x2 iii ## iii _______ MEDIA UPDATED TO SAMPLE PAYLOAD _______ iii ## iii x2";            
        }

           if(is_array($sample1) && $key=='other_product_image_locator_3')
        {
             $final[$key][0]["media_location"]=$inputValue[0]["media_location"]."x3 iii ## iii _______ MEDIA UPDATED TO SAMPLE PAYLOAD _______ iii ## iii x3";            
        }

           if(is_array($sample1) && $key=='other_product_image_locator_4')
        {
             $final[$key][0]["media_location"]=$inputValue[0]["media_location"]."x4 iii ## iii _______ MEDIA UPDATED TO SAMPLE PAYLOAD _______ iii ## iii x4";            
        }

           if(is_array($sample1) && $key=='other_product_image_locator_5')
        {
             $final[$key][0]["media_location"]=$inputValue[0]["media_location"]."x5 iii ## iii _______ MEDIA UPDATED TO SAMPLE PAYLOAD _______ iii ## iii x5";            
        }

           if(is_array($sample1) && $key=='other_product_image_locator_6')
        {
             $final[$key][0]["media_location"]=$inputValue[0]["media_location"]."x6 iii ## iii _______ MEDIA UPDATED TO SAMPLE PAYLOAD _______ iii ## iii x6";            
        }

           if(is_array($sample1) && $key=='other_product_image_locator_7')
        {
             $final[$key][0]["media_location"]=$inputValue[0]["media_location"]."x7 iii ## iii _______ MEDIA UPDATED TO SAMPLE PAYLOAD _______ iii ## iii x7";            
        }

           if(is_array($sample1) && $key=='other_product_image_locator_8')
        {
             $final[$key][0]["media_location"]=$inputValue[0]["media_location"]."x8 iii ## iii _______ MEDIA UPDATED TO SAMPLE PAYLOAD _______ iii ## iii x8";            
        }

        if(isset($sample1[0]["quantity"]) && isset($sample1[0]["fulfillment_channel_code"]) && $key=="fulfillment_availability"){
          $final[$key]=$sample1;
            $final[$key][0]["quantity"]=$inputValue[0]["quantity"]."FCC! _______ QTY UPDATED TO SAMPLE PAYLOAD _______ FCC!";
             $final[$key][0]["fulfillment_channel_code"]=$inputValue[0]["fulfillment_channel_code"]."#FCC#_______ TYPE UPDATED TO SAMPLE PAYLOAD _______#FCC#";
        }

        // isset($sample1[0]["currency"]) && isset($sample1[0]["our_price"]) &&
        if(isset($sample1[0]['currency']) && $key=="purchasable_offer" && isset($sample1[0]['our_price'][0]['schedule'][0]['value_with_tax'])){
            $final[$key]=$sample1;
            $final[$key][0]['currency']=$inputValue[0]['currency']."!₹₹₹! _______ CURRECNY UPDATED TO SAMPLE PAYLOAD _______ !₹₹₹!";            
            $final[$key][0]['our_price'][0]['schedule'][0]['value_with_tax']=$inputValue[0]['our_price'][0]['schedule'][0]['value_with_tax']."#VWT#_______ VWT UPDATED TO SAMPLE PAYLOAD _______#VWT#";            
        }

         if (is_array($sample1) && $key == "item_package_dimensions") {
    $final[$key] = $sample1; // पहले copy कर लिया

    foreach ($sample1[0] as $keyIndex => $subkey) {
        if (isset($inputValue[0][$keyIndex]["value"])) {
            $final[$key][0][$keyIndex]["value"] =
                $inputValue[0][$keyIndex]["value"] .
                "IPD VALUE >>>================== BP ==================<<< IPD VALUE";
        }

        if (isset($inputValue[0][$keyIndex]["unit"])) {
            $final[$key][0][$keyIndex]["unit"] =
                $inputValue[0][$keyIndex]["unit"] .
                "IPD UNIT >>>================== BP ==================<<< IPD UNIT";
        }
    }
}


        
        
        // dump($inputValue); 
        // dump($sample1);
        // dd("####");
    }
    dd($final);
    // return $payload;
}
