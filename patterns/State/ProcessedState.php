<?php

require_once __DIR__ . '/OrderState.php';

class ProcessedState implements OrderState{

    public function getStatus(){

        return "Diproses";

    }

}

?>