<?php

require_once __DIR__ . '/OrderState.php';

class CompletedState implements OrderState{

    public function getStatus(){

        return "Selesai";

    }

}

?>