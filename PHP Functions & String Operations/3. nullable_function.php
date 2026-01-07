<?php

// null safety 

function name(?string $sam){//? for null safety 
    echo $sam;
}

name(null);