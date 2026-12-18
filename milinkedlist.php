<?php
   class milinkedlist{
     private $linkedlist = array();

     public function create($data){
        if(sizeof($this->linkedlist)<1){
           $this->linkedlist = array(sizeof($this->linkedlist)+1, array(sizeof($this->linkedlist), $data, null));  
        }else{
           // if not empty
        }
     }
      
   }
?>
