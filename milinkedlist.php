<?php
   class milinkedlist{
     private $id = null;
     private $linkedlist = array();

     public function create($data){
        if($this->id == null){
           $this->id = 1;
           $this->linkddlist("head", "data" => $data, "tail" => $this->id+=1);
        }else{
           $this->id = sizeof($this->linkddlist)+=1;
           // lanjutkan nanti
        }
     }
      
   }
?>
