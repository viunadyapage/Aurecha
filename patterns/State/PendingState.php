<?php

require_once __DIR__ . '/OrderState.php';

class PendingState implements OrderState{

    public function getStatus(){

        return "Pending";

    }

}

?>