<?php
function userdetails($attr){
    return Auth::user()->$attr;
}

function bookingstatus($status = null){
    
    if($status == null){
        return 'N/A';
    }elseif($status == 1){
        return 'Approve';
    }
    
}

function itemStatus($status = null){
      if($status == null){
        return 'N/A';
    }elseif($status == 1){
        return 'ON';
    }elseif($status == 0){
        return 'OFF';
    }elseif($status == 2){
        return 'DisApproved By Admin';
    }
 }
 
 function itemStatusArray($status = null){
       $statusArr = array(1=>'ON', 2=>'OFF', 3 =>'DisApproved By Admin');
        if($status == null){
         return $statusArr;
        }else{
            return $statusArr[$status];
        }
 }