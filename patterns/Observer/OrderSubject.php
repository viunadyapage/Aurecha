<?php

class OrderSubject{

    private $observers = [];

    public function attach($observer){

        $this->observers[] = $observer;

    }

    public function notify($message){

        foreach($this->observers as $observer){

            $observer->update($message);

        }

    }

}

?>