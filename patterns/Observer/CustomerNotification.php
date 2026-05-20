<?php

require_once 'Observer.php';

class CustomerNotification implements Observer{

    public $notification;

    public function update($message){

        $this->notification = $message;

    }

}

?>