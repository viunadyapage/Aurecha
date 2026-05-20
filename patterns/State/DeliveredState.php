<?php

require_once __DIR__ . '/OrderState.php';

class DeliveredState implements OrderState{

    public function getStatus(){

        return "Dikirim";

    }

}

?>