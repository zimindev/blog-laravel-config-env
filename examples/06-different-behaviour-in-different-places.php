<?php

if (app()->isProduction()) {
    URL::forceHttps();
}

if (app()->environment(['local', 'testing'])) {
    // only while developing
}
